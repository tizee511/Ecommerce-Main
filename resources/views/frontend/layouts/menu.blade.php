
<nav class="wsus__main_menu d-none d-lg-block">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="relative_contect d-flex justify-content-between">
                    <div class="d-flex">
                        <div class="wsus_menu_category_bar">
                            <i class="far fa-bars"></i>
                        </div>
                        <ul class="wsus_menu_cat_item show_home toggle_menu">
                            <li><a href="#"><i class="fas fa-star"></i> عروض مميزة</a></li>
                            <li><a class="wsus__droap_arrow" href="#"><i class="fas fa-tshirt"></i> ملابس</a>
                                <ul class="wsus_menu_cat_droapdown">
                                    <li><a href="#">ملابس رجالية <i class="fas fa-angle-right"></i></a>
                                        <ul class="wsus__sub_category">
                                            <li><a href="#">قمصان</a></li>
                                            <li><a href="#">بناطيل</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#">ملابس نسائية</a></li>
                                </ul>
                            </li>
                            <li><a href="#"><i class="fas fa-laptop"></i> إلكترونيات</a></li>
                            <li><a href="#"><i class="fas fa-couch"></i> أثاث</a></li>
                        </ul>

                        <ul class="wsus__menu_item">
                            <li><a href="/">الرئيسية</a></li>
                            <li><a href="{{ route('categories.index')}}">الاقسام</a></li>
                            <li><a href="#">تخفيضات فلاش</a></li>
                            <li><a href="#">مدونة</a></li>
                            <li><a href="{{ route('about') }}">من نحن</a></li>

                            <li><a href="#"></a></li>

                            <li><a href="{{ route('contact') }}">تواصل معنا </a></li>
                        </ul>
                    </div>

                    <ul class="wsus__menu_item wsus__menu_item_leftt">
                        <li><a href="{{route('product-traking.index')}}">تتبع الطلب </a></li>
                        <li><a href="#"></a></li>
                        @if (auth()->check())
                        @if (auth()->user()->role === 'user')
                        <li><a href="{{route('user.dashboard')}}">حسابي ,{{ auth()->user()->name }}</a></li>
                        @elseif (auth()->user()->role === 'admin')
                        <li><a href="{{route('admin.dashboard')}}"> لوحة التحكم</a></li>
                        @endif
                        @else
                        <li><a href="{{route('login')}}">تسجيل دخول </a></li>
                        @endif
 
                </div>
            </div>
        </div>
    </div>
</nav>


<section id="wsus__mobile_menu">
    <span class="wsus__mobile_menu_close"><i class="fal fa-times"></i></span>
    <ul class="wsus__mobile_menu_header_icon d-inline-flex">
        <li><a href="#"><i class="fal fa-heart"></i><span id="wishlist_count">0</span></a></li>
        <li><a href="#"><i class="fal fa-user"></i></a></li>
    </ul>
    <form action="#">
        <input type="text" placeholder="ابحث هنا..." name="search">
        <button type="submit"><i class="far fa-search"></i></button>
    </form>

    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                role="tab" aria-controls="pills-home" aria-selected="true">الفئات</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                role="tab" aria-controls="pills-profile" aria-selected="false">القائمة الرئيسية</button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="wsus__mobile_menu_main_menu">
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <ul class="wsus_mobile_menu_category">
                        <li>
                            <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne" aria-expanded="false"
                                aria-controls="flush-collapseOne">
                                <i class="fas fa-tshirt"></i> ملابس
                            </a>
                            <div id="flush-collapseOne" class="accordion-collapse collapse"
                                data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <ul>
                                        <li><a href="#">قمصان</a></li>
                                        <li><a href="#">بناطيل</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li><a href="#"><i class="fas fa-laptop"></i> إلكترونيات</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
            <div class="wsus__mobile_menu_main_menu">
                <div class="accordion accordion-flush" id="accordionFlushExample2">
                    <ul>
                        <li><a href="#">الرئيسية</a></li>
                        <li><a href="#">البائعين</a></li>
                        <li><a href="#">مدونة</a></li>
                        <li><a href="#">من نحن</a></li>
                        <li><a href="#">اتصل بنا</a></li>
                        <li><a href="#">تتبع الطلب</a></li>
                        <li><a href="#">تخفيضات بلاش </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

