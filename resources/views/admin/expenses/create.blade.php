
@extends('layouts.app')

@section('page-title', 'إضافة مصروف')

@section('content')

<div class="expense-create-page">

    <h1 class="expense-create-title">
        إضافة مصروف
    </h1>

    <p class="expense-create-subtitle">
        تسجيل مصروف جديد للمقهى
    </p>

</div>


<div class="dashboard-card expense-create-card">

    <div class="card-header">

        <div>

            <div class="card-title">
                بيانات المصروف
            </div>

            <div class="card-subtitle">
                أدخل بيانات المصروف ثم احفظه
            </div>

        </div>

    </div>


    {{-- رسائل الأخطاء --}}

    @if ($errors->any())

        <div class="expense-create-errors">

            <ul>

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('admin.expenses.store') }}"
        method="POST"
    >

        @csrf


        <div class="expense-create-grid">


            {{-- اسم المصروف --}}

            <div class="expense-create-field">

                <label>
                    اسم المصروف
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="مثال: شراء لبن"
                    required
                >

            </div>


            {{-- نوع المصروف --}}

            <div class="expense-create-field">

                <label>
                    نوع المصروف
                </label>

                <select
                    name="category"
                    required
                >

                    <option value="">
                        اختر نوع المصروف
                    </option>

                    <option
                        value="مواد خام"
                        {{ old('category') === 'مواد خام' ? 'selected' : '' }}
                    >
                        مواد خام
                    </option>

                    <option
                        value="كهرباء"
                        {{ old('category') === 'كهرباء' ? 'selected' : '' }}
                    >
                        كهرباء
                    </option>

                    <option
                        value="مياه"
                        {{ old('category') === 'مياه' ? 'selected' : '' }}
                    >
                        مياه
                    </option>

                    <option
                        value="إيجار"
                        {{ old('category') === 'إيجار' ? 'selected' : '' }}
                    >
                        إيجار
                    </option>

                    <option
                        value="رواتب"
                        {{ old('category') === 'رواتب' ? 'selected' : '' }}
                    >
                        رواتب
                    </option>

                    <option
                        value="صيانة"
                        {{ old('category') === 'صيانة' ? 'selected' : '' }}
                    >
                        صيانة
                    </option>

                    <option
                        value="أخرى"
                        {{ old('category') === 'أخرى' ? 'selected' : '' }}
                    >
                        أخرى
                    </option>

                </select>

            </div>


            {{-- المبلغ --}}

            <div class="expense-create-field">

                <label>
                    المبلغ
                </label>

                <input
                    type="number"
                    name="amount"
                    value="{{ old('amount') }}"
                    placeholder="0.00"
                    min="0.01"
                    step="0.01"
                    required
                >

            </div>


            {{-- التاريخ --}}

            <div class="expense-create-field">

                <label>
                    تاريخ المصروف
                </label>

                <input
                    type="date"
                    name="expense_date"
                    value="{{ old('expense_date', request('date', now()->format('Y-m-d'))) }}"
                    required
                >

            </div>


            {{-- الملاحظات --}}

            <div class="expense-create-notes">

                <label>
                    ملاحظات
                </label>

                <textarea
                    name="notes"
                    rows="5"
                    placeholder="اكتب أي ملاحظات إضافية..."
                >{{ old('notes') }}</textarea>

            </div>

        </div>


        {{-- الأزرار --}}

        <div class="expense-create-actions">

            <button
                type="submit"
                class="expense-create-save"
            >
                حفظ المصروف
            </button>


            <a
                href="{{ route('admin.expenses.index') }}"
                class="expense-create-cancel"
            >
                إلغاء
            </a>

        </div>

    </form>

</div>


<style>

    .expense-create-page {
        width: 100%;
        min-width: 0;
        margin-bottom: 28px;
        box-sizing: border-box;
    }

    .expense-create-title {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
    }

    .expense-create-subtitle {
        margin: 7px 0 0;
        color: #6d5749;
        font-size: 14px;
    }

    .expense-create-card {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .expense-create-errors {
        background: #fbeaea;
        color: #a33a3a;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-sizing: border-box;
    }

    .expense-create-errors ul {
        margin: 0;
        padding-right: 20px;
    }

    .expense-create-errors li {
        margin-bottom: 5px;
    }

    .expense-create-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        width: 100%;
        min-width: 0;
    }

    .expense-create-field {
        min-width: 0;
    }

    .expense-create-field label,
    .expense-create-notes label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .expense-create-field input,
    .expense-create-field select,
    .expense-create-notes textarea {
        display: block;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #ddd0c1;
        border-radius: 9px;
        font-family: inherit;
        outline: none;
    }

    .expense-create-field select {
        background: white;
    }

    .expense-create-notes {
        grid-column: 1 / -1;
        min-width: 0;
    }

    .expense-create-notes textarea {
        resize: vertical;
    }

    .expense-create-actions {
        margin-top: 25px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .expense-create-save {
        border: 0;
        background: #8a6334;
        color: white;
        padding: 12px 22px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .expense-create-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f6f0e7;
        color: #6d5749;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 700;
    }


    /* التابلت */

    @media (max-width: 900px) {

        .expense-create-grid {
            gap: 17px;
        }

    }


    /* الموبايل */

    @media (max-width: 700px) {

        .expense-create-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .expense-create-notes {
            grid-column: auto;
        }

    }


    @media (max-width: 480px) {

        .expense-create-page {
            margin-bottom: 20px;
        }

        .expense-create-title {
            font-size: 24px;
        }

        .expense-create-subtitle {
            font-size: 13px;
        }

        .expense-create-actions {
            flex-direction: column;
            gap: 10px;
        }

        .expense-create-save,
        .expense-create-cancel {
            width: 100%;
            box-sizing: border-box;
            text-align: center;
            justify-content: center;
        }

        .expense-create-errors {
            padding: 12px;
            font-size: 13px;
        }

    }


    @media (max-width: 360px) {

        .expense-create-title {
            font-size: 22px;
        }

        .expense-create-grid {
            gap: 14px;
        }

        .expense-create-field input,
        .expense-create-field select,
        .expense-create-notes textarea {
            padding: 11px 10px;
        }

    }

</style>

@endsection
