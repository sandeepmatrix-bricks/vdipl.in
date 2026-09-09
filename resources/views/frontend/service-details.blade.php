<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')

    <style>

    .test
        {
        display: block !important;
        }
        
       .card144.has-desc {
            min-height: fit-content;
        }
        
        .card144.no-desc {
            min-height: 0px !important;
        }
        

        .is-invalid {
            border: 1px solid red !important;
        }
        
        .invalid-feedback {
            color: red;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }
        
        .owl-theme .owl-nav{
            margin-top: 20px !important;
        }

    </style>

</head>

<body>
    @include('components.frontend.header')


    @if($intro)
        <div class="about-image-container">
            <img src="{{ asset('uploads/service/' . $intro->banner_image) }}" alt="{{ $intro->banner_heading }}">
            <div class="text">
              <h1>{{ $service->service }}</h1>
                <p class="breadcrumb">
                    <a href="{{ route('home.page') }}">Home</a> &nbsp; &gt; {{ $service->service }}
                </p>
            </div>
        </div>
    @endif


    @if(!empty($intro))
        <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
            <h2>{{ $intro->section_heading ?? '' }}</h2>
        </div>          
        
        <section class="container123">
            <div class="container mt-5">
                <div class="row d-flex justify-content-around">
                    
                    <div class="col-xl-6 col-lg-6 col-md-12 p-2"> 
                        @if(!empty($intro->image))
                            <img src="{{ asset('uploads/service/' . $intro->image) }}" alt="{{ $service->service ?? 'Image' }}" class="img-fluid w-100">
                        @endif
                    </div>
                        
                    <div class="col-xl-6 col-lg-6 col-md-12 bg-row2 test">
                        <p class="text-p">
                            {!! $intro->description ?? '' !!}
                        </p>
                    </div>
                </div>
            </div>
        </section>
    @endif


    @if(!empty($intro) && !empty($intro->section_heading2))
        <section class="product-section" style="padding: 50px 3%;">
            <div class="container-fluid">
                <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
                    <h2>{{ $intro->section_heading2 ?? '' }}</h2>
                </div>
    
                <div class="row gx-lg-5 mt-5">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="owl-carousel owl-theme projectsliderthree">
                            @foreach(($bannerTitles ?? []) as $index => $title)
                                @php
                                    $description = $bannerDescriptions[$index] ?? '';
                       
                                    $image = $bannerImages[$index] ?? 'default.jpg';
                                @endphp
                
                                <div class="item">
                                    <div class="card144 {{ !empty($description) ? 'has-desc' : 'no-desc' }}" style="padding: 20px; background-color: white;">
                                        <img src="{{ asset('uploads/service/' . $image) }}" alt="{{ $title }}">
                                        <h4 class="service-title">{{ $title }}</h4>
                                        @if(!empty($description))
                                            <p class="service-desc">{{ $description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
        </section>
    @endif

   
    @if(!empty($choose))
        <section class="URBAN-main mt-5"> 

            @if(!empty($choose->section_heading))
                <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
                   <h2>{{ $choose->section_heading }}</h2>
                </div>
            @endif

            <section class="container123">
                <div class="container mt-5">
                    <div class="row row-main bg-row">
                        @if(!empty($choose->description))
                            <p class="text-p">{!! $choose->description !!}</p>
                        @endif
                    </div>
                </div>
            </section>

            @if(!empty($choose->section_heading2))
                <section class="way pb-5">
                    <div class="container py-3">
                        <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
                            <h2>{{ $choose->section_heading2 }}</h2>
                        </div>

                        @if(!empty($bannerchooseTitles) && !empty($bannerchooseImages) && !empty($bannerchooseDescriptions))
                            <div class="row text-left">
                                @foreach ($bannerchooseTitles as $index => $title)
                                    <div class="col-lg-4 col-md-6 mt-5 card-main1">
                                        <div class="icon-box">
                                            <div class="icon-container">
                                                <img src="{{ asset('uploads/service/' . ($bannerchooseImages[$index] ?? 'default.jpg')) }}" alt="Service Banner" style="height:50px; width:50px">
                                            </div>
                                            <p class="feature-title">{{ $title }}</p>
                                            <p>{{ $bannerchooseDescriptions[$index] ?? '' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
         
                    </div>
                </section>
            @endif

        </section>
    @endif
    
    
    
    <div  class="formmain mt-3"  style="background-color:#fff;">     
        <div class="heading text-center  " data-aos="fade-up" data-aos-duration="1000">
            <h2 >Get In Touch </h2>
        </div>
        <div class="new_home_web">
            <div class="responsive-container-block big-container">
                <div class="responsive-container-block container">
                <div class="responsive-cell-block wk-tab-12 wk-mobile-12 wk-desk-7 wk-ipadp-10 line" id="i69b">

                    <form class="form-box" id="ContactApplicationForm" method="POST" action="{{ route('send.service') }}" enctype="multipart/form-data">
                        @csrf
                        @include('components.frontend.form-guard')

                        <input type="hidden" name="service_name" value="{{ $service->service }}">

                        <div class="container-block form-wrapper">
                            <div class="responsive-container-block">
                            <div class="left4">
                                <div class="responsive-cell-block wk-ipadp-6 wk-tab-12 wk-mobile-12 wk-desk-6" id="i10mt-2">
                                <input class="input @error('FirstName') is-invalid @enderror" 
                                       id="FirstName" 
                                       name="FirstName" 
                                       style="background-color:#F5F5F7;" 
                                       placeholder="First Name*" 
                                       value="{{ old('FirstName') }}">
                                @error('FirstName')
                                    <span class="invalid-feedback" role="alert" style="display:block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                </div>
                               
                                <div class="responsive-cell-block wk-desk-6 wk-ipadp-6 wk-tab-12 wk-mobile-12">
                                <input class="input @error('Email') is-invalid @enderror" 
                                       id="Email" 
                                       name="Email" 
                                       style="background-color:#F5F5F7;" 
                                       placeholder="Email Address*" 
                                       value="{{ old('Email') }}">
                                @error('Email')
                                    <span class="invalid-feedback" role="alert" style="display:block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                </div>
                                <div class="responsive-cell-block wk-desk-6 wk-ipadp-6 wk-tab-12 wk-mobile-12 lastPhone">
                                <input class="input @error('PhoneNumber') is-invalid @enderror" 
                                       id="PhoneNumber" 
                                       style="background-color:#F5F5F7;" 
                                       name="PhoneNumber" 
                                       placeholder="Phone Number*" 
                                       value="{{ old('PhoneNumber') }}">
                                @error('PhoneNumber')
                                    <span class="invalid-feedback" role="alert" style="display:block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                </div>
                            </div>
                            <div class="responsive-cell-block wk-tab-12 wk-mobile-12 wk-desk-12 wk-ipadp-12" id="i634i-2">
                                <textarea class="textinput @error('user_message') is-invalid @enderror" 
                                          id="user_message" 
                                          style="background-color:#F5F5F7;" 
                                          name="user_message" 
                                          placeholder="Message">{{ old('user_message') }}</textarea>
                                @error('user_message')
                                    <span class="invalid-feedback" role="alert" style="display:block;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>
                            </div>
                            
                            <!-- reCAPTCHA widget -->
                            <div class="g-recaptcha" data-sitekey="6LejBn0rAAAAAD4OjoYoJXwzPPuyojGtwa1SeB6q" style="margin-top:20px !important; text-align:center; margin:0 auto;"> </div>
                            @error('g-recaptcha-response')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            </div>
                            
                            <button type="submit" class="send" id="w-c-s-bgc_p-1-dm-id" style="margin-top:20px !important; text-align:center; margin:0 auto;">Send</button>
                        </div>
                    </form>

                </div>
                </div>
            </div>
        </div>
    </div>

    <button
            type="button"
            class="btn btn-danger btn-floating btn-lg"
            id="btn-back-to-top"
            >
        <i class="fas fa-arrow-up"></i>
    </button>


    @include('components.frontend.footer')
            
    @include('components.frontend.main-js')
        
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    @include('components.frontend.enquiry-validation')

</body>
</html>