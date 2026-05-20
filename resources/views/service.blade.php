<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StayGo - Service</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f4f6f9;
        }

        .container{
            width:1200px;
            max-width:95%;
            margin:auto;
        }

        /* ================= HEADER ================= */
        header{
            background:#ffffff;
            padding:10px 0;
        }

        .header-wrapper{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            display:flex;
            align-items:center;
            gap:8px;
        }

        .logo img{
            width:120px;
        }

        .logo h2{
            color:#2f5f98;
            font-size:26px;
            font-weight:700;
        }

        nav a{
            text-decoration:none;
            margin-left:30px;
            font-weight:600;
            color:#2f5f98;
            font-size:15px;
            transition:0.3s;
        }

        nav a:hover{
            color:#1c3e6e;
        }

        /* ================= SERVICE SECTION ================= */
        .service-section{
            background:#3f76ad;
            padding:100px 0 120px 0;
            color:white;
            text-align:center;
        }

        .service-section h1{
            font-size:56px;
            margin-bottom:20px;
            animation: fadeDown 1s ease;
        }

        .service-section p{
            font-size:20px;
            max-width:800px;
            margin:0 auto 80px auto;
            line-height:1.7;
            animation: fadeDown 1.2s ease;
        }

        /* ================= CARDS ================= */
        .service-cards{
            display:flex;
            justify-content:space-between;
            gap:40px;
        }

        .card{
            background:#e8e6e6;
            border-radius:30px;
            padding:40px 30px;
            width:100%;
            color:#2f5f98;
            transition:0.4s ease;
            animation: fadeUp 1.2s ease;
        }

        .card:hover{
            transform:translateY(-15px);
            box-shadow:0 20px 40px rgba(0,0,0,0.2);
        }

        .card h3{
            font-size:24px;
            margin-bottom:25px;
        }

        .card img{
            width:180px;
            margin-bottom:25px;
        }

        .card p{
            font-size:14px;
            color:#444;
            line-height:1.6;
        }

        /* ================= ANIMATIONS ================= */
        @keyframes fadeDown{
            from{opacity:0; transform:translateY(-30px);}
            to{opacity:1; transform:translateY(0);}
        }

        @keyframes fadeUp{
            from{opacity:0; transform:translateY(40px);}
            to{opacity:1; transform:translateY(0);}
        }

        /* ================= RESPONSIVE ================= */
        @media(max-width:992px){

            .service-cards{
                flex-direction:column;
            }

            .card{
                margin-bottom:30px;
            }

            .service-section h1{
                font-size:40px;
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
            <a href="{{ route('service') }}">Service</a>
        </nav>
    </div>
</header>

<section class="service-section">
    <div class="container">

        <h1>Our Service</h1>

        <p>
            Comprehensive Rental Services Designed to Simplify Your Search,
            Secure Your Stay, and Enhance Your Living Experience.
        </p>

        <div class="service-cards">

            <!-- Card 1 -->
            <div class="card">
                <h3>Location & Map Integration</h3>
                <img src="{{ asset('images/icon1.png') }}" alt="Location Icon">
                <p>
                    Explore property locations through an interactive map view.
                    Easily find apartments near your school, workplace, or preferred area.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="card">
                <h3>Secure Rent Payment Tracking</h3>
                <img src="{{ asset('images/icon3.png') }}" alt="Payment Icon">
                <p>
                    StayGo allows users to manage rental payments and receive payment
                    confirmations with date and time records for transparency and security.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="card">
                <h3>Property Ratings & Reviews</h3>
                <img src="{{ asset('images/icon3.png') }}" alt="Review Icon">
                <p>
                    View ratings to help you choose trusted and highly recommended
                    rental spaces based on real tenant experiences.
                </p>
            </div>

        </div>

    </div>
</section>

</body>
</html>