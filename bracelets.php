<?php
/*
|--------------------------------------------------------------------------
| ZAVELLA - BRACELETS PAGE
|--------------------------------------------------------------------------
| WhatsApp ordering system
|--------------------------------------------------------------------------
*/

$whatsapp = "923237958455";

$products = [

    [
        "name" => "Golden Charm Bracelet",
        "price" => 3499,
        "image" => "images/bracelet-1.jpg",
        "description" => "Elegant golden bracelet designed for effortless everyday luxury."
    ],

    [
        "name" => "Pearl Glow Bracelet",
        "price" => 3999,
        "image" => "images/bracelet-2.jpg",
        "description" => "A delicate pearl-inspired bracelet for a graceful feminine look."
    ],

    [
        "name" => "Classic Chain Bracelet",
        "price" => 4299,
        "image" => "images/bracelet-3.jpg",
        "description" => "Minimal chain design that beautifully complements every outfit."
    ],

    [
        "name" => "Crystal Luxe Bracelet",
        "price" => 4599,
        "image" => "images/bracelet-4.jpg",
        "description" => "Sparkling crystal details created for special occasions."
    ],

    [
        "name" => "Elegant Cuff Bracelet",
        "price" => 4999,
        "image" => "images/bracelet-5.jpg",
        "description" => "A statement cuff bracelet with a sophisticated luxury finish."
    ],

    [
        "name" => "Rose Gold Bracelet",
        "price" => 3799,
        "image" => "images/bracelet-6.jpg",
        "description" => "Soft rose-gold inspired tones for a modern elegant appearance."
    ],

    [
        "name" => "Signature Bracelet",
        "price" => 5299,
        "image" => "images/bracelet-7.jpg",
        "description" => "A signature Zavella piece designed to stand out beautifully."
    ],

    [
        "name" => "Timeless Pearl Chain",
        "price" => 4499,
        "image" => "images/bracelet-8.jpg",
        "description" => "Classic pearl and chain styling with a timeless luxury feel."
    ]

];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bracelets | ZAVELLA Luxury Jewellery</title>

<meta
name="description"
content="Discover ZAVELLA's elegant collection of luxury bracelets."
>

<link rel="stylesheet" href="style.css">

<style>

/* =========================================================
   ZAVELLA BRACELETS PAGE
========================================================= */

body {
    margin: 0;
    background: #fffdf9;
    color: #111;
}

/* PAGE HERO */

.collection-hero {
    min-height: 48vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;

    background:
        linear-gradient(
            rgba(255,255,255,0.68),
            rgba(255,255,255,0.68)
        ),
        url("images/bracelet-banner.jpg");

    background-size: cover;
    background-position: center;

    padding: 80px 20px;
}

.collection-hero-content {
    max-width: 750px;
}

.collection-eyebrow {
    font-size: 12px;
    letter-spacing: 4px;
    font-weight: 600;
    margin-bottom: 18px;
    color: #111;
}

.collection-hero h1 {
    font-size: clamp(45px, 7vw, 82px);
    font-weight: 400;
    line-height: 1;
    margin: 0 0 25px;
    color: #111;
}

.collection-hero p {
    max-width: 600px;
    margin: auto;
    font-size: 16px;
    line-height: 1.8;
    color: #222;
}


/* PRODUCTS SECTION */

.collection-section {
    padding: 90px 6%;
}

.collection-heading {
    text-align: center;
    max-width: 650px;
    margin: 0 auto 55px;
}

.collection-heading h2 {
    font-size: clamp(34px, 5vw, 55px);
    font-weight: 400;
    margin: 0 0 15px;
    color: #111;
}

.collection-heading p {
    color: #333;
    line-height: 1.8;
}


/* PRODUCT GRID */

.products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 28px;
}


/* PRODUCT CARD */

.product-card {
    background: #fff;
    border: 1px solid #eee7df;
    overflow: hidden;
    transition: 0.35s ease;
}

.product-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.10);
}


/* IMAGE */

.product-image {
    position: relative;
    height: 390px;
    overflow: hidden;
    background: #f4f1ec;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.6s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.06);
}


/* BADGE */

.product-badge {
    position: absolute;
    top: 15px;
    left: 15px;

    background: #111;
    color: #fff;

    padding: 8px 13px;

    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}


/* PRODUCT DETAILS */

.product-info {
    padding: 23px 20px 25px;
}

.product-info h3 {
    margin: 0 0 9px;
    font-size: 19px;
    font-weight: 500;
    color: #111;
}

.product-description {
    font-size: 13px;
    line-height: 1.6;
    color: #555;
    min-height: 42px;
    margin-bottom: 14px;
}

.product-price {
    font-size: 18px;
    font-weight: 600;
    color: #111;
    margin-bottom: 18px;
}


/* WHATSAPP BUTTON */

.whatsapp-order {
    width: 100%;
    border: none;
    padding: 13px 18px;

    background: #111;
    color: #fff;

    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 13px;
    letter-spacing: 1px;

    transition: 0.3s ease;
}

.whatsapp-order:hover {
    background: #25D366;
    color: #fff;
    transform: translateY(-2px);
}


/* COLLECTION STATEMENT */

.collection-statement {
    padding: 100px 7%;
    text-align: center;
    background: #f4efe8;
}

.collection-statement h2 {
    max-width: 850px;
    margin: 0 auto 20px;

    font-size: clamp(34px, 5vw, 60px);
    font-weight: 400;
    line-height: 1.15;

    color: #111;
}

.collection-statement p {
    max-width: 650px;
    margin: auto;

    line-height: 1.9;
    color: #222;
}


/* RESPONSIVE */

@media (max-width: 1100px) {

    .products-grid {
        grid-template-columns: repeat(3, 1fr);
    }

}


@media (max-width: 800px) {

    .products-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .product-image {
        height: 350px;
    }

}


@media (max-width: 550px) {

    .collection-hero {
        min-height: 42vh;
    }

    .collection-section {
        padding: 65px 5%;
    }

    .products-grid {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .product-image {
        height: 420px;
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


<a
href="index.php"
class="logo"
>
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

<a
href="earings.php"
>
Earrings
</a>

<a
href="bracelets.php"
class="active"
>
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
class="header-action"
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

<section class="collection-hero">

<div class="collection-hero-content">

<div class="collection-eyebrow">
ZAVELLA COLLECTION
</div>

<h1>
Bracelets
</h1>

<p>
Delicate details, elegant silhouettes and timeless beauty.
Discover bracelets designed to add the perfect finishing
touch to every look.
</p>

</div>

</section>



<!-- =====================================================
     PRODUCTS
===================================================== -->

<section class="collection-section">


<div class="collection-heading">

<div class="collection-eyebrow">
EXPLORE THE COLLECTION
</div>

<h2>
Bracelets Made To Shine
</h2>

<p>
From delicate everyday pieces to statement designs,
discover a bracelet for every mood and every moment.
</p>

</div>



<div class="products-grid">


<?php foreach ($products as $index => $product): ?>

<div class="product-card">


<div class="product-image">

<?php if ($index < 3): ?>

<div class="product-badge">
Bestseller
</div>

<?php endif; ?>


<img
src="<?php echo htmlspecialchars($product['image']); ?>"
alt="<?php echo htmlspecialchars($product['name']); ?>"
loading="lazy"
onerror="this.src='images/bracelet-1.jpg';"
>

</div>



<div class="product-info">

<h3>
<?php echo htmlspecialchars($product['name']); ?>
</h3>


<div class="product-description">
<?php echo htmlspecialchars($product['description']); ?>
</div>


<div class="product-price">
Rs. <?php echo number_format($product['price']); ?>
</div>


<?php

$message =
"Hello ZAVELLA!%0A%0A" .
"I would like to order:%0A" .
$product['name'] . "%0A" .
"Price: Rs. " . number_format($product['price']) . "%0A%0A" .
"Please provide me with the order details.";

$whatsappLink =
"https://wa.me/" .
$whatsapp .
"?text=" .
$message;

?>


<a
href="<?php echo $whatsappLink; ?>"
target="_blank"
class="whatsapp-order"
>
Order on WhatsApp
</a>


</div>

</div>

<?php endforeach; ?>


</div>

</section>



<!-- =====================================================
     STATEMENT
===================================================== -->

<section class="collection-statement">

<div class="collection-eyebrow">
THE ZAVELLA TOUCH
</div>

<h2>
A little sparkle can change everything.
</h2>

<p>
Our bracelet collection is created for women who believe
that elegance lives in the details. Wear one piece alone
or layer your favourites to create your own signature style.
</p>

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

<a href="about.php">
Our Story
</a>

<a href="contact.php">
Contact
</a>

<a href="#">
Shipping & Returns
</a>

<a href="#">
Privacy Policy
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
href="https://wa.me/923237958455"
target="_blank"
>
WhatsApp
</a>

</div>


</div>



<div class="footer-bottom">

<span>
© 2026 ZAVELLA. All Rights Reserved.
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
href="https://wa.me/923237958455"
class="whatsapp-float"
target="_blank"
aria-label="WhatsApp ZAVELLA"
>
☎
</a>



<script src="script.js"></script>

</body>

</html>

