<?php
// =====================================================
// ZAVELLA - HOME PAGE
// =====================================================

// WhatsApp number
$whatsapp = "923237958455";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZAVELLA | Luxury Jewellery</title>

    <meta
        name="description"
        content="ZAVELLA — timeless luxury jewellery designed for modern women."
    >

    <link rel="stylesheet" href="style.css">

    <style>

        /* =====================================================
           HERO SLIDER
        ===================================================== */

        .hero-slider {
            position: relative;
            width: 100%;
            height: 82vh;
            min-height: 600px;
            overflow: hidden;
            background: #eee9e2;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity .8s ease, visibility .8s ease;
        }

        .hero-slide.active {
            opacity: 1;
            visibility: visible;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    90deg,
                    rgba(0,0,0,.50) 0%,
                    rgba(0,0,0,.20) 50%,
                    rgba(0,0,0,.45) 100%
                );
        }

        .hero-content {
            position: absolute;
            left: 8%;
            top: 50%;
            transform: translateY(-50%);
            max-width: 570px;
            color: #fff;
            z-index: 5;
        }

        .hero-eyebrow {
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .hero-content h1 {
            font-size: clamp(48px, 7vw, 92px);
            line-height: .98;
            font-weight: 400;
            margin: 0 0 25px;
            letter-spacing: -2px;
        }

        .hero-content p {
            font-size: 17px;
            line-height: 1.8;
            max-width: 470px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 170px;
            padding: 15px 26px;
            text-decoration: none;
            border: 1px solid #fff;
            color: #fff;
            transition: .3s ease;
        }

        .hero-btn.primary {
            background: #fff;
            color: #111;
        }

        .hero-btn:hover {
            transform: translateY(-3px);
        }

        /* =====================================================
           ARROWS
        ===================================================== */

        .slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            border: 1px solid rgba(255,255,255,.7);
            background: rgba(0,0,0,.12);
            color: #fff;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
            font-size: 25px;
            transition: .3s ease;
        }

        .slider-arrow:hover {
            background: #fff;
            color: #111;
        }

        .slider-prev {
            left: 28px;
        }

        .slider-next {
            right: 28px;
        }

        /* =====================================================
           DOTS
        ===================================================== */

        .slider-dots {
            position: absolute;
            left: 50%;
            bottom: 28px;
            transform: translateX(-50%);
            display: flex;
            gap: 9px;
            z-index: 10;
        }

        .slider-dot {
            width: 9px;
            height: 9px;
            padding: 0;
            border: 1px solid #fff;
            border-radius: 50%;
            background: transparent;
            cursor: pointer;
        }

        .slider-dot.active {
            background: #fff;
        }

        .slide-number {
            position: absolute;
            right: 7%;
            bottom: 28px;
            color: #fff;
            font-size: 12px;
            letter-spacing: 3px;
            z-index: 10;
        }

        /* =====================================================
           CATEGORIES
        ===================================================== */

        .home-categories {
            padding: 100px 6%;
            background: #fff;
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 55px;
            color: #111;
        }

        .section-heading .eyebrow {
            margin-bottom: 14px;
            color: #111;
        }

        .section-heading h2 {
            font-size: clamp(34px,5vw,58px);
            font-weight: 400;
            margin: 0 0 18px;
            color: #111;
        }

        .section-heading p {
            line-height: 1.8;
            color: #111;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 24px;
        }

        .category-card {
            position: relative;
            height: 520px;
            overflow: hidden;
            text-decoration: none;
            display: block;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .7s ease;
        }

        .category-card:hover img {
            transform: scale(1.08);
        }

        .category-card-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 40px 20px;
            background:
                linear-gradient(
                    transparent 40%,
                    rgba(0,0,0,.7)
                );
        }

        .category-card-content {
            text-align: center;
            color: #fff;
        }

        .category-card-content h3 {
            font-size: 31px;
            font-weight: 400;
            margin: 0 0 10px;
        }

        .category-card-content span {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* =====================================================
           BRAND
        ===================================================== */

        .brand-statement {
            padding: 110px 7%;
            text-align: center;
            background: #f4f0ea;
            color: #111;
        }

        .brand-statement h2 {
            max-width: 850px;
            margin: 0 auto 25px;
            font-size: clamp(35px,5vw,62px);
            font-weight: 400;
            line-height: 1.15;
            color: #111;
        }

        .brand-statement p {
            max-width: 650px;
            margin: auto;
            line-height: 1.9;
            color: #111;
        }

        .brand-link {
            display: inline-block;
            margin-top: 30px;
            color: #111;
            text-decoration: none;
            border-bottom: 1px solid #111;
            padding-bottom: 6px;
            letter-spacing: 1px;
        }

        /* =====================================================
           NEWSLETTER
        ===================================================== */

        .newsletter {
            padding: 90px 7%;
            text-align: center;
            background: #e8c8b5;
            color: #111;
        }

        .newsletter h2 {
            font-size: 42px;
            font-weight: 400;
            margin-bottom: 15px;
            color: #111;
        }

        .newsletter p {
            color: #111;
            margin-bottom: 30px;
        }

        .newsletter-form {
            max-width: 600px;
            margin: auto;
            display: flex;
            gap: 10px;
        }

        .newsletter-form input {
            flex: 1;
            padding: 16px;
            border: 1px solid #111;
            background: #fff;
            color: #111;
        }

        .newsletter-form button {
            padding: 16px 28px;
            border: 1px solid #111;
            background: #111;
            color: #fff;
            cursor: pointer;
            transition: .3s;
        }

        .newsletter-form button:hover {
            background: #333;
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
            margin-bottom: 20px;
            color: #fff;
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

            .hero-slider {
                height: 75vh;
                min-height: 550px;
            }

            .hero-content {
                left: 7%;
                right: 7%;
            }

            .category-grid {
                grid-template-columns: 1fr;
            }

            .category-card {
                height: 470px;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width:600px) {

            .hero-slider {
                height: 78vh;
                min-height: 520px;
            }

            .hero-content {
                top: auto;
                bottom: 85px;
                transform: none;
            }

            .hero-content h1 {
                font-size: 48px;
            }

            .hero-content p {
                font-size: 15px;
            }

            .slider-arrow {
                width: 40px;
                height: 40px;
            }

            .slider-prev {
                left: 14px;
            }

            .slider-next {
                right: 14px;
            }

            .slide-number {
                display: none;
            }

            .home-categories {
                padding: 70px 5%;
            }

            .category-card {
                height: 420px;
            }

            .newsletter-form {
                flex-direction: column;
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

            <a href="index.php" class="active">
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

            <a href="about.php">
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
     HERO
===================================================== -->

<section class="hero-slider" id="heroSlider">


    <!-- SLIDE 1 -->

    <div class="hero-slide active">

        <img
            src="images/model-1.jpg"
            alt="ZAVELLA luxury jewellery model"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                ZAVELLA — THE NEW COLLECTION
            </div>

            <h1>
                Made to<br>
                Be Remembered.
            </h1>

            <p>
                Discover refined jewellery created
                for the moments that deserve to shine.
            </p>

            <div class="hero-buttons">

                <a
                    href="collections.php"
                    class="hero-btn primary"
                >
                    Explore Collection
                </a>

                <a
                    href="about.php"
                    class="hero-btn"
                >
                    Our Story
                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 2 -->

    <div class="hero-slide">

        <img
            src="images/model-2.jpg"
            alt="ZAVELLA jewellery fashion model"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                TIMELESS ELEGANCE
            </div>

            <h1>
                Elegance<br>
                In Every Detail.
            </h1>

            <p>
                Beautifully crafted pieces designed
                to elevate your everyday style.
            </p>

            <div class="hero-buttons">

                <a
                    href="rings.php"
                    class="hero-btn primary"
                >
                    Discover Rings
                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 3 -->

    <div class="hero-slide">

        <img
            src="images/model-3.jpg"
            alt="ZAVELLA jewellery model"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                SIGNATURE PIECES
            </div>

            <h1>
                Your Style.<br>
                Your Story.
            </h1>

            <p>
                Jewellery that becomes part of
                your most beautiful memories.
            </p>

            <div class="hero-buttons">

                <a
                    href="earings.php"
                    class="hero-btn primary"
                >
                    Shop Earrings
                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 4 -->

    <div class="hero-slide">

        <img
            src="images/model-4.jpg"
            alt="ZAVELLA luxury jewellery campaign"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                THE ART OF JEWELLERY
            </div>

            <h1>
                Quiet Luxury.<br>
                Lasting Beauty.
            </h1>

            <p>
                Discover sophisticated designs
                made to be treasured.
            </p>

            <div class="hero-buttons">

                <a
                    href="bracelets.php"
                    class="hero-btn primary"
                >
                    Shop Bracelets
                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 5 -->

    <div class="hero-slide">

        <img
            src="images/model-5.jpg"
            alt="ZAVELLA luxury jewellery model"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                ZAVELLA ESSENTIALS
            </div>

            <h1>
                Effortless.<br>
                Extraordinary.
            </h1>

            <p>
                Timeless jewellery for every version
                of you.
            </p>

            <div class="hero-buttons">

                <a
                    href="shop.php"
                    class="hero-btn primary"
                >
                    Shop Now
                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 6 -->

    <div class="hero-slide">

        <img
            src="images/model-6.jpg"
            alt="ZAVELLA jewellery editorial model"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                MODERN LUXURY
            </div>

            <h1>
                Shine Your<br>
                Own Way.
            </h1>

            <p>
                A collection inspired by confidence,
                beauty and individuality.
            </p>

            <div class="hero-buttons">

                <a
                    href="collections.php"
                    class="hero-btn primary"
                >
                    View Collection
                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 7 -->

    <div class="hero-slide">

        <img
            src="images/model-7.jpg"
            alt="ZAVELLA premium jewellery model"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                THE ZAVELLA WOMAN
            </div>

            <h1>
                Beautifully<br>
                Unapologetic.
            </h1>

            <p>
                Jewellery designed to make
                every entrance unforgettable.
            </p>

            <div class="hero-buttons">

                <a
                    href="shop.php"
                    class="hero-btn primary"
                >
                    Shop Jewellery
                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 8 -->

    <div class="hero-slide">

        <img
            src="images/model-8.jpg"
            alt="ZAVELLA luxury jewellery collection"
        >

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-eyebrow">
                ZAVELLA
            </div>

            <h1>
                Jewellery<br>
                With A Soul.
            </h1>

            <p>
                Discover pieces made to stay
                beautiful, season after season.
            </p>

            <div class="hero-buttons">

                <a
                    href="shop.php"
                    class="hero-btn primary"
                >
                    Explore ZAVELLA
                </a>

            </div>

        </div>

    </div>


    <!-- ARROWS -->

    <button
        type="button"
        class="slider-arrow slider-prev"
        id="sliderPrev"
    >
        ‹
    </button>

    <button
        type="button"
        class="slider-arrow slider-next"
        id="sliderNext"
    >
        ›
    </button>


    <!-- DOTS -->

    <div class="slider-dots">

        <?php for($i = 1; $i <= 8; $i++): ?>

            <button
                class="slider-dot <?= $i === 1 ? 'active' : '' ?>"
                data-slide="<?= $i - 1 ?>"
                aria-label="Go to model <?= $i ?>"
            ></button>

        <?php endfor; ?>

    </div>


    <div class="slide-number" id="slideNumber">
        01 / 08
    </div>

</section>


<!-- =====================================================
     SHOP BY CATEGORY
===================================================== -->

<section class="home-categories">

    <div class="section-heading">

        <div class="eyebrow">
            EXPLORE ZAVELLA
        </div>

        <h2>
            Find Your Signature
        </h2>

        <p>
            Discover carefully selected jewellery
            designed to complement every style.
        </p>

    </div>


    <div class="category-grid">


        <a
            href="rings.php"
            class="category-card"
        >

            <img
                src="images/rings.jpg"
                alt="ZAVELLA Rings"
                loading="lazy"
            >

            <div class="category-card-overlay">

                <div class="category-card-content">

                    <h3>Rings</h3>

                    <span>
                        Explore Collection →
                    </span>

                </div>

            </div>

        </a>


        <a
            href="earings.php"
            class="category-card"
        >

            <img
                src="images/earings.jpg"
                alt="ZAVELLA Earrings"
                loading="lazy"
            >

            <div class="category-card-overlay">

                <div class="category-card-content">

                    <h3>Earrings</h3>

                    <span>
                        Explore Collection →
                    </span>

                </div>

            </div>

        </a>


        <a
            href="bracelets.php"
            class="category-card"
        >

            <img
                src="images/bracelets.jpg"
                alt="ZAVELLA Bracelets"
                loading="lazy"
            >

            <div class="category-card-overlay">

                <div class="category-card-content">

                    <h3>Bracelets</h3>

                    <span>
                        Explore Collection →
                    </span>

                </div>

            </div>

        </a>

        <a
            href="necklaces.php"
            class="category-card"
        >

            <img
                src="images/necklace.jpg"
                alt="ZAVELLA necklaces"
                loading="lazy"
            >

            <div class="category-card-overlay">

                <div class="category-card-content">

                    <h3>necklaces</h3>

                    <span>
                        Explore Collection →
                    </span>

                </div>

            </div>

        </a>

    </div>

</section>


<!-- =====================================================
     BRAND STATEMENT
===================================================== -->

<section class="brand-statement">

    <div class="eyebrow">
        THE ZAVELLA STORY
    </div>

    <h2>
        Jewellery should feel as beautiful
        as the moment you wear it.
    </h2>

    <p>
        At ZAVELLA, we believe true luxury lives
        in the details. Every piece is selected
        to bring elegance, confidence and a little
        more sparkle to everyday life.
    </p>

    <a
        href="about.php"
        class="brand-link"
    >
        Discover Our Story →
    </a>

</section>


<!-- =====================================================
     NEWSLETTER
===================================================== -->

<section class="newsletter">

    <h2>
        Join The World Of Zavella
    </h2>

    <p>
        Be the first to discover new collections,
        exclusive pieces and special offers.
    </p>

    <form
        class="newsletter-form"
        onsubmit="subscribeNewsletter(event)"
    >

        <input
            type="email"
            placeholder="Your email address"
            required
        >

        <button type="submit">
            Subscribe
        </button>

    </form>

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

            <h4>Shop</h4>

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

            <h4>Information</h4>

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

            <h4>Connect</h4>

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
     WHATSAPP FLOAT
===================================================== -->

<a
    href="https://wa.me/<?= $whatsapp ?>"
    class="whatsapp-float"
    target="_blank"
    aria-label="WhatsApp ZAVELLA"
>
    ☎
</a>


<div class="toast"></div>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script src="script.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const slides = document.querySelectorAll(".hero-slide");
    const dots = document.querySelectorAll(".slider-dot");

    const previousButton =
        document.getElementById("sliderPrev");

    const nextButton =
        document.getElementById("sliderNext");

    const slideNumber =
        document.getElementById("slideNumber");

    const hero =
        document.getElementById("heroSlider");

    let currentSlide = 0;
    let autoSlide;


    function showSlide(index) {

        if (index < 0) {
            index = slides.length - 1;
        }

        if (index >= slides.length) {
            index = 0;
        }


        slides.forEach(function(slide) {
            slide.classList.remove("active");
        });


        dots.forEach(function(dot) {
            dot.classList.remove("active");
        });


        slides[index].classList.add("active");


        if (dots[index]) {
            dots[index].classList.add("active");
        }


        currentSlide = index;


        slideNumber.textContent =
            String(index + 1).padStart(2, "0")
            + " / "
            + String(slides.length).padStart(2, "0");
    }


    function nextSlide() {
        showSlide(currentSlide + 1);
    }


    function previousSlide() {
        showSlide(currentSlide - 1);
    }


    function startAutoSlide() {

        clearInterval(autoSlide);

        autoSlide = setInterval(function() {
            nextSlide();
        }, 5000);
    }


    nextButton.addEventListener("click", function() {

        nextSlide();
        startAutoSlide();

    });


    previousButton.addEventListener("click", function() {

        previousSlide();
        startAutoSlide();

    });


    dots.forEach(function(dot, index) {

        dot.addEventListener("click", function() {

            showSlide(index);
            startAutoSlide();

        });

    });


    hero.addEventListener("mouseenter", function() {
        clearInterval(autoSlide);
    });


    hero.addEventListener("mouseleave", function() {
        startAutoSlide();
    });


    let touchStartX = 0;


    hero.addEventListener(
        "touchstart",
        function(event) {

            touchStartX =
                event.changedTouches[0].screenX;

        },
        { passive: true }
    );


    hero.addEventListener(
        "touchend",
        function(event) {

            const touchEndX =
                event.changedTouches[0].screenX;

            const distance =
                touchEndX - touchStartX;


            if (Math.abs(distance) < 50) {
                return;
            }


            if (distance < 0) {
                nextSlide();
            } else {
                previousSlide();
            }


            startAutoSlide();

        },
        { passive: true }
    );


    showSlide(0);
    startAutoSlide();

});


/* Newsletter */

function subscribeNewsletter(event) {

    event.preventDefault();

    alert(
        "Thank you for joining the ZAVELLA family!"
    );

    event.target.reset();
}

</script>

</body>
</html>