
@extends('layouts.app')

@section('page-title', 'تعديل مصروف')

@section('content')

<div class="expense-edit-page">

    <h1 class="expense-edit-title">
        تعديل المصروف
    </h1>

    <p class="expense-edit-subtitle">
        تعديل بيانات المصروف
    </p>

</div>


<div class="dashboard-card expense-edit-card">

    <div class="card-header">

        <div>

            <div class="card-title">
                بيانات المصروف
            </div>

            <div class="card-subtitle">
                قم بتعديل البيانات المطلوبة
            </div>

        </div>

    </div>


    @if ($errors->any())

        <div class="expense-edit-errors">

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
        action="{{ route('admin.expenses.update', $expense) }}"
        method="POST"
    >

        @csrf
        @method('PUT')


        <div class="expense-edit-grid">


            {{-- اسم المصروف --}}

            <div class="expense-edit-field">

                <label>
                    اسم المصروف
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $expense->name) }}"
                    required
                >

            </div>


            {{-- النوع --}}

            <div class="expense-edit-field">

                <label>
                    نوع المصروف
                </label>

                <select
                    name="category"
                    required
                >

                    <option value="مواد خام"
                        {{ old('category', $expense->category) === 'مواد خام' ? 'selected' : '' }}>
                        مواد خام
                    </option>

                    <option value="كهرباء"
                        {{ old('category', $expense->category) === 'كهرباء' ? 'selected' : '' }}>
                        كهرباء
                    </option>

                    <option value="مياه"
                        {{ old('category', $expense->category) === 'مياه' ? 'selected' : '' }}>
                        مياه
                    </option>

                    <option value="إيجار"
                        {{ old('category', $expense->category) === 'إيجار' ? 'selected' : '' }}>
                        إيجار
                    </option>

                    <option value="رواتب"
                        {{ old('category', $expense->category) === 'رواتب' ? 'selected' : '' }}>
                        رواتب
                    </option>

                    <option value="صيانة"
                        {{ old('category', $expense->category) === 'صيانة' ? 'selected' : '' }}>
                        صيانة
                    </option>

                    <option value="أخرى"
                        {{ old('category', $expense->category) === 'أخرى' ? 'selected' : '' }}>
                        أخرى
                    </option>

                </select>

            </div>


            {{-- المبلغ --}}

            <div class="expense-edit-field">

                <label>
                    المبلغ
                </label>

                <input
                    type="number"
                    name="amount"
                    value="{{ old('amount', $expense->amount) }}"
                    min="0.01"
                    step="0.01"
                    required
                >

            </div>


            {{-- التاريخ --}}

            <div class="expense-edit-field">

                <label>
                    تاريخ المصروف
                </label>

                <input
                    type="date"
                    name="expense_date"
                    value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                    required
                >

            </div>


            {{-- الملاحظات --}}

            <div class="expense-edit-notes">

                <label>
                    ملاحظات
                </label>

                <textarea
                    name="notes"
                    rows="5"
                >{{ old('notes', $expense->notes) }}</textarea>

            </div>

        </div>


        {{-- الأزرار --}}

        <div class="expense-edit-actions">

            <button
                type="submit"
                class="expense-edit-save"
            >
                حفظ التعديلات
            </button>

            <a
                href="{{ route('admin.expenses.index') }}"
                class="expense-edit-cancel"
            >
                إلغاء
            </a>

        </div>

    </form>

</div>


<style>

    .expense-edit-page {
        width: 100%;
        min-width: 0;
        margin-bottom: 28px;
        box-sizing: border-box;
    }

    .expense-edit-title {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
    }

    .expense-edit-subtitle {
        margin: 7px 0 0;
        color: #6d5749;
        font-size: 14px;
    }

    .expense-edit-card {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .expense-edit-errors {
        background: #fbeaea;
        color: #a33a3a;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-sizing: border-box;
    }

    .expense-edit-errors ul {
        margin: 0;
        padding-right: 20px;
    }

    .expense-edit-errors li {
        margin-bottom: 5px;
    }

    .expense-edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        width: 100%;
        min-width: 0;
    }

    .expense-edit-field {
        min-width: 0;
    }

    .expense-edit-field label,
    .expense-edit-notes label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .expense-edit-field input,
    .expense-edit-field select,
    .expense-edit-notes textarea {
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

    .expense-edit-field select {
        background: white;
    }

    .expense-edit-notes {
        grid-column: 1 / -1;
        min-width: 0;
    }

    .expense-edit-notes textarea {
        resize: vertical;
    }

    .expense-edit-actions {
        margin-top: 25px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .expense-edit-save {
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

    .expense-edit-cancel {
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

        .expense-edit-grid {
            gap: 17px;
        }

    }


    /* الموبايل */

    @media (max-width: 700px) {

        .expense-edit-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .expense-edit-notes {
            grid-column: auto;
        }

    }


    @media (max-width: 480px) {

        .expense-edit-page {
            margin-bottom: 20px;
        }

        .expense-edit-title {
            font-size: 24px;
        }

        .expense-edit-subtitle {
            font-size: 13px;
        }

        .expense-edit-actions {
            flex-direction: column;
            gap: 10px;
        }

        .expense-edit-save,
        .expense-edit-cancel {
            width: 100%;
            box-sizing: border-box;
            text-align: center;
            justify-content: center;
        }

        .expense-edit-errors {
            padding: 12px;
            font-size: 13px;
        }

    }


    @media (max-width: 360px) {

        .expense-edit-title {
            font-size: 22px;
        }

        .expense-edit-grid {
            gap: 14px;
        }

        .expense-edit-field input,
        .expense-edit-field select,
        .expense-edit-notes textarea {
            padding: 11px 10px;
        }

    }

</style>

 @endsection
