@extends('theme.master');
@section('page-title','blog-detail');
@section('category-active','active');


@section('content')
    @include('theme.partial.hero-section',['title'=>$blog->name])

 <!--================ Start Blog Post Area =================-->
  <section class="blog-post-area section-margin">
    <div class="container">
      <div class="row">
        @if (isset($blog))
            
        
        <div class="col-lg-8">
            <div class="main_blog_details">
                <img class="img-fluid" src="{{asset('storage')}}/blogs/{{ $blog->image }}" alt="">
                <a href="#"><h4>{{ $blog->name }}</h4></a>
                <div class="user_details">
                  <div class="float-right mt-sm-0 mt-3">
                    <div class="media">
                      <div class="media-body">
                        <h5>{{ $blog->user->name }} </h5>
                        <p>{{ $blog->created_at->format('d M Y') }}</p>
                      </div>
                      <div class="d-flex">
                        <img width="42" height="42" src="{{asset('assets')}}/img/avatar.png" alt="">
                      </div>
                    </div>
                  </div>
                </div>
                <p>{{ $blog->description }}</p>
                
              </div>
          
              <div class="comments-area">
                  <h4>{{ count($blog->comments) }} Comments</h4>
                  @if (isset($blog->comments)&& count($blog->comments)>0)

                  @foreach ($blog->comments as $comment )
                      
                      
                  <div class="comment-list">
                      <div class="single-comment justify-content-between d-flex">
                          <div class="user justify-content-between d-flex">
                              <div class="thumb">
                                  <img src="{{asset('assets')}}/img/avatar.png" width="50px">
                              </div>
                              <div class="desc">
                                  <h5><a href="#">{{ $comment->name }} </a></h5>
                                  <p class="date"> {{ $comment->created_at->format('M d, Y ') }} </p>
                                  <p class="comment">
                                    {{ $comment->message }}

                                  </p>
                              </div>
                          </div>
                      </div>
                  </div>
                                    @endforeach

                                    @endif


               	
                                                         				
              </div>

              <div class="comment-form">
                  <h4>Leave a Reply</h4>
                   @if (session('CreateCommentResponse'))

                <span style="color: rgb(18, 204, 80)">    
                                {{ session('CreateCommentResponse') }}
</span>
                  
                @endif
                  <form action="{{ route('comment.store') }}" method="POST">
                    @csrf
                      <div class="form-group form-inline">
                        <input type="hidden" name="blog_id" value="{{ $blog->id }}">
                        <div class="form-group col-lg-6 col-md-6 name">
                          <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" value="{{ old("name") }}" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Name' ">
                                                     <x-input-error :messages="$errors->get('name')" class="mt-2" />

                        </div>
                        <div class="form-group col-lg-6 col-md-6 email">
                          <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" value="{{ old("email") }}" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter email address'">
                                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />

                        </div>										
                      </div>
                      <div class="form-group">
                          <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" value="{{ old("subject") }}" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Subject'">
                                                                      <x-input-error :messages="$errors->get('subject')" class="mt-2" />

                        </div>
                      <div class="form-group">
                          <textarea class="form-control mb-10" rows="5" name="message" placeholder="Messege" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Messege'" required=""> {{ old('message') }}</textarea>
                                                                         <x-input-error :messages="$errors->get('message')" class="mt-2" />

                        </div>
                                    <button type="submit" class="button button--active button-contactForm">Post Comment</button>

                  </form>
              </div>
        </div>
        @endif

        <!-- Start Blog Post Siddebar -->
       @include('theme.partial.side-bar')
        <!-- End Blog Post Siddebar -->
      </div>
  </section>

@endsection