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
        max-width: 750px;
        margin: 0 auto;
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.10);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 8px 24px rgba(62, 39, 35, 0.08);
    }

    .form-group {
        margin-bottom: 25px;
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
    }

    .active-option input {
        width: 18px;
        height: 18px;
        accent-color: #3E2723;
        cursor: pointer;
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
    }

    .save-btn,
    .cancel-btn {
        flex: 1;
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
        max-width: 750px;
        margin: 0 auto 20px;
        padding: 18px 22px;
        background: #FBEDED;
        border: 1px solid #F0CCCC;
        border-radius: 16px;
        color: #983F3F;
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
    }

    @media (max-width: 600px) {

        .create-table-page {
            padding: 15px;
        }

        .create-table-header {
            padding: 18px;
            border-radius: 20px;
        }

        .header-icon {
            width: 50px;
            height: 50px;
            font-size: 23px;
        }

        .create-table-header h2 {
            font-size: 20px;
        }

        .create-table-header p {
            font-size: 12px;
        }

        .create-table-card {
            padding: 20px;
            border-radius: 20px;
        }

        .form-actions {
            flex-direction: column;
        }

    }

</style>

@endsection