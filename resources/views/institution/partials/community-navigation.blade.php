@php
    $communityLinks = [
        [
            'label' => 'Personal docente',
            'route' => 'institution.academic.teachers.index',
            'active' => 'institution.academic.teachers.index',
            'permission' => 'teachers.view',
        ],
        [
            'label' => 'Asignaciones docentes',
            'route' => 'institution.academic.teachers.assignments',
            'active' => 'institution.academic.teachers.assignments',
            'permission' => 'teachers.assign',
        ],
        [
            'label' => 'Estudiantes',
            'route' => 'institution.academic.students.index',
            'active' => 'institution.academic.students.*',
            'permission' => 'students.view',
        ],
        [
            'label' => 'Familiares',
            'route' => 'institution.academic.guardians.index',
            'active' => 'institution.academic.guardians.*',
            'permission' => 'students.view',
        ],
    ];
@endphp

<nav aria-label="Navegación de comunidad escolar" class="rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
    <div class="flex flex-wrap gap-2">

        @foreach ($communityLinks as $link)

            @if (
                    auth()->user()?->can($link['permission'])
                    && Route::has($link['route'])
                )
                @php
                    $active = request()->routeIs($link['active']);
                @endphp

                <a href="{{ route($link['route']) }}" @if ($active) aria-current="page" @endif @class([
                    'inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition',
                    'bg-[#145c55] text-white' => $active,
                    'text-slate-600 hover:bg-emerald-50 hover:text-[#145c55]' => !$active,
                ])>
                    {{ $link['label'] }}
                </a>
            @endif

        @endforeach

    </div>
</nav>