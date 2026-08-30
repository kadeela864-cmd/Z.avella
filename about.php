<?php
// =====================================================
// ZAVELLA - ABOUT PAGE
// =====================================================

$whatsapp = "923237958455";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | ZAVELLA Luxury Jewellery</title>

    <meta
        name="description"
        content="Discover the story behind ZAVELLA — timeless luxury jewellery created for modern women."
    >

    <link rel="stylesheet" href="style.css">

    <style>

        /* =====================================================
           ABOUT HERO
        ===================================================== */

        .about-hero {
            position: relative;
            min-height: 68vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: #eee8df;
        }

        .about-hero img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-hero-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    90deg,
                    rgba(0,0,0,.62),
                    rgba(0,0,0,.22),
                    rgba(0,0,0,.35)
                );
        }

        .about-hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
            margin-left: 8%;
            color: #fff;
            padding: 100px 20px;
        }

        .about-eyebrow {
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .about-hero h1 {
            font-size: clamp(52px, 7vw, 90px);
            font-weight: 400;
            line-height: 1;
            margin: 0 0 25px;
        }

        .about-hero p {
            max-width: 570px;
            font-size: 17px;
            line-height: 1.8;
        }


        /* =====================================================
           INTRO
        ===================================================== */

        .about-intro {
            padding: 110px 8%;
            text-align: center;
            background: #fff;
            color: #111;
        }

        .about-intro-inner {
            max-width: 900px;
            margin: auto;
        }

        .about-intro .eyebrow {
            color: #111;
            margin-bottom: 15px;
        }

        .about-intro h2 {
            font-size: clamp(38px, 5vw, 64px);
            font-weight: 400;
            line-height: 1.15;
            margin: 0 0 28px;
            color: #111;
        }

        .about-intro p {
            font-size: 17px;
            line-height: 1.9;
            color: #222;
        }


        /* =====================================================
           STORY SECTION
        ===================================================== */

        .about-story {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 650px;
            background: #f4eee7;
        }

        .about-story-image {
            min-height: 600px;
            overflow: hidden;
        }

        .about-story-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .7s ease;
        }

        .about-story-image:hover img {
            transform: scale(1.04);
        }

        .about-story-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px 10%;
            color: #111;
        }

        .about-story-content .eyebrow {
            color: #111;
            margin-bottom: 15px;
        }

        .about-story-content h2 {
            font-size: clamp(38px, 4vw, 58px);
            font-weight: 400;
            line-height: 1.15;
            margin: 0 0 25px;
            color: #111;
        }

        .about-story-content p {
            line-height: 1.9;
            font-size: 16px;
            margin-bottom: 16px;
            color: #222;
        }


        /* =====================================================
           VALUES
        ===================================================== */

        .about-values {
            padding: 110px 6%;
            background: #fff;
            color: #111;
        }

        .about-values-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 60px;
        }

        .about-values-heading .eyebrow {
            color: #111;
            margin-bottom: 15px;
        }

        .about-values-heading h2 {
            font-size: clamp(38px, 5vw, 60px);
            font-weight: 400;
            margin: 0;
            color: #111;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1200px;
            margin: auto;
        }

        .value-card {
            padding: 45px 30px;
            text-align: center;
            background: #f7f3ee;
            border: 1px solid #e5ddd4;
            transition: .3s ease;
        }

        .value-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(0,0,0,.08);
        }

        .value-icon {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .value-card h3 {
            font-size: 25px;
            font-weight: 400;
            margin: 0 0 15px;
            color: #111;
        }

        .value-card p {
            line-height: 1.8;
            color: #333;
            margin: 0;
        }


        /* =====================================================
           PROMISE
        ===================================================== */

        .about-promise {
            padding: 120px 8%;
            text-align: center;
            background: #e8c8b5;
            color: #111;
        }

        .about-promise-inner {
            max-width: 850px;
            margin: auto;
        }

        .about-promise .eyebrow {
            color: #111;
            margin-bottom: 18px;
        }

        .about-promise h2 {
            font-size: clamp(40px, 5vw, 64px);
            font-weight: 400;
            line-height: 1.15;
            margin: 0 0 25px;
            color: #111;
        }

        .about-promise p {
            font-size: 17px;
            line-height: 1.9;
            color: #222;
        }

        .about-button {
            display: inline-flex;
            margin-top: 30px;
            padding: 15px 30px;
            background: #111;
            color: #fff;
            text-decoration: none;
            transition: .3s ease;
        }

        .about-button:hover {
            background: #333;
            transform: translateY(-3px);
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .site-footer {
            background: #171717;
            color: #fff;
            padding: 70px 6% 25px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px;
        }

        .footer-brand .logo {
            color: #fff;
            text-decoration: none;
            font-size: 25px;
            letter-spacing: 3px;
        }

        .footer-brand p {
            max-width: 350px;
            line-height: 1.8;
            color: #ddd;
        }

        .footer-column h4 {
            color: #fff;
            margin-bottom: 20px;
        }

        .footer-column a {
            display: block;
            color: #ccc;
            text-decoration: none;
            margin-bottom: 12px;
            transition: .3s;
        }

        .footer-column a:hover {
            color: #fff;
            padding-left: 4px;
        }

        .footer-bottom {
            margin-top: 55px;
            padding-top: 22px;
            border-top: 1px solid #444;
            display: flex;
            justify-content: space-between;
            color: #aaa;
            font-size: 13px;
        }


        /* =====================================================
           WHATSAPP
        ===================================================== */

        .whatsapp-float {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #25D366;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 25px;
            z-index: 999;
            box-shadow: 0 5px 20px rgba(0,0,0,.25);
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media(max-width:900px) {

            .about-story {
                grid-template-columns: 1fr;
            }

            .about-story-image {
                min-height: 500px;
            }

            .values-grid {
                grid-template-columns: 1fr;
                max-width: 600px;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }


        @media(max-width:600px) {

            .about-hero {
                min-height: 600px;
            }

            .about-hero-content {
                margin-left: 0;
                padding: 80px 7%;
            }

            .about-hero h1 {
                font-size: 52px;
            }

            .about-hero p {
                font-size: 15px;
            }

            .about-intro {
                padding: 75px 7%;
            }

            .about-story-content {
                padding: 70px 7%;
            }

            .about-story-image {
                min-height: 420px;
            }

            .about-values {
                padding: 75px 6%;
            }

            .about-promise {
                padding: 80px 7%;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 10px;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     TOP BAR
===================================================== -->

<div class="top-bar">
    Complimentary delivery on orders over Rs. 15,000
</div>


<!-- =====================================================
     HEADER
===================================================== -->

<header class="site-header">

    <div class="header-inner">

        <button
            class="mobile-menu-btn"
            type="button"
            aria-label="Open menu"
        >
            ☰
        </button>


        <a href="index.php" class="logo">
            ZAVELLA<span>.</span>
        </a>


        <nav class="main-nav">

            <a href="index.php">
                Home
            </a>

            <a href="shop.php">
                Shop
            </a>

            <a href="collections.php">
                Collections
            </a>

            <a href="rings.php">
                Rings
            </a>

            <a href="earings.php">
                Earrings
            </a>

            <a href="bracelets.php">
                Bracelets
            </a>

            <a href="necklace.php">
                Necklaces
            </a>

            <a
                href="about.php"
                class="active"
            >
                About
            </a>

            <a href="contact.php">
                Contact
            </a>

        </nav>


        <div class="header-actions">

            <a
                href="cart.php"
                class="header-action cart-link"
                aria-label="Shopping bag"
            >
                ♡
                <span class="cart-count">0</span>
            </a>

        </div>

    </div>

</header>


<!-- =====================================================
     ABOUT HERO
===================================================== -->

<section class="about-hero">

    <img
        src="images/about-hero.jpg"
        alt="ZAVELLA luxury jewellery"
    >

    <div class="about-hero-overlay"></div>

    <div class="about-hero-content">

        <div class="about-eyebrow">
            THE ZAVELLA STORY
        </div>

        <h1>
            Jewellery With
            A Story.
        </h1>

        <p>
            Discover the vision, passion and craftsmanship
            behind ZAVELLA — a jewellery house created
            for women who celebrate their individuality.
        </p>

    </div>

</section>


<!-- =====================================================
     INTRO
===================================================== -->

<section class="about-intro">

    <div class="about-intro-inner">

        <div class="eyebrow">
            OUR PHILOSOPHY
        </div>

        <h2>
            Luxury is not about
            having more.
        </h2>

        <p>
            It is about choosing pieces that mean something
            to you. At ZAVELLA, we believe jewellery should
            feel personal, elegant and effortlessly beautiful.
            Each design is chosen with the intention of becoming
            part of your everyday moments and unforgettable memories.
        </p>

    </div>

</section>


<!-- =====================================================
     OUR STORY
===================================================== -->

<section class="about-story">

    <div class="about-story-image">

        <img
            src="images/about-story.jpg"
            alt="ZAVELLA jewellery craftsmanship"
            loading="lazy"
        >

    </div>


    <div class="about-story-content">

        <div class="eyebrow">
            WHERE IT BEGAN
        </div>

        <h2>
            Created For
            Modern Women.
        </h2>

        <p>
            ZAVELLA was born from a simple idea:
            beautiful jewellery should make you feel
            confident the moment you put it on.
        </p>

        <p>
            From delicate everyday pieces to statement
            designs, our collections are inspired by
            modern femininity, timeless elegance and
            the little details that make every woman unique.
        </p>

        <p>
            We carefully select every piece with quality,
            beauty and versatility in mind — so your jewellery
            can become part of your own story.
        </p>

    </div>

</section>


<!-- =====================================================
     VALUES
===================================================== -->

<section class="about-values">

    <div class="about-values-heading">

        <div class="eyebrow">
            WHAT WE BELIEVE
        </div>

        <h2>
            The ZAVELLA Difference
        </h2>

    </div>


    <div class="values-grid">


        <div class="value-card">

            <div class="value-icon">
                ✦
            </div>

            <h3>
                Timeless Beauty
            </h3>

            <p>
                Designs chosen to remain elegant
                season after season.
            </p>

        </div>


        <div class="value-card">

            <div class="value-icon">
                ♢
            </div>

            <h3>
                Thoughtful Details
            </h3>

            <p>
                Every detail matters, from the design
                to the way each piece completes your look.
            </p>

        </div>


        <div class="value-card">

            <div class="value-icon">
                ♡
            </div>

            <h3>
                Made For You
            </h3>

            <p>
                Jewellery that celebrates your confidence,
                personality and individual style.
            </p>

        </div>


    </div>

</section>


<!-- =====================================================
     OUR PROMISE
===================================================== -->

<section class="about-promise">

    <div class="about-promise-inner">

        <div class="eyebrow">
            OUR PROMISE
        </div>

        <h2>
            Your jewellery.
            Your moments.
            Your story.
        </h2>

        <p>
            Whether you are dressing for a special celebration
            or adding a little sparkle to an ordinary day,
            ZAVELLA is here to make every moment feel special.
        </p>

        <a
            href="collections.php"
            class="about-button"
        >
            Explore Our Collections
        </a>

    </div>

</section>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="site-footer">

    <div class="footer-grid">


        <div class="footer-brand">

            <a
                href="index.php"
                class="logo"
            >
                ZAVELLA<span>.</span>
            </a>

            <p>
                Timeless jewellery for modern women.
                Discover refined pieces designed
                to become part of your story.
            </p>

        </div>


        <div class="footer-column">

            <h4>
                Shop
            </h4>

            <a href="shop.php">
                All Jewellery
            </a>

            <a href="rings.php">
                Rings
            </a>

            <a href="earings.php">
                Earrings
            </a>

            <a href="bracelets.php">
                Bracelets
            </a>

            <a href="necklace.php">
                Necklaces
            </a>

        </div>


        <div class="footer-column">

            <h4>
                Information
            </h4>

            <a href="collections.php">
                Collections
            </a>

            <a href="about.php">
                Our Story
            </a>

            <a href="contact.php">
                Contact
            </a>

            <a href="#">
                Shipping & Returns
            </a>

        </div>


        <div class="footer-column">

            <h4>
                Connect
            </h4>

            <a href="#">
                Instagram
            </a>

            <a href="#">
                Facebook
            </a>

            <a href="#">
                Pinterest
            </a>

            <a
                href="https://wa.me/<?= $whatsapp ?>"
                target="_blank"
            >
                WhatsApp
            </a>

        </div>


    </div>


    <div class="footer-bottom">

        <span>
            © <?= date("Y") ?> ZAVELLA. All Rights Reserved.
        </span>

        <span>
            Luxury Jewellery
        </span>

    </div>

</footer>


<!-- =====================================================
     WHATSAPP
===================================================== -->

<a
    href="https://wa.me/<?= $whatsapp ?>"
    class="whatsapp-float"
    target="_blank"
    aria-label="WhatsApp ZAVELLA"
>
    ☎
</a>


<script src="script.js"></script>

</body>

</html>