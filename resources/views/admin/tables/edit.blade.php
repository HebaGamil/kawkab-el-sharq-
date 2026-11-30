@extends('layouts.app')

@section('page-title', 'تعديل الطاولة')

@section('content')

<style>
    .table-edit-page {
        direction: rtl;
        max-width: 900px;
        margin: 0 auto;
    }

    /* ================= HEADER ================= */

    .page-header {
        margin-bottom: 25px;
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
    }

    /* ================= ERROR ================= */

    .error-box {
        background: #F7E2E0;
        border: 1px solid #E5B8B4;
        color: #A84B45;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 22px;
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
    }

    /* ================= FORM CARD ================= */

    .form-card {
        background: #F8F4F0;
        border: 1px solid #E7DDD0;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(62, 39, 35, 0.06);
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        color: #3E2723;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .form-input {
        width: 100%;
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
    }

    .active-box input {
        width: 19px;
        height: 19px;
        accent-color: #8B5E34;
        cursor: pointer;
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
    }

    .btn {
        flex: 1;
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

    /* ================= RESPONSIVE ================= */

    @media (max-width: 600px) {

        .form-card {
            padding: 22px 18px;
        }

        .page-title {
            font-size: 25px;
        }

        .buttons {
            flex-direction: column;
        }

        .btn {
            width: 100%;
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