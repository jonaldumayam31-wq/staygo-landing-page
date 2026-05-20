<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StayGo - About Us</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        /* HEADER */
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
        }

        /* ABOUT SECTION */
        .about-section{
            background:#3f76ad;
            padding:100px 0 40px 0;
            color:white;
            overflow:hidden;
        }

        .about-wrapper{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
        }

        .about-left{
            width:55%;
        }

        .about-left h1{
            font-size:48px;
            line-height:1.2;
            margin-bottom:30px;
        }

        .about-left p{
            font-size:18px;
            line-height:1.8;
            margin-bottom:35px;
        }

        .about-left h2{
            font-size:38px;
            margin-bottom:15px;
        }

        /* IMAGE AREA */
        .about-right{
            width:35%;
            position:relative;
            height:450px;
        }

        .about-right img{
            border-radius:30px;
            cursor:pointer;
            transition:all 0.5s ease;
            position:absolute;
        }

        /* Photo 3 (default back) */
        .img-top{
            width:75%;
            right:0;
            z-index:1;
            transform:scale(0.95);
            opacity:0.9;
        }

        /* Photo 4 (default front) */
        .img-bottom{
            width:70%;
            left:0;
            top:120px;
            z-index:2;
            box-shadow:0 20px 40px rgba(0,0,0,0.3);
        }

        /* ACTIVE FRONT IMAGE */
        .active{
            z-index:3 !important;
            transform:scale(1.05);
            opacity:1;
            box-shadow:0 25px 50px rgba(0,0,0,0.4);
        }

        /* CONTACT SECTION */
        .contact-section{
            background:#2c2238;
            color:white;
            padding:50px 0 60px 0;
        }

        .contact-section h2{
            text-align:center;
            font-size:38px;
            margin-bottom:35px;
        }

        .contact-wrapper{
            display:flex;
            justify-content:space-between;
        }

        .contact-left p,
        .contact-right p{
            font-size:18px;
            margin-bottom:12px;
        }

        .contact-left i{
            margin-right:12px;
            width:25px;
        }

        .contact-right{
            text-align:right;
        }

        /* RESPONSIVE */
        @media(max-width:992px){

            .about-wrapper,
            .contact-wrapper{
                flex-direction:column;
            }

            .about-left,
            .about-right{
                width:100%;
            }

            .about-right{
                height:auto;
            }

            .about-right img{
                position:relative;
                width:100%;
                margin-top:20px;
                transform:none !important;
            }

            .contact-right{
                text-align:left;
                margin-top:20px;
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

<section class="about-section">
    <div class="container about-wrapper">

        <div class="about-left">
            <h1>Empowering Smarter Living Through Simple and Accessible Rental Solutions</h1>

            <p>
                StayGo — Connecting You to Affordable, Comfortable, and Convenient Homes Near You,
                So You Can Focus on Living, Working, and Achieving Your Goals.
            </p>

            <h2>Mission</h2>

            <p>
                Our system provides accurate property listings, real-time communication,
                location-based search, and a user-friendly experience — all in one application.
            </p>
        </div>

        <div class="about-right">
            <img src="{{ asset('images/photo3.png') }}" class="img-top" id="photo3">
            <img src="{{ asset('images/photo4.png') }}" class="img-bottom active" id="photo4">
        </div>

    </div>
</section>

<section class="contact-section">
    <div class="container">
        <h2>Contact Us</h2>

        <div class="contact-wrapper">
            <div class="contact-left">
                <p><i class="fa-regular fa-envelope"></i> Email: support@staygo.com</p>
                <p><i class="fa-solid fa-phone"></i> Contact No.: (+63) 945-451-023-344</p>
                <p><i class="fa-solid fa-location-dot"></i> Location: Santa Maria, Pangasinan, Philippines</p>
            </div>

            <div class="contact-right">
                <p><strong>Support Hours:</strong> Monday – Friday</p>
                <p>8:00 AM – 5:00 PM</p>
            </div>
        </div>
    </div>
</section>

<script>
    const photo3 = document.getElementById("photo3");
    const photo4 = document.getElementById("photo4");

    photo3.addEventListener("click", () => {
        photo3.classList.add("active");
        photo4.classList.remove("active");
    });

    photo4.addEventListener("click", () => {
        photo4.classList.add("active");
        photo3.classList.remove("active");
    });
</script>

</body>
</html>