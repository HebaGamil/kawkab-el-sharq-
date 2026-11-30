<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تسجيل دخول المدير | كوكب الشرق</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --cream: #f6f0e7;
            --cream-dark: #e9dfd1;
            --brown: #3b2a22;
            --brown-light: #6d5749;
            --gold: #b88a4a;
            --gold-light: #d8b77a;
            --white: #fffdf9;
            --border: #e7ddd0;
            --danger: #a84b45;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: var(--cream);
            color: var(--brown);
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ================= IMAGE SIDE ================= */

        .login-visual {
            width: 50%;
            min-height: 100vh;
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(
                    rgba(59, 42, 34, .70),
                    rgba(59, 42, 34, .82)
                ),
                url("https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1200&q=85")
                center / cover no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 50px;
        }

        .visual-content {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
            max-width: 450px;
        }

        .visual-logo {
            width: 85px;
            height: 85px;
            margin: 0 auto 24px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(216, 183, 122, .8);
            border-radius: 50%;

            color: var(--gold-light);
            font-size: 40px;

            background: rgba(255, 255, 255, .06);
        }

        .visual-content h1 {
            margin: 0;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.5;
        }

        .visual-content h1 span {
            color: var(--gold-light);
        }

        .visual-content p {
            margin: 18px 0 0;
            color: #f2e8dc;
            font-size: 16px;
            line-height: 2;
        }

        .visual-line {
            width: 75px;
            height: 3px;
            background: var(--gold-light);
            margin: 25px auto;
            border-radius: 20px;
        }

        .visual-small-text {
            color: #e3d4c5;
            font-size: 12px;
        }

        /* ================= FORM SIDE ================= */

        .login-form-side {
            width: 50%;
            min-height: 100vh;

            background: var(--white);

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
        }

        .mobile-brand {
            display: none;
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading h2 {
            margin: 0 0 10px;

            font-size: 28px;
            font-weight: 800;
            color: var(--brown);
        }

        .form-heading p {
            margin: 0;

            color: var(--brown-light);
            font-size: 13px;
            line-height: 1.8;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;

            margin-bottom: 8px;

            font-size: 13px;
            font-weight: 700;
            color: var(--brown);
        }

        .form-input {
            width: 100%;

            padding: 14px 15px;

            border: 1px solid var(--border);
            border-radius: 11px;

            background: #fffaf4;
            color: var(--brown);

            font-family: inherit;
            font-size: 13px;

            outline: none;

            transition: .2s ease;
        }

        .form-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(184, 138, 74, .13);
            background: white;
        }

        .form-input::placeholder {
            color: #aa9b8d;
        }

        .input-error {
            color: var(--danger);
            font-size: 11px;
            margin-top: 7px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;

            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 7px;

            color: var(--brown-light);
            font-size: 12px;
        }

        .remember-me input {
            accent-color: var(--gold);
        }

        .forgot-link {
            color: var(--gold);
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .forgot-link:hover {
            color: var(--brown);
        }

        .login-button {
            width: 100%;

            border: 0;
            border-radius: 11px;

            padding: 14px;

            background: var(--brown);
            color: white;

            font-family: inherit;
            font-size: 14px;
            font-weight: 800;

            cursor: pointer;
            transition: .2s ease;
        }

        .login-button:hover {
            background: var(--gold);
            transform: translateY(-1px);
        }

        .back-link {
            display: block;

            margin-top: 22px;

            text-align: center;

            color: var(--brown-light);
            text-decoration: none;

            font-size: 12px;
        }

        .back-link:hover {
            color: var(--gold);
        }

        .login-footer {
            margin-top: 35px;

            text-align: center;

            color: #a39384;
            font-size: 11px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 850px) {

            .login-page {
                display: block;
            }

            .login-visual {
                width: 100%;
                min-height: 270px;
                padding: 30px 20px;
            }

            .visual-logo {
                width: 60px;
                height: 60px;
                font-size: 28px;
                margin-bottom: 12px;
            }

            .visual-content h1 {
                font-size: 25px;
            }

            .visual-content p {
                margin-top: 8px;
                font-size: 13px;
                line-height: 1.8;
            }

            .visual-line {
                margin: 14px auto;
            }

            .visual-small-text {
                display: none;
            }

            .login-form-side {
                width: 100%;
                min-height: auto;
                padding: 35px 22px;
            }

            .login-box {
                max-width: 500px;
            }
        }

        @media (max-width: 450px) {

            .login-visual {
                min-height: 245px;
            }

            .form-heading h2 {
                font-size: 24px;
            }

            .form-options {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="login-page">

        {{-- ================= IMAGE SIDE ================= --}}

        <section class="login-visual">

            <div class="visual-content">

                <div class="visual-logo">
                    ☕
                </div>

                <h1>
                    مرحبًا بك يا مدير<br>
                    <span>كوكب الشرق</span>
                </h1>

                <div class="visual-line"></div>

                <p>
                    منور الكافيه يا مديرنا 🤎<br>
                    سجّل دخولك وابدأ إدارة كوكب الشرق بسهولة.
                </p>

                <div class="visual-small-text">
                    نظام إدارة الكافيه والطلبات
                </div>

            </div>

        </section>


        {{-- ================= LOGIN FORM ================= --}}

        <section class="login-form-side">

            <div class="login-box">

                <div class="mobile-brand">
                    ☕ كوكب الشرق
                </div>

                <div class="form-heading">

                    <h2>
                        تسجيل دخول المدير
                    </h2>

                    <p>
                        أدخل بيانات الدخول للوصول إلى لوحة التحكم.
                    </p>

                </div>


                @if(session('status'))
                    <div
                        style="
                            margin-bottom:20px;
                            padding:12px;
                            border-radius:10px;
                            background:#edf7ef;
                            color:#356b3d;
                            font-size:12px;
                        "
                    >
                        {{ session('status') }}
                    </div>
                @endif


                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    {{-- EMAIL --}}

                    <div class="form-group">

                        <label
                            for="email"
                            class="form-label"
                        >
                            البريد الإلكتروني
                        </label>

                        <input
                            id="email"
                            class="form-input"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="أدخل البريد الإلكتروني"
                            required
                            autofocus
                            autocomplete="username"
                        >

                        @error('email')
                            <div class="input-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- PASSWORD --}}

                    <div class="form-group">

                        <label
                            for="password"
                            class="form-label"
                        >
                            كلمة المرور
                        </label>

                        <input
                            id="password"
                            class="form-input"
                            type="password"
                            name="password"
                            placeholder="أدخل كلمة المرور"
                            required
                            autocomplete="current-password"
                        >

                        @error('password')
                            <div class="input-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- OPTIONS --}}

                    <div class="form-options">

                        <label class="remember-me">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >

                            تذكرني

                        </label>


                        @if(Route::has('password.request'))

                            <a
                                href="{{ route('password.request') }}"
                                class="forgot-link"
                            >
                                نسيت كلمة المرور؟
                            </a>

                        @endif

                    </div>


                    {{-- SUBMIT --}}

                    <button
                        type="submit"
                        class="login-button"
                    >
                        تسجيل الدخول إلى لوحة التحكم
                    </button>

                </form>


                <a
                    href="{{ route('home') }}"
                    class="back-link"
                >
                    ← الرجوع لاختيار نوع المستخدم
                </a>


                <div class="login-footer">
                    © {{ date('Y') }} كوكب الشرق — جميع الحقوق محفوظة
                </div>

            </div>

        </section>

    </div>

</body>

</html>