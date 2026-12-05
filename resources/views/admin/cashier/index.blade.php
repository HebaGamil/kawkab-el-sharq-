
@extends('layouts.app')

@section('page-title', 'الخزينه')

@section('content')

<div dir="rtl" class="cashier-page">

    {{-- ================= HEADER ================= --}}
    <div class="cashier-header">

        <div class="header-title">

            <div class="header-icon">
                💰
            </div>

            <div>
                <h1>الخزينه</h1>

                <p>
                    متابعة دخل ومصروفات الكافيه
                </p>
            </div>

        </div>

        <a href="{{ route('admin.expenses.create') }}" class="add-expense-btn">
            <span>+</span>
            إضافة مصروف
        </a>

    </div>


    {{-- ================= MAIN BALANCE ================= --}}
    <div class="main-balance">

        <div class="balance-content">

            <p class="balance-label">
                صافي الخزنة اليوم
            </p>

            <div class="balance-number">

                <span>
                    {{ number_format($todayNet, 2) }}
                </span>

                <small>
                    جنيه
                </small>

            </div>

            <p class="balance-description">
                الإيرادات - المصروفات
            </p>

        </div>

        <div class="balance-icon">
            🏦
        </div>

    </div>


    {{-- ================= TODAY MOVEMENT ================= --}}
    <section class="section">

        <div class="section-heading">

            <h2>
                حركة اليوم
            </h2>

            <p>
                ملخص الأموال الداخلة والخارجة اليوم
            </p>

        </div>


        <div class="today-cards">


            {{-- الإيرادات --}}
            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon income-icon">
                        ↗
                    </div>

                    <span class="stat-badge">
                        دخل
                    </span>

                </div>

                <p class="stat-title">
                    إيرادات اليوم
                </p>

                <div class="stat-value">
                    {{ number_format($todayRevenue, 2) }}

                    <small>
                        جنيه
                    </small>
                </div>

            </div>


            {{-- المصروفات --}}
            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon expense-icon">
                        ↘
                    </div>

                    <span class="stat-badge">
                        خرج
                    </span>

                </div>

                <p class="stat-title">
                    مصروفات اليوم
                </p>

                <div class="stat-value">
                    {{ number_format($todayExpenses, 2) }}

                    <small>
                        جنيه
                    </small>
                </div>

            </div>


            {{-- الطلبات --}}
            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon orders-icon">
                        🍽
                    </div>

                    <span class="stat-badge">
                        طلبات
                    </span>

                </div>

                <p class="stat-title">
                    عدد الطلبات اليوم
                </p>

                <div class="stat-value">
                    {{ $todayOrders }}

                    <small>
                        طلب
                    </small>
                </div>

            </div>

        </div>

    </section>


    {{-- ================= MONTH SUMMARY ================= --}}
    <section class="section">

        <div class="section-heading">

            <h2>
                ملخص الشهر
            </h2>

            <p>
                ملخص الإيرادات والمصروفات للشهر الحالي
            </p>

        </div>


        <div class="month-card">

            {{-- الإيرادات --}}
            <div class="month-item">

                <p>
                    الإيرادات
                </p>

                <strong>
                    {{ number_format($monthRevenue, 2) }}

                    <small>
                        جنيه
                    </small>
                </strong>

                <div class="progress-bar">
                    <div
                        class="progress-income"
                        style="width: {{ $monthRevenue > 0 ? min(($monthRevenue / max($monthRevenue, $monthExpenses, 1)) * 100, 100) : 0 }}%;">
                    </div>
                </div>

            </div>


            {{-- المصروفات --}}
            <div class="month-item">

                <p>
                    المصروفات
                </p>

                <strong>
                    {{ number_format($monthExpenses, 2) }}

                    <small>
                        جنيه
                    </small>
                </strong>

                <div class="progress-bar">
                    <div
                        class="progress-expense"
                        style="width: {{ $monthExpenses > 0 ? min(($monthExpenses / max($monthRevenue, $monthExpenses, 1)) * 100, 100) : 0 }}%;">
                    </div>
                </div>

            </div>


            {{-- صافي الشهر --}}
            <div class="month-item">

                <p>
                    صافي الشهر
                </p>

                <strong>
                    {{ number_format($monthNet, 2) }}

                    <small>
                        جنيه
                    </small>
                </strong>

                <div class="progress-bar">
                    <div
                        class="progress-net"
                        style="width: {{ $monthNet > 0 && $monthRevenue > 0 ? min(($monthNet / $monthRevenue) * 100, 100) : 0 }}%;">
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- ================= BOTTOM AREA ================= --}}
    <div class="bottom-grid">


        {{-- آخر الحركات --}}
        <div class="transactions-card">

            <div class="card-heading">

                <div>
                    <h2>
                        آخر الحركات
                    </h2>

                    <p>
                        أحدث العمليات المالية
                    </p>
                </div>

            </div>


            <div class="empty-transactions">

                <div class="empty-icon">
                    📋
                </div>

                <h3>
                    لا توجد حركات حتى الآن
                </h3>

                <p>
                    ستظهر هنا الطلبات والمصروفات المسجلة
                </p>

            </div>

        </div>


        {{-- التقرير السريع --}}
        <div class="quick-report">

            <div class="card-heading">

                <div>
                    <h2>
                        تقرير سريع
                    </h2>

                    <p>
                        نظرة سريعة على أداء الخزنة
                    </p>
                </div>

            </div>


            <div class="report-content">

                <div class="report-row">

                    <span>
                        عدد طلبات الشهر
                    </span>

                    <strong>
                        {{ $monthOrders }}
                    </strong>

                </div>


                <div class="report-row">

                    <span>
                        متوسط قيمة الطلب
                    </span>

                    <strong>
                        {{ $monthOrders > 0 ? number_format($monthRevenue / $monthOrders, 2) : '0.00' }}
                        جنيه
                    </strong>

                </div>


                <div class="report-row">

                    <span>
                        صافي الشهر
                    </span>

                    <strong class="report-net">
                        {{ number_format($monthNet, 2) }}
                        جنيه
                    </strong>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= QUICK ACTIONS ================= --}}
    <div class="actions-grid">


        <a href="{{ route('admin.expenses.create') }}" class="action-card">

            <div class="action-icon">
                +
            </div>

            <div>
                <h3>
                    إضافة مصروف
                </h3>

                <p>
                    تسجيل مبلغ تم دفعه من الخزنة
                </p>
            </div>

        </a>


        <a href="{{ route('admin.expenses.index') }}" class="action-card">

            <div class="action-icon">
                📋
            </div>

            <div>
                <h3>
                    سجل المصروفات
                </h3>

                <p>
                    عرض جميع المصروفات والحركات
                </p>
            </div>

        </a>

    </div>

</div>


<style>

/* =====================================================
   PAGE
===================================================== */

.cashier-page {
    background-color: #C8B6A6;
    min-height: calc(100vh - 80px);
    padding: 32px;
    color: #3E2723;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

.cashier-page *,
.cashier-page *::before,
.cashier-page *::after {
    box-sizing: border-box;
}

.cashier-page h1,
.cashier-page h2,
.cashier-page h3,
.cashier-page p {
    overflow-wrap: break-word;
}


/* =====================================================
   HEADER
===================================================== */

.cashier-header {
    background: #F8F4F0;
    border: 1px solid #B8A394;
    border-radius: 22px;
    padding: 24px 28px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 24px;

    box-shadow: 0 5px 18px rgba(62, 39, 35, 0.08);

    min-width: 0;
}


.header-title {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
}


.header-icon {
    width: 58px;
    height: 58px;

    flex-shrink: 0;

    background: #E8DDD4;

    border-radius: 17px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 28px;
}


.header-title h1 {
    margin: 0;

    color: #3E2723;

    font-size: 30px;
    font-weight: 900;
}


.header-title p {
    margin: 5px 0 0;

    color: #6D5147;

    font-size: 14px;
}


.add-expense-btn {
    background: #3E2723;
    color: white;

    text-decoration: none;

    padding: 13px 20px;

    border-radius: 14px;

    font-weight: 800;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    transition: 0.2s;

    white-space: nowrap;

    flex-shrink: 0;
}


.add-expense-btn:hover {
    background: #2B1915;
    color: white;

    transform: translateY(-1px);
}


.add-expense-btn span {
    font-size: 21px;
}


/* =====================================================
   MAIN BALANCE
===================================================== */

.main-balance {
    background: #3E2723;

    min-height: 210px;

    border-radius: 24px;

    padding: 32px 38px;

    color: white;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 35px;

    box-shadow: 0 8px 25px rgba(62, 39, 35, 0.18);

    min-width: 0;
}


.balance-content {
    min-width: 0;
}


.balance-label {
    margin: 0 0 10px;

    color: #DCCBC0;

    font-size: 15px;
}


.balance-number {
    display: flex;
    align-items: baseline;
    gap: 10px;

    flex-wrap: wrap;
}


.balance-number span {
    font-size: 48px;
    line-height: 1;

    font-weight: 900;

    color: white;

    overflow-wrap: anywhere;
}


.balance-number small {
    color: #DCCBC0;

    font-size: 14px;
}


.balance-description {
    margin: 13px 0 0;

    color: #CBB8AC;

    font-size: 13px;
}


.balance-icon {
    width: 82px;
    height: 82px;

    flex-shrink: 0;

    border-radius: 23px;

    background: rgba(255,255,255,0.08);

    border: 1px solid rgba(255,255,255,0.1);

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 37px;
}


/* =====================================================
   SECTION
===================================================== */

.section {
    margin-bottom: 35px;
    min-width: 0;
}


.section-heading {
    margin-bottom: 17px;
}


.section-heading h2 {
    margin: 0;

    color: #3E2723;

    font-size: 22px;

    font-weight: 900;
}


.section-heading p {
    margin: 5px 0 0;

    color: #6D5147;

    font-size: 13px;
}


/* =====================================================
   TODAY CARDS
===================================================== */

.today-cards {
    display: grid;

    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 18px;

    min-width: 0;
}


.stat-card {
    background: #F8F4F0;

    border: 1px solid #B8A394;

    border-radius: 20px;

    padding: 22px;

    min-height: 175px;

    min-width: 0;

    box-shadow: 0 4px 15px rgba(62, 39, 35, 0.06);
}


.stat-top {
    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 22px;

    gap: 10px;
}


.stat-icon {
    width: 46px;
    height: 46px;

    flex-shrink: 0;

    border-radius: 14px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 23px;

    font-weight: 900;
}


.income-icon {
    background: #E3EDE4;
    color: #41634A;
}


.expense-icon {
    background: #F0E1DD;
    color: #7A4238;
}


.orders-icon {
    background: #EDE5D7;
    color: #765A2F;
}


.stat-badge {
    background: #E8DDD4;

    color: #5B4037;

    padding: 6px 11px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 800;
}


.stat-title {
    color: #6D5147;

    margin: 0 0 7px;

    font-size: 14px;
}


.stat-value {
    color: #3E2723;

    font-size: 29px;

    font-weight: 900;

    overflow-wrap: anywhere;
}


.stat-value small {
    font-size: 12px;

    color: #795548;

    font-weight: 600;
}


/* =====================================================
   MONTH CARD
===================================================== */

.month-card {
    background: #F8F4F0;

    border: 1px solid #B8A394;

    border-radius: 22px;

    padding: 26px;

    display: grid;

    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 25px;

    min-width: 0;

    box-shadow: 0 4px 15px rgba(62, 39, 35, 0.06);
}


.month-item {
    padding: 5px 15px;
    min-width: 0;
}


.month-item:not(:last-child) {
    border-left: 1px solid #D8CCC4;
}


.month-item p {
    margin: 0 0 9px;

    color: #6D5147;

    font-size: 14px;
}


.month-item strong {
    color: #3E2723;

    font-size: 27px;

    font-weight: 900;

    overflow-wrap: anywhere;
}


.month-item strong small {
    font-size: 12px;

    color: #795548;
}


.progress-bar {
    width: 100%;

    height: 7px;

    background: #E5DCD5;

    border-radius: 20px;

    margin-top: 15px;

    overflow: hidden;
}


.progress-income,
.progress-expense,
.progress-net {
    height: 100%;

    border-radius: 20px;
}


.progress-income {
    background: #657D69;
}


.progress-expense {
    background: #9A6257;
}


.progress-net {
    background: #6D4C41;
}


/* =====================================================
   BOTTOM GRID
===================================================== */

.bottom-grid {
    display: grid;

    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);

    gap: 20px;

    margin-bottom: 22px;

    min-width: 0;
}


.transactions-card,
.quick-report {
    background: #F8F4F0;

    border: 1px solid #B8A394;

    border-radius: 22px;

    min-height: 280px;

    min-width: 0;

    box-shadow: 0 4px 15px rgba(62, 39, 35, 0.06);
}


.card-heading {
    padding: 21px 24px;

    border-bottom: 1px solid #DDD2CB;
}


.card-heading h2 {
    margin: 0;

    color: #3E2723;

    font-size: 19px;

    font-weight: 900;
}


.card-heading p {
    margin: 4px 0 0;

    color: #795548;

    font-size: 12px;
}


.empty-transactions {
    min-height: 195px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    text-align: center;

    padding: 15px;
}


.empty-icon {
    width: 52px;
    height: 52px;

    border-radius: 16px;

    background: #E8DDD4;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 24px;

    margin-bottom: 12px;
}


.empty-transactions h3 {
    margin: 0;

    color: #3E2723;

    font-size: 15px;
}


.empty-transactions p {
    margin: 6px 0 0;

    color: #795548;

    font-size: 12px;
}


/* =====================================================
   QUICK REPORT
===================================================== */

.report-content {
    padding: 20px 24px;
}


.report-row {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    padding: 15px 0;

    border-bottom: 1px solid #E1D7D0;
}


.report-row:last-child {
    border-bottom: none;
}


.report-row span {
    color: #6D5147;

    font-size: 13px;
}


.report-row strong {
    color: #3E2723;

    font-size: 15px;

    font-weight: 900;

    text-align: left;
    overflow-wrap: anywhere;
}


.report-net {
    color: #5C765F !important;
}


/* =====================================================
   ACTIONS
===================================================== */

.actions-grid {
    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 18px;

    min-width: 0;
}


.action-card {
    background: #F8F4F0;

    border: 1px solid #B8A394;

    border-radius: 20px;

    padding: 21px;

    display: flex;

    align-items: center;

    gap: 16px;

    text-decoration: none;

    transition: 0.2s;

    min-width: 0;

    box-shadow: 0 4px 15px rgba(62, 39, 35, 0.05);
}


.action-card:hover {
    transform: translateY(-2px);

    box-shadow: 0 8px 20px rgba(62, 39, 35, 0.12);
}


.action-icon {
    width: 54px;
    height: 54px;

    flex-shrink: 0;

    border-radius: 16px;

    background: #E8DDD4;

    color: #3E2723;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 25px;

    font-weight: 900;
}


.action-card h3 {
    margin: 0;

    color: #3E2723;

    font-size: 16px;

    font-weight: 900;
}


.action-card p {
    margin: 5px 0 0;

    color: #795548;

    font-size: 12px;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1100px) {

    .cashier-page {
        padding: 24px;
    }

    .today-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bottom-grid {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 900px) {

    .cashier-page {
        padding: 20px;
    }

    .today-cards {
        grid-template-columns: 1fr;
    }

    .month-card {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .month-item:not(:last-child) {
        border-left: none;
        border-bottom: 1px solid #D8CCC4;

        padding-bottom: 20px;
    }

    .month-item {
        padding: 5px 10px 15px;
    }

    .bottom-grid {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 600px) {

    .cashier-page {
        padding: 14px;
    }

    .cashier-header {
        padding: 18px;

        flex-direction: column;

        align-items: stretch;

        gap: 15px;

        border-radius: 18px;
    }

    .header-title {
        gap: 12px;
    }

    .header-icon {
        width: 48px;
        height: 48px;

        font-size: 24px;
    }

    .header-title h1 {
        font-size: 25px;
    }

    .header-title p {
        font-size: 13px;
    }

    .add-expense-btn {
        width: 100%;
        box-sizing: border-box;
        justify-content: center;
    }

    .main-balance {
        padding: 25px 20px;

        min-height: 180px;

        border-radius: 20px;

        margin-bottom: 25px;
    }

    .balance-number span {
        font-size: 38px;
    }

    .balance-icon {
        display: none;
    }

    .section {
        margin-bottom: 25px;
    }

    .section-heading h2 {
        font-size: 20px;
    }

    .stat-card {
        padding: 18px;
        min-height: auto;
    }

    .stat-value {
        font-size: 26px;
    }

    .month-card {
        padding: 20px 15px;
        border-radius: 18px;
    }

    .month-item strong {
        font-size: 24px;
    }

    .transactions-card,
    .quick-report {
        border-radius: 18px;
    }

    .card-heading {
        padding: 18px;
    }

    .report-content {
        padding: 15px 18px;
    }

    .actions-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .action-card {
        padding: 17px;
        gap: 12px;
    }

}


@media (max-width: 400px) {

    .cashier-page {
        padding: 10px;
    }

    .cashier-header {
        padding: 15px;
    }

    .header-title h1 {
        font-size: 22px;
    }

    .main-balance {
        padding: 22px 16px;
    }

    .balance-number {
        gap: 7px;
    }

    .balance-number span {
        font-size: 32px;
    }

    .balance-number small {
        font-size: 12px;
    }

    .section-heading h2 {
        font-size: 18px;
    }

    .stat-card {
        padding: 15px;
    }

    .stat-value {
        font-size: 23px;
    }

    .month-card {
        padding: 17px 12px;
    }

    .month-item strong {
        font-size: 22px;
    }

    .card-heading {
        padding: 16px;
    }

    .report-content {
        padding: 12px 15px;
    }

    .report-row {
        gap: 8px;
        flex-wrap: wrap;
    }

    .report-row span {
        font-size: 12px;
    }

    .report-row strong {
        font-size: 13px;
    }

    .action-card {
        padding: 14px;
    }

    .action-icon {
        width: 45px;
        height: 45px;
        font-size: 21px;
    }

    .action-card h3 {
        font-size: 14px;
    }

    .action-card p {
        font-size: 11px;
    }

}


@media (max-width: 320px) {

    .cashier-page {
        padding: 8px;
    }

    .header-title {
        gap: 9px;
    }

    .header-icon {
        width: 42px;
        height: 42px;
        font-size: 21px;
    }

    .header-title h1 {
        font-size: 20px;
    }

    .balance-number span {
        font-size: 28px;
    }

    .stat-value {
        font-size: 21px;
    }

    .month-item strong {
        font-size: 20px;
    }

}

</style>

@endsection
