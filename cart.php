<?php
session_start();

/*
|--------------------------------------------------------------------------
| ZAVELLA CART
|--------------------------------------------------------------------------
| Cart data session mein temporarily save hota hai.
| WhatsApp par order bhejne ke liye checkout.php use hoga.
|--------------------------------------------------------------------------
*/

$cart = $_SESSION['cart'] ?? [];

$total = 0;

foreach ($cart as $item) {
    $price = isset($item['price']) ? (float)$item['price'] : 0;
    $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 1;

    $total += $price * $quantity;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Shopping Bag | ZAVELLA</title>

    <meta
        name="description"
        content="Your ZAVELLA jewellery shopping bag."
    >

    <link rel="stylesheet" href="style.css">

    <style>

        /* =====================================================
           ZAVELLA CART PAGE
        ===================================================== */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #111;
            font-family: Arial, Helvetica, sans-serif;
        }

        .cart-page {
            padding: 80px 6%;
            min-height: 65vh;
        }

        .cart-title {
            text-align: center;
            margin-bottom: 55px;
        }

        .cart-title .eyebrow {
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 15px;
            color: #111;
        }

        .cart-title h1 {
            font-size: clamp(38px, 5vw, 64px);
            font-weight: 400;
            margin: 0;
            color: #111;
        }

        .cart-container {
            max-width: 1100px;
            margin: auto;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table th {
            text-align: left;
            padding: 18px 12px;
            border-bottom: 1px solid #222;
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #111;
        }

        .cart-table td {
            padding: 25px 12px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
            color: #111;
        }

        .cart-product {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .cart-product img {
            width: 90px;
            height: 105px;
            object-fit: cover;
            display: block;
        }

        .cart-product-name {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .cart-product-price {
            font-size: 14px;
            color: #555;
        }

        .quantity-box {
            display: inline-flex;
            align-items: center;
            border: 1px solid #aaa;
        }

        .quantity-box button {
            width: 34px;
            height: 34px;
            border: 0;
            background: #fff;
            cursor: pointer;
            font-size: 17px;
            color: #111;
        }

        .quantity-box span {
            min-width: 35px;
            text-align: center;
            font-size: 14px;
        }

        .remove-btn {
            border: 0;
            background: none;
            color: #111;
            text-decoration: underline;
            cursor: pointer;
            font-size: 13px;
        }

        .cart-summary {
            max-width: 450px;
            margin: 45px 0 0 auto;
            padding: 30px;
            background: #f5f1eb;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: #111;
        }

        .summary-total {
            border-top: 1px solid #222;
            margin-top: 15px;
            padding-top: 20px;
            font-size: 20px;
            font-weight: 600;
        }

        .checkout-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin-top: 25px;
            padding: 17px 25px;
            background: #111;
            color: #fff;
            text-decoration: none;
            border: 1px solid #111;
            transition: .3s ease;
        }

        .checkout-btn:hover {
            background: #fff;
            color: #111;
        }

        .continue-shopping {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #111;
            text-decoration: underline;
        }

        .empty-cart {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-cart h2 {
            font-size: 34px;
            font-weight: 400;
            margin-bottom: 15px;
            color: #111;
        }

        .empty-cart p {
            color: #555;
            margin-bottom: 30px;
        }

        .shop-btn {
            display: inline-block;
            padding: 15px 30px;
            background: #111;
            color: #fff;
            text-decoration: none;
        }

        @media (max-width: 700px) {

            .cart-page {
                padding: 60px 5%;
            }

            .cart-table thead {
                display: none;
            }

            .cart-table,
            .cart-table tbody,
            .cart-table tr,
            .cart-table td {
                display: block;
                width: 100%;
            }

            .cart-table tr {
                position: relative;
                padding: 20px 0;
                border-bottom: 1px solid #ddd;
            }

            .cart-table td {
                border: 0;
                padding: 8px 0;
            }

            .cart-product {
                padding-right: 40px;
            }

            .cart-product img {
                width: 80px;
                height: 95px;
            }

            .cart-summary {
                margin-top: 30px;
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

            <a href="rings.php">
                Rings
            </a>

            <a href="earings.php">
                Earrings
            </a>

            <a href="bracelets.php">
                Bracelets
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

                <span class="cart-count">
                    <?= count($cart); ?>
                </span>

            </a>

        </div>

    </div>

</header>


<!-- =====================================================
     CART
===================================================== -->

<main class="cart-page">

    <div class="cart-title">

        <div class="eyebrow">
            ZAVELLA
        </div>

        <h1>
            Your Shopping Bag
        </h1>

    </div>


    <div class="cart-container">

        <?php if (empty($cart)): ?>

            <div class="empty-cart">

                <h2>
                    Your bag is empty
                </h2>

                <p>
                    Discover something beautiful from our jewellery collection.
                </p>

                <a
                    href="shop.php"
                    class="shop-btn"
                >
                    Explore Jewellery
                </a>

            </div>

        <?php else: ?>


            <table class="cart-table">

                <thead>

                    <tr>

                        <th>
                            Product
                        </th>

                        <th>
                            Price
                        </th>

                        <th>
                            Quantity
                        </th>

                        <th>
                            Total
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($cart as $index => $item): ?>

                        <?php

                        $name =
                            htmlspecialchars(
                                $item['name'] ?? 'Jewellery'
                            );

                        $image =
                            htmlspecialchars(
                                $item['image'] ?? 'images/ring-1.jpg'
                            );

                        $price =
                            (float)(
                                $item['price'] ?? 0
                            );

                        $quantity =
                            (int)(
                                $item['quantity'] ?? 1
                            );

                        $itemTotal =
                            $price * $quantity;

                        ?>

                        <tr>

                            <td>

                                <div class="cart-product">

                                    <img
                                        src="<?= $image; ?>"
                                        alt="<?= $name; ?>"
                                    >

                                    <div>

                                        <div class="cart-product-name">
                                            <?= $name; ?>
                                        </div>

                                        <div class="cart-product-price">
                                            ZAVELLA Jewellery
                                        </div>

                                    </div>

                                </div>

                            </td>


                            <td>
                                Rs.
                                <?= number_format($price); ?>
                            </td>


                            <td>

                                <div class="quantity-box">

                                    <button
                                        type="button"
                                        onclick="updateQuantity(
                                            <?= $index; ?>,
                                            <?= $quantity - 1; ?>
                                        )"
                                    >
                                        −
                                    </button>

                                    <span>
                                        <?= $quantity; ?>
                                    </span>

                                    <button
                                        type="button"
                                        onclick="updateQuantity(
                                            <?= $index; ?>,
                                            <?= $quantity + 1; ?>
                                        )"
                                    >
                                        +
                                    </button>

                                </div>

                            </td>


                            <td>

                                Rs.
                                <?= number_format($itemTotal); ?>

                                <br>

                                <button
                                    type="button"
                                    class="remove-btn"
                                    onclick="removeItem(<?= $index; ?>)"
                                >
                                    Remove
                                </button>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>


            <!-- SUMMARY -->

            <div class="cart-summary">

                <div class="summary-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        Rs.
                        <?= number_format($total); ?>
                    </strong>

                </div>


                <div class="summary-row">

                    <span>
                        Delivery
                    </span>

                    <span>

                        <?php if ($total >= 15000): ?>

                            Complimentary

                        <?php else: ?>

                            Rs. 250

                        <?php endif; ?>

                    </span>

                </div>


                <?php

                $delivery =
                    ($total >= 15000)
                    ? 0
                    : 250;

                $grandTotal =
                    $total + $delivery;

                ?>


                <div class="summary-row summary-total">

                    <span>
                        Total
                    </span>

                    <strong>
                        Rs.
                        <?= number_format($grandTotal); ?>
                    </strong>

                </div>


                <a
                    href="checkout.php"
                    class="checkout-btn"
                >
                    Continue to Checkout
                </a>


                <a
                    href="shop.php"
                    class="continue-shopping"
                >
                    Continue Shopping
                </a>

            </div>


        <?php endif; ?>

    </div>

</main>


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
     WHATSAPP
===================================================== -->

<a
    href="https://wa.me/923237958455"
    class="whatsapp-float"
    target="_blank"
    aria-label="WhatsApp ZAVELLA"
>
    ☎
</a>


<script>

function updateQuantity(index, quantity) {

    if (quantity < 1) {
        quantity = 1;
    }

    window.location.href =
        "cart.php?action=update&index=" +
        index +
        "&quantity=" +
        quantity;
}


function removeItem(index) {

    const confirmed =
        confirm(
            "Remove this item from your bag?"
        );

    if (!confirmed) {
        return;
    }

    window.location.href =
        "cart.php?action=remove&index=" +
        index;
}

</script>


</body>

</html>

