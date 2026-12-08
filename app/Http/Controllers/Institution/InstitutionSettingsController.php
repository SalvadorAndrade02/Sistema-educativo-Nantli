<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class InstitutionSettingsController extends Controller
{
    public function show(Request $request): View
    {
        $this->authorizeAdministrator($request);

        return view('institution.settings.show', [
            'institution' => $request->attributes->get(
                'current_institution'
            ),
        ]);
    }

    public function updateLogo(
        Request $request
    ): RedirectResponse {
        $this->authorizeAdministrator($request);

        $institution = $request->attributes->get(
            'current_institution'
        );

        $request->validate([
            'logo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=2500,max_height=2500',
            ],
        ]);

        $directory = 'institution-logos/' . $institution->id;

        $newPath = $request->file('logo')->store(
            $directory,
            'public'
        );

        if (!$newPath) {
            return back()->withErrors([
                'logo' => 'No fue posible guardar el logotipo.',
            ]);
        }

        $oldPath = $institution->logo_path;

        try {
            $institution->logo_path = $newPath;
            $institution->save();
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newPath);

            throw $exception;
        }

        // Solo eliminar archivos anteriores que pertenezcan
        // al directorio administrado por este módulo.
        if (
            $oldPath
            && str_starts_with($oldPath, $directory . '/')
            && $oldPath !== $newPath
        ) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()
            ->route('institution.settings.show')
            ->with(
                'success',
                'El logotipo institucional se actualizó correctamente.'
            );
    }

    public function removeLogo(
        Request $request
    ): RedirectResponse {
        $this->authorizeAdministrator($request);

        $request->validate([
            'confirm_remove' => ['required', 'accepted'],
        ]);

        $institution = $request->attributes->get(
            'current_institution'
        );

        $oldPath = $institution->logo_path;

        $institution->logo_path = null;
        $institution->save();

        $directory = 'institution-logos/' . $institution->id;

        if (
            $oldPath
            && str_starts_with($oldPath, $directory . '/')
        ) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()
            ->route('institution.settings.show')
            ->with(
                'success',
                'El logotipo institucional se retiró correctamente.'
            );
    }

    private function authorizeAdministrator(Request $request): void
    {
        abort_unless(
            $request->user()?->hasRole(
                'administrador_institucional'
            ),
            403,
            'No tienes permiso para administrar esta institución.'
        );
    }
}
