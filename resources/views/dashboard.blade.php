@extends('layouts.app')

@section('page-title', 'لوحة التحكم')

@section('content')

    {{-- ================= العنوان ================= --}}

    <div style="margin-bottom: 28px;">

        <h1 style="margin: 0; font-size: 28px; font-weight: 800;">
            أهلاً بك 👋
        </h1>

        <p style="margin: 7px 0 0; color: #6d5749; font-size: 14px;">
            إليك ملخص أداء كوكب الشرق
        </p>

    </div>


    {{-- ========================================================= --}}
    {{--                    ملخص اليوم الحالي                       --}}
    {{-- ========================================================= --}}

    <div
        class="dashboard-card"
        style="margin-bottom: 22px;"
    >

        <div class="card-header">

            <div>

                <div class="card-title">
                    ملخص اليوم الحالي
                </div>

                <div class="card-subtitle">
                    {{ \Carbon\Carbon::parse($today)->translatedFormat('l d F Y') }}
                </div>

            </div>

            <div
                style="
                    background: #f6f0e7;
                    padding: 8px 14px;
                    border-radius: 8px;
                    font-size: 12px;
                    font-weight: 700;
                "
            >
                اليوم
            </div>

        </div>


        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-label">
                    مبيعات اليوم
                </div>

                <div class="stat-value">
                    {{ number_format($todaySales, 2) }} ج.م
                </div>

                <div class="stat-description">
                    إجمالي الطلبات المكتملة اليوم
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    عدد الطلبات
                </div>

                <div class="stat-value">
                    {{ $todayOrders }}
                </div>

                <div class="stat-description">
                    طلب مكتمل اليوم
                </div>

            </div>


            {{-- ================= مصروفات اليوم ================= --}}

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

                <a
                    href="{{ route('admin.expenses.create', ['date' => $today]) }}"
                    style="
                        display: inline-block;
                        margin-top: 12px;
                        background: #8a6334;
                        color: white;
                        text-decoration: none;
                        padding: 8px 12px;
                        border-radius: 8px;
                        font-size: 12px;
                        font-weight: 700;
                    "
                >
                    + إضافة مصروف اليوم
                </a>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    صافي الربح
                </div>

                <div class="stat-value">
                    {{ number_format($todayProfit, 2) }} ج.م
                </div>

                <div class="stat-description">
                    مؤقتًا قبل إضافة المصروفات
                </div>

            </div>

        </div>


        <div
            style="
                margin-top: 18px;
                background: #f6f0e7;
                border-radius: 12px;
                padding: 18px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
            "
        >

            <div>

                <div
                    style="
                        font-size: 12px;
                        color: #6d5749;
                        margin-bottom: 6px;
                    "
                >
                    أكثر منتج مبيعًا اليوم
                </div>


                @if ($todayBestSellingProduct)

                    <div
                        style="
                            font-size: 18px;
                            font-weight: 800;
                        "
                    >
                        {{ $todayBestSellingProduct['name'] }}
                    </div>

                    <div
                        style="
                            margin-top: 5px;
                            font-size: 12px;
                            color: #6d5749;
                        "
                    >
                        تم طلبه {{ $todayBestSellingProduct['quantity'] }} مرة
                    </div>

                @else

                    <div
                        style="
                            font-size: 15px;
                            font-weight: 700;
                        "
                    >
                        لا توجد طلبات مكتملة اليوم
                    </div>

                @endif

            </div>


            <div style="font-size: 35px;">
                🥤
            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{--                     التقويم + الرسم                        --}}
    {{-- ========================================================= --}}

    <div class="dashboard-grid">


        {{-- ================= الرسم البياني ================= --}}

        <div class="dashboard-card">

            <div class="card-header">

                <div>

                    <div class="card-title">
                        المبيعات اليومية
                    </div>

                    <div class="card-subtitle">
                        مبيعات كل يوم خلال {{ $monthName }} {{ $selectedYear }}
                    </div>

                </div>

            </div>


            <div
                style="
                    height: 320px;
                    display: flex;
                    align-items: flex-end;
                    gap: 7px;
                    padding: 25px 10px 10px;
                    overflow-x: auto;
                    background: #f6f0e7;
                    border-radius: 12px;
                "
            >

                @php

                    $maxSales = collect($dailySales)->max('sales');

                    if ($maxSales <= 0) {
                        $maxSales = 1;
                    }

                @endphp


                @foreach ($dailySales as $dayData)

                    @php

                        $height = ($dayData['sales'] / $maxSales) * 220;

                        if ($dayData['sales'] > 0 && $height < 12) {
                            $height = 12;
                        }

                        $isSelected =
                            $dayData['date'] === $selectedDate;

                    @endphp


                    <a
                        href="{{ route('dashboard', [
                            'month' => $selectedMonth,
                            'year' => $selectedYear,
                            'date' => $dayData['date']
                        ]) }}"
                        title="{{ $dayData['day'] }} {{ $monthName }} - {{ number_format($dayData['sales'], 2) }} ج.م"
                        style="
                            min-width: 25px;
                            flex: 1;
                            max-width: 45px;
                            height: 250px;
                            display: flex;
                            flex-direction: column;
                            justify-content: flex-end;
                            align-items: center;
                            text-decoration: none;
                        "
                    >

                        <div
                            style="
                                width: 100%;
                                height: {{ $height }}px;
                                min-height: 4px;
                                background: {{ $isSelected ? '#8a6334' : '#c49a5a' }};
                                border-radius: 7px 7px 3px 3px;
                                transition: 0.2s;
                            "
                        ></div>


                        <span
                            style="
                                margin-top: 7px;
                                font-size: 11px;
                                color: {{ $isSelected ? '#2b211c' : '#6d5749' }};
                                font-weight: {{ $isSelected ? '800' : '500' }};
                            "
                        >
                            {{ $dayData['day'] }}
                        </span>

                    </a>

                @endforeach

            </div>

        </div>


        {{-- ================= التقويم ================= --}}

        <div class="dashboard-card">

            <div class="card-header">

                <div>

                    <div class="card-title">
                        التقويم
                    </div>

                    <div class="card-subtitle">
                        اختاري اليوم لعرض تفاصيله
                    </div>

                </div>

            </div>


            <div
                style="
                    background: #f6f0e7;
                    border-radius: 12px;
                    padding: 20px;
                    text-align: center;
                "
            >

                <div
                    style="
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 10px;
                        margin-bottom: 20px;
                    "
                >

                    <a
                        href="{{ route('dashboard', [
                            'month' => $previousMonth->month,
                            'year' => $previousMonth->year,
                            'date' => $previousMonth->format('Y-m-d')
                        ]) }}"
                        title="الشهر السابق"
                        style="
                            width: 38px;
                            height: 38px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 9px;
                            background: white;
                            color: #3b2a22;
                            text-decoration: none;
                            font-size: 22px;
                            font-weight: bold;
                            flex-shrink: 0;
                        "
                    >
                        ‹
                    </a>


                    <div
                        style="
                            flex: 1;
                            background: white;
                            border-radius: 9px;
                            padding: 10px;
                            font-size: 15px;
                            font-weight: 800;
                            color: #3b2a22;
                        "
                    >
                        {{ $monthName }} {{ $selectedYear }}
                    </div>


                    <a
                        href="{{ route('dashboard', [
                            'month' => $nextMonth->month,
                            'year' => $nextMonth->year,
                            'date' => $nextMonth->format('Y-m-d')
                        ]) }}"
                        title="الشهر التالي"
                        style="
                            width: 38px;
                            height: 38px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 9px;
                            background: white;
                            color: #3b2a22;
                            text-decoration: none;
                            font-size: 22px;
                            font-weight: bold;
                            flex-shrink: 0;
                        "
                    >
                        ›
                    </a>

                </div>


                <div
                    style="
                        display: grid;
                        grid-template-columns: repeat(7, 1fr);
                        gap: 7px;
                        font-size: 12px;
                        margin-bottom: 7px;
                        font-weight: 800;
                        color: #6d5749;
                    "
                >

                    <div>أح</div>
                    <div>إث</div>
                    <div>ث</div>
                    <div>أر</div>
                    <div>خ</div>
                    <div>ج</div>
                    <div>س</div>

                </div>


                <div
                    style="
                        display: grid;
                        grid-template-columns: repeat(7, 1fr);
                        gap: 7px;
                        font-size: 12px;
                    "
                >

                    @for ($i = 0; $i < $firstDayOfWeek; $i++)

                        <div></div>

                    @endfor


                    @for (
                        $day = 1;
                        $day <= $startOfMonth->daysInMonth;
                        $day++
                    )

                        @php

                            $calendarDate = \Carbon\Carbon::create(
                                $selectedYear,
                                $selectedMonth,
                                $day
                            )->toDateString();

                            $isSelected =
                                $calendarDate === $selectedDate;

                            $isToday =
                                $calendarDate === now()->toDateString();

                        @endphp


                        <a
                            href="{{ route('dashboard', [
                                'month' => $selectedMonth,
                                'year' => $selectedYear,
                                'date' => $calendarDate
                            ]) }}"
                            style="
                                border: 0;
                                background: {{ $isSelected ? '#c49a5a' : '#ffffff' }};
                                color: #3b2a22;
                                border-radius: 8px;
                                min-height: 40px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                text-decoration: none;
                                font-family: inherit;
                                font-weight: {{ $isSelected || $isToday ? '800' : '500' }};
                                outline: {{ $isToday && !$isSelected ? '2px solid #c49a5a' : 'none' }};
                                outline-offset: -2px;
                                transition: 0.2s;
                            "
                        >
                            {{ $day }}
                        </a>

                    @endfor

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{--                    تفاصيل اليوم المختار                    --}}
    {{-- ========================================================= --}}

    <div
        class="dashboard-card"
        style="margin-top: 22px;"
    >

        <div class="card-header">

            <div>

                <div class="card-title">
                    تفاصيل اليوم المختار
                </div>

                <div class="card-subtitle">
                    {{ $selectedDateObject->translatedFormat('l d F Y') }}
                </div>

            </div>


            <div
                style="
                    background: #f6f0e7;
                    padding: 8px 14px;
                    border-radius: 8px;
                    font-size: 12px;
                    font-weight: 700;
                "
            >
                اليوم المحدد
            </div>

        </div>


        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-label">
                    مبيعات اليوم
                </div>

                <div class="stat-value">
                    {{ number_format($selectedDaySales, 2) }} ج.م
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    عدد الطلبات
                </div>

                <div class="stat-value">
                    {{ $selectedDayOrders }}
                </div>

                <div class="stat-description">
                    طلب مكتمل
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    المصروفات
                </div>

                <div class="stat-value">
                    {{ number_format($selectedDayExpenses, 2) }} ج.م
                </div>

                <div class="stat-description">
                    سيتم ربطها لاحقًا
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    صافي الربح
                </div>

                <div class="stat-value">
                    {{ number_format($selectedDayProfit, 2) }} ج.م
                </div>

                <div class="stat-description">
                    مؤقتًا قبل المصروفات
                </div>

            </div>

        </div>


        <div
            style="
                margin-top: 18px;
                background: #f6f0e7;
                border-radius: 12px;
                padding: 18px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
            "
        >

            <div>

                <div
                    style="
                        font-size: 12px;
                        color: #6d5749;
                        margin-bottom: 6px;
                    "
                >
                    أكثر منتج مبيعًا في هذا اليوم
                </div>


                @if ($selectedDayBestSellingProduct)

                    <div
                        style="
                            font-size: 18px;
                            font-weight: 800;
                        "
                    >
                        {{ $selectedDayBestSellingProduct['name'] }}
                    </div>

                    <div
                        style="
                            margin-top: 5px;
                            font-size: 12px;
                            color: #6d5749;
                        "
                    >
                        تم طلبه
                        {{ $selectedDayBestSellingProduct['quantity'] }}
                        مرة
                    </div>

                @else

                    <div
                        style="
                            font-size: 15px;
                            font-weight: 700;
                        "
                    >
                        لا توجد طلبات مكتملة في هذا اليوم
                    </div>

                @endif

            </div>


            <div style="font-size: 35px;">
                🥤
            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{--                     ملخص الشهر المختار                     --}}
    {{-- ========================================================= --}}

    <div
        class="dashboard-card"
        style="margin-top: 22px;"
    >

        <div class="card-header">

            <div>

                <div class="card-title">
                    ملخص الشهر المختار
                </div>

                <div class="card-subtitle">
                    {{ $monthName }} {{ $selectedYear }}
                </div>

            </div>

        </div>


        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-label">
                    إجمالي مبيعات الشهر
                </div>

                <div class="stat-value">
                    {{ number_format($monthlySales, 2) }} ج.م
                </div>

                <div class="stat-description">
                    الطلبات المكتملة
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    إجمالي الطلبات
                </div>

                <div class="stat-value">
                    {{ $monthlyOrders }}
                </div>

                <div class="stat-description">
                    طلب مكتمل خلال الشهر
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    مصروفات الشهر
                </div>

                <div class="stat-value">
                    {{ number_format($monthlyExpenses, 2) }} ج.م
                </div>

                <div class="stat-description">
                    سيتم ربط نظام المصروفات لاحقًا
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    صافي ربح الشهر
                </div>

                <div class="stat-value">
                    {{ number_format($monthlyProfit, 2) }} ج.م
                </div>

                <div class="stat-description">
                    مؤقتًا قبل إضافة المصروفات
                </div>

            </div>

        </div>


        <div style="margin-top: 22px;">

            <div
                style="
                    font-size: 15px;
                    font-weight: 800;
                    margin-bottom: 12px;
                "
            >
                أكثر المنتجات مبيعًا خلال الشهر
            </div>


            @if (count($monthlyBestSellingProducts) > 0)

                <div
                    style="
                        display: grid;
                        grid-template-columns: repeat(5, 1fr);
                        gap: 10px;
                    "
                >

                    @foreach ($monthlyBestSellingProducts as $index => $product)

                        <div
                            style="
                                background: #f6f0e7;
                                border-radius: 12px;
                                padding: 16px;
                            "
                        >

                            <div
                                style="
                                    font-size: 11px;
                                    color: #8a6334;
                                    font-weight: 800;
                                "
                            >
                                #{{ $index + 1 }}
                            </div>

                            <div
                                style="
                                    margin-top: 8px;
                                    font-size: 14px;
                                    font-weight: 800;
                                "
                            >
                                {{ $product['name'] }}
                            </div>

                            <div
                                style="
                                    margin-top: 5px;
                                    font-size: 12px;
                                    color: #6d5749;
                                "
                            >
                                {{ $product['quantity'] }} طلب
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div
                    style="
                        background: #f6f0e7;
                        border-radius: 12px;
                        padding: 18px;
                        color: #6d5749;
                        font-size: 13px;
                    "
                >
                    لا توجد طلبات مكتملة خلال هذا الشهر.
                </div>

            @endif

        </div>

    </div>


    {{-- ================= Responsive ================= --}}

    <style>

        /* ================= TABLET ================= */

        @media (max-width: 1000px) {

            .dashboard-grid {
                grid-template-columns: 1fr !important;
            }

            .dashboard-card [style*="repeat(5"] {
                grid-template-columns: repeat(3, 1fr) !important;
            }

            .dashboard-card {
                min-width: 0;
            }

            .stat-card {
                min-width: 0;
            }

            .stat-value {
                overflow-wrap: anywhere;
            }

        }


        /* ================= MOBILE ================= */

        @media (max-width: 750px) {

            .dashboard-card {
                padding: 18px;
            }

            .dashboard-card .card-header {
                gap: 12px;
                flex-wrap: wrap;
            }

            .dashboard-card [style*="margin-top: 18px"] {
                flex-wrap: wrap;
                align-items: flex-start !important;
            }

            .dashboard-card [style*="repeat(5"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .dashboard-card [style*="grid-template-columns: repeat(7"] {
                gap: 5px !important;
            }

            .dashboard-card [style*="min-height: 40px"] {
                min-height: 36px !important;
            }

        }


        /* ================= SMALL MOBILE ================= */

        @media (max-width: 480px) {

            .dashboard-card {
                padding: 14px;
                border-radius: 12px;
            }

            .dashboard-card .card-title {
                font-size: 15px;
            }

            .dashboard-card .card-subtitle {
                font-size: 10px;
            }

            .dashboard-card [style*="height: 320px"] {
                height: 260px !important;
                gap: 5px !important;
                padding: 18px 7px 8px !important;
            }

            .dashboard-card [style*="height: 250px"] {
                height: 205px !important;
            }

            .dashboard-card [style*="padding: 20px"] {
                padding: 12px !important;
            }

            .dashboard-card [style*="repeat(5"] {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
            }

            .dashboard-card [style*="repeat(5"] > div {
                padding: 12px !important;
                min-width: 0;
            }

            .dashboard-card [style*="min-height: 40px"] {
                min-height: 34px !important;
                font-size: 11px;
            }

            .dashboard-card [style*="grid-template-columns: repeat(7"] {
                gap: 4px !important;
            }

            .dashboard-card [style*="margin-top: 18px"] {
                padding: 14px !important;
            }

            .dashboard-card [style*="font-size: 35px"] {
                font-size: 28px !important;
            }

        }


        /* ================= EXTRA SMALL MOBILE ================= */

        @media (max-width: 360px) {

            .dashboard-card {
                padding: 11px;
            }

            .dashboard-card [style*="repeat(5"] {
                grid-template-columns: 1fr !important;
            }

            .dashboard-card [style*="grid-template-columns: repeat(7"] {
                gap: 3px !important;
            }

            .dashboard-card [style*="min-height: 40px"] {
                min-height: 30px !important;
                font-size: 10px;
            }

            .dashboard-card [style*="height: 320px"] {
                height: 230px !important;
            }

        }

    </style>
@endsection