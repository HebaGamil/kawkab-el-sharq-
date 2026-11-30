<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>كوكب الشرق</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Tahoma, Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #f5ead8, #ead2b5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b2415;
        }

        .container {
            width: 90%;
            max-width: 900px;
            text-align: center;
        }

        .logo {
            font-size: 60px;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 42px;
            margin-bottom: 10px;
            color: #6b3f22;
        }

        .subtitle {
            font-size: 20px;
            color: #7b5a42;
            margin-bottom: 45px;
        }

        .choices {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .choice {
            background: #fffaf3;
            border-radius: 25px;
            padding: 45px 30px;
            text-decoration: none;
            color: #3b2415;
            box-shadow: 0 12px 30px rgba(78, 48, 25, 0.12);
            border: 2px solid transparent;
            transition: 0.3s ease;
        }

        .choice:hover {
            transform: translateY(-7px);
            border-color: #a66a3f;
            box-shadow: 0 18px 35px rgba(78, 48, 25, 0.18);
        }

        .choice-icon {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .choice h2 {
            font-size: 26px;
            margin-bottom: 12px;
            color: #6b3f22;
        }

        .choice p {
            font-size: 16px;
            line-height: 1.8;
            color: #806650;
        }

        .admin-choice {
            background: #6b3f22;
            color: white;
        }

        .admin-choice h2 {
            color: white;
        }

        .admin-choice p {
            color: #ead8c4;
        }

        .admin-choice:hover {
            background: #59331c;
            border-color: #d8a06f;
        }

        @media (max-width: 700px) {
            .choices {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 32px;
            }

            .subtitle {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="logo">☕</div>

        <h1>مرحبًا بك في كوكب الشرق</h1>

        <p class="subtitle">
            اختر طريقة الدخول للمتابعة
        </p>

        <div class="choices">

            <!-- المستخدم العادي -->
            <a href="{{ route('customer.order') }}" class="choice">

                <div class="choice-icon">👤</div>

                <h2>مستخدم عادي</h2>

                <p>
                    تصفح قائمة المشروبات واختار طلبك
                    بدون الحاجة إلى تسجيل الدخول.
                </p>

            </a>


            <!-- الأدمن -->
            <a href="{{ route('login') }}" class="choice admin-choice">

                <div class="choice-icon">🔐</div>

                <h2>Admin</h2>

                <p>
                    تسجيل الدخول إلى لوحة تحكم كوكب الشرق
                    وإدارة النظام والطلبات والمخزون.
                </p>

            </a>

        </div>

    </div>

</body>
</html>