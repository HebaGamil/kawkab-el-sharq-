@extends('layouts.app')

@section('page-title', 'إضافة مصروف')

@section('content')

<div style="margin-bottom: 28px;">

    <h1 style="
        margin: 0;
        font-size: 28px;
        font-weight: 800;
    ">
        إضافة مصروف
    </h1>

    <p style="
        margin: 7px 0 0;
        color: #6d5749;
        font-size: 14px;
    ">
        تسجيل مصروف جديد للمقهى
    </p>

</div>


<div class="dashboard-card">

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
        action="{{ route('admin.expenses.store') }}"
        method="POST"
    >

        @csrf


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
                    value="{{ old('name') }}"
                    placeholder="مثال: شراء لبن"
                    required
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 12px 14px;
                        border: 1px solid #ddd0c1;
                        border-radius: 9px;
                        font-family: inherit;
                        outline: none;
                    "
                >

            </div>


            {{-- نوع المصروف --}}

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
                    value="{{ old('amount') }}"
                    placeholder="0.00"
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
                    value="{{ old('expense_date', request('date', now()->format('Y-m-d'))) }}"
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
                    placeholder="اكتب أي ملاحظات إضافية..."
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 12px 14px;
                        border: 1px solid #ddd0c1;
                        border-radius: 9px;
                        font-family: inherit;
                        resize: vertical;
                    "
                >{{ old('notes') }}</textarea>

            </div>

        </div>


        {{-- الأزرار --}}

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
                حفظ المصروف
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