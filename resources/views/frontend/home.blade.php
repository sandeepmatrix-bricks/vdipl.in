<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')
</head>
<style>

.projectslider >.owl-stage-outer{
        height: 500px;
}
    .single-project-item:before {
        top:60px;
    }
    
    @media (min-width: 1025px) {
  .single-project-item:before {
        top:45px;
    }
}
    @media (min-width: 721px) {
  .single-project-item:before {
        top:70px !important;
    }
}
    @media (min-width: 480px) {
  .single-project-item:before {
        top:47px !important;
    }
}
    .project-img {
        padding-bottom:0 !important;
    }
    /* Style for owl-nav buttons */
    .owl-nav {
      display: flex;
      justify-content: center;
      gap: 0px;
      margin-top: 20px;
    }
    
    .owl-nav button.owl-prev,
    .owl-nav button.owl-next {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background-color: white;
      border: none;
      color: #5a2d16; /* dark brown/black arrow */
      font-size: 18px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    
    .owl-nav button:hover {
      background-color: #f0f0f0;
    }


@media (max-width: 480px) {
    .productslider .owl-nav {
        margin-top: 0px !important;
    }
}
</style>
<body>
    @include('components.frontend.header')

    <section class="banner slider-fade">
        <div class="video-banner">
            @if(!empty($banner->banner_video))
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('uploads/home/' . $banner->banner_video) }}" type="video/mp4">
                </video>
            @endif
            <div class="video-overlay"></div>
            <div class="banner-content">
                <h1>{{ $banner->banner_heading ?? 'Default Heading' }}</h1>
            </div>
        </div>
    </section>

    <div class="product-section">
      <div class="container-fluid">
        <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
            <h2>{{ $homeServices->first()->banner_heading ?? 'Default Heading' }}</h2>
        </div>

        <div class="row gx-lg-5">
          <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="owl-carousel owl-theme productslider">

              @foreach($homeServices as $item)
              <div class="item">
                <div class="single-serv-item">
                    <div class="service-bg" style="position: relative;">
                        <div class="service-icon">
                            <img src="{{ asset('uploads/home/' . $item->banner_image2) }}">
                        </div>
                        <img src="{{ asset('uploads/home/' . $item->banner_image) }}" alt="home-logo">
                        <a href="{{ route('services', ['slug' => $services[$item->service_id]->slug ?? '']) }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;"></a>
                    </div>

                  <div class="service-info">
                    <a href="{{ route('services', ['slug' => $services[$item->service_id]->slug ?? '']) }}">
                    <h5>{{ $services[$item->service_id]->service ?? 'Service Name' }}</h5>
                    </a>
                    <a href="{{ route('services', ['slug' => $services[$item->service_id]->slug ?? '']) }}" class="details-icon">
                      <i class="fa fa-arrow-right-long"></i>
                    </a>
                  </div>
                </div>
              </div>
              @endforeach

            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="about-section gray-bg">
      <div class="container">
        <div class="row gx-lg-5 align-center">
          <div class="col-xl-6 col-lg-6 col-md-6">
            <div class="about-img-wrap">
              @if(!empty($banner->banner_image))
                <img class="image-one img-fluid" src="{{ asset('uploads/home/' . $banner->banner_image) }}">
              @endif
              @if(!empty($banner->banner_image2))
                <img class="image-two img-fluid" src="{{ asset('uploads/home/' . $banner->banner_image2) }}">
              @endif
            </div>
          </div>

          <div class="col-xl-6 col-lg-6 col-md-6">
            <div class="about-content-wrap">
              <div class="heading heading-left" data-aos="fade-up" data-aos-duration="1000">
                <h2>{{ $banner->section_heading ?? 'Section Heading' }}</h2>
              </div>

              <p>{!! $banner->description !!}</p>

              <div class="row mT60">
                @foreach(json_decode($banner->banner_items ?? '[]', true) as $item)
                  <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4">
                    <div class="single-counter-box">
                      <p class="counter-number"><span class="purecounter counter">{{ $item['count'] }}</span>+</p>
                      <h6>{{ $item['name'] }}</h6>
                    </div>
                  </div>
                @endforeach
              </div>

              <a href="{{ route('about.us') }}" class="theme-btn" data-aos="fade-up" data-aos-duration="1000">Learn More</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div class="projects-section">
        <div class="container-fluid">
            <div class="heading text-center" data-aos="fade-up" data-aos-duration="1400">
                <h2>Our Projects</h2>
            </div>
    
            {{-- Wrap each project card in owl-carousel --}}
            <div class="owl-carousel owl-theme projectslider">
                @foreach($projects as $project)
                    @php
                        $galleryImages = json_decode($project->gallery_images ?? '[]');
                        $mainImage = $project->banner_image;
                        $fancyboxGalleryId = 'project-gallery-' . $project->project_id;
                    @endphp
    
                    <div class="item"> {{-- Owl Carousel item --}}
                        <div class="single-project-item">
                            <div class="project-img">
                                {{-- Inner Carousel for multiple images --}}
                                <div class="owl-carousel owl-theme smallproductimgslider mt-2">
                                    {{-- Main image --}}
                                    <div class="itemm">
                                        <a href="{{ asset('uploads/home/' . $mainImage) }}"
                                           data-fancybox="{{ $fancyboxGalleryId }}"
                                           data-caption="{{ $project->description }}">
                                            <img src="{{ asset('uploads/home/' . $mainImage) }}" class="img-fluid" alt="{{ $project->description }}">
                                        </a>
                                    </div>
    
                                    <!--{{-- Gallery images --}}-->
                                    @foreach($galleryImages as $img)
                                        <div class="itemm">
                                            <a href="{{ asset('uploads/projects/' . $img) }}"
                                               data-fancybox="{{ $fancyboxGalleryId }}"
                                               data-caption="{{ $project->description }}">
                                                <img src="{{ asset('uploads/projects/' . $img) }}" class="img-fluid" alt="Gallery Image">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
    
                            <div class="project-content">
                                <p><strong>Project Name :</strong> {{ $project->description }}</p>
                                <p><strong>Location :</strong> {{ $project->location }}</p>
                                <p><strong>Cost :</strong> {{ $project->cost }} CR</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>



    <div class="clients-section">
        <div class="container">
            <div class="clients-wrap">
                <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
                    <h2>{{ $clientele->heading }}</h2>
                </div>
                <div class="row gx-lg-5 mt-5">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <h6><span>{{ $clientele->section_heading }}</span></h6>
                        <div class="owl-carousel owl-theme clientsliderone">
                            @if($clientele && $clientele->banner_items)
                                @foreach(json_decode($clientele->banner_items, true) as $item)
                                    <div class="item">
                                        <img src="{{ asset('uploads/home/' . $item['image']) }}" class="img-fluid" alt="client logo">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <h6><span>{{ $clientele->section_heading2 }}</span></h6>
                        <div class="owl-carousel owl-theme clientslidertwo">
                            @if($clientele && $clientele->items)
                                @foreach(json_decode($clientele->items, true) as $item)
                                    <div class="item">
                                        <img src="{{ asset('uploads/home/' . $item['image']) }}" class="img-fluid" alt="client logo">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="clients-section mb-5">
      <div class="container">
        <div class="clients-wrap">
          <div class="heading text-center" data-aos="fade-up" data-aos-duration="1000">
            <h2>{{ $associates->heading }}</h2>
          </div>
          <div class="row gx-lg-5 owl-carousel-items-row">
            <div class="col-xl-4 col-lg-6 col-md-6 p-0 mr-1 owl-carousel-items">
              <h6><span>{{ $associates->section_heading }}</span></h6>
              <div class="owl-carousel owl-theme clientslider123">
                @foreach(json_decode($associates->banner_items, true) as $item)
                  <div class="item">
                    <img src="{{ asset('uploads/home/' . $item['image']) }}" class="img-fluid" alt="client logo">
                  </div>
                @endforeach
              </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 p-0 mr-1 owl-carousel-items">
              <h6><span>{{ $associates->section_heading2 }}</span></h6>
              <div class="owl-carousel owl-theme clientslider123">
                @foreach(json_decode($associates->items, true) as $item)
                  <div class="item">
                    <img src="{{ asset('uploads/home/' . $item['image']) }}" class="img-fluid" alt="client logo">
                  </div>
                @endforeach
              </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 p-0 mr-1 owl-carousel-items">
              <h6><span>{{ $associates->section_heading3 }}</span></h6>
              <div class="owl-carousel owl-theme bankclients">
                @foreach(json_decode($associates->items1, true) as $item)
                  <div class="item">
                    <img src="{{ asset('uploads/home/' . $item['image']) }}" class="img-fluid" alt="client logo">
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <button
        type="button" class="btn btn-danger btn-floating btn-lg"
            id="btn-back-to-top">
        <i class="fas fa-arrow-up"></i>
    </button>

    @include('components.frontend.footer')
            
            
            
    <!-- Fancybox -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    
    @include('components.frontend.main-js')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        
    </script>

            
</body>
</html>