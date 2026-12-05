
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تعديل التصنيف | كوكب الشرق</title>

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
            width: 100%;
            margin: 0 auto;
            padding: 50px 25px;
            min-width: 0;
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
            min-width: 0;
            width: 100%;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 22px;
            min-width: 0;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .required {
            color: #dc2626;
        }

        input,
        textarea {
            width: 100%;
            max-width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 13px 14px;
            font-family: inherit;
            font-size: 15px;
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: #8b5e34;
            box-shadow: 0 0 0 3px rgba(139, 94, 52, 0.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .checkbox-group input {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .checkbox-group label {
            margin: 0;
            font-weight: normal;
            line-height: 1.6;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
            overflow-wrap: anywhere;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 13px 24px;
            font-family: inherit;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .save-btn {
            background: #8b5e34;
            color: white;
        }

        .save-btn:hover {
            background: #704923;
        }

        .cancel-btn {
            background: #f3f4f6;
            color: #374151;
        }

        .cancel-btn:hover {
            background: #e5e7eb;
        }

        /* ============================= */
        /* RESPONSIVE - TABLET */
        /* ============================= */

        @media (max-width: 900px) {

            .page {
                max-width: 100%;
                padding: 35px 20px;
            }

            .card {
                padding: 30px;
            }

        }

        /* ============================= */
        /* RESPONSIVE - MOBILE */
        /* ============================= */

        @media (max-width: 600px) {

            .page {
                padding: 25px 15px;
            }

            .back {
                margin-bottom: 18px;
                font-size: 13px;
            }

            .card {
                padding: 25px 20px;
                border-radius: 14px;
            }

            h1 {
                font-size: 24px;
            }

            .subtitle {
                font-size: 13px;
                margin-bottom: 24px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            label {
                font-size: 13px;
            }

            input,
            textarea {
                padding: 12px;
                font-size: 14px;
            }

            textarea {
                min-height: 110px;
            }

            .checkbox-group {
                gap: 8px;
            }

            .checkbox-group label {
                font-size: 13px;
            }

            .buttons {
                flex-direction: column;
                gap: 10px;
                margin-top: 25px;
            }

            .btn {
                width: 100%;
                padding: 12px 18px;
                font-size: 14px;
            }

        }

        /* ============================= */
        /* RESPONSIVE - SMALL MOBILE */
        /* ============================= */

        @media (max-width: 400px) {

            .page {
                padding: 20px 12px;
            }

            .card {
                padding: 20px 15px;
                border-radius: 12px;
            }

            h1 {
                font-size: 21px;
            }

            .subtitle {
                font-size: 12px;
                margin-bottom: 20px;
            }

            input,
            textarea {
                padding: 11px;
                font-size: 13px;
            }

            .checkbox-group label {
                font-size: 12px;
            }

            .btn {
                padding: 11px 15px;
                font-size: 13px;
            }

        }

        /* ============================= */
        /* RESPONSIVE - EXTRA SMALL */
        /* ============================= */

        @media (max-width: 320px) {

            .page {
                padding: 15px 10px;
            }

            .card {
                padding: 17px 12px;
            }

            h1 {
                font-size: 19px;
            }

            .back {
                font-size: 12px;
            }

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

        <h1>تعديل التصنيف</h1>

        <p class="subtitle">
            قم بتعديل بيانات التصنيف ثم اضغط حفظ التعديلات.
        </p>

        <form
            action="{{ route('admin.categories.update', $category) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="name">
                    اسم التصنيف
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                >

                @error('name')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="form-group">

                <label for="description">
                    وصف التصنيف
                </label>

                <textarea
                    id="description"
                    name="description"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="form-group">

                <div class="checkbox-group">

                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                    >

                    <label for="is_active">
                        التصنيف نشط ومتاح
                    </label>

                </div>

            </div>

            <div class="buttons">

                <button
                    type="submit"
                    class="btn save-btn"
                >
                    حفظ التعديلات
                </button>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="btn cancel-btn"
                >
                    إلغاء
                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>
