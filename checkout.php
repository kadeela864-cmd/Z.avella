```php
<?php

session_start();

/* =====================================================
   ZAVELLA CHECKOUT
   WHATSAPP ORDER SYSTEM
===================================================== */

/* Cart check */

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}


/* Calculate subtotal */

$subtotal = 0;

foreach ($cart as $item) {

    $price =
        (float)($item['price'] ?? 0);

    $quantity =
        (int)($item['quantity'] ?? 1);

    $subtotal +=
        $price * $quantity;
}


/* Delivery */

$delivery =
    ($subtotal >= 15000)
    ? 0
    : 250;


/* Grand total */

$grandTotal =
    $subtotal + $delivery;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Checkout | ZAVELLA
    </title>

    <meta
        name="description"
        content="Complete your ZAVELLA jewellery order."
    >

    <link
        rel="stylesheet"
        href="style.css"
    >


    <style>

        /* =====================================================
           CHECKOUT PAGE
        ===================================================== */

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            background: #fff;

            color: #111;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

        }


        .checkout-page {

            padding:
                80px 6%;

            min-height:
                70vh;

        }


        .checkout-heading {

            text-align: center;

            margin-bottom:
                55px;

        }


        .checkout-heading .eyebrow {

            font-size: 12px;

            letter-spacing: 4px;

            text-transform:
                uppercase;

            margin-bottom:
                15px;

            color: #111;

        }


        .checkout-heading h1 {

            margin: 0;

            font-size:
                clamp(
                    38px,
                    5vw,
                    64px
                );

            font-weight:
                400;

            color: #111;

        }


        .checkout-container {

            max-width:
                1150px;

            margin:
                auto;

            display:
                grid;

            grid-template-columns:
                1.2fr
                .8fr;

            gap:
                50px;

            align-items:
                start;

        }


        /* =====================================================
           FORM
        ===================================================== */

        .checkout-form-box {

            border:
                1px solid #ddd;

            padding:
                35px;

        }


        .checkout-form-box h2 {

            margin:
                0 0 30px;

            font-size:
                26px;

            font-weight:
                400;

            color:
                #111;

        }


        .form-group {

            margin-bottom:
                20px;

        }


        .form-group label {

            display:
                block;

            margin-bottom:
                8px;

            font-size:
                13px;

            font-weight:
                600;

            color:
                #111;

        }


        .form-group input,
        .form-group textarea,
        .form-group select {

            width:
                100%;

            padding:
                14px 15px;

            border:
                1px solid #aaa;

            background:
                #fff;

            color:
                #111;

            font-size:
                15px;

            outline:
                none;

            transition:
                .3s ease;

        }


        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {

            border-color:
                #111;

        }


        .form-group textarea {

            min-height:
                120px;

            resize:
                vertical;

        }


        .required {

            color:
                #b00020;

        }


        .whatsapp-order-btn {

            width:
                100%;

            border:
                1px solid #111;

            background:
                #111;

            color:
                #fff;

            padding:
                17px 25px;

            font-size:
                15px;

            cursor:
                pointer;

            transition:
                .3s ease;

            margin-top:
                10px;

        }


        .whatsapp-order-btn:hover {

            background:
                #fff;

            color:
                #111;

        }


        .whatsapp-note {

            margin-top:
                15px;

            font-size:
                13px;

            line-height:
                1.7;

            color:
                #555;

            text-align:
                center;

        }


        /* =====================================================
           ORDER SUMMARY
        ===================================================== */

        .order-summary {

            background:
                #f5f1eb;

            padding:
                32px;

        }


        .order-summary h2 {

            margin:
                0 0 25px;

            font-size:
                26px;

            font-weight:
                400;

            color:
                #111;

        }


        .summary-product {

            display:
                flex;

            align-items:
                center;

            gap:
                15px;

            padding:
                15px 0;

            border-bottom:
                1px solid #ddd;

        }


        .summary-product img {

            width:
                70px;

            height:
                80px;

            object-fit:
                cover;

        }


        .summary-product-info {

            flex:
                1;

        }


        .summary-product-name {

            font-size:
                15px;

            color:
                #111;

            margin-bottom:
                5px;

        }


        .summary-product-quantity {

            font-size:
                13px;

            color:
                #666;

        }


        .summary-product-price {

            font-size:
                14px;

            color:
                #111;

        }


        .summary-total-row {

            display:
                flex;

            justify-content:
                space-between;

            padding:
                11px 0;

            color:
                #111;

        }


        .summary-final {

            border-top:
                1px solid #222;

            margin-top:
                12px;

            padding-top:
                20px;

            font-size:
                20px;

            font-weight:
                600;

        }


        .secure-note {

            margin-top:
                25px;

            padding-top:
                20px;

            border-top:
                1px solid #ddd;

            font-size:
                13px;

            line-height:
                1.7;

            color:
                #555;

        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 850px) {

            .checkout-container {

                grid-template-columns:
                    1fr;

            }

        }


        @media (max-width: 600px) {

            .checkout-page {

                padding:
                    60px 5%;

            }

            .checkout-form-box,
            .order-summary {

                padding:
                    25px;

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
     CHECKOUT
===================================================== -->

<main class="checkout-page">


    <div class="checkout-heading">

        <div class="eyebrow">
            ZAVELLA
        </div>

        <h1>
            Complete Your Order
        </h1>

    </div>


    <div class="checkout-container">


        <!-- =================================================
             CUSTOMER FORM
        ================================================== -->

        <div class="checkout-form-box">

            <h2>
                Your Information
            </h2>


            <form
                id="checkoutForm"
                onsubmit="sendWhatsAppOrder(event)"
            >


                <div class="form-group">

                    <label>
                        Full Name
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="customerName"
                        placeholder="Enter your full name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        WhatsApp / Phone Number
                        <span class="required">*</span>
                    </label>

                    <input
                        type="tel"
                        id="customerPhone"
                        placeholder="03XXXXXXXXX"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        City
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="customerCity"
                        placeholder="Enter your city"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Complete Delivery Address
                        <span class="required">*</span>
                    </label>

                    <textarea
                        id="customerAddress"
                        placeholder="House number, street, area..."
                        required
                    ></textarea>

                </div>


                <div class="form-group">

                    <label>
                        Payment Method
                    </label>

                    <select id="paymentMethod">

                        <option value="Cash on Delivery">
                            Cash on Delivery
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="whatsapp-order-btn"
                >

                    Order on WhatsApp

                </button>


                <div class="whatsapp-note">

                    Your order details will open in WhatsApp.
                    Simply press <strong>Send</strong> to place your order.

                </div>


            </form>

        </div>


        <!-- =================================================
             ORDER SUMMARY
        ================================================== -->

        <div class="order-summary">

            <h2>
                Your Order
            </h2>


            <?php foreach ($cart as $item): ?>

                <?php

                $name =
                    htmlspecialchars(
                        $item['name'] ?? 'Jewellery'
                    );

                $image =
                    htmlspecialchars(
                        $item['image']
                        ?? 'images/ring-1.jpg'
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


                <div class="summary-product">

                    <img
                        src="<?= $image; ?>"
                        alt="<?= $name; ?>"
                    >


                    <div class="summary-product-info">

                        <div class="summary-product-name">

                            <?= $name; ?>

                        </div>


                        <div class="summary-product-quantity">

                            Quantity:
                            <?= $quantity; ?>

                        </div>

                    </div>


                    <div class="summary-product-price">

                        Rs.
                        <?= number_format($itemTotal); ?>

                    </div>

                </div>


            <?php endforeach; ?>


            <div style="margin-top:25px;">


                <div class="summary-total-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>

                        Rs.
                        <?= number_format($subtotal); ?>

                    </strong>

                </div>


                <div class="summary-total-row">

                    <span>
                        Delivery
                    </span>

                    <span>

                        <?php if ($delivery === 0): ?>

                            Complimentary

                        <?php else: ?>

                            Rs.
                            <?= number_format($delivery); ?>

                        <?php endif; ?>

                    </span>

                </div>


                <div class="summary-total-row summary-final">

                    <span>
                        Total
                    </span>

                    <strong>

                        Rs.
                        <?= number_format($grandTotal); ?>

                    </strong>

                </div>


            </div>


            <div class="secure-note">

                <strong>
                    WhatsApp Ordering
                </strong>

                <br>

                Your order will be sent directly to
                ZAVELLA through WhatsApp for confirmation.

            </div>

        </div>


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


<!-- =====================================================
     WHATSAPP ORDER SCRIPT
===================================================== -->

<script>

function sendWhatsAppOrder(event) {

    event.preventDefault();


    /* ---------------------------------------------
       CUSTOMER INFORMATION
    --------------------------------------------- */

    const name =
        document
            .getElementById("customerName")
            .value
            .trim();


    const phone =
        document
            .getElementById("customerPhone")
            .value
            .trim();


    const city =
        document
            .getElementById("customerCity")
            .value
            .trim();


    const address =
        document
            .getElementById("customerAddress")
            .value
            .trim();


    const payment =
        document
            .getElementById("paymentMethod")
            .value;


    /* ---------------------------------------------
       BASIC VALIDATION
    --------------------------------------------- */

    if (
        !name ||
        !phone ||
        !city ||
        !address
    ) {

        alert(
            "Please complete all required fields."
        );

        return;

    }


    /* ---------------------------------------------
       BUILD ORDER MESSAGE
    --------------------------------------------- */

    let message =
        "✨ *NEW ZAVELLA ORDER* ✨\n\n";


    message +=
        "*CUSTOMER DETAILS*\n";

    message +=
        "Name: " +
        name +
        "\n";

    message +=
        "Phone: " +
        phone +
        "\n";

    message +=
        "City: " +
        city +
        "\n";

    message +=
        "Address: " +
        address +
        "\n";

    message +=
        "Payment: " +
        payment +
        "\n\n";


    message +=
        "*ORDER DETAILS*\n";


    <?php foreach ($cart as $item): ?>

        <?php

        $jsName =
            htmlspecialchars(
                $item['name'] ?? 'Jewellery',
                ENT_QUOTES
            );

        $jsPrice =
            (float)(
                $item['price'] ?? 0
            );

        $jsQuantity =
            (int)(
                $item['quantity'] ?? 1
            );

        ?>

        message +=
            "• <?= $jsName; ?>";

        message +=
            " × <?= $jsQuantity; ?>";

        message +=
            " — Rs. <?= number_format($jsPrice * $jsQuantity); ?>\n";

    <?php endforeach; ?>


    message +=
        "\nSubtotal: Rs. <?= number_format($subtotal); ?>";


    message +=
        "\nDelivery: " +
        (
            <?= $delivery; ?> === 0
            ? "Complimentary"
            : "Rs. <?= number_format($delivery); ?>"
        );


    message +=
        "\n*TOTAL: Rs. <?= number_format($grandTotal); ?>*";


    message +=
        "\n\nPlease confirm my order. ❤️";


    /* ---------------------------------------------
       WHATSAPP NUMBER
    --------------------------------------------- */

    const whatsappNumber =
        "923237958455";


    /* ---------------------------------------------
       WHATSAPP URL
    --------------------------------------------- */

    const whatsappURL =
        "https://wa.me/" +
        whatsappNumber +
        "?text=" +
        encodeURIComponent(message);


    /* ---------------------------------------------
       OPEN WHATSAPP
    --------------------------------------------- */

    window.open(
        whatsappURL,
        "_blank"
    );

}

</script>


</body>

</html>
```
