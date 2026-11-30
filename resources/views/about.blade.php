<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>عن كوكب الشرق</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Tahoma, Arial, sans-serif;
            background: #f5eadb;
            color: #3b2415;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: #5b351f;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            color: white;
        }

        .logo {
            text-decoration: none;
            color: white;
            font-size: 25px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            font-size: 30px;
        }

        .back-btn {
            text-decoration: none;
            color: white;
            background: #9b633e;
            padding: 10px 22px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #c18a5f;
            transform: translateY(-2px);
        }

        /* Hero */
        .hero {
            min-height: 430px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 70px 20px;
            background:
                linear-gradient(
                    rgba(62, 35, 20, 0.78),
                    rgba(62, 35, 20, 0.78)
                ),
                radial-gradient(
                    circle at center,
                    #a8734d,
                    #3d2416
                );
            color: white;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero-icon {
            font-size: 70px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 50px;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 20px;
            line-height: 2;
            color: #f5dfc8;
        }

        /* Main */
        .container {
            width: 90%;
            max-width: 1100px;
            margin: 60px auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 34px;
            color: #5b351f;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #806650;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background: #fffaf4;
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(74, 45, 25, 0.10);
            border: 1px solid #ead7c1;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(74, 45, 25, 0.16);
        }

        .card-icon {
            font-size: 45px;
            margin-bottom: 18px;
        }

        .card h3 {
            color: #6b3f22;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .card p {
            color: #765b45;
            line-height: 1.9;
        }

        /* Owner */
        .owner {
            margin-top: 70px;
            background: #6b3f22;
            border-radius: 25px;
            padding: 50px;
            color: white;
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .owner-icon {
            min-width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #f1d5b6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
        }

        .owner h2 {
            margin-bottom: 12px;
            font-size: 30px;
        }

        .owner p {
            color: #ead8c4;
            line-height: 2;
            font-size: 17px;
        }

        /* Contact */
        .contact {
            margin-top: 60px;
            text-align: center;
            background: #fffaf4;
            border-radius: 25px;
            padding: 45px 25px;
            box-shadow: 0 10px 30px rgba(74, 45, 25, 0.10);
        }

        .contact h2 {
            color: #5b351f;
            margin-bottom: 20px;
            font-size: 30px;
        }

        .phone {
            display: inline-block;
            color: #6b3f22;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
            direction: ltr;
        }

        .phone:hover {
            color: #a66a3f;
        }

        /* Footer */
        footer {
            margin-top: 70px;
            background: #3d2416;
            color: #d9c1aa;
            text-align: center;
            padding: 25px;
        }

        /* Responsive */
        @media (max-width: 800px) {

            .cards {
                grid-template-columns: 1fr;
            }

            .owner {
                flex-direction: column;
                text-align: center;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero p {
                font-size: 17px;
            }

            .navbar {
                padding: 0 5%;
            }

            .back-btn {
                padding: 8px 14px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <a href="{{ route('about') }}" class="logo">
            <span class="logo-icon">☕</span>
            <span>كوكب الشرق</span>
        </a>

        <a href="{{ route('customer.order') }}" class="back-btn">
            القائمة
        </a>

    </nav>


    <!-- Hero -->
    <section class="hero">

        <div class="hero-content">

            <div class="hero-icon">☕</div>

            <h1>كوكب الشرق</h1>

            <p>
                مكانك المفضل للاستمتاع بأجمل المشروبات
                في أجواء هادئة ودافئة تجمع بين الطعم الرائع
                والراحة واللحظات الجميلة.
            </p>

        </div>

    </section>


    <!-- About -->
    <main class="container">

        <div class="section-title">

            <h2>عن كوكب الشرق</h2>

            <p>
                أكثر من مجرد قهوة... مكان يجمعنا
            </p>

        </div>


        <div class="cards">

            <div class="card">

                <div class="card-icon">☕</div>

                <h3>مشروبات مميزة</h3>

                <p>
                    نقدم مجموعة متنوعة من المشروبات الساخنة
                    والباردة، مع الاهتمام بجودة كل كوب نقدمه.
                </p>

            </div>


            <div class="card">

                <div class="card-icon">❤️</div>

                <h3>نهتم بضيوفنا</h3>

                <p>
                    هدفنا أن يشعر كل زائر بالراحة والترحاب
                    وأن يستمتع بتجربة مميزة في كل زيارة.
                </p>

            </div>


            <div class="card">

                <div class="card-icon">✨</div>

                <h3>تجربة مختلفة</h3>

                <p>
                    أجواء هادئة، خدمة مميزة، ومشروبات
                    معدة بعناية لتجعل كل زيارة تجربة تستحق التكرار.
                </p>

            </div>

        </div>


        <!-- Owner -->
        <section class="owner">

            <div class="owner-icon">
                👨‍💼
            </div>

            <div>

                <h2>هبه محمد جميل</h2>

                <p>
                    نعمل في كوكب الشرق بشغف لنقدم مكانًا
                    يجمع بين جودة المشروبات وحسن الضيافة،
                    مع الحرص على أن تكون تجربة كل عميل
                    مميزة ومريحة.
                </p>

            </div>

        </section>


        <!-- Contact -->
        <section class="contact">

            <h2>تواصل معنا</h2>

            <p style="margin-bottom: 18px; color: #806650;">
                للاستفسارات والتواصل
            </p>

            <a href="tel:01558718909" class="phone">
                01558718909
            </a>

        </section>

    </main>


    <!-- Footer -->
    <footer>

        <p>
            © {{ date('Y') }} كوكب الشرق - جميع الحقوق محفوظة
        </p>

    </footer>

</body>
</html>