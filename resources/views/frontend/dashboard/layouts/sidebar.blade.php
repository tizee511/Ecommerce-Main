



  <div class="dashboard_sidebar">
    <span class="close_icon">
        <i class="far fa-bars dash_bar"></i>
        <i class="far fa-times dash_close"></i>
    </span>
    <a href="javascript:;" class="dash_logo"><img src="{{ asset('uploads\media_67a37a7c66d12.jpg') }}" alt="الشعار" class="img-fluid"></a>
    <ul class="dashboard_link">
        <li><a class="#" href="{{url('/')}}"><i class="fas fa-home"></i>الصفحة الرئيسية</a></li>
        <li><a class="#" href="{{route('user.dashboard')}}"><i class="fas fa-tachometer"></i>لوحة التحكم</a></li>

        <li><a class="#" href="{{route('user.orders.index')}}"><i class="fas fa-list-ul"></i>الطلبات</a></li>

        <li><a class="#" href="{{route('user.review.index')}}"><i class="far fa-star"></i> التقيمات </a></li>
        <li><a class="#" href="{{route('user.wishlist.index')}}"><i class="far fa-heart"></i> المنتجات المفضلة </a></li>
        <li><a class="#" href="{{route('user.address.index')}}"><i class="fal fa-gift-card"></i>العناوين</a></li>
        
        <li><a class="#" href="{{route('user.profile')}}"><i class="far fa-user"></i>ملفي الشخصي</a></li>

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="javascript:;" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="far fa-sign-out-alt"></i>تسجيل خروج
                </a>
            </form>
        </li>
    </ul>
</div>
