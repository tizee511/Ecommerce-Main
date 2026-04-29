@extends('admin.layouts.master')
@section('title', 'لوحة التحكم')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>📊 لوحة التحكم</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">الرئيسية</div>
        </div>
    </div>

    {{-- ===== Stats Row ===== --}}
    <div class="row">

        {{-- طلبات اليوم --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.order.index') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary"><i class="fas fa-shopping-cart"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>طلبات اليوم</h4></div>
                        <div class="card-body">{{ $todaysOrder ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- الطلبات المعلقة اليوم --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.pending-orders') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning"><i class="fas fa-clock"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>معلقة اليوم</h4></div>
                        <div class="card-body">{{ $todaysPendingOrder ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- إجمالي الطلبات --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.order.index') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info"><i class="fas fa-box"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>إجمالي الطلبات</h4></div>
                        <div class="card-body">{{ $totalOrders ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- طلبات ملغية --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.canceled-orders') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger"><i class="fas fa-times-circle"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>ملغية</h4></div>
                        <div class="card-body">{{ $totalCanceledOrders ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- مكتملة --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.delivered-orders') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success"><i class="fas fa-check-circle"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>مكتملة</h4></div>
                        <div class="card-body">{{ $totalCompleteOrders ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- أرباح اليوم --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger"><i class="fas fa-money-bill-wave"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>أرباح اليوم</h4></div>
                    <div class="card-body">{{ $settings->currency_icon ?? '$' }}{{ $todaysEarnings ?? 0 }}</div>
                </div>
            </div>
        </div>

        {{-- أرباح الشهر --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary"><i class="fas fa-chart-line"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>أرباح الشهر</h4></div>
                    <div class="card-body">{{ $settings->currency_icon ?? '$' }}{{ $monthEarnings ?? 0 }}</div>
                </div>
            </div>
        </div>

        {{-- أرباح السنة --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info"><i class="fas fa-chart-bar"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>أرباح السنة</h4></div>
                    <div class="card-body">{{ $settings->currency_icon ?? '$' }}{{ $yearEarnings ?? 0 }}</div>
                </div>
            </div>
        </div>

        {{-- إجمالي التقييمات --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.reviews.index') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning"><i class="fas fa-star"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>التقييمات</h4></div>
                        <div class="card-body">{{ $totalReview ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- العلامات التجارية --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.brand.index') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success"><i class="fas fa-tags"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>العلامات التجارية</h4></div>
                        <div class="card-body">{{ $totalBrands ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- الأقسام --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.category.index') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info"><i class="fas fa-list"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>الأقسام</h4></div>
                        <div class="card-body">{{ $totalCategories ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

        {{-- المدونة --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="{{ route('admin.blog.index') }}" class="text-decoration-none">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary"><i class="fas fa-blog"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>المقالات</h4></div>
                        <div class="card-body">{{ $totalBlogs ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- ===== Quick Links ===== --}}
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header">⚡ روابط سريعة</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 col-6 mb-3 text-center">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-primary w-100">
                                <i class="fas fa-cubes d-block mb-1" style="font-size:22px"></i>المنتجات
                            </a>
                        </div>
                        <div class="col-md-2 col-6 mb-3 text-center">
                            <a href="{{ route('admin.order.index') }}" class="btn btn-warning w-100">
                                <i class="fas fa-shopping-bag d-block mb-1" style="font-size:22px"></i>الطلبات
                            </a>
                        </div>
                        <div class="col-md-2 col-6 mb-3 text-center">
                            <a href="{{ route('admin.category.index') }}" class="btn btn-success w-100">
                                <i class="fas fa-sitemap d-block mb-1" style="font-size:22px"></i>الأقسام
                            </a>
                        </div>
                        <div class="col-md-2 col-6 mb-3 text-center">
                            <a href="{{ route('admin.coupons.index') }}" class="btn btn-danger w-100">
                                <i class="fas fa-ticket-alt d-block mb-1" style="font-size:22px"></i>الكوبونات
                            </a>
                        </div>
                        <div class="col-md-2 col-6 mb-3 text-center">
                            <a href="{{ route('admin.blog.index') }}" class="btn btn-info w-100">
                                <i class="fas fa-blog d-block mb-1" style="font-size:22px"></i>المدونة
                            </a>
                        </div>
                        <div class="col-md-2 col-6 mb-3 text-center">
                            <a href="{{ route('admin.home-page-setting') }}" class="btn btn-secondary w-100">
                                <i class="fas fa-cog d-block mb-1" style="font-size:22px"></i>الإعدادات
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection
