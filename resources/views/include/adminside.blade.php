<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo"><x-logos.main-logo /></span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase">LMS</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i><div>Dashboard</div>
            </a>
        </li>
        @foreach(\App\Support\AdminModules::MODULES as $module => [$label, $moduleRoute, $icon])
            @if(auth('admin')->user()->hasAdminPermission($module.'_view'))
                <li class="menu-item {{ request()->routeIs(str_replace('.index', '.*', $moduleRoute)) ? 'active' : '' }}">
                    <a href="{{ route($moduleRoute) }}" class="menu-link">
                        <i class="menu-icon tf-icons bx {{ $icon }}" aria-hidden="true"></i><div>{{ $label }}</div>
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</aside>
