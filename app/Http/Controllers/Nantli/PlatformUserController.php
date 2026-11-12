<?php

namespace App\Http\Controllers\Nantli;

use App\Http\Controllers\Controller;
use App\Models\PlatformAdmin;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class PlatformUserController extends Controller
{
    private function ensureOwner(Request $request): void
    {
        $platformAdmin = $request->attributes->get(
            'platform_admin'
        );

        abort_unless(
            $platformAdmin
            && $platformAdmin->role === 'owner'
            && $platformAdmin->status === 'active',
            403,
            'Solo el administrador principal puede gestionar el equipo Nantli.'
        );
    }

    public function index(Request $request): View
    {
        $this->ensureOwner($request);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'role' => [
                'nullable',
                Rule::in(['all', 'owner', 'admin', 'operator']),
            ],
            'status' => [
                'nullable',
                Rule::in(['all', 'active', 'suspended']),
            ],
        ]);

        $search = trim($filters['search'] ?? '');
        $role = $filters['role'] ?? 'all';
        $status = $filters['status'] ?? 'all';

        $query = PlatformAdmin::query()->with(
            'user:id,name,email'
        );

        if ($search !== '') {
            $query->whereHas('user', function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role !== 'all') {
            $query->where('role', $role);
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('nantli.users.index', [
            'users' => $query
                ->latest('id')
                ->paginate(10)
                ->withQueryString(),

            'search' => $search,
            'role' => $role,
            'status' => $status,

            'totalUsers' => PlatformAdmin::count(),

            'activeUsers' => PlatformAdmin::where(
                'status',
                'active'
            )->count(),

            'suspendedUsers' => PlatformAdmin::where(
                'status',
                'suspended'
            )->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->ensureOwner($request);

        return view('nantli.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureOwner($request);

        $request->merge([
            'name' => trim(
                (string) $request->input('name', '')
            ),
            'email' => Str::lower(trim(
                (string) $request->input('email', '')
            )),
        ]);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'role' => [
                'required',
                Rule::in(['admin', 'operator']),
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'email.unique' => 'Este correo ya pertenece a otra cuenta.',
            'role.in' => 'Selecciona un rol administrativo válido.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'must_change_password' => true,
            ]);

            PlatformAdmin::create([
                'user_id' => $user->id,
                'role' => $data['role'],
                'status' => 'active',
                'created_by' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('nantli.users.index')
            ->with(
                'success',
                'El colaborador se registró correctamente.'
            );
    }

    private function ensureEditableMember(
        Request $request,
        PlatformAdmin $member
    ): void {
        $this->ensureOwner($request);

        abort_if(
            $member->role === 'owner'
            || $member->user_id === $request->user()->id,
            403,
            'La cuenta del administrador principal está protegida.'
        );
    }

    public function edit(
        Request $request,
        PlatformAdmin $member
    ): View {
        $this->ensureEditableMember($request, $member);

        $member->load('user');

        abort_unless(
            $member->user,
            404,
            'No se encontró la cuenta del colaborador.'
        );

        return view('nantli.users.edit', [
            'member' => $member,
        ]);
    }


    public function update(
        Request $request,
        PlatformAdmin $member
    ): RedirectResponse {
        $this->ensureEditableMember($request, $member);

        $request->merge([
            'name' => trim(
                (string) $request->input('name', '')
            ),
            'email' => Str::lower(trim(
                (string) $request->input('email', '')
            )),
        ]);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($member->user_id),
            ],
            'role' => [
                'required',
                Rule::in(['admin', 'operator']),
            ],
        ], [
            'email.unique' =>
                'Este correo ya pertenece a otra cuenta.',
            'role.in' =>
                'El rol seleccionado no está permitido.',
        ]);

        DB::transaction(function () use ($member, $data, $request) {
            $currentMember = PlatformAdmin::query()
                ->lockForUpdate()
                ->findOrFail($member->id);

            // Volvemos a comprobar la protección dentro
            // de la transacción.
            $this->ensureEditableMember(
                $request,
                $currentMember
            );

            $user = User::query()
                ->whereKey($currentMember->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $currentMember->update([
                'role' => $data['role'],
            ]);
        });

        return redirect()
            ->route('nantli.users.index')
            ->with(
                'success',
                'Los datos del colaborador se actualizaron correctamente.'
            );
    }


    public function suspend(
        Request $request,
        PlatformAdmin $member
    ): RedirectResponse {
        $this->ensureEditableMember($request, $member);

        DB::transaction(function () use ($request, $member) {
            $currentMember = PlatformAdmin::query()
                ->lockForUpdate()
                ->findOrFail($member->id);

            $this->ensureEditableMember(
                $request,
                $currentMember
            );

            if ($currentMember->status !== 'active') {
                throw ValidationException::withMessages([
                    'status' =>
                        'El colaborador ya no está activo. '
                        . 'Actualiza la página.',
                ]);
            }

            $currentMember->update([
                'status' => 'suspended',
            ]);
        });

        return redirect()
            ->route('nantli.users.index')
            ->with(
                'success',
                'El acceso del colaborador fue suspendido.'
            );
    }

    public function reactivate(
        Request $request,
        PlatformAdmin $member
    ): RedirectResponse {
        $this->ensureEditableMember($request, $member);

        DB::transaction(function () use ($request, $member) {
            $currentMember = PlatformAdmin::query()
                ->lockForUpdate()
                ->findOrFail($member->id);

            $this->ensureEditableMember(
                $request,
                $currentMember
            );

            if ($currentMember->status !== 'suspended') {
                throw ValidationException::withMessages([
                    'status' =>
                        'El colaborador no está suspendido. '
                        . 'Actualiza la página.',
                ]);
            }

            $currentMember->update([
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('nantli.users.index')
            ->with(
                'success',
                'El colaborador fue reactivado correctamente.'
            );
    }

}
