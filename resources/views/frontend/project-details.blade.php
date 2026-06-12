<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')
    
    <style>
    .single-project-item .owl-theme .owl-nav [class*=owl-] .fa{
    
    color:#000;
}

    .owl-theme .owl-nav [class*=owl-] {
        height: 25px;
        width: 25px;
        font-size: 13px !important;
        margin: 5px;
        border-radius: 50% !important;
        border: 1px solid #969696 !important;
        background-color: #fff !important;
        transition: ease;
    }
    .single-project-item:before {
        height:90%;
    }
/*    @media (max-width: 1025px) {*/
/*.single-project-item:before {*/
/*    height: 70%;*/
/*}*/
/*}*/

    .project-content {
        padding-top:0px;
    }
    .owl-theme .owl-nav [class*=owl-] .fa{
      margin-top: 5px;
    }
    .owl-theme .owl-nav [class*=owl-]:hover {
        background-color: #fff !important;
        border: 1px solid #813b3a !important;
        color: #813b3a;
    }
    .owl-nav {
        position: absolute;
        /* top: 50%; */
        left: 0;
        right: 0;
        /* transform: translateY(-50%); */
        display: flex;
        justify-content: center;
        width: 100%;
        z-index: 10;
        margin-top: 10px !important;
    }
    .owl-carousel {
        margin-bottom: 65px;
    }
    /*.owl-prev {
      left: 10px; 
    }
    .owl-next {
      right: 10px; 
    }*/
    .owl-theme .owl-dots .owl-dot span {
        margin: 0px 3px;
    }
    .owl-theme .owl-dots .owl-dot.active span, 
    .owl-theme .owl-dots .owl-dot:hover span {
        background: #813b3a;
    }
    
    .project-img {
        padding-bottom:0 !important;
    }
    .show{
        background-color:#fff;
    }
    
    
  .single-project-item {
    margin-top: 70px;
} 

@media (max-width: 1200px) {
  .single-project-item { 
    height:580px;
  }
}

@media (max-width: 992px) {
 .single-project-item { 
    height: 800px;
  }
}

@media (max-width: 768px) {
  .single-project-item { 
    height: 720px;
  }
}

@media (max-width: 576px) {
  .single-project-item { 
    height: auto !important; 
  }
}
@media (max-width: 480px) {

  .single-project-item {
    margin-top: 70px;
}    
    
}   
    
    </style>
</head>

<body>
    @include('components.frontend.header')



        @if($services)
            <div class="about-image-container">
                <img src="{{ asset('uploads/projects/' . $services->banner_image) }}" alt="Background Image">
                <div class="text">
                    <h1>{{ $services->banner_heading }}</h1>
                    <p class="breadcrumb">
                        <a href="{{ route('home.page') }}">Home</a> &nbsp; &gt; {{ $services->banner_heading }}</p>
                </div>
            </div>

            <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
                <h2>{{ $services->section_heading }}</h2>
            </div>
        @endif



        <div class="container mt-5 project-container-main">
           <ul class="nav nav-tabs" id="projectTabs">
                @foreach($projects as $serviceId => $group)
                    <li class="nav-item">
                        <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#type{{ $serviceId }}">
                            {{ strtoupper($group[0]->service_name ?? 'SERVICE') }}
                        </a>
                    </li>
                @endforeach
            </ul>
            
            
            
            
            <div class="tab-content">
                @foreach($projects as $serviceId => $group)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="type{{ $serviceId }}">
                        <div class="container-fluid">
              
                            <div class="row gx-lg-5">
                                @foreach($group as $project)
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="single-project-item">
                                            <div class="project-img">
                                                @php
                                                    $galleryImages = json_decode($project->gallery_images ?? '[]');
                                                    $mainImage = $project->image;
                                                @endphp
                                            
                                                {{-- Clickable main image that opens Fancybox gallery --}}
                                                <!--<a href="{{ asset('uploads/projects/' . $mainImage) }}"-->
                                                <!--   data-fancybox="project-gallery-{{ $project->project_id }}"-->
                                                <!--   data-caption="{{ $project->project_name }}">-->
                                                <!--    <img src="{{ asset('uploads/projects/' . $mainImage) }}" class="img-fluid" alt="{{ $project->project_name }}">-->
                                                <!--</a>-->
                                            
                                                {{-- Hidden gallery images for Fancybox --}}
                                                @foreach($galleryImages as $img)
                                                    <a href="{{ asset('uploads/projects/' . $img) }}"
                                                       data-fancybox="project-gallery-{{ $project->project_id }}"
                                                       data-caption="{{ $project->project_name }}"
                                                       style="display: none;"></a>
                                                @endforeach
                                            
                                                {{-- Visible Owl Carousel: show main image + gallery images --}}
                                                <div class="owl-carousel owl-theme smallproductimgslider mt-2">
                                                    {{-- Main image first --}}
                                                    <div class="itemm">
                                                        <a href="{{ asset('uploads/projects/' . $mainImage) }}"
                                                           data-fancybox="project-gallery-{{ $project->project_id }}"
                                                           data-caption="{{ $project->project_name }}">
                                                            <img src="{{ asset('uploads/projects/' . $mainImage) }}" class="img-fluid" alt="{{ $project->project_name }}">
                                                        </a>
                                                    </div>
                                            
                                                    {{-- Gallery images --}}
                                                    @foreach($galleryImages as $img)
                                                        <div class="itemm">
                                                            <a href="{{ asset('uploads/projects/' . $img) }}"
                                                               data-fancybox="project-gallery-{{ $project->project_id }}"
                                                               data-caption="{{ $project->project_name }}">
                                                                <img src="{{ asset('uploads/projects/' . $img) }}" class="img-fluid" alt="Gallery Image">
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>


                                            <div class="project-content">
                                                <p><strong>Project Name :</strong> {{ $project->project_name }}</p>
                                                <p><strong>Location :</strong> {{ $project->location }}</p>
                                                <p><strong>Cost :</strong> {{ $project->cost }} CR</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


        </div>
  
        <!-- Bootstrap Modal -->
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-body position-relative">
                         Close Button 
                        <button class="close-btn" data-bs-dismiss="modal">✖</button>

                        <div id="carouselExample" class="carousel slide" >
                            <div class="carousel-inner" id="carouselInner"></div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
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
        
        
        <!-- Fancybox -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    
    @include('components.frontend.main-js')


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


        
                    
</body>
</html>