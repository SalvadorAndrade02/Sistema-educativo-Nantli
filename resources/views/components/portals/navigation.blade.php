@props([
    'profile' => 'student',
])

@php
    $isGuardian = $profile === 'guardian';

    $dashboardRoute = $isGuardian
        ? 'institution.guardian.dashboard'
        : 'institution.student.dashboard';

    $portalName = $isGuardian
        ? 'Portal Familiar'
        : 'Portal del Alumno';

    $displayName = auth()->user()?->name ?? 'Usuario';

    $initial = mb_strtoupper(
        mb_substr(trim($displayName), 0, 1)
    );

    $menu = [
        [
            'label' => 'Inicio',
            'href' => route($dashboardRoute),
            'active' => request()->routeIs($dashboardRoute),
            'icon' => 'home',
        ],
        [
            'label' => 'Expediente académico',
            'href' => route($dashboardRoute) . '#contenido-academico',
            'active' => false,
            'icon' => 'academic',
        ],
        [
            'label' => 'Mi perfil',
            'href' => route('institution.profile.edit'),
            'active' => request()->routeIs('institution.profile.*'),
            'icon' => 'profile',
        ],
    ];
@endphp

{{-- Escritorio: menú lateral --}}
<aside class="fixed inset-y-0 left-0 z-40 hidden w-72
           flex-col bg-[#145c55] text-white lg:flex" aria-label="Navegación del {{ $portalName }}">
    <div class="border-b border-white/15 px-6 py-7">
        <a href="{{ route($dashboardRoute) }}" class="flex items-center gap-3">
            <span class="flex size-11 items-center justify-center
                       rounded-xl bg-white text-xl font-black
                       text-[#145c55]">
                N
            </span>

            <span>
                <span class="block text-lg font-bold">
                    Nantli Education
                </span>
                <span class="block text-xs text-emerald-100">
                    {{ $portalName }}
                </span>
            </span>
        </a>
    </div>

    <nav aria-label="Menú principal" class="flex-1 space-y-1 overflow-y-auto px-4 py-6">
        @foreach ($menu as $item)
            <a href="{{ $item['href'] }}" @class([
                'flex min-h-12 items-center gap-3 rounded-xl
                             px-4 py-3 text-sm font-semibold transition',
                'bg-white text-[#145c55] shadow-sm'
                => $item['active'],
                'text-emerald-50 hover:bg-white/10'
                => !$item['active'],
            ]) @if ($item['active']) aria-current="page" @endif>
                @if ($item['icon'] === 'home')
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z" />
                        <path d="M9 21v-8h6v8" />
                    </svg>
                @elseif ($item['icon'] === 'academic')
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path d="M12 7c-3-2-6-2-9-1v13c3-1 6-1 9 1" />
                        <path d="M12 7c3-2 6-2 9-1v13c-3-1-6-1-9 1" />
                        <path d="M12 7v13" />
                    </svg>
                @else
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg>
                @endif

                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="border-t border-white/15 p-4">
        <div class="mb-4 flex items-center gap-3 px-2">
            <span class="flex size-10 shrink-0 items-center
                       justify-center rounded-full bg-white/15
                       text-sm font-bold">
                {{ $initial }}
            </span>

            <div class="min-w-0">
                <p class="truncate text-sm font-semibold" title="{{ $displayName }}">
                    {{ $displayName }}
                </p>

                <p class="text-xs text-emerald-100">
                    {{ $isGuardian ? 'Familiar' : 'Estudiante' }}
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('institution.logout') }}">
            @csrf

            <button type="submit" class="w-full rounded-xl border border-white/20
                       px-4 py-3 text-left text-sm font-semibold
                       text-white transition hover:bg-white/10">
                Cerrar sesión
            </button>
        </form>
    </div>
</aside>

{{-- Móvil y tablet --}}
<header class="sticky top-0 z-40 border-b border-slate-200
           bg-white/95 backdrop-blur-xl lg:hidden">
    <div class="flex min-h-[68px] items-center justify-between
               gap-3 px-4 sm:px-6">
        <a href="{{ route($dashboardRoute) }}" class="flex min-w-0 items-center gap-3">
            <span class="flex size-10 shrink-0 items-center
                       justify-center rounded-xl bg-[#145c55]
                       font-black text-white">
                N
            </span>

            <span class="min-w-0">
                <span class="block truncate text-sm font-bold text-[#145c55]">
                    Nantli Education
                </span>
                <span class="block text-xs text-slate-500">
                    {{ $portalName }}
                </span>
            </span>
        </a>

        <details class="group relative">
            <summary class="flex size-11 cursor-pointer list-none
                       items-center justify-center rounded-xl
                       border border-slate-200 text-[#145c55]
                       [&::-webkit-details-marker]:hidden" aria-label="Abrir menú de navegación">
                <svg class="size-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>

                <svg class="hidden size-5 group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </summary>

            <div class="absolute right-0 top-14 z-50
                       w-[min(19rem,calc(100vw-2rem))]
                       rounded-2xl border border-slate-200
                       bg-white p-3 shadow-xl">
                <div class="border-b border-slate-100 px-3 py-3">
                    <p class="truncate text-sm font-bold text-slate-900">
                        {{ $displayName }}
                    </p>
                    <p class="text-xs text-slate-500">
                        {{ $portalName }}
                    </p>
                </div>

                <nav aria-label="Menú móvil" class="mt-3 space-y-1">
                    @foreach ($menu as $item)
                        <a href="{{ $item['href'] }}" @class([
                            'block rounded-xl px-3 py-3
                                                     text-sm font-semibold transition',
                            'bg-emerald-50 text-[#145c55]'
                            => $item['active'],
                            'text-slate-700 hover:bg-slate-100'
                            => !$item['active'],
                        ]) @if ($item['active']) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <form method="POST" action="{{ route('institution.logout') }}"
                    class="mt-3 border-t border-slate-100 pt-3">
                    @csrf

                    <button type="submit" class="w-full rounded-xl bg-slate-100
                               px-3 py-3 text-left text-sm
                               font-semibold text-slate-700
                               hover:bg-slate-200">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </details>
    </div>
</header>