  
  @php
  $categories=  App\Models\Category::get();
    $Latest_blogs=  App\Models\Blog::latest()->take(3)->get();

@endphp
  
  
  <div class="col-lg-4 sidebar-widgets">
              <div class="widget-wrap">
                @if (session('response'))

                <div style="color: black">
                  {{ session('response') }}
                </div>
                  
                @endif
              <form action="{{ route('subscriber-register') }}" method="post">
                @csrf

                <div class="single-sidebar-widget newsletter-widget">
                   <h4 class="single-sidebar-widget__title">Newsletter</h4>
                  <div class="form-group mt-30">
                    <div class="col-autos">
                      <input type="email" class="form-control" name="email" id="inlineFormInputGroup" placeholder="Enter email" onfocus="this.placeholder = ''"
                        onblur="this.placeholder = 'Enter email'">
                        @error('email')
                        <span class="text-danger"> {{ $message }}</span>
                          
                        @enderror

                        
                    </div>
                  </div>
                  <button type="submit" class="bbtns d-block mt-2 w-100">Subcribe</button>
                </div>
              </form>

                <div class="single-sidebar-widget post-category-widget">
                  <h4 class="single-sidebar-widget__title">Catgory</h4>
                          @if (count($categories)>0)

                  <ul class="cat-list mt-20">
                       @foreach ($categories as $category )
                        
                    <li>
                   
                      <a href="{{ route('theme.category',['id'=>$category->id]) }}" class="d-flex justify-content-between">
                        <p>{{ $category->name }}</p>
                        <p>{{ count($category->blogs) }}</p>
                      </a>
                    </li>
                     @endforeach

                        </ul>
                        @endif
                </div>

                <div class="single-sidebar-widget popular-post-widget">
                  <h4 class="single-sidebar-widget__title">Recent Post</h4>
                  <div class="popular-post-list">
                    @if ( isset($Latest_blogs) && count($Latest_blogs)>0)
                    @foreach ($Latest_blogs as $Latest_blog )
                      
                    
                    <div class="single-post-list">
                      <div class="thumb">
                        <img class="card-img rounded-0" src="{{asset('storage')}}/blogs/{{ $Latest_blog->image }}" alt=" blog-image">
                        <ul class="thumb-info">
                          <li><a href="#">{{ $Latest_blog->user->name }}</a></li>
                          <li><a href="#">{{ $Latest_blog->created_at->format('M d') }}</a></li>
                        </ul>
                      </div>
                      <div class="details mt-20">
                        <a href="{{ route('blogs.show',['blog'=>$Latest_blog]) }}">
                          <h6>{{ $Latest_blog->name }}</h6>
                        </a>
                      </div>
                    </div>
                    @endforeach
                      
                    @endif
                    
                   
                  </div>
                </div>
              </div>
          </div>