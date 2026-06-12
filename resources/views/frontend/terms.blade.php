<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')
</head>

<body>
    @include('components.frontend.header')



        <div class="about-image-container">
            <img src="{{ asset('uploads/terms/' . $terms->banner_image) }}" alt="Background Image">
            <div class="text">
                <h1 >{{ $terms->banner_title }}</h1>
                <p class="breadcrumb" >
                    <a href="index.html" >Home</a>  &nbsp;  &gt; {{ $terms->banner_title }}
                </p>
            </div>
        </div>
    

        <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
            <h2 >{{ $terms->section_title }}</h2>
        </div>
          
          
          
        <section class="tc">
            <div class="tc-p">
                <p class="Terms-heading">
                    {!! $terms->description ?? 'No Terms & Conditions available.' !!}
                </p>
            </div>
        </section>

  


  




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