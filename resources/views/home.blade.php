<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StayGo - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f6f9;
            animation: fadeInPage 1.2s ease-in-out;
        }

        /* PAGE LOAD ANIMATION */
        @keyframes fadeInPage {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            width: 1200px;
            max-width: 95%;
            margin: auto;
        }

        /* ================= HEADER ================= */
        header {
            background: #fff;
            padding: 5px 0;
        }

        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .logo img {
            width: 120px;
            height: auto;
            display: block;
        }

        .logo h2 {
            color: #2f5f98;
            font-size: 26px;
            font-weight: 700;
            margin: 0;
            line-height: 1;
        }

        nav a {
            text-decoration: none;
            margin-left: 30px;
            font-weight: 600;
            color: #2f5f98;
            font-size: 15px;
            transition: 0.3s ease;
        }

        nav a:hover {
            color: #1c3e6e;
            transform: translateY(-2px);
        }

        /* ================= HERO ================= */
        .hero {
            background: #4c78a8;
            padding: 100px 0 180px 0;
            color: white;
            position: relative;
        }

        .hero-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-left,
        .hero-right {
            width: 30%;
        }

        .hero-left h1,
        .hero-right h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .hero-left p,
        .hero-right p {
            font-size: 14px;
            line-height: 1.8;
        }

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 22px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        /* BUTTON HOVER ANIMATION */
        .btn:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .btn-dark {
            background: #071b3a;
            color: white;
        }

        .btn-outline {
            border: 2px solid white;
            color: white;
        }

        .btn-outline:hover {
            background: white;
            color: #4c78a8;
        }

        /* ================= PHONE ================= */
        .phone {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: -120px;
            z-index: 10;
        }

        .phone-frame {
            background: black;
            padding: 15px;
            border-radius: 40px;
            width: 270px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        .phone-frame img {
            width: 100%;
            border-radius: 25px;
        }

        /* ================= SECOND SECTION ================= */
        .section-two {
            padding: 200px 0 80px 0;
            position: relative;
            z-index: 1;
        }

        .section-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .left-box,
        .right-box {
            width: 45%;
        }

        .left-box h2 {
            font-size: 26px;
            color: #2f5f98;
            margin-bottom: 20px;
        }

        .right-box h2 {
            font-size: 20px;
            color: #2f5f98;
            margin-top: 15px;
        }

        .left-box img,
        .right-box img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 25px;
            transition: all 0.4s ease;
        }

        /* IMAGE HOVER ANIMATION */
        .left-box img:hover,
        .right-box img:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        /* ================= RESPONSIVE ================= */
        @media(max-width: 992px) {

            .hero-wrapper,
            .section-wrapper {
                flex-direction: column;
                text-align: center;
            }

            .hero-left,
            .hero-right,
            .left-box,
            .right-box {
                width: 100%;
                margin-bottom: 40px;
            }

            .phone {
                position: relative;
                bottom: 0;
                transform: none;
                left: auto;
                margin: 40px auto;
            }

            .section-two {
                padding: 80px 0;
            }

            .logo img {
                width: 90px;
            }
        }

    </style>
</head>
<body>

<header>
    <div class="container header-wrapper">
        <div class="logo">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo">
            <h2>StayGo</h2>
        </div>


        
        <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About Us</a>
        <a href="{{ route('service') }}">service</a>
</nav>
    </div>
</header>

<section class="hero">
    <div class="container hero-wrapper">

        <div class="hero-left">
            <h1>Built for better Travel</h1>
            <p>
                StayGo — Connecting You to Affordable, Comfortable, and Convenient Homes Near You,
                So You Can Focus on Living, Working, and Achieving Your Goals.
            </p>

            <div class="buttons">
                <a href="#" class="btn btn-dark">Download App</a>
                <a href="#" class="btn btn-outline">Book Now ↗</a>
            </div>
        </div>

        <div class="hero-right">
            <h1>Find Your Perfect Apartment near you</h1>
            <p>
                StayGo is a mobile-based rental platform designed to help students,
                working professionals, and families easily find apartments and dorms
                within their preferred location.
            </p>
        </div>

    </div>

    <div class="phone">
        <div class="phone-frame">
            <img src="{{ asset('images/FLASHSCREEN.png') }}" alt="Phone">
        </div>
    </div>
</section>

<section class="section-two">
    <div class="container section-wrapper">

        <div class="left-box">
            <h2>Where Every Stay Feels Warm and Welcoming</h2>
            <img src="{{ asset('images/photo1.png') }}" alt="Photo 1">
        </div>

        <div class="right-box">
            <img src="{{ asset('images/photo2.png') }}" alt="Photo 2">
            <h2>Fully Equipped for Modern Living</h2>
        </div>

    </div>
</section>

</body>
</html>