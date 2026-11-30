@extends('layouts.app')

@section('page-title', 'المصروفات')

@section('content')

<div style="margin-bottom: 28px;">

    <div style="
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    ">

        <div>
            <h1 style="
                margin: 0;
                font-size: 28px;
                font-weight: 800;
            ">
                المصروفات
            </h1>

            <p style="
                margin: 7px 0 0;
                color: #6d5749;
                font-size: 14px;
            ">
                إدارة ومتابعة مصروفات كوكب الشرق
            </p>
        </div>


        {{-- زر إضافة مصروف --}}

        <a
            href="{{ route('admin.expenses.create') }}"
            style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                background: #8a6334;
                color: white;
                text-decoration: none;
                padding: 12px 20px;
                border-radius: 10px;
                font-size: 14px;
                font-weight: 700;
                box-shadow: 0 4px 10px rgba(138, 99, 52, 0.18);
                transition: 0.2s ease;
                white-space: nowrap;
            "
            onmouseover="this.style.background='#6f4e2a'"
            onmouseout="this.style.background='#8a6334'"
        >
            <span style="font-size: 18px;">+</span>
            إضافة مصروف
        </a>

    </div>

</div>


{{-- رسالة النجاح --}}

@if (session('success'))

    <div style="
        background: #edf8ef;
        color: #2f6b3c;
        border: 1px solid #cde8d2;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
    ">
        {{ session('success') }}
    </div>

@endif


{{-- رسائل الأخطاء --}}

@if ($errors->any())

    <div style="
        background: #fbeaea;
        color: #a33a3a;
        border: 1px solid #efcaca;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    ">

        <strong>
            يوجد خطأ:
        </strong>

        <ul style="
            margin: 8px 0 0;
            padding-right: 20px;
        ">

            @foreach ($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach

        </ul>

    </div>

@endif


{{-- الإحصائيات --}}

<div class="stats-grid" style="margin-bottom: 22px;">

    {{-- مصروفات اليوم --}}

    <div class="stat-card">

        <div class="stat-label">
            مصروفات اليوم
        </div>

        <div class="stat-value">
            {{ number_format($todayExpenses, 2) }} ج.م
        </div>

        <div class="stat-description">
            إجمالي مصروفات اليوم
        </div>

    </div>


    {{-- مصروفات الشهر --}}

    <div class="stat-card">

        <div class="stat-label">
            مصروفات الشهر
        </div>

        <div class="stat-value">
            {{ number_format($monthExpenses, 2) }} ج.م
        </div>

        <div class="stat-description">
            إجمالي مصروفات الشهر الحالي
        </div>

    </div>

</div>


{{-- سجل المصروفات --}}

<div class="dashboard-card">

    <div class="card-header">

        <div>

            <div class="card-title">
                سجل المصروفات
            </div>

            <div class="card-subtitle">
                جميع المصروفات المسجلة في المقهى
            </div>

        </div>


        {{-- زر إضافي داخل سجل المصروفات --}}

        <a
            href="{{ route('admin.expenses.create') }}"
            style="
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: #f6f0e7;
                color: #6d5749;
                text-decoration: none;
                padding: 9px 13px;
                border-radius: 8px;
                font-size: 12px;
                font-weight: 700;
                white-space: nowrap;
            "
        >
            + إضافة مصروف
        </a>

    </div>


    @if ($expenses->count() > 0)

        <div style="overflow-x: auto;">

            <table style="
                width: 100%;
                border-collapse: collapse;
                min-width: 750px;
            ">

                <thead>

                    <tr style="
                        background: #f6f0e7;
                        text-align: right;
                    ">

                        <th style="padding: 14px;">
                            #
                        </th>

                        <th style="padding: 14px;">
                            اسم المصروف
                        </th>

                        <th style="padding: 14px;">
                            النوع
                        </th>

                        <th style="padding: 14px;">
                            المبلغ
                        </th>

                        <th style="padding: 14px;">
                            التاريخ
                        </th>

                        <th style="padding: 14px;">
                            ملاحظات
                        </th>

                        <th style="padding: 14px;">
                            الإجراءات
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach ($expenses as $expense)

                        <tr style="
                            border-bottom: 1px solid #eee5da;
                        ">

                            <td style="padding: 14px;">
                                {{ $expense->id }}
                            </td>


                            <td style="
                                padding: 14px;
                                font-weight: 700;
                            ">
                                {{ $expense->name }}
                            </td>


                            <td style="padding: 14px;">

                                <span style="
                                    background: #f6f0e7;
                                    color: #6d5749;
                                    padding: 5px 10px;
                                    border-radius: 7px;
                                    font-size: 12px;
                                    font-weight: 600;
                                ">
                                    {{ $expense->category }}
                                </span>

                            </td>


                            <td style="
                                padding: 14px;
                                font-weight: 800;
                            ">
                                {{ number_format($expense->amount, 2) }}
                                ج.م
                            </td>


                            <td style="padding: 14px;">
                                {{ $expense->expense_date->format('Y-m-d') }}
                            </td>


                            <td style="
                                padding: 14px;
                                color: #6d5749;
                                max-width: 200px;
                            ">
                                {{ $expense->notes ?: '—' }}
                            </td>


                            <td style="padding: 14px;">

                                <div style="
                                    display: flex;
                                    gap: 7px;
                                    align-items: center;
                                ">

                                    {{-- تعديل --}}

                                    <a
                                        href="{{ route('admin.expenses.edit', $expense) }}"
                                        style="
                                            background: #f6f0e7;
                                            color: #6d5749;
                                            text-decoration: none;
                                            padding: 7px 11px;
                                            border-radius: 7px;
                                            font-size: 12px;
                                            font-weight: 700;
                                        "
                                    >
                                        تعديل
                                    </a>


                                    {{-- حذف --}}

                                    <form
                                        action="{{ route('admin.expenses.destroy', $expense) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا المصروف؟');"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            style="
                                                border: 0;
                                                background: #fbeaea;
                                                color: #a33a3a;
                                                padding: 7px 11px;
                                                border-radius: 7px;
                                                font-family: inherit;
                                                font-size: 12px;
                                                font-weight: 700;
                                                cursor: pointer;
                                            "
                                        >
                                            حذف
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        <div style="margin-top: 20px;">
            {{ $expenses->links() }}
        </div>


    @else

        <div style="
            background: #f6f0e7;
            border-radius: 12px;
            padding: 35px 20px;
            text-align: center;
            color: #6d5749;
        ">

            <div style="
                font-size: 40px;
                margin-bottom: 10px;
            ">
                💰
            </div>

            <div style="
                font-size: 16px;
                font-weight: 800;
                color: #3b2a22;
            ">
                لا توجد مصروفات حتى الآن
            </div>

            <div style="
                margin-top: 7px;
                font-size: 13px;
            ">
                ابدئي بإضافة أول مصروف للمقهى.
            </div>


            {{-- زر إضافة أول مصروف --}}

            <a
                href="{{ route('admin.expenses.create') }}"
                style="
                    display: inline-block;
                    margin-top: 16px;
                    background: #8a6334;
                    color: white;
                    text-decoration: none;
                    padding: 10px 17px;
                    border-radius: 8px;
                    font-size: 13px;
                    font-weight: 700;
                "
            >
                + إضافة أول مصروف
            </a>

        </div>

    @endif

</div>


<style>

    @media (max-width: 700px) {

        .stats-grid {
            grid-template-columns: 1fr !important;
        }

    }

</style>

@endsection