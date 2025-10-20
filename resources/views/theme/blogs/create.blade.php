@extends('theme.master');
@section('page-title','Add New Blog');


@section('content')
    @include('theme.partial.hero-section',['title'=>'Add New Blog'])

 <!--================ Start Blog Post Area =================-->
  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
           @if (session('BlogCreateResponse'))

                <span style="color: rgb(18, 204, 80)">    
                                {{ session('BlogCreateResponse') }}
</span>
                  
                @endif
          <form  class="form-contact contact_form"  action="{{ route('blogs.store') }}"  method="POST"  novalidate="novalidate" enctype="multipart/form-data">
            @csrf
              <div class="form-group">
                  <input class="form-control border" name="name" value="{{ old('name') }}" type="text" placeholder="Enter Blog Name ">
                              <x-input-error :messages="$errors->get('name')" class="mt-2" />

                </div>
                   <div class="form-group">
                  <input class="form-control border" name="image" value="{{ old('image') }}" type="file" placeholder="Choose image  ">
                              <x-input-error :messages="$errors->get('image')" class="mt-2" />

                </div>
                 <div class="form-group">
                  <select class="form-control border" name="category_id" value="{{ old('category_id') }}" >
                    <option value=""> Choose A Category</option>
                    @if (count($categories)>0)

                    @foreach ($categories as $category ) 
                      <option value="{{ $category->id}}"> {{ $category->name }}</option>
                    @endforeach
                      
                    @endif

                  </select>
                     <x-input-error :messages="$errors->get('category_id')" class="mt-2" />

                </div>

                   <div class="form-group">
                  <textarea rows="8" cols="120" id="editor"  name="description" placeholder=" Write description">
                        {{ old('description') }}   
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