
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تم تأكيد الطلب | كوكب الشرق</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Tahoma, sans-serif;
            background: #f8f4ee;
            color: #2b211c;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .success-card {
            width: min(550px, 100%);
            background: white;
            border-radius: 24px;
            padding: 45px 35px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(43, 33, 28, 0.10);
        }

        .success-icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: #eee4d8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .message {
            color: #75665c;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .order-info {
            background: #f8f4ee;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 0;
            border-bottom: 1px solid #e8ddd1;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #75665c;
        }

        .info-value {
            font-weight: bold;
        }

        .order-number {
            color: #8a6334;
            font-size: 21px;
        }

        .total {
            color: #2b211c;
            font-size: 20px;
        }

        .back-button {
            display: inline-block;
            width: 100%;
            padding: 15px;
            border-radius: 11px;
            background: #2b211c;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-button:hover {
            background: #c49a5a;
            color: #2b211c;
        }

        .footer-text {
            margin-top: 20px;
            color: #9a8b7f;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="success-card">

    <div class="success-icon">
        ✓
    </div>

    <h1>
        تم استلام طلبك بنجاح 🎉
    </h1>

    <p class="message">
        شكرًا لاختيارك كوكب الشرق.
        <br>
        تم إرسال طلبك إلى فريق العمل وسيتم تحضيره قريبًا.
    </p>

    <div class="order-info">

        <div class="info-row">

            <span class="info-label">
                رقم الطلب
            </span>

            <span class="info-value order-number">
                {{ $order->order_number }}
            </span>

        </div>

        <div class="info-row">

            <span class="info-label">
                رقم الطاولة
            </span>

            <span class="info-value">
                {{ $order->table->table_number }}
            </span>

        </div>

        <div class="info-row">

            <span class="info-label">
                حالة الطلب
            </span>

            <span class="info-value">
                {{ $order->status_label }}
            </span>

        </div>

        <div class="info-row">

            <span class="info-label">
                الإجمالي
            </span>

            <span class="info-value total">
                {{ number_format($order->total, 2) }}
                جنيه
            </span>

        </div>

    </div>

    <a
        href="{{ route('customer.order') }}"
        class="back-button"
    >
        طلب جديد
    </a>

    <div class="footer-text">
        نتمنى لك وقتًا ممتعًا في كوكب الشرق ☕
    </div>

</div>

</body>

</html>
