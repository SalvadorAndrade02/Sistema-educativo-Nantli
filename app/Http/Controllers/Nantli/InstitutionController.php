<?php

namespace App\Http\Controllers\Nantli;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Services\RegisterInstitutionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class InstitutionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'status' => [
                'nullable',
                Rule::in(['all', 'active', 'suspended', 'archived']),
            ],
        ]);

        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? 'all';

        $query = Institution::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('cct', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $institutions = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('nantli.institutions.index', [
            'institutions' => $institutions,
            'search' => $search,
            'status' => $status,
            'totalInstitutions' => Institution::count(),
            'activeInstitutions' => Institution::where(
                'status',
                'active'
            )->count(),
            'suspendedInstitutions' => Institution::where(
                'status',
                'suspended'
            )->count(),
        ]);
    }


    public function create(Request $request): View
    {
        $platformAdmin = $request->attributes->get(
            'platform_admin'
        );

        abort_unless(
            $platformAdmin
            && in_array(
                $platformAdmin->role,
                ['owner', 'admin'],
                true
            ),
            403,
            'No tienes permisos para registrar instituciones.'
        );

        return view('nantli.institutions.create');
    }


    public function store(
        Request $request,
        RegisterInstitutionService $registrationService
    ): RedirectResponse {
        $platformAdmin = $request->attributes->get(
            'platform_admin'
        );

        abort_unless(
            $platformAdmin
            && in_array(
                $platformAdmin->role,
                ['owner', 'admin'],
                true
            ),
            403,
            'No tienes permisos para registrar instituciones.'
        );

        // Normalización de entradas.
        $request->merge([
            'institution_name' => trim(
                (string) $request->input('institution_name', '')
            ),
            'cct' => Str::upper(trim(
                (string) $request->input('cct', '')
            )),
            'representative_name' => trim(
                (string) $request->input('representative_name', '')
            ),
            'username' => Str::lower(trim(
                (string) $request->input('username', '')
            )),
            'email' => Str::lower(trim(
                (string) $request->input('email', '')
            )),
        ]);

        $data = $request->validate([
            'institution_name' => [
                'required',
                'string',
                'min:3',
                'max:200',
            ],

            'cct' => [
                'required',
                'string',
                'size:10',
                'regex:/\A[A-Z0-9]{10}\z/',
                Rule::unique('institutions', 'cct'),
            ],

            'education_level' => [
                'required',
                Rule::in([
                    'preschool',
                    'primary',
                    'secondary',
                    'high_school',
                    'university',
                ]),
            ],

            'logo' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'representative_name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],

            'username' => [
                'required',
                'string',
                'min:3',
                'max:60',
                'regex:/\A[a-z0-9._-]+\z/',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
            ],
        ], [
            'cct.size' => 'El CCT debe tener exactamente 10 caracteres.',
            'cct.regex' => 'El CCT solo permite letras y números.',
            'cct.unique' => 'Ya existe una institución con ese CCT.',
            'email.unique' => 'Ese correo ya está registrado.',
            'username.regex' =>
                'El usuario solo permite letras, números, puntos, guiones y guiones bajos.',
        ]);

        try {
            $institution = $registrationService->register(
                $data,
                $request->file('logo')
            );
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'registration' =>
                    'No se pudo registrar la institución. '
                    . 'No se guardaron los datos. '
                    . 'Revisa el error o inténtalo nuevamente.',
            ]);
        }

        return redirect()
            ->route('nantli.institutions.index')
            ->with(
                'success',
                "La institución {$institution->name} se registró correctamente."
            );
    }

    public function show(Institution $institution): View
    {
        // La primera membresía corresponde al administrador
        // creado durante el registro inicial de la escuela.
        $initialAdministrator = $institution->memberships()
            ->with('user:id,name,email')
            ->orderBy('id')
            ->first();

        return view('nantli.institutions.show', [
            'institution' => $institution,
            'initialAdministrator' => $initialAdministrator,
        ]);
    }


    public function edit(
        Request $request,
        Institution $institution
    ): View {
        $platformAdmin = $request->attributes->get(
            'platform_admin'
        );

        abort_unless(
            $platformAdmin &&
            in_array($platformAdmin->role, ['owner', 'admin'], true),
            403,
            'No tienes permisos para editar instituciones.'
        );

        return view('nantli.institutions.edit', [
            'institution' => $institution,
        ]);
    }

    public function update(
        Request $request,
        Institution $institution
    ): RedirectResponse {
        $platformAdmin = $request->attributes->get(
            'platform_admin'
        );

        abort_unless(
            $platformAdmin &&
            in_array($platformAdmin->role, ['owner', 'admin'], true),
            403,
            'No tienes permisos para editar instituciones.'
        );

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:200',
            ],
            'education_level' => [
                'required',
                Rule::in([
                    'preschool',
                    'primary',
                    'secondary',
                    'high_school',
                    'university',
                ]),
            ],
            'logo' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $name = trim($data['name']);

        if (mb_strlen($name) < 3) {
            throw ValidationException::withMessages([
                'name' => 'El nombre debe tener al menos 3 caracteres.',
            ]);
        }

        // No permitir cambiar el nivel si ya existen
        // ciclos académicos asociados a la institución.
        if (
            $institution->education_level !== $data['education_level']
            && $institution->academicCycles()->exists()
        ) {
            throw ValidationException::withMessages([
                'education_level' =>
                    'No puedes cambiar el nivel educativo porque '
                    . 'esta institución ya tiene ciclos académicos.',
            ]);
        }

        $newLogoPath = null;
        $oldLogoPath = $institution->logo_path;

        if ($request->hasFile('logo')) {
            $newLogoPath = $request->file('logo')->store(
                'institutions/logos',
                'public'
            );

            if (!$newLogoPath) {
                throw ValidationException::withMessages([
                    'logo' => 'No se pudo almacenar el nuevo logotipo.',
                ]);
            }
        }

        try {
            $institution->update([
                'name' => $name,
                'education_level' => $data['education_level'],
                'logo_path' => $newLogoPath ?? $oldLogoPath,
            ]);
        } catch (Throwable $exception) {
            if ($newLogoPath !== null) {
                Storage::disk('public')->delete($newLogoPath);
            }

            throw $exception;
        }

        // El archivo anterior se elimina únicamente
        // después de guardar correctamente el nuevo logo.
        if (
            $newLogoPath !== null
            && $oldLogoPath !== null
            && $newLogoPath !== $oldLogoPath
        ) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return redirect()
            ->route('nantli.institutions.show', $institution)
            ->with(
                'success',
                'La información institucional se actualizó correctamente.'
            );
    }

}
