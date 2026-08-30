<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Earrings | Cofo Beans</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #fffaf5;
            color: #3b2418;
        }

        /* NAVBAR */
        header {
            background: #3b2418;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 15px rgba(0,0,0,0.15);
        }

        .logo {
            color: #f5c58b;
            font-size: 27px;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        nav a:hover,
        nav a.active {
            color: #f5c58b;
        }

        .cart {
            background: #f5c58b;
            color: #3b2418 !important;
            padding: 9px 16px;
            border-radius: 25px;
            font-weight: bold;
        }

        /* HERO */
        .hero {
            min-height: 330px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px 20px;
            background:
                linear-gradient(rgba(59,36,24,0.72), rgba(59,36,24,0.72)),
                url("images/earings.jpg") center/cover no-repeat;
        }

        .hero-content h1 {
            color: white;
            font-size: 50px;
            margin-bottom: 15px;
        }

        .hero-content p {
            color: #f5c58b;
            font-size: 18px;
            max-width: 650px;
            line-height: 1.7;
        }

        /* PRODUCTS */
        .products-section {
            padding: 70px 7%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title h2 {
            font-size: 38px;
            color: #3b2418;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #76594a;
            font-size: 16px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px;
        }

        .product-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(59,36,24,0.12);
            transition: 0.35s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(59,36,24,0.2);
        }

        .product-image {
            height: 270px;
            overflow: hidden;
            background: #f3e5d8;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.07);
        }

        .product-info {
            padding: 22px;
            text-align: center;
        }

        .product-info h3 {
            font-size: 20px;
            margin-bottom: 9px;
            color: #3b2418;
        }

        .product-info p {
            color: #80685b;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .price {
            display: block;
            font-size: 19px;
            font-weight: bold;
            color: #9a623f;
            margin-bottom: 17px;
        }

        .buy-btn {
            display: inline-block;
            border: none;
            background: #3b2418;
            color: white;
            padding: 11px 22px;
            border-radius: 25px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .buy-btn:hover {
            background: #9a623f;
        }

        /* CTA */
        .cta {
            margin: 10px 7% 70px;
            padding: 55px 30px;
            background: #3b2418;
            border-radius: 25px;
            text-align: center;
        }

        .cta h2 {
            color: white;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .cta p {
            color: #ead8c8;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .cta a {
            display: inline-block;
            background: #f5c58b;
            color: #3b2418;
            padding: 13px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
        }

        /* FOOTER */
        footer {
            background: #24150e;
            color: white;
            padding: 45px 7% 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 30px;
        }

        footer h3 {
            color: #f5c58b;
            margin-bottom: 15px;
        }

        footer p {
            color: #cdb9aa;
            line-height: 1.7;
            font-size: 14px;
        }

        footer ul {
            list-style: none;
        }

        footer ul li {
            margin-bottom: 9px;
        }

        footer ul li a {
            color: #cdb9aa;
            text-decoration: none;
            font-size: 14px;
        }

        footer ul li a:hover {
            color: #f5c58b;
        }

        .copyright {
            border-top: 1px solid rgba(255,255,255,0.12);
            padding-top: 18px;
            text-align: center;
            color: #9f8d80;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            nav {
                gap: 14px;
            }
        }

        @media (max-width: 650px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero-content h1 {
                font-size: 38px;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="index.php" class="logo">☕ Cofo Beans</a>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="bracelets.php">Bracelets</a>
        <a href="rings.php">Rings</a>
        <a href="earings.php" class="active">Earrings</a>
        <a href="necklace.php">Necklace</a>
        <a href="contact.php">Contact</a>
        <a href="checkout.php" class="cart">🛒 Cart</a>
    </nav>
</header>


<section class="hero">
    <div class="hero-content">
        <h1>Elegant Earrings</h1>
        <p>
            Discover beautiful earrings designed to add a graceful
            and stylish touch to every look.
        </p>
    </div>
</section>


<section class="products-section">

    <div class="section-title">
        <h2>Our Earrings Collection</h2>
        <p>Beautiful pieces carefully selected for your everyday and special moments.</p>
    </div>


    <div class="product-grid">

        <!-- PRODUCT 1 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings1.jpg" alt="Golden Earrings">
            </div>

            <div class="product-info">
                <h3>Golden Elegance</h3>
                <p>Classic golden earrings with a timeless elegant design.</p>
                <span class="price">Rs. 1,499</span>
                <a href="checkout.php?product=Golden%20Elegance&price=1499" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>


        <!-- PRODUCT 2 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings2.jpg" alt="Pearl Earrings">
            </div>

            <div class="product-info">
                <h3>Pearl Charm</h3>
                <p>Elegant pearl earrings perfect for a soft and classy look.</p>
                <span class="price">Rs. 1,799</span>
                <a href="checkout.php?product=Pearl%20Charm&price=1799" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>


        <!-- PRODUCT 3 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings3.jpg" alt="Floral Earrings">
            </div>

            <div class="product-info">
                <h3>Floral Beauty</h3>
                <p>Delicate floral-inspired earrings for a feminine style.</p>
                <span class="price">Rs. 1,299</span>
                <a href="checkout.php?product=Floral%20Beauty&price=1299" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>


        <!-- PRODUCT 4 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings4.jpg" alt="Crystal Earrings">
            </div>

            <div class="product-info">
                <h3>Crystal Shine</h3>
                <p>Beautiful crystal earrings that sparkle with every move.</p>
                <span class="price">Rs. 1,999</span>
                <a href="checkout.php?product=Crystal%20Shine&price=1999" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>


        <!-- PRODUCT 5 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings5.jpg" alt="Rose Gold Earrings">
            </div>

            <div class="product-info">
                <h3>Rose Gold Love</h3>
                <p>Stylish rose-gold earrings for modern everyday fashion.</p>
                <span class="price">Rs. 1,599</span>
                <a href="checkout.php?product=Rose%20Gold%20Love&price=1599" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>


        <!-- PRODUCT 6 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings6.jpg" alt="Minimal Earrings">
            </div>

            <div class="product-info">
                <h3>Minimal Chic</h3>
                <p>Simple and elegant earrings for a clean modern look.</p>
                <span class="price">Rs. 999</span>
                <a href="checkout.php?product=Minimal%20Chic&price=999" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>


        <!-- PRODUCT 7 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings7.jpg" alt="Statement Earrings">
            </div>

            <div class="product-info">
                <h3>Statement Glow</h3>
                <p>Bold statement earrings made to make your style stand out.</p>
                <span class="price">Rs. 2,199</span>
                <a href="checkout.php?product=Statement%20Glow&price=2199" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>


        <!-- PRODUCT 8 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/earings8.jpg" alt="Classic Earrings">
            </div>

            <div class="product-info">
                <h3>Classic Drops</h3>
                <p>Graceful drop earrings suitable for parties and occasions.</p>
                <span class="price">Rs. 1,699</span>
                <a href="checkout.php?product=Classic%20Drops&price=1699" class="buy-btn">
                    Buy Now
                </a>
            </div>
        </div>

    </div>
</section>


<section class="cta">
    <h2>Complete Your Look</h2>
    <p>
        Pair your favorite earrings with our beautiful bracelets,
        rings and necklaces.
    </p>

    <a href="necklace.php">Explore Necklace Collection</a>
</section>


<footer>

    <div class="footer-content">

        <div>
            <h3>Cofo Beans</h3>
            <p>
                Your destination for elegant and beautiful jewelry.
                We bring you carefully selected pieces made to
                complement your unique style.
            </p>
        </div>

        <div>
            <h3>Quick Links</h3>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="bracelets.php">Bracelets</a></li>
                <li><a href="rings.php">Rings</a></li>
                <li><a href="earings.php">Earrings</a></li>
                <li><a href="necklace.php">Necklace</a></li>
            </ul>
        </div>

        <div>
            <h3>Contact</h3>
            <p>
                📞 +92 323 7958455
            </p>

            <p>
                📧 info@cofobeans.com
            </p>
        </div>

    </div>

    <div class="copyright">
        © <?php echo date("Y"); ?> Cofo Beans. All Rights Reserved.
    </div>

</footer>

</body>
</html>