
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>طلبك | كوكب الشرق</title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --coffee: #4a2412;
            --dark: #321609;
            --brown: #693717;
            --caramel: #b8793d;
            --gold: #d9a45e;
            --cream: #fff0d9;
            --light: #fce3c0;
            --background: #f8dfbd;
            --text: #452515;
            --muted: #87664d;
            --white: #fffaf2;
            --shadow: 0 12px 30px rgba(74, 36, 18, .13);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Cairo', Tahoma, Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        button,
        input,
        textarea {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        /* ================= HEADER ================= */

        .header {
            min-height: 95px;
            padding: 15px 5%;
            background:
                radial-gradient(circle at 15% 20%, rgba(190, 126, 64, .22), transparent 25%),
                linear-gradient(110deg, #3b1b0c, #633317, #3b1b0c);
            color: var(--cream);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 5;
            box-shadow: 0 5px 20px rgba(45, 20, 8, .25);
        }

        .header::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 20px;
            background: var(--background);
            border-radius: 50% 50% 0 0;
            z-index: -1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-icon {
            width: 62px;
            height: 62px;
            border: 2px solid var(--gold);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 35px;
            color: var(--gold);
            background: rgba(255, 255, 255, .05);
            box-shadow: 0 0 20px rgba(217, 164, 94, .15);
        }

        .brand-name {
            font-size: 30px;
            font-weight: 900;
            color: var(--cream);
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand-name span {
            color: var(--gold);
        }

        .header-text {
            color: #f5dfc4;
            font-size: 16px;
            font-weight: 700;
        }

        .header-text span {
            color: var(--gold);
            font-size: 22px;
            margin-left: 7px;
        }

        /* ================= HERO ================= */

        .hero {
            position: relative;
            min-height: 330px;
            margin: 0;
            padding: 55px 7%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background:
                radial-gradient(ellipse at 15% 50%, rgba(190, 115, 50, .3), transparent 35%),
                radial-gradient(ellipse at 85% 30%, rgba(218, 164, 94, .2), transparent 30%),
                linear-gradient(110deg, #48210e, #713c1c 48%, #3c1c0d);
            color: var(--cream);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            border: 1px solid rgba(255, 221, 173, .12);
            border-radius: 50%;
            top: -260px;
            right: -80px;
            box-shadow:
                0 0 0 25px rgba(255, 221, 173, .025),
                0 0 0 50px rgba(255, 221, 173, .025);
        }

        .hero::after {
            content: "☕";
            position: absolute;
            left: 7%;
            bottom: 15px;
            font-size: 100px;
            opacity: .12;
            transform: rotate(-15deg);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .hero-small {
            color: var(--gold);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .hero h1 {
            font-size: clamp(35px, 5vw, 58px);
            line-height: 1.5;
            font-weight: 900;
            color: #ffe5bd;
            text-shadow: 0 5px 15px rgba(0, 0, 0, .3);
        }

        .hero-line {
            width: 180px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 10px auto 17px;
            border-radius: 50%;
        }

        .hero-description {
            display: inline-block;
            background: linear-gradient(100deg, #eab878, #ffe0ae);
            color: #4a2412;
            padding: 10px 30px;
            border-radius: 40px;
            font-size: 17px;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .2);
        }

        .hero-cup {
            position: absolute;
            left: 9%;
            bottom: 12px;
            width: 180px;
            height: 155px;
            z-index: 2;
            animation: cupFloat 4s ease-in-out infinite;
        }

        .cup-body {
            position: absolute;
            width: 125px;
            height: 85px;
            bottom: 20px;
            left: 13px;
            border-radius: 12px 12px 48px 48px;
            background: linear-gradient(100deg, #c58b52, #fff0d8 35%, #e7bd8c 75%, #fff0d8);
            border: 4px solid #f8d9b2;
            box-shadow: inset -10px -8px 15px rgba(89, 46, 17, .2), 0 13px 15px rgba(0, 0, 0, .25);
            z-index: 2;
        }

        .cup-body::before {
            content: "";
            position: absolute;
            width: 40px;
            height: 45px;
            border: 8px solid #f5d5ad;
            border-right: 0;
            border-radius: 50% 0 0 50%;
            left: -34px;
            top: 10px;
        }

        .cup-body::after {
            content: "☕";
            position: absolute;
            left: 0;
            right: 0;
            top: 18px;
            text-align: center;
            color: #6c391b;
            font-size: 28px;
        }

        .cup-saucer {
            position: absolute;
            width: 165px;
            height: 18px;
            bottom: 12px;
            left: 0;
            border-radius: 50%;
            background: linear-gradient(#fff0d8, #c58b52);
            box-shadow: 0 7px 10px rgba(0, 0, 0, .3);
            z-index: 1;
        }

        .coffee-stream {
            position: absolute;
            width: 8px;
            height: 95px;
            top: -65px;
            left: 78px;
            border-radius: 50%;
            background: linear-gradient(90deg, #6b2e0c, #d68c3e, #5b260b);
            transform: rotate(10deg);
            transform-origin: bottom;
            animation: pourCoffee 2s ease-in-out infinite;
            z-index: 3;
        }

        .coffee-stream::after {
            content: "";
            position: absolute;
            bottom: -6px;
            left: -4px;
            width: 16px;
            height: 16px;
            background: #9c5422;
            border-radius: 50%;
        }

        .steam {
            position: absolute;
            bottom: 110px;
            left: 62px;
            width: 18px;
            height: 45px;
            border-left: 4px solid rgba(255, 239, 219, .65);
            border-radius: 50%;
            filter: blur(2px);
            animation: steam 2.5s ease-in-out infinite;
        }

        .steam.two {
            left: 90px;
            animation-delay: .7s;
        }

        .steam.three {
            left: 115px;
            animation-delay: 1.2s;
        }

        .hero-beans {
            position: absolute;
            right: 10%;
            bottom: 18px;
            font-size: 30px;
            color: #e3a35d;
            opacity: .8;
            animation: beansFloat 3s ease-in-out infinite;
        }

        /* ================= PAGE LAYOUT ================= */

        .container {
            width: min(1500px, 94%);
            margin: 28px auto 55px;
        }

        .order-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 350px;
            gap: 25px;
            align-items: start;
        }

        .catalog {
            min-width: 0;
        }

        /* ================= TABLE NUMBER ================= */

        .table-box {
            background: linear-gradient(110deg, #fff0d9, #f8d9b0);
            border: 1px solid rgba(160, 100, 48, .2);
            border-radius: 22px;
            padding: 18px 22px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: var(--shadow);
        }

        .table-icon {
            width: 55px;
            height: 55px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: var(--coffee);
            color: #ffe3b8;
            font-size: 25px;
        }

        .table-field {
            flex: 1;
        }

        .table-box label {
            display: block;
            font-size: 15px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .table-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e7c49b;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            background: rgba(255, 255, 255, .65);
            color: var(--coffee);
            transition: .25s;
        }

        .table-input:focus {
            border-color: var(--caramel);
            background: white;
            box-shadow: 0 0 0 4px rgba(184, 121, 61, .1);
        }

        /* ================= SECTION HEADING ================= */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 10px 0 22px;
        }

        .section-heading::before,
        .section-heading::after {
            content: "";
            height: 1px;
            flex: 1;
            background: linear-gradient(90deg, transparent, #bb854d);
        }

        .section-heading span {
            color: var(--brown);
            font-size: 20px;
            font-weight: 900;
            white-space: nowrap;
        }

        .coffee-decoration {
            color: #a56b37;
            font-size: 21px;
        }

        /* ================= CATEGORIES ================= */

        .category {
            margin-bottom: 38px;
            scroll-margin-top: 20px;
        }

        .category-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            color: var(--coffee);
            margin-bottom: 17px;
            font-weight: 900;
        }

        .category-title::before {
            content: "☕";
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #f2d2a7;
            border-radius: 50%;
            font-size: 20px;
            box-shadow: 0 4px 10px rgba(74, 36, 18, .1);
        }

        .category-title::after {
            content: "";
            height: 2px;
            width: 55px;
            background: linear-gradient(90deg, #d9a45e, transparent);
            border-radius: 10px;
        }

        /* ================= PRODUCTS ================= */

        .products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .product {
            background: linear-gradient(145deg, #fffaf1, #ffe8ca);
            border: 1px solid rgba(180, 119, 61, .2);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(74, 36, 18, .11);
            transition: transform .3s ease, box-shadow .3s ease;
            position: relative;
        }

        .product:hover {
            transform: translateY(-8px);
            box-shadow: 0 17px 30px rgba(74, 36, 18, .19);
        }

        .product-image {
            height: 185px;
            background: linear-gradient(140deg, #e6c197, #a56b37);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            border: 6px solid #fff5e6;
            border-bottom: 0;
            border-radius: 20px 20px 12px 12px;
        }

        .product-image::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 60%, rgba(52, 25, 10, .2));
            pointer-events: none;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .product:hover .product-image img {
            transform: scale(1.08);
        }

        .no-image {
            font-size: 65px;
            opacity: .7;
        }

        .product-content {
            padding: 15px 16px 18px;
            text-align: center;
        }

        .product-name {
            font-size: 18px;
            font-weight: 900;
            color: var(--coffee);
            margin-bottom: 5px;
        }

        .product-description {
            color: #86664e;
            font-size: 13px;
            line-height: 1.8;
            min-height: 45px;
            margin-bottom: 8px;
        }

        .product-bottom {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 11px;
        }

        .price {
            font-weight: 900;
            color: #a35e25;
            font-size: 19px;
            white-space: nowrap;
        }

        .add-button {
            width: 90%;
            border: none;
            background: linear-gradient(110deg, #6a3215, #3c1b0b);
            color: #fff0d9;
            padding: 11px 15px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 900;
            font-size: 15px;
            box-shadow: 0 5px 12px rgba(74, 36, 18, .18);
            transition: .25s;
        }

        .add-button:hover {
            background: linear-gradient(110deg, #d49a57, #a76a30);
            color: white;
            transform: scale(1.04);
        }

        /* ================= CART ================= */

        .cart {
            background: linear-gradient(150deg, #fff4e3, #ffe5c2);
            border: 1px solid rgba(173, 111, 53, .25);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 13px 30px rgba(74, 36, 18, .17);
            position: sticky;
            top: 18px;
        }

        .cart-title {
            font-size: 23px;
            font-weight: 900;
            text-align: center;
            padding: 17px;
            color: #fff0d9;
            background: linear-gradient(100deg, #693416, #3b1a0a);
        }

        .cart-content {
            padding: 20px;
        }

        .empty-cart {
            color: #87664d;
            text-align: center;
            padding: 30px 10px;
            font-size: 14px;
            line-height: 2;
        }

        .empty-icon {
            font-size: 65px;
            display: block;
            opacity: .55;
            margin-bottom: 8px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 13px 0;
            border-bottom: 1px solid #ead0ae;
            flex-wrap: wrap;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-info {
            flex: 1;
            min-width: 100px;
        }

        .cart-item-name {
            font-weight: 900;
            color: var(--coffee);
            margin-bottom: 4px;
            font-size: 14px;
        }

        .cart-item-price {
            color: #87664d;
            font-size: 12px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .quantity-controls button {
            width: 27px;
            height: 27px;
            border: none;
            border-radius: 50%;
            background: #e8c69d;
            color: var(--coffee);
            cursor: pointer;
            font-size: 17px;
            font-weight: bold;
            transition: .2s;
        }

        .quantity-controls button:hover {
            background: var(--coffee);
            color: white;
        }

        .quantity {
            min-width: 18px;
            text-align: center;
            font-weight: 900;
        }

        .remove-button {
            border: none;
            background: transparent;
            color: #a33a3a;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .notes-label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: 900;
            color: var(--coffee);
            font-size: 14px;
        }

        .notes {
            width: 100%;
            min-height: 85px;
            padding: 13px;
            border: 1px solid #e5c59e;
            border-radius: 14px;
            resize: vertical;
            outline: none;
            background: rgba(255, 255, 255, .55);
            color: var(--coffee);
            font-size: 13px;
            transition: .2s;
        }

        .notes:focus {
            border-color: var(--caramel);
            background: white;
            box-shadow: 0 0 0 4px rgba(184, 121, 61, .1);
        }

        .cart-footer {
            border-top: 1px solid #e6c8a4;
            margin-top: 18px;
            padding-top: 18px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 19px;
            font-weight: 900;
            color: var(--coffee);
            margin-bottom: 17px;
        }

        .confirm-button {
            width: 100%;
            border: none;
            background: linear-gradient(100deg, #693416, #3b1a0a);
            color: #fff0d9;
            padding: 15px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 7px 15px rgba(74, 36, 18, .2);
            transition: .25s;
        }

        .confirm-button:hover:not(:disabled) {
            background: linear-gradient(100deg, #d49a57, #a76a30);
            transform: translateY(-2px);
        }

        .confirm-button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .hidden-inputs {
            display: none;
        }

        /* ================= FOOTER ================= */

        .footer {
            position: relative;
            margin-top: 65px;
            padding: 35px 6% 25px;
            background:
                radial-gradient(circle at 20% 0%, rgba(180, 119, 61, .2), transparent 25%),
                linear-gradient(110deg, #351708, #633116, #351708);
            color: #f9dfbd;
            text-align: center;
            overflow: hidden;
        }

        .footer::before {
            content: "";
            position: absolute;
            top: -20px;
            left: -5%;
            width: 110%;
            height: 35px;
            background: var(--background);
            border-radius: 50%;
        }

        .footer-title {
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 8px;
            color: #ffe3b8;
        }

        .footer-text {
            font-size: 13px;
            color: #e5c49e;
        }

        .footer-beans {
            position: absolute;
            font-size: 28px;
            color: #d6a05e;
            opacity: .7;
            animation: beansFloat 4s ease-in-out infinite;
        }

        .footer-beans.left {
            left: 7%;
            bottom: 20px;
        }

        .footer-beans.right {
            right: 7%;
            top: 25px;
        }

        /* ================= ERROR ================= */

        .error-box {
            background: #fbe8e8;
            color: #a33a3a;
            padding: 15px 20px;
            border-radius: 13px;
            margin-bottom: 20px;
            border: 1px solid #e8baba;
        }

        /* ================= ANIMATIONS ================= */

        @keyframes cupFloat {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes pourCoffee {
            0%, 100% {
                transform: rotate(8deg) scaleY(.8);
                opacity: .7;
            }

            50% {
                transform: rotate(13deg) scaleY(1.1);
                opacity: 1;
            }
        }

        @keyframes steam {
            0% {
                transform: translateY(10px) scale(.7);
                opacity: 0;
            }

            50% {
                opacity: .8;
            }

            100% {
                transform: translateY(-35px) scale(1.2);
                opacity: 0;
            }
        }

        @keyframes beansFloat {
            0%, 100% {
                transform: translateY(0) rotate(-8deg);
            }

            50% {
                transform: translateY(-8px) rotate(8deg);
            }
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 1100px) {
            .order-layout {
                grid-template-columns: minmax(0, 1fr) 310px;
                gap: 18px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero-cup {
                left: 3%;
                transform: scale(.85);
            }
        }

        @media (max-width: 800px) {
            .order-layout {
                grid-template-columns: 1fr;
            }

            .cart {
                position: static;
                grid-row: 1;
                margin-bottom: 25px;
            }

            .catalog {
                grid-row: 2;
            }

            .hero-cup {
                opacity: .25;
                left: -10px;
            }

            .hero-beans {
                opacity: .3;
            }
        }

        @media (max-width: 600px) {
            .header {
                flex-direction: column;
                text-align: center;
                padding: 18px 5%;
                gap: 10px;
            }

            .brand-name {
                font-size: 25px;
            }

            .header-text {
                font-size: 13px;
            }

            .hero {
                min-height: 280px;
                padding: 45px 5%;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-description {
                font-size: 13px;
                padding: 9px 17px;
            }

            .hero-cup {
                transform: scale(.65);
                transform-origin: bottom left;
                left: -30px;
                opacity: .2;
            }

            .container {
                width: 94%;
                margin-top: 20px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-image {
                height: 145px;
            }

            .product-content {
                padding: 12px 9px 14px;
            }

            .product-name {
                font-size: 15px;
            }

            .product-description {
                font-size: 11px;
                min-height: 43px;
            }

            .price {
                font-size: 16px;
            }

            .add-button {
                width: 100%;
                font-size: 13px;
                padding: 9px;
            }

            .table-box {
                padding: 14px;
                gap: 12px;
            }

            .table-icon {
                width: 45px;
                height: 45px;
            }

            .category-title {
                font-size: 19px;
            }

            .cart-content {
                padding: 15px;
            }

            .total {
                font-size: 17px;
            }
        }

        @media (max-width: 360px) {
            .products {
                grid-template-columns: 1fr;
            }

            .product-image {
                height: 190px;
            }
        }

    </style>
</head>

<body>

<header class="header">

    <div class="brand">

        <div class="brand-icon">☕</div>

        <a href="{{ route('about') }}" class="brand-name">
            كوكب <span>الشرق</span>
        </a>

    </div>

    <div class="header-text">
        <span>☕</span>
        أهلاً بك، اختر طلبك واستمتع بوقتك
    </div>

</header>


<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-small">
            أهلاً بك في عالم القهوة
        </div>

        <h1>منيو كوكب الشرق</h1>

        <div class="hero-line"></div>

        <p class="hero-description">
            قهوة بطعم مختلف ... وأجواء أجمل
        </p>

    </div>


    <div class="hero-cup">

        <div class="coffee-stream"></div>

        <div class="steam"></div>
        <div class="steam two"></div>
        <div class="steam three"></div>

        <div class="cup-body"></div>
        <div class="cup-saucer"></div>

    </div>

    <div class="hero-beans">
        ☕　✦　☕
    </div>

</section>


<main class="container">

    @if ($errors->any())

        <div class="error-box">

            @foreach ($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    <form
        action="{{ route('customer.order.store') }}"
        method="POST"
        id="order-form"
    >

        @csrf

        <input
            type="hidden"
            name="table_number"
            id="table_number_hidden"
        >

        <div id="items-container"></div>


        <div class="order-layout">

            <!-- ================= PRODUCTS AREA ================= -->

            <section class="catalog">

                <div class="table-box">

                    <div class="table-icon">
                        🪑
                    </div>

                    <div class="table-field">

                        <label for="table_number">
                            رقم الطاولة
                        </label>

                        <input
                            type="number"
                            id="table_number"
                            class="table-input"
                            min="1"
                            placeholder="اكتب رقم الطاولة ..."
                        >

                    </div>

                </div>


                <div class="section-heading">

                    <span>
                        اكتشف قائمة كوكب الشرق
                    </span>

                    <div class="coffee-decoration">☕</div>

                </div>


                @forelse ($categories as $category)

                    @if ($category->products->count())

                        <section class="category">

                            <h2 class="category-title">
                                {{ $category->name }}
                            </h2>

                            <div class="products">

                                @foreach ($category->products as $product)

                                    <article
                                        class="product"
                                        data-product-id="{{ $product->id }}"
                                        data-product-name="{{ $product->name }}"
                                        data-product-price="{{ $product->selling_price }}"
                                    >

                                        <div class="product-image">

                                            @if ($product->image)

                                                <img
                                                    src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}"
                                                >

                                            @else

                                                <div class="no-image">
                                                    ☕
                                                </div>

                                            @endif

                                        </div>


                                        <div class="product-content">

                                            <div class="product-name">
                                                {{ $product->name }}
                                            </div>

                                            <div class="product-description">
                                                {{ $product->description ?: 'منتج مميز من كوكب الشرق.' }}
                                            </div>


                                            <div class="product-bottom">

                                                <div class="price">

                                                    {{ number_format($product->selling_price, 2) }}
                                                    جنيه

                                                </div>


                                                <button
                                                    type="button"
                                                    class="add-button"
                                                    onclick="addToCart(
                                                        {{ $product->id }},
                                                        @js($product->name),
                                                        {{ $product->selling_price }}
                                                    )"
                                                >
                                                    إضافة　⊕
                                                </button>

                                            </div>

                                        </div>

                                    </article>

                                @endforeach

                            </div>

                        </section>

                    @endif

                @empty

                    <div class="empty-cart">
                        لا توجد منتجات متاحة حاليًا.
                    </div>

                @endforelse

            </section>


            <!-- ================= CART AREA ================= -->

            <aside class="cart">

                <h2 class="cart-title">
                    🛒 طلبك
                </h2>

                <div class="cart-content">

                    <div id="cart-items">

                        <div class="empty-cart">

                            <span class="empty-icon">☕</span>

                            <strong>
                                لم تضف أي منتجات بعد.
                            </strong>

                            <br>

                            اختر ما تريد إضافته إلى طلبك

                        </div>

                    </div>


                    <label class="notes-label" for="order-notes">
                        ✎ ملاحظات على الطلب (اختياري)
                    </label>

                    <textarea
                        id="order-notes"
                        name="notes"
                        class="notes"
                        placeholder="اكتب ملاحظاتك هنا ..."
                    ></textarea>


                    <div class="cart-footer">

                        <div class="total">

                            <span>
                                الإجمالي
                            </span>

                            <span id="cart-total">
                                0.00 جنيه
                            </span>

                        </div>


                        <button
                            type="submit"
                            class="confirm-button"
                            id="confirm-button"
                            disabled
                        >
                            ✓ تأكيد الطلب
                        </button>

                    </div>

                </div>

            </aside>

        </div>

    </form>

</main>


<!-- ================= FOOTER ================= -->

<footer class="footer">

    <div class="footer-beans left">
        ☕　✦
    </div>

    <div class="footer-beans right">
        ✦　☕
    </div>

    <div class="footer-title">
        كوكب الشرق ... حيث القهوة مذاق مختلف
    </div>

    <div class="footer-text">
        نسعد بزيارتكم دائمًا ❤️
    </div>

</footer>


<script>

    const cart = {};


    function addToCart(id, name, price) {

        if (cart[id]) {

            cart[id].quantity++;

        } else {

            cart[id] = {
                id: id,
                name: name,
                price: Number(price),
                quantity: 1
            };

        }

        renderCart();

    }


    function increaseQuantity(id) {

        if (cart[id]) {

            cart[id].quantity++;

        }

        renderCart();

    }


    function decreaseQuantity(id) {

        if (!cart[id]) {
            return;
        }

        cart[id].quantity--;

        if (cart[id].quantity <= 0) {

            delete cart[id];

        }

        renderCart();

    }


    function removeFromCart(id) {

        delete cart[id];

        renderCart();

    }


    function renderCart() {

        const cartItems = document.getElementById('cart-items');

        const itemsContainer = document.getElementById('items-container');

        const totalElement = document.getElementById('cart-total');

        const confirmButton = document.getElementById('confirm-button');

        const items = Object.values(cart);

        itemsContainer.innerHTML = '';


        if (items.length === 0) {

            cartItems.innerHTML = `

                <div class="empty-cart">

                    <span class="empty-icon">☕</span>

                    <strong>
                        لم تضف أي منتجات بعد.
                    </strong>

                    <br>

                    اختر ما تريد إضافته إلى طلبك

                </div>

            `;

            totalElement.textContent = '0.00 جنيه';

            confirmButton.disabled = true;

            return;

        }


        let total = 0;

        cartItems.innerHTML = '';


        items.forEach(item => {

            const itemTotal = item.price * item.quantity;

            total += itemTotal;


            cartItems.innerHTML += `

                <div class="cart-item">

                    <div class="cart-item-info">

                        <div class="cart-item-name">

                            ${escapeHtml(item.name)}

                        </div>

                        <div class="cart-item-price">

                            ${item.price.toFixed(2)} جنيه × ${item.quantity}

                        </div>

                    </div>


                    <div class="quantity-controls">

                        <button
                            type="button"
                            onclick="increaseQuantity(${item.id})"
                        >
                            +
                        </button>

                        <span class="quantity">
                            ${item.quantity}
                        </span>

                        <button
                            type="button"
                            onclick="decreaseQuantity(${item.id})"
                        >
                            −
                        </button>

                    </div>


                    <strong>

                        ${itemTotal.toFixed(2)} جنيه

                    </strong>


                    <button
                        type="button"
                        class="remove-button"
                        onclick="removeFromCart(${item.id})"
                    >
                        حذف
                    </button>

                </div>

            `;


            itemsContainer.innerHTML += `

                <input
                    type="hidden"
                    name="items[${item.id}][product_id]"
                    value="${item.id}"
                >

                <input
                    type="hidden"
                    name="items[${item.id}][quantity]"
                    value="${item.quantity}"
                >

            `;

        });


        totalElement.textContent =
            `${total.toFixed(2)} جنيه`;

        confirmButton.disabled = false;

    }


    function escapeHtml(text) {

        const div = document.createElement('div');

        div.textContent = text;

        return div.innerHTML;

    }


    document
        .getElementById('table_number')
        .addEventListener('input', function () {

            document.getElementById('table_number_hidden').value =
                this.value;

        });


    document
        .getElementById('order-form')
        .addEventListener('submit', function (event) {

            const tableNumber =
                document.getElementById('table_number').value;

            const items = Object.values(cart);


            if (!tableNumber) {

                event.preventDefault();

                alert('من فضلك اكتب رقم الطاولة.');

                document
                    .getElementById('table_number')
                    .focus();

                return;

            }


            if (items.length === 0) {

                event.preventDefault();

                alert('من فضلك أضف منتجًا واحدًا على الأقل.');

                return;

            }


            document.getElementById('table_number_hidden').value =
                tableNumber;

        });

</script>

</body>
</html>
