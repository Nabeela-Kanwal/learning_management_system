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
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>
        @if (auth('admin')->user()->hasAdminPermission('user_view')
            || auth('admin')->user()->hasAdminPermission('instructor_view')
            || auth('admin')->user()->hasAdminPermission('role_view'))
            <li class="menu-item {{ request()->routeIs('admin.user.*', 'admin.instructor.*', 'admin.role.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-group" aria-hidden="true"></i>
                    <div>User Management</div>
                </a>
                <ul class="menu-sub">
                    @if (auth('admin')->user()->hasAdminPermission('user_view'))
                        <li class="menu-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.user.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user" aria-hidden="true"></i>
                                <div>Admin Users</div>
                            </a>
                        </li>
                    @endif
                    @if (auth('admin')->user()->hasAdminPermission('instructor_view'))
                        <li class="menu-item {{ request()->routeIs('admin.instructor.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.instructor.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-chalkboard" aria-hidden="true"></i>
                                <div>Instructors</div>
                            </a>
                        </li>
                    @endif
                    @if (auth('admin')->user()->hasAdminPermission('role_view'))
                        <li class="menu-item {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.role.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-shield-quarter" aria-hidden="true"></i>
                                <div>Roles & Permissions</div>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        @if (auth('admin')->user()->hasAdminPermission('course_view')
            || auth('admin')->user()->hasAdminPermission('category_view')
            || auth('admin')->user()->hasAdminPermission('sub_category_view'))
            <li class="menu-item {{ request()->routeIs('admin.courses.*', 'admin.category.*', 'admin.sub-category.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-book-open" aria-hidden="true"></i>
                    <div>Course Management</div>
                </a>
                <ul class="menu-sub">
                    @if (auth('admin')->user()->hasAdminPermission('course_view'))
                        <li class="menu-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.courses.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-book-open" aria-hidden="true"></i>
                                <div>Courses</div>
                            </a>
                        </li>
                    @endif
                    @if (auth('admin')->user()->hasAdminPermission('category_view'))
                        <li class="menu-item {{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.category.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-category" aria-hidden="true"></i>
                                <div>Categories</div>
                            </a>
                        </li>
                    @endif
                    @if (auth('admin')->user()->hasAdminPermission('sub_category_view'))
                        <li class="menu-item {{ request()->routeIs('admin.sub-category.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.sub-category.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-list-ul" aria-hidden="true"></i>
                                <div>Sub Categories</div>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        @if (auth('admin')->user()->hasAdminPermission('banner_view')
            || auth('admin')->user()->hasAdminPermission('blog_view')
            || auth('admin')->user()->hasAdminPermission('info_view')
            || auth('admin')->user()->hasAdminPermission('testimonial_view'))
            <li class="menu-item {{ request()->routeIs('admin.banner.*', 'admin.blog.*', 'admin.info.*', 'admin.testimonial.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-layout" aria-hidden="true"></i>
                    <div>Website Content</div>
                </a>
                <ul class="menu-sub">
                    @if (auth('admin')->user()->hasAdminPermission('banner_view'))
                        <li class="menu-item {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.banner.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-image-alt" aria-hidden="true"></i>
                                <div>Banners</div>
                            </a>
                        </li>
                    @endif
                    @if (auth('admin')->user()->hasAdminPermission('blog_view'))
                        <li class="menu-item {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.blog.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-news" aria-hidden="true"></i>
                                <div>Blogs</div>
                            </a>
                        </li>
                    @endif
                    @if (auth('admin')->user()->hasAdminPermission('info_view'))
                        <li class="menu-item {{ request()->routeIs('admin.info.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.info.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-info-circle" aria-hidden="true"></i>
                                <div>Info Cards</div>
                            </a>
                        </li>
                    @endif
                    @if (auth('admin')->user()->hasAdminPermission('testimonial_view'))
                        <li class="menu-item {{ request()->routeIs('admin.testimonial.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.testimonial.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-comment-detail" aria-hidden="true"></i>
                                <div>Testimonials</div>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        @if (auth('admin')->user()->hasAdminPermission('contact_view'))
            <li class="menu-item {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                <a href="{{ route('admin.contact.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-envelope" aria-hidden="true"></i>
                    <div>Contact Inquiries</div>
                </a>
            </li>
        @endif

        @if (auth('admin')->user()->hasAdminPermission('setting_view'))
            <li class="menu-item {{ request()->routeIs('admin.setting.*') ? 'active' : '' }}">
                <a href="{{ route('admin.setting.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-cog" aria-hidden="true"></i>
                    <div>Settings</div>
                </a>
            </li>
        @endif
    </ul>
</aside>
