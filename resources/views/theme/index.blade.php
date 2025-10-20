@extends('theme.master');


@section('page-title','Home')
@section('home-active','active')


@section('content')
  <section class="mb-30px">
      <div class="container">
        <div class="hero-banner">
          <div class="hero-banner__content">
            <h3>Tours & Travels</h3>
            <h1>Amazing Places on earth</h1>
            <h4>December 12, 2018</h4>
          </div>
        </div>
      </div>
    </section>

    
        
      
 <section>
      <div class="container">
        <div class="owl-carousel owl-theme blog-slider">
@if (isset($slide_blogs)&& count($slide_blogs)>0)
      @foreach ($slide_blogs as $slide_blog )
          <div class="card blog__slide text-center">
            <div class="blog__slide__img">
              <img class="card-img rounded-0" src="{{asset('storage')}}/blogs/{{ $slide_blog->image }}" alt=" Blog-image">
            </div>
            <div class="blog__slide__content">
              <a class="blog__slide__label" href="{{ route('theme.category',['id'=>$slide_blog->category->id]) }}">{{ $slide_blog->category->name }}</a>
              <h3><a href="{{ route('blogs.show',['blog'=>$slide_blog]) }}">{{ $slide_blog->name }}</a></h3>
              <p>{{ $slide_blog->created_at->format('d') }} days ago</p>
            </div>
          </div>
            @endforeach
    @endif
         
         
         
         
        
        </div>
      </div>
    </section>
  

     <section class="blog-post-area section-margin mt-4">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            @if (count($blogs)>0)


            @foreach ($blogs as $blog )
              
            <div class="single-recent-blog-post">
              <div class="thumb">
                <img class=" w-100 img-fluid" src="{{asset('storage')}}/blogs/{{ $blog->image }}" alt="">
                <ul class="thumb-info">
                  <li><a href="#"><i class="ti-user"></i>{{ $blog->user->name }}</a></li>
                  <li><a href="#"><i class="ti-notepad"></i> {{ $blog->created_at->format('d M Y') }}</a></li>
                  <li><a href="#"><i class="ti-themify-favicon"></i>{{ count($blog->comments) }} Comments</a></li>
                </ul>
              </div>
              <div class="details mt-20">
                                  <a href="{{ route('blogs.show',['blog'=>$blog]) }}">

                  <h3>{{$blog->name}}.</h3>
                </a>
                <p>{{ $blog->description }}</p>
                <a class="button" href="{{ route('blogs.show',['blog'=>$blog]) }}">Read More <i class="ti-arrow-right"></i></a>
              </div>
            </div>
                        @endforeach

            @endif

           

            <div class="row">
              <div class="col-lg-12">
                {{ $blogs->render('pagination::bootstrap-5') }}
                  {{-- <nav class="blog-pagination justify-content-center d-flex">
                      <ul class="pagination">
                          <li class="page-item">
                              <a href="#" class="page-link" aria-label="Previous">
                                  <span aria-hidden="true">
                                      <i class="ti-angle-left"></i>
                                  </span>
                              </a>
                          </li>
                          <li class="page-item active"><a href="#" class="page-link">1</a></li>
                          <li class="page-item"><a href="#" class="page-link">2</a></li>
                          <li class="page-item">
                              <a href="#" class="page-link" aria-label="Next">
                                  <span aria-hidden="true">
                                      <i class="ti-angle-right"></i>
                                  </span>
                              </a>
                          </li>
                      </ul>
                  </nav> --}}
              </div>
            </div>
          </div>

          <!-- Start Blog Post Siddebar -->
          @include('theme.partial.side-bar')
        
          <!-- End Blog Post Siddebar -->
        </div>
    </section>

@endsection