<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('front/css/nav.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/footer.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/home/home.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/home/card.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/home/banner.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/about/banner.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/destination/card.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/internationaltours/banner.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/localtour/banner.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/packages/banner.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/packagesdetail/carting.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/allhotels/banner.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/hoteldetails/banner.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/hoteldetails/hotel-picture.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/hoteldetails/hotel-video.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/hoteldetails/hotel-review.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/team/section.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/teamdetail/teamabout.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/tourdetail/tourcard.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/faq/faq-card.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/contact/contact.css')}}">
    <link rel="stylesheet" href="{{ asset('front/css/contact/contact-form.css')}}">
    <title>Document</title>
</head>
<body style="background-image: url({{asset('/images/body-image/body-image2.jpg')}})">
<div class="plane-container">
    <i class="fa-solid fa-plane plane"  ></i>
    <i class="fa-solid fa-plane plane"  ></i>
    <i class="fa-solid fa-plane plane" ></i>
    <i class="fa-solid fa-plane plane"  ></i>
    <i class="fa-solid fa-plane plane" ></i>
    <i class="fa-solid fa-plane plane" ></i>
    <i class="fa-solid fa-plane plane" ></i>
    <i class="fa-solid fa-plane plane"  ></i>
    <i class="fa-solid fa-plane plane" ></i>
    <i class="fa-solid fa-plane plane" ></i>
    <i class="fa-solid fa-plane plane" ></i>

</div>
@include('front.partials.navbar')

<main style="padding-top: 70px;">
    @yield('content')
</main>

@include('front.partials.footer')

<script src="{{asset('js/home.js') }}"></script>
<script src="{{asset('js/card.js') }}"></script>
<script src="{{asset('js/carting.js') }}"></script>
<script src="{{asset('js/banner.js') }}"></script>
<script src="{{asset('js/hotel-banner.js') }}"></script>
<script src="{{asset('js/hotel-video.js') }}"></script>
<script src="{{asset('js/hotel-review.js') }}"></script>
<script src="{{asset('js/faq.js') }}"></script>
</body>
</html>
