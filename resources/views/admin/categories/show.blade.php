<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تفاصيل التصنيف | كوكب الشرق</title>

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
            max-width: 800px;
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

        .title {
            margin: 0 0 30px;
            font-size: 28px;
        }

        .info {
            display: grid;
            gap: 20px;
        }

        .info-item {
            padding: 18px;
            background: #f8fafc;
            border-radius: 12px;
        }

        .label {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
            color: #111827;
        }

        .description {
            font-weight: normal;
            line-height: 1.8;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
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
    </style>
</head>

<body>

<div class="page">

    <a
        href="{{ route('admin.categories.index') }}"
        class="back"
    >
        ← العودة إلى التصنيفات
    </a>

    <div class="card">

        <h1 class="title">
            تفاصيل التصنيف
        </h1>

        <div class="info">

            <div class="info-item">

                <span class="label">
                    اسم التصنيف
                </span>

                <div class="value">
                    {{ $category->name }}
                </div>

            </div>

            <div class="info-item">

                <span class="label">
                    الوصف
                </span>

                <div class="value description">
                    {{ $category->description ?: 'لا يوجد وصف لهذا التصنيف.' }}
                </div>

            </div>

            <div class="info-item">

                <span class="label">
                    الحالة
                </span>

                <div class="value">

                    @if($category->is_active)

                        <span class="status active">
                            نشط
                        </span>

                    @else

                        <span class="status inactive">
                            غير نشط
                        </span>

                    @endif

                </div>

            </div>

            <div class="info-item">

                <span class="label">
                    تاريخ الإنشاء
                </span>

                <div class="value">
                    {{ $category->created_at->format('Y-m-d H:i') }}
                </div>

            </div>

        </div>

        <div class="buttons">

            <a
                href="{{ route('admin.categories.edit', $category) }}"
                class="btn edit-btn"
            >
                تعديل التصنيف
            </a>

            <a
                href="{{ route('admin.categories.index') }}"
                class="btn back-btn"
            >
                العودة
            </a>

        </div>

    </div>

</div>

</body>

</html>