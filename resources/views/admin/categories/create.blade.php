
@extends('layouts.app')

@section('page-title', 'إضافة تصنيف جديد')

@section('content')

<style>
    .category-create-page {
        direction: rtl;
        max-width: 900px;
        width: 100%;
        min-width: 0;
        margin: 0 auto;
    }

    .category-create-page * {
        box-sizing: border-box;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #6D5147;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 18px;
        transition: 0.2s;
    }

    .back-link:hover {
        color: #3E2723;
    }

    .form-card {
        background: #F8F4F0;
        border-radius: 18px;
        padding: 35px;
        border: 1px solid #E7DDD0;
        box-shadow: 0 8px 25px rgba(62, 39, 35, 0.06);
        min-width: 0;
        width: 100%;
    }

    .form-title {
        margin: 0 0 8px;
        color: #3E2723;
        font-size: 28px;
        font-weight: 800;
    }

    .form-subtitle {
        margin: 0 0 30px;
        color: #6D5147;
        font-size: 15px;
        line-height: 1.7;
    }

    .form-group {
        margin-bottom: 23px;
        min-width: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 9px;
        color: #3E2723;
        font-size: 14px;
        font-weight: 700;
    }

    .required {
        color: #A84B45;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        max-width: 100%;
        border: 1px solid #D8CBBE;
        border-radius: 11px;
        padding: 13px 14px;
        background: #FFFDF9;
        color: #3E2723;
        font-family: inherit;
        font-size: 15px;
        outline: none;
        transition: 0.2s;
    }

    .form-input:focus,
    .form-textarea:focus {
        border-color: #B88A4A;
        box-shadow: 0 0 0 3px rgba(184, 138, 74, 0.12);
    }

    .form-textarea {
        min-height: 125px;
        resize: vertical;
    }

    .form-input::placeholder,
    .form-textarea::placeholder {
        color: #A89A8D;
    }

    .checkbox-box {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #FFFDF9;
        border: 1px solid #E7DDD0;
        border-radius: 11px;
        padding: 14px 16px;
        min-width: 0;
    }

    .checkbox-box input {
        width: 18px;
        height: 18px;
        accent-color: #8B5E34;
        cursor: pointer;
        flex-shrink: 0;
    }

    .checkbox-box label {
        margin: 0;
        color: #3E2723;
        font-size: 14px;
        cursor: pointer;
    }

    .error-message {
        color: #A84B45;
        font-size: 13px;
        margin-top: 7px;
        overflow-wrap: anywhere;
    }

    .buttons {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
    }

    .btn {
        border: none;
        border-radius: 11px;
        padding: 13px 24px;
        font-family: inherit;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .save-btn {
        background: #8B5E34;
        color: white;
    }

    .save-btn:hover {
        background: #704923;
        transform: translateY(-1px);
    }

    .cancel-btn {
        background: #E9DFD1;
        color: #3E2723;
    }

    .cancel-btn:hover {
        background: #DDD0C0;
    }

    /* ============================= */
    /* RESPONSIVE - TABLET */
    /* ============================= */

    @media (max-width: 900px) {

        .category-create-page {
            max-width: 100%;
        }

        .form-card {
            padding: 30px;
        }

    }

    /* ============================= */
    /* RESPONSIVE - MOBILE */
    /* ============================= */

    @media (max-width: 600px) {

        .category-create-page {
            padding: 0;
        }

        .page-header {
            margin-bottom: 18px;
        }

        .back-link {
            font-size: 13px;
            margin-bottom: 12px;
        }

        .form-card {
            padding: 25px 20px;
            border-radius: 14px;
        }

        .form-title {
            font-size: 24px;
        }

        .form-subtitle {
            font-size: 13px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
        }

        .form-input,
        .form-textarea {
            padding: 12px;
            font-size: 14px;
        }

        .form-textarea {
            min-height: 110px;
        }

        .checkbox-box {
            padding: 12px;
        }

        .checkbox-box label {
            font-size: 13px;
            line-height: 1.6;
        }

        .buttons {
            flex-direction: column;
            align-items: stretch;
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

        .form-card {
            padding: 20px 15px;
            border-radius: 12px;
        }

        .form-title {
            font-size: 21px;
        }

        .form-subtitle {
            font-size: 12px;
            margin-bottom: 20px;
        }

        .form-input,
        .form-textarea {
            padding: 11px;
            font-size: 13px;
        }

        .checkbox-box {
            gap: 8px;
            padding: 11px;
        }

        .checkbox-box label {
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

        .form-card {
            padding: 17px 12px;
        }

        .form-title {
            font-size: 19px;
        }

        .back-link {
            font-size: 12px;
        }

    }
</style>

<div class="category-create-page">

    <div class="page-header">

        <a
            href="{{ route('admin.categories.index') }}"
            class="back-link"
        >
            → العودة إلى التصنيفات
        </a>

    </div>

    <div class="form-card">

        <h1 class="form-title">
            إضافة تصنيف جديد
        </h1>

        <p class="form-subtitle">
            أضف تصنيفًا جديدًا لتنظيم المشروبات والمنتجات.
        </p>

        <form
            action="{{ route('admin.categories.store') }}"
            method="POST"
        >

            @csrf

            {{-- اسم التصنيف --}}
            <div class="form-group">

                <label
                    for="name"
                    class="form-label"
                >
                    اسم التصنيف
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="مثال: المشروبات الساخنة"
                    class="form-input"
                    required
                >

                @error('name')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- وصف التصنيف --}}
            <div class="form-group">

                <label
                    for="description"
                    class="form-label"
                >
                    وصف التصنيف
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="form-textarea"
                    placeholder="اكتب وصفًا مختصرًا للتصنيف..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- حالة التصنيف --}}
            <div class="form-group">

                <div class="checkbox-box">

                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                    >

                    <label for="is_active">
                        التصنيف نشط ومتاح
                    </label>

                </div>

            </div>

            {{-- الأزرار --}}
            <div class="buttons">

                <button
                    type="submit"
                    class="btn save-btn"
                >
                    حفظ التصنيف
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

@endsection
