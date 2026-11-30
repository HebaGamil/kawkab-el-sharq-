
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>متابعة الطلب | كوكب الشرق</title>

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
            padding: 30px 15px;
        }

        .container {
            width: min(750px, 100%);
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .brand span {
            color: #c49a5a;
        }

        .header p {
            color: #75665c;
        }

        .card {
            background: white;
            border-radius: 22px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 35px rgba(43, 33, 28, 0.08);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee3d8;
        }

        .order-number {
            font-size: 24px;
            font-weight: bold;
            color: #8a6334;
        }

        .table-number {
            color: #75665c;
            margin-top: 6px;
        }

        .status-badge {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 30px;
            background: #eee4d8;
            font-weight: bold;
        }

        .progress {
            position: relative;
            display: flex;
            justify-content: space-between;
            margin: 35px 0 45px;
        }

        .progress-line {
            position: absolute;
            top: 20px;
            right: 10%;
            left: 10%;
            height: 4px;
            background: #e8ddd1;
            z-index: 0;
        }

        .progress-line-active {
            position: absolute;
            top: 20px;
            right: 10%;
            height: 4px;
            background: #c49a5a;
            z-index: 1;
            transition: width 0.4s ease;
        }

        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 20%;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: #eee4d8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #75665c;
        }

        .step.active .step-circle {
            background: #c49a5a;
            color: #2b211c;
        }

        .step.current .step-circle {
            box-shadow: 0 0 0 5px rgba(196, 154, 90, 0.20);
        }

        .step-label {
            font-size: 13px;
            color: #75665c;
            line-height: 1.4;
        }

        .step.active .step-label {
            color: #2b211c;
            font-weight: bold;
        }

        .section-title {
            font-size: 20px;
            margin-bottom: 18px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #eee3d8;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: bold;
        }

        .item-details {
            color: #75665c;
            font-size: 14px;
            margin-top: 5px;
        }

        .item-total {
            font-weight: bold;
            white-space: nowrap;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding-top: 20px;
            margin-top: 10px;
            border-top: 2px solid #eee3d8;
            font-size: 21px;
            font-weight: bold;
        }

        .notes {
            background: #f8f4ee;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            color: #75665c;
            line-height: 1.7;
        }

        .button {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #2b211c;
            color: white;
            padding: 15px;
            border-radius: 11px;
            font-weight: bold;
            transition: 0.2s;
        }

        .button:hover {
            background: #c49a5a;
            color: #2b211c;
        }

        .cancelled {
            background: #f7e2e2;
            color: #9b3636;
        }

        @media (max-width: 600px) {

            .card {
                padding: 22px 17px;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .progress {
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .step {
                min-width: 85px;
            }

            .progress-line,
            .progress-line-active {
                display: none;
            }

            .item {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">

        <div class="brand">
            كوكب <span>الشرق</span>
        </div>

        <p>
            متابعة حالة طلبك
        </p>

    </header>

    <section class="card">

        <div class="order-header">

            <div>

                <div class="order-number">
                    {{ $order->order_number }}
                </div>

                <div class="table-number">
                    الطاولة رقم {{ $order->table->table_number }}
                </div>

            </div>

            <div
                class="status-badge {{ $order->status === 'cancelled' ? 'cancelled' : '' }}"
            >
                {{ $order->status_label }}
            </div>

        </div>

        @php
            $steps = [
                'pending' => 'قيد الانتظار',
                'confirmed' => 'تم التأكيد',
                'preparing' => 'جاري التحضير',
                'ready' => 'جاهز',
                'served' => 'تم التقديم',
            ];

            $stepKeys = array_keys($steps);

            $currentIndex = array_search($order->status, $stepKeys);

            if ($currentIndex === false) {
                $currentIndex = -1;
            }
        @endphp

        @if ($order->status === 'cancelled')

            <div class="status-badge cancelled" style="width: 100%; text-align: center; margin-bottom: 25px;">
                تم إلغاء هذا الطلب.
            </div>

        @else

            <div class="progress">

                <div class="progress-line"></div>

                @if ($currentIndex >= 0)

                    <div
                        class="progress-line-active"
                        style="width: {{ $currentIndex * 20 }}%;"
                    ></div>

                @endif

                @foreach ($steps as $key => $label)

                    @php
                        $stepIndex = array_search($key, $stepKeys);
                        $isActive = $currentIndex >= $stepIndex;
                        $isCurrent = $currentIndex === $stepIndex;
                    @endphp

                    <div
                        class="step
                        {{ $isActive ? 'active' : '' }}
                        {{ $isCurrent ? 'current' : '' }}"
                    >

                        <div class="step-circle">
                            {{ $stepIndex + 1 }}
                        </div>

                        <div class="step-label">
                            {{ $label }}
                        </div>

                    </div>

                @endforeach

            </div>

        @endif

        <h2 class="section-title">
            تفاصيل الطلب
        </h2>

        @foreach ($order->items as $item)

            <div class="item">

                <div>

                    <div class="item-name">
                        {{ $item->product->name }}
                    </div>

                    <div class="item-details">
                        {{ $item->quantity }}
                        ×
                        {{ number_format($item->unit_price, 2) }}
                        جنيه
                    </div>

                </div>

                <div class="item-total">
                    {{ number_format($item->total_price, 2) }}
                    جنيه
                </div>

            </div>

        @endforeach

        <div class="total-row">

            <span>
                الإجمالي
            </span>

            <span>
                {{ number_format($order->total, 2) }}
                جنيه
            </span>

        </div>

        @if ($order->notes)

            <div class="notes">

                <strong>
                    ملاحظات الطلب:
                </strong>

                <br>

                {{ $order->notes }}

            </div>

        @endif

    </section>

    <section class="card">

        <a
            href="{{ route('customer.order') }}"
            class="button"
        >
            طلب جديد
        </a>

    </section>

</div>

</body>

</html>

