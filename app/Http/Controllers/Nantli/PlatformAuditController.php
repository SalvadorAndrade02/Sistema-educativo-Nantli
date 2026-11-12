<?php

namespace App\Http\Controllers\Nantli;

use App\Http\Controllers\Controller;
use App\Models\PlatformAuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlatformAuditController extends Controller
{
    public function index(Request $request): View
    {
        $platformAdmin = $request->attributes->get(
            'platform_admin'
        );

        abort_unless(
            $platformAdmin
            && $platformAdmin->role === 'owner'
            && $platformAdmin->status === 'active',
            403,
            'No tienes permisos para consultar la auditoría.'
        );

        $filters = $request->validate([
            'action' => [
                'nullable',
                Rule::in([
                    'all',
                    'institution.suspended',
                    'institution.reactivated',
                    'institution.archived',
                ]),
            ],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
        ]);

        $action = $filters['action'] ?? 'all';
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        $query = PlatformAuditLog::query()
            ->with('actor:id,name,email');

        if ($action !== 'all') {
            $query->where('action', $action);
        }

        if ($dateFrom) {
            $start = \Carbon\CarbonImmutable::parse(
                $dateFrom,
                'America/Mexico_City'
            )->startOfDay()->utc();

            $query->where('created_at', '>=', $start);
        }

        if ($dateTo) {
            $end = \Carbon\CarbonImmutable::parse(
                $dateTo,
                'America/Mexico_City'
            )->endOfDay()->utc();

            $query->where('created_at', '<=', $end);
        }

        return view('nantli.audit.index', [
            'logs' => $query
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString(),
            'action' => $action,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }
}
