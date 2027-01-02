<?php
$effectiveUser = \App\Models\User::getEffectiveUser();
?>
<ul class="space-y-1.5">
    <li class="side-group">Main Menu</li>
    @if($effectiveUser->hasPermission('dashboard.view'))
        <li>
            <a href="{{ route('dashboard') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('dashboard') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span>Dashboard</span>
            </a>
        </li>
    @endif
    @if($effectiveUser->hasPermission('survey.view'))
        <li>
            <a href="{{ route('surveys.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('surveys.*') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                <span>Survey</span>
            </a>
        </li>
    @endif
    @if($effectiveUser->hasPermission('patients.view'))
        <li>
            <a href="{{ route('patients.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('patients.*') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                    </path>
                </svg>
                <span>Patients</span>
            </a>
        </li>
    @endif
    @if($effectiveUser->hasPermission('appointments.view'))
        <li>
            <a href="{{ route('appointments.all') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('appointments.all') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                <span>Appointments</span>
            </a>
        </li>
    @endif

    @if($effectiveUser->hasPermission('attendance.view'))
        <li>
            <a href="{{ route('attendance.dashboard') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->is('attendance*') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                    </path>
                </svg>
                <span>Attendance</span>
            </a>
        </li>
    @endif
    @if($effectiveUser->hasPermission('membership.view'))
        <li>
            <a href="{{ route('membership.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('membership.*') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                    </path>
                </svg>
                <span>Membership</span>
            </a>
        </li>
    @endif
    @if($effectiveUser->hasPermission('inventory.view'))
        <li>
            <a href="{{ route('inventory.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('inventory.*') && !request()->routeIs('inventory.camps.*') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.183.244l-.28.14a2 2 0 00-.774 2.58l.14.28a2 2 0 002.58.774l.28-.14a2 2 0 001.183-.244l2.143-.357a6 6 0 013.86-.517l.318-.158a6 6 0 003.86-.517l2.143.428a2 2 0 001.183-.244l.28-.14a2 2 0 00.774-2.58l-.14-.28z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 9.75l.136-.068a2 2 0 012.728.894l.272.544a2 2 0 01-.894 2.728L17.106 14M12 7.5l.136-.068a2 2 0 012.728.894l.272.544a2 2 0 01-.894 2.728L14.106 11.75M9 5.25l.136-.068a2 2 0 012.728.894l.272.544a2 2 0 01-.894 2.728L11.106 9.5">
                    </path>
                </svg>
                <span>Inventory</span>
            </a>
        </li>
    @endif

    @if($effectiveUser->hasPermission('team.view'))
        <li class="side-group">Team</li>
        <li>
            <a href="{{ route('users.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('users.*') && !request()->routeIs('users.bin') && !request()->routeIs('users.staffIndex') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
                <span>My Team</span>
            </a>
        </li>

        @if($effectiveUser->hasPermission('staffs.view'))
            <li>
                <a href="{{ route('users.staffIndex') }}"
                    class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('users.staffIndex') ? 'bg-accent text-white shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <span>Staffs</span>
                </a>
            </li>
        @endif

        @if($effectiveUser->hasPermission('bin.view'))
            <li>
                <a href="{{ route('users.bin') }}"
                    class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('users.bin') ? 'bg-accent text-white shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                    <span>BIN Recovery</span>
                </a>
            </li>
        @endif
    @endif

    @if($effectiveUser->hasPermission('care_network.view'))
        <li>
            <a href="{{ route('care-network.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('care-network.*') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m-2-2h4">
                    </path>
                </svg>
                <span>Care Network</span>
                @php($activeCareCount = \App\Models\CareNetworkUnit::where('is_active', true)->count())
                @if ($activeCareCount > 0)
                    <span class="ml-auto bg-emerald-500/20 text-emerald-300 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $activeCareCount }}</span>
                @endif
            </a>
        </li>
        @if($effectiveUser->hasPermission('care_network.manage'))
            <li>
                <a href="{{ route('care-network.leads') }}"
                    class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('care-network.leads*') ? 'bg-accent text-white shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                        </path>
                    </svg>
                    <span>Care Partner Leads</span>
                    @php($newCareLeads = \App\Models\CareNetworkLead::where('status', 'new')->count())
                    @if ($newCareLeads > 0)
                        <span class="ml-auto bg-amber-500/25 text-amber-300 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $newCareLeads }}</span>
                    @endif
                </a>
            </li>
        @endif
    @endif

    @if($effectiveUser->hasPermission('finances.view'))
        <li>
            <a href="{{ route('finances.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ (request()->routeIs('finances.*') || request()->routeIs('camp_records.*') || request()->routeIs('expenses.*')) ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                <span>Finances</span>
            </a>
        </li>
    @endif

    @if($effectiveUser->hasPermission('admin.view'))
        <li class="side-group">System</li>
        <li>
            <a href="{{ route('admin.control-panel') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('admin.control-panel') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Admin Controls</span>
            </a>
        </li>
        @if($effectiveUser->isSuperAdmin())
        <li>
            <a href="{{ route('admin.mail-logs.index') }}"
                class="side-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300/75 hover:text-white hover:bg-white/[0.07] transition-all {{ request()->routeIs('admin.mail-logs.*') ? 'bg-accent text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75">
                    </path>
                </svg>
                <span>Mail Logs</span>
                @php($failedMailCount = \App\Models\MailLog::where('status', 'failed')->count())
                @if ($failedMailCount > 0)
                    <span class="ml-auto bg-rose-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">{{ $failedMailCount }}</span>
                @endif
            </a>
        </li>
        @endif
    @endif

</ul>