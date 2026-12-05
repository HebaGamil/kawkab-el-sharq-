@extends('layouts.app')

@section('page-title', 'إضافة طاولة جديدة')

@section('content')

<div dir="rtl" class="create-table-page">

    {{-- Header --}}
    <div class="create-table-header">

        <div class="header-icon">
            🪑
        </div>

        <div>
            <h2>إضافة طاولة جديدة</h2>
            <p>أضيفي طاولة جديدة إلى كافيه كوكب الشرق</p>
        </div>

    </div>


    {{-- Errors --}}
    @if ($errors->any())

        <div class="form-errors">

            <strong>يرجى مراجعة البيانات التالية:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- Form --}}
    <div class="create-table-card">

        <form
            action="{{ route('admin.tables.store') }}"
            method="POST"
        >

            @csrf

            {{-- Table Number --}}
            <div class="form-group">

                <label for="table_number">
                    رقم الطاولة
                </label>

                <input
                    type="number"
                    name="table_number"
                    id="table_number"
                    value="{{ old('table_number') }}"
                    min="1"
                    required
                    placeholder="مثال: 1"
                >

                <small>
                    يجب أن يكون رقم الطاولة غير مستخدم من قبل.
                </small>

            </div>


            {{-- Active Status --}}
            <div class="active-option">

                <input
                    type="checkbox"
                    name="is_active"
                    id="is_active"
                    value="1"
                    {{ old('is_active', '1') ? 'checked' : '' }}
                >

                <label for="is_active">
                    الطاولة نشطة
                </label>

            </div>

            <p class="active-hint">
                الطاولة النشطة تكون متاحة للاستخدام واستقبال الطلبات.
            </p>


            {{-- Buttons --}}
            <div class="form-actions">

                <button type="submit" class="save-btn">
                    <span>+</span>
                    إضافة الطاولة
                </button>

                <a
                    href="{{ route('admin.tables.index') }}"
                    class="cancel-btn"
                >
                    إلغاء
                </a>

            </div>

        </form>

    </div>

</div>


<style>

    .create-table-page {
        min-height: calc(100vh - 80px);
        background-color: #C8B6A6;
        padding: 32px;
        color: #3E2723;
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
    }

    .create-table-header {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.10);
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 6px 18px rgba(62, 39, 35, 0.06);
        min-width: 0;
    }

    .header-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        background: #E8DDD5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        flex-shrink: 0;
    }

    .create-table-header h2 {
        margin: 0;
        color: #3E2723;
        font-size: 25px;
        font-weight: 900;
    }

    .create-table-header p {
        margin: 6px 0 0;
        color: #806A60;
        font-size: 13px;
    }

    .create-table-card {
        width: 100%;
        max-width: 750px;
        min-width: 0;
        margin: 0 auto;
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.10);
        border-radius: 25px;
        padding: 30px;
        box-sizing: border-box;
        box-shadow: 0 8px 24px rgba(62, 39, 35, 0.08);
    }

    .form-group {
        margin-bottom: 25px;
        min-width: 0;
    }

    .form-group label {
        display: block;
        color: #3E2723;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .form-group input {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background: #FFFFFF;
        border: 1px solid #D8C8BD;
        border-radius: 13px;
        padding: 13px 15px;
        color: #3E2723;
        font-size: 15px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-group input:focus {
        border-color: #8B6254;
        box-shadow: 0 0 0 3px rgba(139, 98, 84, 0.12);
    }

    .form-group small {
        display: block;
        color: #806A60;
        font-size: 12px;
        margin-top: 9px;
    }

    .active-option {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .active-option input {
        width: 18px;
        height: 18px;
        accent-color: #3E2723;
        cursor: pointer;
        flex-shrink: 0;
    }

    .active-option label {
        color: #3E2723;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
    }

    .active-hint {
        color: #806A60;
        font-size: 12px;
        margin: 9px 0 0;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #E5D9D1;
        min-width: 0;
    }

    .save-btn,
    .cancel-btn {
        flex: 1;
        min-width: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 18px;
        border: none;
        border-radius: 13px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .save-btn {
        background: #3E2723;
        color: #FFFFFF;
    }

    .save-btn:hover {
        background: #2F1D1A;
        transform: translateY(-2px);
    }

    .save-btn span {
        font-size: 20px;
    }

    .cancel-btn {
        background: #E9E1DB;
        color: #5B4037;
    }

    .cancel-btn:hover {
        background: #DED2CA;
    }

    .form-errors {
        width: 100%;
        max-width: 750px;
        min-width: 0;
        margin: 0 auto 20px;
        padding: 18px 22px;
        background: #FBEDED;
        border: 1px solid #F0CCCC;
        border-radius: 16px;
        color: #983F3F;
        box-sizing: border-box;
    }

    .form-errors strong {
        display: block;
        margin-bottom: 8px;
    }

    .form-errors ul {
        padding-right: 20px;
        margin: 0;
        list-style: disc;
    }

    .form-errors li {
        margin-top: 5px;
        font-size: 13px;
        overflow-wrap: anywhere;
    }


    /* Responsive - Tablets */

    @media (max-width: 900px) {

        .create-table-page {
            padding: 25px;
        }

        .create-table-card {
            max-width: 100%;
        }

    }


    /* Responsive - Mobile */

    @media (max-width: 600px) {

        .create-table-page {
            padding: 15px;
        }

        .create-table-header {
            padding: 18px;
            border-radius: 20px;
            gap: 12px;
        }

        .header-icon {
            width: 50px;
            height: 50px;
            font-size: 23px;
            border-radius: 15px;
        }

        .create-table-header h2 {
            font-size: 20px;
        }

        .create-table-header p {
            font-size: 12px;
            line-height: 1.7;
        }

        .create-table-card {
            padding: 20px;
            border-radius: 20px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-actions {
            flex-direction: column;
            gap: 10px;
        }

        .save-btn,
        .cancel-btn {
            width: 100%;
            flex: none;
        }

    }


    /* Responsive - Small Mobile */

    @media (max-width: 400px) {

        .create-table-page {
            padding: 10px;
        }

        .create-table-header {
            padding: 14px;
            gap: 10px;
            border-radius: 17px;
        }

        .header-icon {
            width: 43px;
            height: 43px;
            font-size: 20px;
            border-radius: 13px;
        }

        .create-table-header h2 {
            font-size: 18px;
        }

        .create-table-header p {
            font-size: 11px;
        }

        .create-table-card {
            padding: 16px;
            border-radius: 17px;
        }

        .form-group label,
        .active-option label {
            font-size: 13px;
        }

        .form-group input {
            padding: 12px;
            font-size: 14px;
        }

        .form-actions {
            margin-top: 24px;
            padding-top: 18px;
        }

        .save-btn,
        .cancel-btn {
            padding: 12px;
            font-size: 13px;
        }

        .form-errors {
            padding: 14px;
        }

    }


    /* Responsive - Very Small Screens */

    @media (max-width: 320px) {

        .create-table-page {
            padding: 8px;
        }

        .create-table-header {
            padding: 12px;
        }

        .create-table-header h2 {
            font-size: 16px;
        }

        .create-table-card {
            padding: 13px;
        }

        .form-group small,
        .active-hint {
            font-size: 11px;
            line-height: 1.6;
        }

    }

</style>

@endsection