<?php

namespace App\Http\Controllers\Nantli;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\PlatformAuditLogger;

class InstitutionStatusController extends Controller
{

    public function suspend(
        Request $request,
        Institution $institution,
        PlatformAuditLogger $auditLogger
    ): RedirectResponse {
        $this->authorizeRole($request, ['owner', 'admin']);

        $this->changeStatus(
            $institution,
            'active',
            'suspended',
            'institution.suspended',
            $auditLogger
        );

        return $this->success(
            $institution,
            'La institución fue suspendida correctamente.'
        );
    }



    public function reactivate(
        Request $request,
        Institution $institution,
        PlatformAuditLogger $auditLogger
    ): RedirectResponse {
        $this->authorizeRole($request, ['owner', 'admin']);

        $this->changeStatus(
            $institution,
            'suspended',
            'active',
            'institution.reactivated',
            $auditLogger
        );

        return $this->success(
            $institution,
            'La institución fue reactivada correctamente.'
        );
    }


    public function archive(
        Request $request,
        Institution $institution,
        PlatformAuditLogger $auditLogger
    ): RedirectResponse {
        $this->authorizeRole($request, ['owner']);

        $data = $request->validate([
            'confirmation' => [
                'required',
                'string',
            ],
        ]);

        if ($data['confirmation'] !== $institution->cct) {
            throw ValidationException::withMessages([
                'confirmation' =>
                    'El CCT de confirmación no coincide.',
            ]);
        }

        DB::transaction(function () use ($institution, $auditLogger) {
            $record = Institution::query()
                ->lockForUpdate()
                ->findOrFail($institution->id);

            if ($record->status === 'archived') {
                throw ValidationException::withMessages([
                    'status' =>
                        'La institución ya está archivada.',
                ]);
            }

            if (
                !in_array(
                    $record->status,
                    ['active', 'suspended'],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'status' =>
                        'El estado actual no permite archivar.',
                ]);
            }

            $record->update([
                'status' => 'archived',
            ]);
            $auditLogger->record(
                'institution.archived',
                'institution',
                $record->id,
                [
                    'cct' => $record->cct,
                    'previous_status' => $record->getOriginal('status') === 'archived'
                        ? null
                        : $record->getRawOriginal('status'),
                    'new_status' => 'archived',
                ]
            );
        });

        return $this->success(
            $institution,
            'La institución fue archivada correctamente.'
        );
    }

    private function authorizeRole(
        Request $request,
        array $allowedRoles
    ): void {
        $platformAdmin = $request
            ->attributes
            ->get('platform_admin');

        abort_unless(
            $platformAdmin
            && $platformAdmin->status === 'active'
            && in_array(
                $platformAdmin->role,
                $allowedRoles,
                true
            ),
            403,
            'No tienes permisos para realizar esta acción.'
        );
    }


    private function changeStatus(
        Institution $institution,
        string $expectedStatus,
        string $newStatus,
        string $action,
        PlatformAuditLogger $auditLogger
    ): void {
        DB::transaction(function () use ($institution, $expectedStatus, $newStatus, $action, $auditLogger) {
            $record = Institution::query()
                ->lockForUpdate()
                ->findOrFail($institution->id);

            if ($record->status !== $expectedStatus) {
                throw ValidationException::withMessages([
                    'status' =>
                        'La institución cambió de estado. '
                        . 'Actualiza la página e inténtalo nuevamente.',
                ]);
            }

            $record->update([
                'status' => $newStatus,
            ]);

            $auditLogger->record(
                $action,
                'institution',
                $record->id,
                [
                    'cct' => $record->cct,
                    'previous_status' => $expectedStatus,
                    'new_status' => $newStatus,
                ]
            );
        });
    }


    private function success(
        Institution $institution,
        string $message
    ): RedirectResponse {
        return redirect()
            ->route('nantli.institutions.show', $institution)
            ->with('success', $message);
    }
}
