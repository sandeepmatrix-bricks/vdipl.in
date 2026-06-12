<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.frontend.head')
</head>
<style>
    .more-content p {
        
        font-size:16px;
    }
     .more-content p  span{
        
        font-size:16px;
    }
    .team-new .info-text {
          font-size:16px;
    }
</style>
<body>
    @include('components.frontend.header')

    
    <div class="about-image-container">
        @if($leadership->isNotEmpty())
            <img src="{{ asset('uploads/about/' . $leadership->first()->banner_image) }}" alt="Background Image">
            <div class="text">
                <h1>{{ $leadership->first()->banner_title }}</h1>
                <p class="breadcrumb">
                    <a href="{{ route('home.page') }}">Home</a> &nbsp; &gt; {{ $leadership->first()->banner_title }}
                </p>
            </div>
        @else
            <p>No leadership data available.</p>
        @endif
    </div>

       
    <div class="heading text-center mt-3"   style="background-color:#F5F5F7; padding:50px 0% 0%; margin:0% !important; margin-bottom:0% important;">
        <h2 data-aos="fade-up" data-aos-duration="1000">{{ $leadership->first()->section_title }}</h2>
    </div>
    
    <!--<div class="container12" style="background-color:#F5F5F7;">-->
    <!--    @foreach ($leadership as $leader)-->
    <!--        <div class="profile-card">-->
    <!--            <img src="{{ asset('uploads/about/' . $leader->image) }}" alt="Profile Image">-->
    <!--            <h2>{{ $leader->name }}</h2>-->
    <!--            <p class="text-center" style="color:#3b3b3b;">{{ $leader->role }}</p>-->
    <!--            <button class="read-more-btn" data-profile="{{ $leader->id }}">Read More</button>-->
    <!--        </div>-->
    <!--    @endforeach-->
    <!--</div>-->
    
    
    <div class="container12" style="background-color:#F5F5F7;">
        @foreach ($leadership->take(2) as $leader) 
            <div class="profile-card">
                <img src="{{ asset('uploads/about/' . $leader->image) }}" alt="Profile Image">
                <h2>{{ $leader->name }}</h2>
                <p class="text-center" style="color:#3b3b3b;">{{ $leader->designation }}</p>
                <button class="read-more-btn" data-profile="{{ $leader->id }}">Read More</button>
            </div>
        @endforeach
    </div>
    
    <div class="container12 container-rest">
        @foreach ($leadership->skip(2) as $leader) 
            <div class="profile-card">
                <img src="{{ asset('uploads/about/' . $leader->image) }}" alt="Profile Image">
                <h2>{{ $leader->name }}</h2>
                <p class="text-center" style="color:#3b3b3b;">{{ $leader->designation }}</p>
                <button class="read-more-btn" data-profile="{{ $leader->id }}">Read More</button>
            </div>
        @endforeach
    </div>

    
    
    
    <!--<div class="container12" id="second" style="background-color:#F5F5F7;">-->
    <!--    @foreach ($leadership as $leader)-->
    <!--        <div class="profile-card">-->
    <!--            <img src="{{ asset('uploads/about/' . $leader->image) }}" alt="Profile Image">-->
    <!--            <h2>{{ $leader->name }}</h2>-->
    <!--            <p class="text-center" style="color:#3b3b3b;">{{ $leader->role }}</p>-->
    <!--            <button class="read-more-btn" data-profile="{{ $leader->id }}">Read More</button>-->
    <!--        </div>-->
    <!--    @endforeach-->
    <!--</div>-->
    
    
    
    <!--<div class="container12" style="background-color:#F5F5F7;">-->
    <!--    @foreach ($leadership as $index => $leader)-->
    <!--        @if ($index < 2)-->
    <!--            <div class="profile-card">-->
    <!--                <img src="{{ asset('uploads/about/' . $leader->image) }}" alt="Profile Image">-->
    <!--                <h2>{{ $leader->name }}</h2>-->
    <!--                <p class="text-center" style="color:#3b3b3b;">{{ $leader->designation }}</p>-->
    <!--                <button class="read-more-btn" data-profile="{{ $leader->id }}">Read More</button>-->
    <!--            </div>-->
    <!--        @endif-->
    <!--    @endforeach-->
    <!--</div>-->
    
    <!--<section class="team-new">-->
    <!--    <div class="container py-3 pb-5">-->
    <!--        <div class="row g-3">-->
    <!--            @foreach ($leadership as $index => $leader)-->
    <!--                @if ($index >= 2)-->
    <!--                    <div class="col-md-6 col-lg-4 info-card2">-->
    <!--                        <div class="info-card">-->
    <!--                            <div>-->
    <!--                                <div class="info-title">{{ $leader->name }}</div>-->
    <!--                                <div class="info-title-two text-right">{{ $leader->designation }}</div>-->
    <!--                                <div class="info-text clamped">{{ $leader->thumbnail_description }}</div>-->
    <!--                            </div>-->
    <!--                            <button class="read-more-btn read-more-btn2" data-profile="{{ $leader->id }}" style="color: #813b3a; font-weight: bold; cursor: pointer; margin-top: 10px; display: inline-block; padding: 0; background: transparent;">Read More</button>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                @endif-->
    <!--            @endforeach-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->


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
        const leadershipData = @json($leadership);

        document.querySelectorAll(".read-more-btn").forEach(button => {
            button.addEventListener("click", (event) => {
                const profileId = event.target.getAttribute("data-profile");

                const leaderData = leadershipData.find(leader => leader.id == profileId);

                if (!leaderData) return;

                const moreContent = document.createElement("div");
                moreContent.classList.add("more-content");

                let content = `
                   ${leaderData.description}
                    <div class="flex justify-center">
                        <button class="close-btn">Close</button>
                    </div>

                `;

                moreContent.innerHTML = content;
                document.body.appendChild(moreContent);

                setTimeout(() => {
                    moreContent.classList.add("show");
                }, 10);

                moreContent.querySelector(".close-btn").addEventListener("click", () => {
                    moreContent.classList.remove("show");
                    setTimeout(() => moreContent.remove(), 300);
                });
            });
        });
    </script>
                        
</body>
</html>