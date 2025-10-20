@extends('theme.master');
@section('page-title','My Blogs');


@section('content')
    @include('theme.partial.hero-section',['title'=>'My Blogs'])

 <!--================ Start Blog Post Area =================-->
  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
           @if (session('BlogDeleteResponse'))

                <span style="color: rgb(18, 204, 80)">    
                                {{ session('BlogDeleteResponse') }}
</span>
                  
                @endif
<table class="table">
  <thead>
    <tr>
      <th scope="col">title</th>
      <th scope="col">actions</th>
    </tr>
  </thead>
  <tbody>
    @if (count($blogs)>0)
    @foreach ($blogs as $blog )
      
  
    <tr>
      <td><a href="{{ route('blogs.show',['blog'=>$blog]) }}"> {{ $blog->name }}</a> </td>
      <td>
              <a href="{{ route('blogs.edit',['blog'=>$blog]) }}" class="btn btn-sm btn-primary mr-2">Update</a>
              <form action="{{ route('blogs.destroy',['blog'=>$blog]) }}" method="POST" id="delete-post" class="d-inline">
                @csrf
                @method('delete')

                   <a href="#"  onclick="document.getElementById('delete-post').submit();" class="btn btn-sm btn-danger mr-2 inline">Delete</a>


              </form>





      </td>
    </tr>


      @endforeach
      
    @endif
  
    
  </tbody>
</table> 
@if ( count($blogs)>0)
  
                {{ $blogs->render('pagination::bootstrap-5') }}
                @endif


        </div>
      </div>
    </div>
  </section>

@endsection