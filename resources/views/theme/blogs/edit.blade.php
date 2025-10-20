@extends('theme.master');
@section('page-title','Edit a blog');


@section('content')
    @include('theme.partial.hero-section',['title'=>$blog->name])

 <!--================ Start Blog Post Area =================-->
  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
           @if (session('BlogUpdateResponse'))

                <span style="color: rgb(18, 204, 80)">    
                                {{ session('BlogUpdateResponse') }}
</span>
                  
                @endif
          <form  class="form-contact contact_form"  action="{{ route('blogs.update',['blog'=>$blog]) }}"  method="POST"  novalidate="novalidate" enctype="multipart/form-data">
            @csrf
            @method('PUT')
              <div class="form-group">
                  <input class="form-control border" name="name" value="{{ $blog->name }}" type="text" placeholder="Enter Blog Name ">
                              <x-input-error :messages="$errors->get('name')" class="mt-2" />

                </div>
                   <div class="form-group">
                  <input class="form-control border" name="image" value="{{ $blog->image }}" type="file" placeholder="Choose image  ">
                              <x-input-error :messages="$errors->get('image')" class="mt-2" />

                </div>
                 <div class="form-group">
                  <select class="form-control border" name="category_id" value="{{ old('category_id')}}" >
                    <option value=""> Choose A Category</option>
                    @if (count($categories)>0)

                    @foreach ($categories as $category ) 
                      <option @if ($category->id==$blog->category_id)
                        selected  @endif 
                        value="{{ $category->id}}"> {{ $category->name }}</option>
                    @endforeach
                      
                    @endif

                  </select>
                     <x-input-error :messages="$errors->get('category_id')" class="mt-2" />

                </div>

                   <div class="form-group">
                  <textarea rows="8" cols="120"  name="description" placeholder=" Write description">
                    {{ $blog->description }}
                  </textarea>

                             <x-input-error :messages="$errors->get('description')" class="mt-2" />

                </div>
          
            <div class="form-group text-center text-md-right mt-3">
              <button type="submit" class="button button--active button-contactForm">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

@endsection