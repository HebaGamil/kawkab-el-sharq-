@extends('layouts.app')

@section('page-title', 'تعديل الطاولة')

@section('content')

<style>
    .table-edit-page {
        direction: rtl;
        width: 100%;
        max-width: 900px;
        min-width: 0;
        margin: 0 auto;
        box-sizing: border-box;
    }

    /* ================= HEADER ================= */

    .page-header {
        margin-bottom: 25px;
        min-width: 0;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #6D5147;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 18px;
        transition: 0.2s;
    }

    .back-link:hover {
        color: #3E2723;
    }

    .page-title {
        margin: 0;
        color: #3E2723;
        font-size: 30px;
        font-weight: 800;
    }

    .page-subtitle {
        margin: 8px 0 0;
        color: #6D5147;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    /* ================= ERROR ================= */

    .error-box {
        width: 100%;
        min-width: 0;
        background: #F7E2E0;
        border: 1px solid #E5B8B4;
        color: #A84B45;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 22px;
        box-sizing: border-box;
    }

    .error-box-title {
        font-weight: 800;
        margin-bottom: 8px;
    }

    .error-box ul {
        margin: 0;
        padding-right: 20px;
    }

    .error-box li {
        margin-bottom: 4px;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    /* ================= FORM CARD ================= */

    .form-card {
        width: 100%;
        min-width: 0;
        background: #F8F4F0;
        border: 1px solid #E7DDD0;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(62, 39, 35, 0.06);
        box-sizing: border-box;
    }

    .form-group {
        margin-bottom: 24px;
        min-width: 0;
    }

    .form-label {
        display: block;
        color: #3E2723;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .form-input {
        display: block;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 13px 14px;
        border: 1px solid #D8CBBE;
        border-radius: 11px;
        background: #FFFDF9;
        color: #3E2723;
        font-family: inherit;
        font-size: 15px;
        outline: none;
        transition: 0.2s;
    }

    .form-input:focus {
        border-color: #B88A4A;
        box-shadow: 0 0 0 3px rgba(184, 138, 74, 0.12);
    }

    .form-help {
        margin: 8px 0 0;
        color: #806F63;
        font-size: 13px;
        line-height: 1.7;
    }

    /* ================= CHECKBOX ================= */

    .active-box {
        display: flex;
        align-items: center;
        gap: 11px;
        background: #FFFDF9;
        border: 1px solid #E7DDD0;
        border-radius: 12px;
        padding: 15px 16px;
        min-width: 0;
    }

    .active-box input {
        width: 19px;
        height: 19px;
        accent-color: #8B5E34;
        cursor: pointer;
        flex-shrink: 0;
    }

    .active-box label {
        color: #3E2723;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        margin: 0;
    }

    /* ================= BUTTONS ================= */

    .buttons {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        min-width: 0;
    }

    .btn {
        flex: 1;
        min-width: 0;
        box-sizing: border-box;
        border: none;
        border-radius: 11px;
        padding: 14px 20px;
        font-family: inherit;
        font-size: 15px;
        font-weight: 800;
        text-decoration: none;
        text-align: center;
        cursor: pointer;
        transition: 0.2s;
    }

    .save-btn {
        background: #8B5E34;
        color: #FFFFFF;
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

    /* ================= TABLET ================= */

    @media (max-width: 900px) {

        .table-edit-page {
            padding: 0 15px;
        }

        .form-card {
            padding: 25px;
        }

    }

    /* ================= MOBILE ================= */

    @media (max-width: 600px) {

        .table-edit-page {
            padding: 0 10px;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .back-link {
            font-size: 13px;
            margin-bottom: 15px;
        }

        .page-title {
            font-size: 25px;
        }

        .page-subtitle {
            font-size: 13px;
            line-height: 1.7;
        }

        .form-card {
            padding: 22px 18px;
            border-radius: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-input {
            padding: 12px;
            font-size: 14px;
        }

        .active-box {
            padding: 13px;
        }

        .buttons {
            flex-direction: column;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            width: 100%;
            flex: none;
            padding: 13px 15px;
            font-size: 14px;
        }

        .error-box {
            padding: 14px 16px;
        }

    }

    /* ================= SMALL MOBILE ================= */

    @media (max-width: 400px) {

        .table-edit-page {
            padding: 0 7px;
        }

        .page-title {
            font-size: 22px;
        }

        .page-subtitle {
            font-size: 12px;
        }

        .form-card {
            padding: 17px 13px;
            border-radius: 14px;
        }

        .form-label,
        .active-box label {
            font-size: 13px;
        }

        .form-help {
            font-size: 12px;
        }

        .form-input {
            padding: 11px;
            font-size: 13px;
        }

        .active-box {
            gap: 9px;
            padding: 12px;
        }

        .btn {
            padding: 12px;
            font-size: 13px;
        }

        .error-box {
            padding: 12px;
        }

        .error-box li {
            font-size: 12px;
        }

    }

    /* ================= VERY SMALL MOBILE ================= */

    @media (max-width: 320px) {

        .table-edit-page {
            padding: 0 5px;
        }

        .form-card {
            padding: 14px 10px;
        }

        .page-title {
            font-size: 20px;
        }

        .back-link {
            font-size: 12px;
        }

        .active-box {
            gap: 7px;
        }

    }

</style>


<div class="table-edit-page">

    {{-- ================= HEADER ================= --}}

    <div class="page-header">

        <a
            href="{{ route('admin.tables.index') }}"
            class="back-link"
        >
            → العودة إلى الطاولات
        </a>

        <h1 class="page-title">
            تعديل الطاولة
        </h1>

        <p class="page-subtitle">
            تعديل بيانات الطاولة رقم {{ $table->table_number }}
        </p>

    </div>


    {{-- ================= ERRORS ================= --}}

    @if ($errors->any())

        <div class="error-box">

            <div class="error-box-title">
                ⚠️ يوجد بعض الأخطاء:
            </div>

            <ul>

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ================= FORM ================= --}}

    <div class="form-card">

        <form
            action="{{ route('admin.tables.update', $table) }}"
            method="POST"
        >

            @csrf
            @method('PUT')


            {{-- رقم الطاولة --}}

            <div class="form-group">

                <label
                    for="table_number"
                    class="form-label"
                >
                    رقم الطاولة
                </label>

                <input
                    type="number"
                    name="table_number"
                    id="table_number"
                    value="{{ old('table_number', $table->table_number) }}"
                    min="1"
                    required
                    class="form-input"
                >

                <p class="form-help">
                    يجب أن يكون رقم الطاولة غير مستخدم من قبل.
                </p>

            </div>


            {{-- حالة الطاولة --}}

            <div class="form-group">

                <div class="active-box">

                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        {{ old('is_active', $table->is_active) ? 'checked' : '' }}
                    >

                    <label for="is_active">
                        الطاولة نشطة
                    </label>

                </div>

                <p class="form-help">
                    يمكنك إلغاء تفعيل الطاولة مؤقتًا بدلًا من حذفها.
                </p>

            </div>


            {{-- الأزرار --}}

            <div class="buttons">

                <button
                    type="submit"
                    class="btn save-btn"
                >
                    💾 حفظ التعديلات
                </button>

                <a
                    href="{{ route('admin.tables.index') }}"
                    class="btn cancel-btn"
                >
                    إلغاء
                </a>

            </div>

        </form>

    </div>

</div>

@endsection