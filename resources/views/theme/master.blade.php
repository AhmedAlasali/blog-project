<!DOCTYPE html>
<html lang="en">
  <!--================Header Menu Area =================-->
 @include('theme.partial.header');
  <!--================Header Menu Area =================-->
  <body>

  <main class="site-main">
          @include('theme.partial.navigation');

    <!--================Hero Banner start =================-->  

   
    <!--================Hero Banner end =================-->  

    <!--================ Blog slider start =================-->  
    @yield('content')
   
    <!--================ Blog slider end =================-->  

    <!--================ Start Blog Post Area =================-->
   
    <!--================ End Blog Post Area =================-->
  </main>

  <!--================ Start Footer Area =================-->
  @include('theme.partial.footer')

  <!--================ End Footer Area =================-->
@include('theme.partial.scripts');