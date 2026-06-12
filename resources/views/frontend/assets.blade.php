<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')
</head>
<style>
   html:not(.no-js) [data-aos^="fade"] {
    opacity: 1 !important;
    transition: none !important;
}
html:not(.no-js) [data-aos="fade-up"] {
    transform: none !important;
    -webkit-transform: none !important;
}

</style>
<body>
    @include('components.frontend.header')


        <div class="about-image-container">
            <img src="{{ asset('uploads/assets/' . $assets->banner_image) }}" alt="Background Image">
            <div class="text">
                <h1 >{{ $assets->banner_title }}</h1>
                <p class="breadcrumb" >
                    <a href="{{ route('home.page') }}" >Home</a>  &nbsp;  &gt; {{ $assets->banner_title }}
                </p>
            </div>
        </div>
    
 <div class="heading text-center mt-5" data-aos="fade-up" data-aos-duration="1000">
            <h2>{{ $assets->section_title }} </h2>
          </div>


<br>
<section class="cards-section">
    <div class="cards-grid">
        @foreach($assetTypes as $index => $type)
            <div class="card-asset card-asset2">
                <img src="{{ asset('uploads/assets/' . ($assetIcons[$index] ?? 'default.png')) }}" alt="Asset Icon" style="height: 75px; width: 70px;">
                <div class="secound-part">
                    <div class="number" data-count="{{ $assetCounts[$index] ?? 0 }}">0</div>
                    <div class="title">{{ $type }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>
  
  

         <button
            type="button"
            class="btn btn-danger btn-floating btn-lg"
            id="btn-back-to-top"
            >
        <i class="fas fa-arrow-up"></i>
    </button>
  


    @include('components.frontend.footer')
            
    @include('components.frontend.main-js')

    

    <script>
  document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".number");

    const startCounting = (el) => {
      const target = parseInt(el.getAttribute("data-count"), 10);
      let count = 0;
      const step = Math.ceil(target /50); // Faster step

      const interval = setInterval(() => {
        count += step;
        if (count >= target) {
          el.textContent = target;
          clearInterval(interval);
        } else {
          el.textContent = count;
        }
      }, 20);
    };

    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          startCounting(el);
          obs.unobserve(el); // Run only once
        }
      });
    }, {
      threshold: 0.6 // When 60% visible
    });

    counters.forEach(el => observer.observe(el));
  });
</script>        

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- FreezeTable Plugin -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/freeze-table@1.0.4/dist/freeze-table.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/freeze-table@1.0.4/dist/freeze-table.min.js"></script>
  
</body>
</html>
