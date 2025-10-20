@extends('theme.master');
@section('page-title','Contact');
@section('contact-active','active');


@section('content')
    @include('theme.partial.hero-section',['title'=>'Contact Us'])

<section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-md-4 col-lg-3 mb-4 mb-md-0">
          <div class="media contact-info">
            <span class="contact-info__icon"><i class="ti-home"></i></span>
            <div class="media-body">
              <h3>California United States</h3>
              <p>Santa monica bullevard</p>
            </div>
          </div>
          <div class="media contact-info">
            <span class="contact-info__icon"><i class="ti-headphone"></i></span>
            <div class="media-body">
              <h3><a href="tel:454545654">00 (440) 9865 562</a></h3>
              <p>Mon to Fri 9am to 6pm</p>
            </div>
          </div>
          <div class="media contact-info">
            <span class="contact-info__icon"><i class="ti-email"></i></span>
            <div class="media-body">
              <h3><a href="mailto:support@colorlib.com">support@colorlib.com</a></h3>
              <p>Send us your query anytime!</p>
            </div>
          </div>
        </div>
        <div class="col-md-8 col-lg-9">
          @if (session('response'))
          <div style="color: green">
            {{ session('response') }}

          </div>
            
          @endif
          <form action="{{ route('contact') }}"  class="form-contact contact_form"  method="post" id="contactForm" >
            @csrf
            <div class="row">
              <div class="col-lg-5">
                <div class="form-group">
                  <input class="form-control" name="name" id="name" type="text"  value="{{ old('name') }}" placeholder="Enter your name">
                  @error('name')
                  <span style="color: red">{{ $message }}</span>
                    
                  @enderror
                </div>
                <div class="form-group">
                  <input class="form-control" name="email" id="email" type="email"  value="{{ old('email') }}" placeholder="Enter email address">
                   @error('email')
                  <span style="color: red">{{ $message }}</span>
                    
                  @enderror
                </div>
                <div class="form-group">
                  <input class="form-control" name="subject" id="subject" type="text" value="{{ old('subject') }}" placeholder="Enter Subject">
                   @error('subject')
                  <span style="color: red">{{ $message }}</span>
                    
                  @enderror
                </div>
              </div>
              <div class="col-lg-7">
                <div class="form-group">
                    <textarea class="form-control different-control w-100" name="message" id="message" cols="30" rows="5" placeholder="Enter Message">{{ old('message') }}</textarea>
                     @error('message')
                  <span style="color: red">{{ $message }}</span>
                    
                  @enderror

                </div>
              </div>
            </div>
            <div class="form-group text-center text-md-right mt-3">
              <button type="submit" class="button button--active button-contactForm">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

@endsection