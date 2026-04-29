<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}">
                🛒 {{ $settings->site_name ?? 'المتجر' }}
            </a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="{{ route('admin.dashboard') }}">🛒</a>
        </div>

        <ul class="sidebar-menu">

            {{-- ===== لوحة التحكم ===== --}}
            <li class="menu-header">الرئيسية</li>
            <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <a href="{{ route('admin.profile.index') }}" class="nav-link">
                    <i class="fas fa-user-circle"></i>
                    <span>الملف الشخصي</span>
                </a>
            </li>

            {{-- ===== المنتجات والمخزون ===== --}}
            <li class="menu-header">المنتجات والمخزون</li>

            <li class="dropdown {{ request()->routeIs('admin.category.*') || request()->routeIs('admin.sub-category.*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-sitemap"></i>
                    <span>إدارة الأقسام</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.category.index') }}"><i class="fas fa-folder"></i> الأقسام الرئيسية</a></li>
                    <li><a class="nav-link" href="{{ route('admin.sub-category.index') }}"><i class="fas fa-folder-open"></i> الأقسام الفرعية</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.brand.*') || request()->routeIs('admin.products.*') || request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-box-open"></i>
                    <span>إدارة المنتجات</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.brand.index') }}"><i class="fas fa-tags"></i> العلامات التجارية</a></li>
                    <li><a class="nav-link" href="{{ route('admin.products.index') }}"><i class="fas fa-cubes"></i> المنتجات</a></li>
                    <li><a class="nav-link" href="{{ route('admin.reviews.index') }}"><i class="fas fa-star"></i> التقييمات</a></li>
                </ul>
            </li>

            {{-- ===== التسويق ===== --}}
            <li class="menu-header">التسويق والعروض</li>

            <li class="dropdown {{ request()->routeIs('admin.flash-sale.*') || request()->routeIs('admin.slider.*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-fire"></i>
                    <span>العروض والتخفيضات</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.flash-sale.index') }}"><i class="fas fa-bolt"></i> التخفيضات السريعة</a></li>
                    <li><a class="nav-link" href="{{ route('admin.flash-sale.create') }}"><i class="fas fa-plus-circle"></i> إضافة تخفيض</a></li>
                    <li><a class="nav-link" href="{{ route('admin.slider.index') }}"><i class="fas fa-images"></i> المعرض المتحرك</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-ticket-alt"></i>
                    <span>الكوبونات</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.coupons.index') }}"><i class="fas fa-list-alt"></i> عرض الكوبونات</a></li>
                    <li><a class="nav-link" href="{{ route('admin.coupons.create') }}"><i class="fas fa-plus-circle"></i> إضافة كوبون</a></li>
                </ul>
            </li>

            {{-- ===== الطلبات ===== --}}
            <li class="menu-header">إدارة الطلبات</li>

            <li class="dropdown {{ request()->routeIs('admin.order.*') || request()->routeIs('admin.*orders*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-shopping-cart"></i>
                    <span>الطلبات</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.order.index') }}"><i class="fas fa-list"></i> جميع الطلبات</a></li>
                    <li><a class="nav-link" href="{{ route('admin.pending-orders') }}"><i class="fas fa-clock"></i> قيد الانتظار</a></li>
                    <li><a class="nav-link" href="{{ route('admin.processed-orders') }}"><i class="fas fa-tasks"></i> قيد التنفيذ</a></li>
                    <li><a class="nav-link" href="{{ route('admin.dropped-off-orders') }}"><i class="fas fa-clipboard-check"></i> سلّمت للناقل</a></li>
                    <li><a class="nav-link" href="{{ route('admin.shipped-orders') }}"><i class="fas fa-truck"></i> مشحونة</a></li>
                    <li><a class="nav-link" href="{{ route('admin.out-for-delivery-orders') }}"><i class="fas fa-shipping-fast"></i> قيد التوصيل</a></li>
                    <li><a class="nav-link" href="{{ route('admin.delivered-orders') }}"><i class="fas fa-check-circle"></i> تم التسليم</a></li>
                    <li><a class="nav-link" href="{{ route('admin.canceled-orders') }}"><i class="fas fa-times-circle"></i> ملغية</a></li>
                </ul>
            </li>

            <li class="{{ request()->routeIs('admin.shipping-rule.*') ? 'active' : '' }} dropdown">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-truck-loading"></i>
                    <span>قواعد الشحن</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.shipping-rule.index') }}"><i class="fas fa-list-alt"></i> قواعد الشحن</a></li>
                    <li><a class="nav-link" href="{{ route('admin.shipping-rule.create') }}"><i class="fas fa-plus-circle"></i> إضافة قاعدة</a></li>
                </ul>
            </li>

            {{-- ===== إعدادات الموقع ===== --}}
            <li class="menu-header">إعدادات الموقع</li>

            <li class="dropdown">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-globe"></i>
                    <span>إدارة الموقع</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.home-page-setting') }}"><i class="fas fa-home"></i> إعدادات الصفحة الرئيسية</a></li>
                    <li><a class="nav-link" href="{{ route('admin.slider.index') }}"><i class="fas fa-images"></i> المعرض المتحرك</a></li>
                    <li><a class="nav-link" href="{{ route('admin.about.index') }}"><i class="fas fa-info-circle"></i> عن المتجر</a></li>
                </ul>
            </li>

            <li class="dropdown {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-blog"></i>
                    <span>إدارة المدونة</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.blog-category.index') }}"><i class="fas fa-tags"></i> فئات المدونة</a></li>
                    <li><a class="nav-link" href="{{ route('admin.blog.index') }}"><i class="fas fa-file-alt"></i> المقالات</a></li>
                    <li><a class="nav-link" href="{{ route('admin.blog-comments.index') }}"><i class="fas fa-comments"></i> التعليقات</a></li>
                </ul>
            </li>

        </ul>
    </aside>
</div>
