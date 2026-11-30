<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تفاصيل المنتج | كوكب الشرق</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Tahoma, Arial, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        .page {
            max-width: 900px;
            margin: 0 auto;
            padding: 50px 25px;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            color: #8b5e34;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
        }

        .product-header {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .product-image {
            width: 180px;
            height: 180px;
            border-radius: 15px;
            object-fit: cover;
            border: 1px solid #e5e7eb;
        }

        .no-image {
            width: 180px;
            height: 180px;
            border-radius: 15px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            text-align: center;
        }

        .product-title {
            margin: 0 0 10px;
            font-size: 30px;
            color: #111827;
        }

        .category {
            color: #8b5e34;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .description {
            color: #6b7280;
            line-height: 1.8;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 18px;
        }

        .label {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .value {
            font-size: 17px;
            font-weight: bold;
            color: #111827;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .unavailable {
            background: #fee2e2;
            color: #991b1b;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
        }

        .edit-btn {
            background: #8b5e34;
            color: white;
        }

        .back-btn {
            background: #f3f4f6;
            color: #374151;
        }

        @media (max-width: 650px) {

            .page {
                padding: 25px 15px;
            }

            .product-header {
                flex-direction: column;
            }

            .product-image,
            .no-image {
                width: 100%;
                height: 220px;
            }

            .info {
                grid-template-columns: 1fr;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <a
        href="{{ route('admin.products.index') }}"
        class="back"
    >
        ← العودة إلى المنتجات
    </a>

    <div class="card">

        <div class="product-header">

            @if($product->image)

                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="product-image"
                >

            @else

                <div class="no-image">
                    لا توجد صورة
                </div>

            @endif

            <div>

                <h1 class="product-title">
                    {{ $product->name }}
                </h1>

                <div class="category">
                    {{ $product->category->name }}
                </div>

                <div class="description">
                    {{ $product->description ?: 'لا يوجد وصف لهذا المنتج.' }}
                </div>

            </div>

        </div>

        <div class="info">

            <div class="info-item">

                <span class="label">
                    سعر البيع
                </span>

                <div class="value">
                    {{ number_format($product->selling_price, 2) }}
                    جنيه
                </div>

            </div>

            <div class="info-item">

                <span class="label">
                    سعر التكلفة
                </span>

                <div class="value">
                    {{ number_format($product->cost_price, 2) }}
                    جنيه
                </div>

            </div>

            <div class="info-item">

                <span class="label">
                    الحالة
                </span>

                <div class="value">

                    @if($product->is_available)

                        <span class="status available">
                            متاح
                        </span>

                    @else

                        <span class="status unavailable">
                            غير متاح
                        </span>

                    @endif

                </div>

            </div>

            <div class="info-item">

                <span class="label">
                    تاريخ الإضافة
                </span>

                <div class="value">
                    {{ $product->created_at->format('Y-m-d H:i') }}
                </div>

            </div>

        </div>

        <div class="buttons">

            <a
                href="{{ route('admin.products.edit', $product) }}"
                class="btn edit-btn"
            >
                تعديل المنتج
            </a>

            <a
                href="{{ route('admin.products.index') }}"
                class="btn back-btn"
            >
                العودة
            </a>

        </div>

    </div>

</div>

</body>

</html>