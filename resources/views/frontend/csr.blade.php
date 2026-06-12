<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')
</head>

<body>
    @include('components.frontend.header')



    <!-- Top Banner Section -->
    @if(!empty($csr))
        <div class="about-image-container">
            <img src="{{ asset('uploads/csr/' . $csr->banner_image) }}" alt="Background Image">
            <div class="text">
                <h1>{{ $csr->banner_title }}</h1>
                <p class="breadcrumb">
                    <a href="{{ route('home.page') }}">Home</a> &nbsp; &gt; {{ $csr->banner_title }}
                </p>
            </div>
        </div>
    
        <!-- Heading -->
        <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
            <h2>{{ $csr->section_title }}</h2>
        </div>
    
        <!-- Main Content Section -->
        <section class="career-section">
            <div class="career-image">
                <img src="{{ asset('uploads/csr/' . $csr->image) }}" alt="CSR Image" class="img-fluid">
            </div>
            <div class="career-content">
               <p>{!! $csr->description !!}</p>
            </div>
        </section>
    @endif








    <button
            type="button"
            class="btn btn-danger btn-floating btn-lg"
            id="btn-back-to-top">
        <i class="fas fa-arrow-up"></i>
    </button>


    @include('components.frontend.footer')
            
    @include('components.frontend.main-js')
        
                    
</body>
</html>