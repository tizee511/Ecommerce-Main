{{-- <nav class="navbar navbar-expand-lg main-navbar">
    <form class="form-inline ml-auto" >
        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
    </form>
    <ul class="navbar-nav navbar-right">

      <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
        <img alt="image" style="width: 40px;height: 40px;object-fit: cover;"
             src="{{ auth()->user()->image ? asset(auth()->user()->image) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=667eea&color=fff&size=40' }}"
             onerror="this.src='https://ui-avatars.com/api/?name=Admin&background=667eea&color=fff&size=40'"
             class="rounded-circle mr-1">
        <div class="d-sm-none d-lg-inline-block">{{auth()->user()->name}}</div></a>
        
        <div class="dropdown-menu dropdown-menu-right">
          
          <a href="{{ route('admin.profile.index') }}" class="dropdown-item has-icon">
            <i class="far fa-user"></i> ملفي شخصي
          </a>

          <a href="#" class="dropdown-item has-icon">
            <i class="fas fa-cog">الاعدادات</i> 
          </a>
          <div class="dropdown-divider"></div>

            <!-- Authentication -->
            <form method="POST" action="{{ route('logout') }}">
            @csrf
                <a href="{{route('logout')}}" onclick="event.preventDefault();
                this.closest('form').submit();" class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                </a>
            </form>
        </div>
      </li>
    </ul>
  </nav> --}}


  {{-- =========================== --}}

  @php
$user = auth()->user();

$image = $user?->image
    ? asset($user->image)
    : 'https://ui-avatars.com/api/?name=' . urlencode($user?->name ?? 'Admin') . '&background=667eea&color=fff&size=40';
@endphp

<nav class="navbar navbar-expand-lg main-navbar">
    <form class="form-inline ml-auto">
        <li>
            <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </form>

    <ul class="navbar-nav navbar-right">

        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">

                <img
                    alt="image"
                    style="width: 40px;height: 40px;object-fit: cover;"
                    src="{{ $image }}"
                    class="rounded-circle mr-1"
                >

                <div class="d-sm-none d-lg-inline-block">
                    {{ $user?->name }}
                </div>

            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <a href="{{ route('admin.profile.index') }}" class="dropdown-item has-icon">
                    <i class="far fa-user"></i> ملفي الشخصي
                </a>

                <a href="#" class="dropdown-item has-icon">
                    <i class="fas fa-cog"></i> الإعدادات
                </a>

                <div class="dropdown-divider"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="dropdown-item has-icon text-danger">
                        <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                    </a>
                </form>

            </div>
        </li>
    </ul>
</nav>

