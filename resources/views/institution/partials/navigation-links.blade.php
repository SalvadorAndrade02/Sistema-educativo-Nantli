
@php
    $mobile = $mobile ?? false;
@endphp
@foreach ($navigationGroups as $group)
    <div class="space-y-2">
        <p
            @class([
                'px-3 text-[10px] font-bold uppercase tracking-[0.18em]',
                'text-slate-400' => $mobile,
                'text-emerald-100/65' => !$mobile,
            ])
        >
            {{ $group['title'] }}
        </p>
        <div class="space-y-1">
            @foreach ($group['items'] as $item)
                @php
                    $active = request()->routeIs($item['active']);
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @if ($active) aria-current="page" @endif
                    @class([
                        'flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2',
                        'bg-emerald-50 text-[#145c55]' => $mobile && $active,
                        'text-slate-700 hover:bg-slate-100' => $mobile && !$active,
                        'bg-white/15 text-white' => !$mobile && $active,
                        'text-emerald-50/85 hover:bg-white/10 hover:text-white' => !$mobile && !$active,
                    ])
                >
                    <svg
                        class="size-[19px] shrink-0"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        @switch($item['icon'])

                            @case('dashboard')
                                <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                <rect x="13" y="3" width="8" height="8" rx="1.5"/>
                                <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                                <rect x="13" y="13" width="8" height="8" rx="1.5"/>
                                @break

                            @case('building')
                                <rect x="4" y="3" width="16" height="18" rx="2"/>
                                <path d="M9 21v-5h6v5M8 8h2M14 8h2M8 12h2M14 12h2"/>
                                @break

                            @case('calendar')
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M7 3v4M17 3v4M3 10h18"/>
                                @break

                            @case('graduation')
                                <path d="m2 10 10-5 10 5-10 5-10-5Z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5M22 10v7"/>
                                @break

                            @case('book')
                                <path d="M12 7c-3-2-6-2-9-1v13c3-1 6-1 9 1"/>
                                <path d="M12 7c3-2 6-2 9-1v13c-3-1-6-1-9 1"/>
                                <path d="M12 7v13"/>
                                @break

                            @case('layers')
                                <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                <path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>
                                @break

                            @case('users')
                                <circle cx="9" cy="8" r="3"/>
                                <path d="M3 20v-2a6 6 0 0 1 12 0v2"/>
                                <path d="M17 5a3 3 0 0 1 0 6M18 14a5 5 0 0 1 3 5"/>
                                @break

                            @case('teacher')
                                <rect x="3" y="3" width="18" height="12" rx="2"/>
                                <path d="M7 21h10M12 15v6"/>
                                <circle cx="8" cy="8" r="1.5"/>
                                <path d="M5.5 13c0-2 5-2 5 0M13 8h5M13 11h4"/>
                                @break

                            @case('assignment')
                                <rect x="5" y="4" width="14" height="17" rx="2"/>
                                <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h4"/>
                                @break

                            @case('student')
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                                @break

                            @case('family')
                                <circle cx="9" cy="7" r="3"/>
                                <circle cx="17" cy="10" r="2"/>
                                <path d="M2 20v-2a7 7 0 0 1 14 0v2M16 15a5 5 0 0 1 6 5"/>
                                @break

                            @case('clipboard')
                                <rect x="5" y="4" width="14" height="17" rx="2"/>
                                <rect x="9" y="2" width="6" height="4" rx="1"/>
                                <path d="m9 13 2 2 4-4"/>
                                @break

                            @case('chart')
                                <path d="M4 19V5M4 19h16M8 16v-5M12 16V8M16 16v-8"/>
                                @break

                            @case('documents')
                                <path d="M6 3h9l4 4v14H6z"/>
                                <path d="M15 3v5h4"/>
                                <path d="M9 12h7M9 16h7"/>
                                <path d="m9 19 1.5 1.5L14 17"/>
                            @break
                            @default
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4M12 16h.01"/>
                        @endswitch
                    </svg>
                    <span class="min-w-0">
                        {{ $item['label'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
@endforeach
