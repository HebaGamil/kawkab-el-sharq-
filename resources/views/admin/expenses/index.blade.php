
@extends('layouts.app')

@section('page-title', 'المصروفات')

@section('content')

<div class="expenses-page">

    <div class="expenses-header">

        <div>
            <h1 class="expenses-title">
                المصروفات
            </h1>

            <p class="expenses-subtitle">
                إدارة ومتابعة مصروفات كوكب الشرق
            </p>
        </div>

        {{-- زر إضافة مصروف --}}

        <a
            href="{{ route('admin.expenses.create') }}"
            class="expenses-add-button"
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

    <div class="expenses-success">
        {{ session('success') }}
    </div>

@endif


{{-- رسائل الأخطاء --}}

@if ($errors->any())

    <div class="expenses-errors">

        <strong>
            يوجد خطأ:
        </strong>

        <ul>
            @foreach ($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach
        </ul>

    </div>

@endif


{{-- الإحصائيات --}}

<div class="stats-grid expenses-stats">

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

<div class="dashboard-card expenses-card">

    <div class="card-header expenses-card-header">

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
            class="expenses-secondary-button"
        >
            + إضافة مصروف
        </a>

    </div>


    @if ($expenses->count() > 0)

        <div class="expenses-table-wrapper">

            <table class="expenses-table">

                <thead>

                    <tr>

                        <th>
                            #
                        </th>

                        <th>
                            اسم المصروف
                        </th>

                        <th>
                            النوع
                        </th>

                        <th>
                            المبلغ
                        </th>

                        <th>
                            التاريخ
                        </th>

                        <th>
                            ملاحظات
                        </th>

                        <th>
                            الإجراءات
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach ($expenses as $expense)

                        <tr>

                            <td>
                                {{ $expense->id }}
                            </td>


                            <td class="expense-name">
                                {{ $expense->name }}
                            </td>


                            <td>

                                <span class="expense-category">
                                    {{ $expense->category }}
                                </span>

                            </td>


                            <td class="expense-amount">
                                {{ number_format($expense->amount, 2) }}
                                ج.م
                            </td>


                            <td>
                                {{ $expense->expense_date->format('Y-m-d') }}
                            </td>


                            <td class="expense-notes">
                                {{ $expense->notes ?: '—' }}
                            </td>


                            <td>

                                <div class="expenses-actions">

                                    {{-- تعديل --}}

                                    <a
                                        href="{{ route('admin.expenses.edit', $expense) }}"
                                        class="expense-edit-button"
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
                                            class="expense-delete-button"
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

        <div class="expenses-pagination">
            {{ $expenses->links() }}
        </div>


    @else

        <div class="expenses-empty">

            <div class="expenses-empty-icon">
                💰
            </div>

            <div class="expenses-empty-title">
                لا توجد مصروفات حتى الآن
            </div>

            <div class="expenses-empty-description">
                ابدئي بإضافة أول مصروف للمقهى.
            </div>


            {{-- زر إضافة أول مصروف --}}

            <a
                href="{{ route('admin.expenses.create') }}"
                class="expenses-empty-button"
            >
                + إضافة أول مصروف
            </a>

        </div>

    @endif

</div>


<style>

    .expenses-page {
        width: 100%;
        min-width: 0;
        margin-bottom: 28px;
        box-sizing: border-box;
    }

    .expenses-page *,
    .expenses-success,
    .expenses-errors,
    .expenses-card,
    .expenses-stats {
        box-sizing: border-box;
    }

    .expenses-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        min-width: 0;
    }

    .expenses-title {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
    }

    .expenses-subtitle {
        margin: 7px 0 0;
        color: #6d5749;
        font-size: 14px;
    }

    .expenses-add-button {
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
    }

    .expenses-success {
        background: #edf8ef;
        color: #2f6b3c;
        border: 1px solid #cde8d2;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    .expenses-errors {
        background: #fbeaea;
        color: #a33a3a;
        border: 1px solid #efcaca;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .expenses-errors ul {
        margin: 8px 0 0;
        padding-right: 20px;
    }

    .expenses-stats {
        margin-bottom: 22px;
        min-width: 0;
    }

    .expenses-card {
        width: 100%;
        min-width: 0;
    }

    .expenses-card-header {
        flex-wrap: wrap;
        gap: 12px;
    }

    .expenses-secondary-button {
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
    }

    .expenses-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .expenses-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .expenses-table thead tr {
        background: #f6f0e7;
        text-align: right;
    }

    .expenses-table th,
    .expenses-table td {
        padding: 14px;
        white-space: nowrap;
    }

    .expenses-table tbody tr {
        border-bottom: 1px solid #eee5da;
    }

    .expense-name {
        font-weight: 700;
    }

    .expense-category {
        display: inline-block;
        background: #f6f0e7;
        color: #6d5749;
        padding: 5px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .expense-amount {
        font-weight: 800;
    }

    .expense-notes {
        color: #6d5749;
        max-width: 200px;
        white-space: normal !important;
        overflow-wrap: anywhere;
    }

    .expenses-actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .expense-edit-button {
        display: inline-block;
        background: #f6f0e7;
        color: #6d5749;
        text-decoration: none;
        padding: 7px 11px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .expense-delete-button {
        border: 0;
        background: #fbeaea;
        color: #a33a3a;
        padding: 7px 11px;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .expenses-pagination {
        margin-top: 20px;
        max-width: 100%;
        overflow-x: auto;
    }

    .expenses-empty {
        background: #f6f0e7;
        border-radius: 12px;
        padding: 35px 20px;
        text-align: center;
        color: #6d5749;
    }

    .expenses-empty-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }

    .expenses-empty-title {
        font-size: 16px;
        font-weight: 800;
        color: #3b2a22;
    }

    .expenses-empty-description {
        margin-top: 7px;
        font-size: 13px;
    }

    .expenses-empty-button {
        display: inline-block;
        margin-top: 16px;
        background: #8a6334;
        color: white;
        text-decoration: none;
        padding: 10px 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }


    /* الشاشات المتوسطة */

    @media (max-width: 1000px) {

        .expenses-title {
            font-size: 25px;
        }

        .expenses-table th,
        .expenses-table td {
            padding: 12px;
        }

    }


    /* التابلت والموبايل */

    @media (max-width: 700px) {

        .stats-grid {
            grid-template-columns: 1fr !important;
        }

        .expenses-header {
            align-items: flex-start;
        }

        .expenses-add-button {
            padding: 10px 15px;
        }

        .expenses-card-header {
            align-items: flex-start;
        }

    }


    @media (max-width: 480px) {

        .expenses-page {
            margin-bottom: 20px;
        }

        .expenses-title {
            font-size: 23px;
        }

        .expenses-subtitle {
            font-size: 13px;
        }

        .expenses-header {
            flex-direction: column;
            align-items: stretch;
            gap: 13px;
        }

        .expenses-add-button {
            width: 100%;
        }

        .expenses-success,
        .expenses-errors {
            padding: 11px 12px;
            font-size: 13px;
        }

        .expenses-card-header {
            flex-direction: column;
            align-items: stretch;
        }

        .expenses-secondary-button {
            justify-content: center;
            width: 100%;
        }

        .expenses-empty {
            padding: 25px 12px;
        }

        .expenses-empty-title {
            font-size: 15px;
        }

        .expenses-empty-button {
            max-width: 100%;
        }

    }


    @media (max-width: 360px) {

        .expenses-title {
            font-size: 21px;
        }

        .expenses-add-button {
            font-size: 13px;
            padding: 10px 12px;
        }

        .expenses-empty {
            padding: 20px 10px;
        }

        .expenses-pagination {
            font-size: 12px;
        }

    }

</style>

@endsection
