



@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || عن المدونة
@endsection

@section('content')
<!--============================
    BREADCRUMB START
==============================-->
<section id="wsus__breadcrumb">
    <div class="wsus_breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>تفاصيل المدونة</h4>
                    <ul>
                        <li><span>مدونة</span></li>
                        <li><span>تفاصيل المدونة</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--============================
    BREADCRUMB END
==============================-->

<!--============================
    BLOG DETAILS START
==============================-->
<section id="wsus__blog_details">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-xl-8 col-lg-8">
                <div class="wsus__main_blog">
                    <div class="wsus__main_blog_img">
                        <img src="{{asset($blog->image)}}" alt="مدونة" class="img-fluid w-100">
                    </div>
                    <p class="wsus__main_blog_header">
                        <span><i class="fas fa-user-tie"></i> بواسطة {{$blog->user->name}}</span>
                        <span><i class="fal fa-calendar-alt"></i> {{date('M d Y', strtotime($blog->created_at))}}</span>
                    </p>
                    <div class="wsus__description_area">
                        <h1>{!!$blog->title!!}</h1>
                        {!!$blog->description!!}
                    </div>
                    <div class="wsus__share_blog">
                        <p>شارك:</p>
                        <ul>
                            <li><span class="facebook"><i class="fab fa-facebook-f"></i></span></li>
                            <li><span class="twitter"><i class="fab fa-twitter"></i></span></li>
                            <li><span class="linkedin"><i class="fab fa-linkedin-in"></i></span></li>
                        </ul>
                    </div>

                    @if (count($recentBlogs) != 0)
                    <div class="wsus__related_post">
                        <div class="row">
                            <div class="col-xl-12">
                                <h5>المنشورات الحديثة</h5>
                            </div>
                        </div>
                        <div class="row blog_det_slider">
                            @foreach ($recentBlogs as $blogItem)
                            <div class="col-xl-3">
                                <div class="wsus__single_blog wsus__single_blog_2">
                                    <div class="wsus__blog_img">
                                        <img src="{{asset($blogItem->image)}}" alt="مدونة" class="img-fluid w-100">
                                    </div>
                                    <div class="wsus__blog_text">
                                        <span class="blog_top red">{{$blogItem->category->name}}</span>
                                        <div class="wsus__blog_text_center">
                                            <span>{!!limitText($blogItem->title, 45)!!}</span>
                                            <p class="date">{{date('M D Y', strtotime($blogItem->created_at))}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="wsus__comment_area">
                        <h4>تعليقات <span>{{count($comments)}}</span></h4>
                        @foreach ($comments as $comment)
                        <div class="wsus__main_comment">
                            <div class="wsus__comment_img">
                                <img style="width: 80px;height: 80px;object-fit: contain;" src="{{asset($comment->user->image)}}" alt="مستخدم" class="img-fluid w-100">
                            </div>
                            <div class="wsus__comment_text replay">
                                <h6>{{$comment->user->name}} <span>{{date('d M Y', strtotime($comment->created_at))}}</span></h6>
                                <p>{{$comment->comment}}</p>
                            </div>
                        </div>
                        @endforeach

                        @if (count($comments) === 0)
                        <i>كن أول من يعلق!</i>
                        @endif

                        <div id="pagination">
                            <div class="mt-5">
                                @if ($comments->hasPages())
                                    {{$comments->withQueryString()->links()}}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-xl-4 col-lg-4">
                <div class="wsus__blog_sidebar" id="sticky_sidebar">
                    <div class="wsus__blog_search">
                        <h4>بحث</h4>
                        <form action="{{route('blog')}}" method="GET">
                            <input type="text" placeholder="بحث" name="search">
                            <button type="submit" class="common_btn"><i class="far fa-search"></i></button>
                        </form>
                    </div>

                    <div class="wsus__blog_category">
                        <h4>الفئات</h4>
                        <ul>
                            @foreach ($categories as $category)
                            <li><span>{{$category->name}}</span></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="wsus__blog_post">
                        <h4>المزيد من المنشورات</h4>
                        @foreach ($moreBlogs as $blog)
                        <div class="wsus__blog_post_single">
                            <div class="wsus__blog_post_img">
                                <img style="height: 71px;" src="{{asset($blog->image)}}" alt="مدونة" class="img-fluid w-100">
                            </div>
                            <div class="wsus__blog_post_text">
                                <span>{{limitText($blog->title, 35)}}</span>
                                <p> <span>{{date('M d Y', strtotime($blog->created_at))}}</span> {{count($blog->comments)}} تعليق </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--============================
    BLOG DETAILS END
==============================-->
@endsection
