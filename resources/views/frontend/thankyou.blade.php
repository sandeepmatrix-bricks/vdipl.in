<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')
</head>

<body>
    @include('components.frontend.header')

    <div class="thank-you-page">
      <div class="thank-you-container">
        <img src="{{ asset('frontend/assets/images/icons/6805.webp') }}" alt="Success" class="check-icon" />
        <h1>Thank You</h1>
        <p>Thank you for reaching out. We’ve received your submission and will get back to you soon.</p>
        <a href="{{ route('home.page') }}" class="home-button">GO BACK TO HOME</a>
      </div>
    </div>

    <button
        type="button" class="btn btn-danger btn-floating btn-lg"
            id="btn-back-to-top">
        <i class="fas fa-arrow-up"></i>
    </button>

    @include('components.frontend.footer')
            
    @include('components.frontend.main-js')

            
</body>
</html>