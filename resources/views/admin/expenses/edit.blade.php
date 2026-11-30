@extends('layouts.app')

@section('page-title', 'تعديل مصروف')

@section('content')

<div style="margin-bottom: 28px;">

    <h1 style="
        margin: 0;
        font-size: 28px;
        font-weight: 800;
    ">
        تعديل المصروف
    </h1>

    <p style="
        margin: 7px 0 0;
        color: #6d5749;
        font-size: 14px;
    ">
        تعديل بيانات المصروف
    </p>

</div>


<div class="dashboard-card">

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

        <div style="
            background: #fbeaea;
            color: #a33a3a;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        ">

            <ul style="
                margin: 0;
                padding-right: 20px;
            ">

                @foreach ($errors->all() as $error)

                    <li style="margin-bottom: 5px;">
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


        <div style="
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        ">


            {{-- اسم المصروف --}}

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    اسم المصروف
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $expense->name) }}"
                    required
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 12px 14px;
                        border: 1px solid #ddd0c1;
                        border-radius: 9px;
                        font-family: inherit;
                    "
                >

            </div>


            {{-- النوع --}}

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    نوع المصروف
                </label>

                <select
                    name="category"
                    required
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 12px 14px;
                        border: 1px solid #ddd0c1;
                        border-radius: 9px;
                        font-family: inherit;
                        background: white;
                    "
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

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    المبلغ
                </label>

                <input
                    type="number"
                    name="amount"
                    value="{{ old('amount', $expense->amount) }}"
                    min="0.01"
                    step="0.01"
                    required
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 12px 14px;
                        border: 1px solid #ddd0c1;
                        border-radius: 9px;
                        font-family: inherit;
                    "
                >

            </div>


            {{-- التاريخ --}}

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    تاريخ المصروف
                </label>

                <input
                    type="date"
                    name="expense_date"
                    value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                    required
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 12px 14px;
                        border: 1px solid #ddd0c1;
                        border-radius: 9px;
                        font-family: inherit;
                    "
                >

            </div>


            {{-- الملاحظات --}}

            <div style="
                grid-column: 1 / -1;
            ">

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    ملاحظات
                </label>

                <textarea
                    name="notes"
                    rows="5"
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 12px 14px;
                        border: 1px solid #ddd0c1;
                        border-radius: 9px;
                        font-family: inherit;
                        resize: vertical;
                    "
                >{{ old('notes', $expense->notes) }}</textarea>

            </div>

        </div>


        <div style="
            margin-top: 25px;
            display: flex;
            gap: 10px;
        ">

            <button
                type="submit"
                style="
                    border: 0;
                    background: #8a6334;
                    color: white;
                    padding: 12px 22px;
                    border-radius: 9px;
                    font-family: inherit;
                    font-size: 14px;
                    font-weight: 700;
                    cursor: pointer;
                "
            >
                حفظ التعديلات
            </button>

            <a
                href="{{ route('admin.expenses.index') }}"
                style="
                    background: #f6f0e7;
                    color: #6d5749;
                    text-decoration: none;
                    padding: 12px 22px;
                    border-radius: 9px;
                    font-size: 14px;
                    font-weight: 700;
                "
            >
                إلغاء
            </a>

        </div>

    </form>

</div>


<style>

    @media (max-width: 700px) {

        .dashboard-card form > div {
            grid-template-columns: 1fr !important;
        }

    }

</style>

@endsection

