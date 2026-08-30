<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Necklaces | Cofo Beans</title>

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
            gap: 22px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;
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
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 50px 20px;

            background:
                linear-gradient(
                    rgba(59,36,24,0.72),
                    rgba(59,36,24,0.72)
                ),
                url("images/model-5") center/cover no-repeat;
        }

        .hero-content h1 {
            color: white;
            font-size: 52px;
            margin-bottom: 15px;
        }

        .hero-content p {
            color: #f5c58b;
            font-size: 18px;
            max-width: 700px;
            line-height: 1.7;
        }

        /* SECTION */
        .products-section {
            padding: 75px 7%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title h2 {
            font-size: 38px;
            color: #3b2418;
            margin-bottom: 12px;
        }

        .section-title p {
            color: #76594a;
            font-size: 16px;
        }

        /* PRODUCT GRID */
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
            box-shadow: 0 16px 35px rgba(59,36,24,0.20);
        }

        .product-image {
            height: 285px;
            background: #f3e5d8;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: 0.4s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.07);
        }

        .product-info {
            padding: 23px;
            text-align: center;
        }

        .product-info h3 {
            font-size: 20px;
            color: #3b2418;
            margin-bottom: 10px;
        }

        .product-info p {
            color: #80685b;
            font-size: 14px;
            line-height: 1.6;
            min-height: 45px;
            margin-bottom: 15px;
        }

        .price {
            display: block;
            color: #9a623f;
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 17px;
        }

        .buy-btn {
            display: inline-block;
            padding: 11px 24px;
            background: #3b2418;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .buy-btn:hover {
            background: #9a623f;
        }

        /* CTA */
        .cta {
            margin: 0 7% 70px;
            padding: 55px 30px;
            background: #3b2418;
            border-radius: 25px;
            text-align: center;
        }

        .cta h2 {
            color: white;
            font-size: 33px;
            margin-bottom: 13px;
        }

        .cta p {
            color: #ead8c8;
            max-width: 650px;
            margin: 0 auto 25px;
            line-height: 1.7;
        }

        .cta a {
            display: inline-block;
            background: #f5c58b;
            color: #3b2418;
            padding: 13px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .cta a:hover {
            background: white;
        }

        /* FOOTER */
        footer {
            background: #24150e;
            color: white;
            padding: 50px 7% 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 45px;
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
            transition: 0.3s;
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
        @media (max-width: 1050px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav {
                gap: 12px;
            }

            .hero-content h1 {
                font-size: 40px;
            }

            .hero-content p {
                font-size: 16px;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<header>

    <a href="index.php" class="logo">
        ☕ Cofo Beans
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="bracelets.php">Bracelets</a>
        <a href="rings.php">Rings</a>
        <a href="earings.php">Earrings</a>
        <a href="necklace.php" class="active">Necklace</a>
        <a href="contact.php">Contact</a>
        <a href="checkout.php" class="cart">🛒 Cart</a>
    </nav>

</header>


<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <h1>Beautiful Necklaces</h1>

        <p>
            Discover elegant necklaces designed to complete
            your look with timeless beauty and style.
        </p>

    </div>

</section>


<!-- PRODUCTS -->
<section class="products-section">

    <div class="section-title">

        <h2>Our Necklace Collection</h2>

        <p>
            Find the perfect necklace for everyday elegance,
            parties and special occasions.
        </p>

    </div>


    <div class="product-grid">


        <!-- PRODUCT 1 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace1.jpg"
                     alt="Golden Classic Necklace">
            </div>

            <div class="product-info">

                <h3>Golden Classic</h3>

                <p>
                    A timeless golden necklace with
                    a graceful and elegant design.
                </p>

                <span class="price">Rs. 2,499</span>

                <a href="checkout.php?product=Golden%20Classic&price=2499"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>


        <!-- PRODUCT 2 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace2.jpg"
                     alt="Pearl Necklace">
            </div>

            <div class="product-info">

                <h3>Pearl Elegance</h3>

                <p>
                    Sophisticated pearl necklace
                    for a soft and classy appearance.
                </p>

                <span class="price">Rs. 2,799</span>

                <a href="checkout.php?product=Pearl%20Elegance&price=2799"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>


        <!-- PRODUCT 3 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace3.jpg"
                     alt="Heart Necklace">
            </div>

            <div class="product-info">

                <h3>Heart Pendant</h3>

                <p>
                    A beautiful heart pendant necklace
                    made for romantic and elegant looks.
                </p>

                <span class="price">Rs. 1,999</span>

                <a href="checkout.php?product=Heart%20Pendant&price=1999"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>


        <!-- PRODUCT 4 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace4.jpg"
                     alt="Crystal Necklace">
            </div>

            <div class="product-info">

                <h3>Crystal Shine</h3>

                <p>
                    Sparkling crystal necklace that
                    adds glamour to every outfit.
                </p>

                <span class="price">Rs. 2,999</span>

                <a href="checkout.php?product=Crystal%20Shine&price=2999"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>


        <!-- PRODUCT 5 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace5.jpg"
                     alt="Rose Gold Necklace">
            </div>

            <div class="product-info">

                <h3>Rose Gold Beauty</h3>

                <p>
                    Modern rose-gold necklace designed
                    for a stylish everyday look.
                </p>

                <span class="price">Rs. 2,399</span>

                <a href="checkout.php?product=Rose%20Gold%20Beauty&price=2399"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>


        <!-- PRODUCT 6 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace6.jpg"
                     alt="Minimal Necklace">
            </div>

            <div class="product-info">

                <h3>Minimal Charm</h3>

                <p>
                    Simple and delicate necklace
                    perfect for everyday wear.
                </p>

                <span class="price">Rs. 1,799</span>

                <a href="checkout.php?product=Minimal%20Charm&price=1799"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>


        <!-- PRODUCT 7 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace7.jpg"
                     alt="Statement Necklace">
            </div>

            <div class="product-info">

                <h3>Statement Glow</h3>

                <p>
                    A bold statement necklace created
                    for unforgettable occasions.
                </p>

                <span class="price">Rs. 3,199</span>

                <a href="checkout.php?product=Statement%20Glow&price=3199"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>


        <!-- PRODUCT 8 -->
        <div class="product-card">

            <div class="product-image">
                <img src="images/necklace8.jpg"
                     alt="Layered Necklace">
            </div>

            <div class="product-info">

                <h3>Layered Luxury</h3>

                <p>
                    Trendy layered necklace for a
                    fashionable and sophisticated style.
                </p>

                <span class="price">Rs. 2,699</span>

                <a href="checkout.php?product=Layered%20Luxury&price=2699"
                   class="buy-btn">
                    Buy Now
                </a>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="cta">

    <h2>Complete Your Jewelry Collection</h2>

    <p>
        Love this collection? Explore our beautiful earrings,
        rings and bracelets to create your perfect combination.
    </p>

    <a href="earings.php">
        Explore Earrings
    </a>

</section>


<!-- FOOTER -->
<footer>

    <div class="footer-content">

        <div>

            <h3>Cofo Beans</h3>

            <p>
                Your destination for elegant and beautiful jewelry.
                Discover carefully selected pieces designed to
                complement your unique style.
            </p>

        </div>


        <div>

            <h3>Quick Links</h3>

            <ul>
                <li>
                    <a href="index.php">Home</a>
                </li>

                <li>
                    <a href="about.php">About Us</a>
                </li>

                <li>
                    <a href="bracelets.php">Bracelets</a>
                </li>

                <li>
                    <a href="rings.php">Rings</a>
                </li>

                <li>
                    <a href="earings.php">Earrings</a>
                </li>

                <li>
                    <a href="necklace.php">Necklace</a>
                </li>
            </ul>

        </div>


        <div>

            <h3>Contact</h3>

            <p>📞 +92 323 7958455</p>

            <p>📧 info@cofobeans.com</p>

        </div>

    </div>


    <div class="copyright">

        © <?php echo date("Y"); ?> Cofo Beans.
        All Rights Reserved.

    </div>

</footer>

</body>
</html>