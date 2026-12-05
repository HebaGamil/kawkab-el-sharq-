@extends('layouts.app')

@section('page-title', 'التقارير')

@section('content')

<style>
    .reports-page {
        direction: rtl;
        min-height: 100vh;
        background: #C8B6A6;
        padding: 25px;
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
    }

    .reports-page *,
    .reports-page *::before,
    .reports-page *::after {
        box-sizing: border-box;
    }

    /* ================= HEADER ================= */

    .reports-header {
        background: #F8F4F0;
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 25px;
        border: 1px solid #D8C8BB;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        min-width: 0;
    }

    .reports-title {
        min-width: 0;
    }

    .reports-title h1 {
        margin: 0;
        color: #3E2723;
        font-size: 28px;
        font-weight: 800;
    }

    .reports-title p {
        margin: 8px 0 0;
        color: #6D5147;
        font-size: 15px;
    }

    /* ================= YEAR ================= */

    .year-form {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .year-form label {
        color: #3E2723;
        font-weight: 700;
        flex-shrink: 0;
    }

    .year-form select {
        min-width: 130px;
        padding: 11px 15px;
        border: 1px solid #CDBBAE;
        border-radius: 10px;
        background: #FFFFFF;
        color: #3E2723;
        font-size: 15px;
        font-weight: 600;
        outline: none;
        cursor: pointer;
        max-width: 100%;
    }

    .year-form button {
        border: none;
        padding: 11px 18px;
        border-radius: 10px;
        background: #3E2723;
        color: white;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
        flex-shrink: 0;
    }

    .year-form button:hover {
        background: #5D4037;
    }

    /* ================= STAT CARDS ================= */

    .reports-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 25px;
        min-width: 0;
    }

    .stat-card {
        background: #F8F4F0;
        border: 1px solid #D8C8BB;
        border-radius: 18px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 18px;
        box-shadow: 0 5px 15px rgba(62, 39, 35, 0.06);
        min-width: 0;
    }

    .stat-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        background: #E8DDD5;
    }

    .stat-info {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .stat-info span {
        display: block;
        color: #6D5147;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .stat-info strong {
        display: block;
        color: #3E2723;
        font-size: 25px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* ================= CHART ================= */

    .chart-card {
        background: #F8F4F0;
        border: 1px solid #D8C8BB;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(62, 39, 35, 0.06);
        min-width: 0;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
        flex-wrap: wrap;
        min-width: 0;
    }

    .chart-header h2 {
        margin: 0;
        color: #3E2723;
        font-size: 21px;
        font-weight: 800;
    }

    .chart-header span {
        color: #6D5147;
        font-size: 14px;
    }

    .chart-container {
        position: relative;
        width: 100%;
        height: 430px;
        background: #FFFDFC;
        border: 1px solid #E2D6CC;
        border-radius: 15px;
        padding: 15px;
        box-sizing: border-box;
        overflow-x: auto;
        overflow-y: hidden;
        min-width: 0;
    }

    #salesChart {
        display: block;
        width: 100%;
        height: 100%;
    }

    /* ================= MONTH TABLE ================= */

    .months-card {
        background: #F8F4F0;
        border: 1px solid #D8C8BB;
        border-radius: 20px;
        padding: 25px;
        margin-top: 25px;
        box-shadow: 0 5px 15px rgba(62, 39, 35, 0.06);
        min-width: 0;
    }

    .months-card h2 {
        margin: 0 0 20px;
        color: #3E2723;
        font-size: 21px;
    }

    .months-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .months-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .months-table th {
        background: #E8DDD5;
        color: #3E2723;
        padding: 14px;
        text-align: right;
        font-size: 14px;
    }

    .months-table td {
        padding: 14px;
        border-bottom: 1px solid #E6DCD4;
        color: #6D5147;
        font-size: 14px;
    }

    .months-table tr:last-child td {
        border-bottom: none;
    }

    .revenue-value {
        color: #3E2723;
        font-weight: 800;
    }

    .zero-revenue {
        color: #9A8A80;
    }

    /* ================= RESPONSIVE ================= */

    @media (max-width: 768px) {

        .reports-page {
            padding: 15px;
        }

        .reports-stats {
            grid-template-columns: 1fr;
        }

        .reports-header {
            padding: 20px;
        }

        .year-form {
            width: 100%;
        }

        .year-form select {
            flex: 1;
            min-width: 0;
        }

        .chart-container {
            height: 350px;
        }

        .chart-card,
        .months-card {
            padding: 20px;
        }
    }

    /* ================= SMALL SCREENS ================= */

    @media (max-width: 600px) {

        .reports-page {
            padding: 12px;
        }

        .reports-header {
            padding: 18px;
            gap: 18px;
            border-radius: 16px;
        }

        .reports-title h1 {
            font-size: 24px;
        }

        .reports-title p {
            font-size: 13px;
            line-height: 1.7;
        }

        .year-form {
            gap: 8px;
        }

        .year-form label {
            font-size: 14px;
        }

        .year-form select {
            padding: 10px;
            font-size: 14px;
        }

        .year-form button {
            padding: 10px 15px;
            font-size: 14px;
        }

        .reports-stats {
            gap: 12px;
            margin-bottom: 18px;
        }

        .stat-card {
            padding: 16px;
            gap: 13px;
            border-radius: 15px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            font-size: 23px;
            border-radius: 12px;
        }

        .stat-info span {
            font-size: 13px;
        }

        .stat-info strong {
            font-size: 21px;
        }

        .chart-card,
        .months-card {
            padding: 16px;
            border-radius: 16px;
        }

        .chart-header {
            margin-bottom: 18px;
            gap: 8px;
        }

        .chart-header h2 {
            font-size: 18px;
        }

        .chart-header span {
            font-size: 12px;
        }

        .chart-container {
            height: 320px;
            padding: 10px;
        }

        .months-card {
            margin-top: 18px;
        }

        .months-card h2 {
            font-size: 18px;
        }

        .months-table th,
        .months-table td {
            padding: 12px;
            font-size: 13px;
        }
    }

    /* ================= VERY SMALL SCREENS ================= */

    @media (max-width: 400px) {

        .reports-page {
            padding: 9px;
        }

        .reports-header {
            padding: 14px;
        }

        .reports-title h1 {
            font-size: 21px;
        }

        .reports-title p {
            font-size: 12px;
        }

        .year-form {
            gap: 6px;
        }

        .year-form label {
            font-size: 13px;
        }

        .year-form select {
            padding: 9px 7px;
            font-size: 13px;
        }

        .year-form button {
            padding: 9px 12px;
            font-size: 13px;
        }

        .stat-card {
            padding: 13px;
            gap: 10px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            font-size: 20px;
        }

        .stat-info span {
            font-size: 12px;
        }

        .stat-info strong {
            font-size: 18px;
        }

        .chart-card,
        .months-card {
            padding: 13px;
        }

        .chart-header h2 {
            font-size: 16px;
        }

        .chart-header span {
            font-size: 11px;
        }

        .chart-container {
            height: 290px;
            padding: 8px;
        }

        .months-card h2 {
            font-size: 16px;
        }
    }

    /* ================= EXTRA SMALL SCREENS ================= */

    @media (max-width: 350px) {

        .reports-page {
            padding: 7px;
        }

        .reports-header {
            padding: 12px;
        }

        .year-form {
            flex-wrap: wrap;
        }

        .year-form label {
            width: 100%;
        }

        .year-form select {
            flex: 1;
        }

        .stat-card {
            padding: 11px;
        }

        .stat-info strong {
            font-size: 16px;
        }

        .chart-container {
            height: 270px;
        }
    }
</style>


<div class="reports-page">

    {{-- ================= HEADER ================= --}}

    <div class="reports-header">

        <div class="reports-title">

            <h1>
                📊 التقارير
            </h1>

            <p>
                متابعة وتحليل مبيعات كوكب الشرق خلال عام {{ $year }}
            </p>

        </div>


        <form
            action="{{ route('admin.reports') }}"
            method="GET"
            class="year-form"
        >

            <label for="year">
                السنة:
            </label>

            <select
                name="year"
                id="year"
                onchange="this.form.submit()"
            >

                @foreach($years as $availableYear)

                    <option
                        value="{{ $availableYear }}"
                        {{ $availableYear == $year ? 'selected' : '' }}
                    >
                        {{ $availableYear }}
                    </option>

                @endforeach

            </select>

            <button type="submit">
                عرض
            </button>

        </form>

    </div>


    {{-- ================= STATISTICS ================= --}}

    <div class="reports-stats">

        <div class="stat-card">

            <div class="stat-icon">
                💰
            </div>

            <div class="stat-info">

                <span>
                    إجمالي مبيعات سنة {{ $year }}
                </span>

                <strong>
                    {{ number_format($totalRevenue, 2) }} جنيه
                </strong>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                🧾
            </div>

            <div class="stat-info">

                <span>
                    إجمالي الطلبات
                </span>

                <strong>
                    {{ number_format($ordersCount) }}
                </strong>

            </div>

        </div>

    </div>


    {{-- ================= CHART ================= --}}

    <div class="chart-card">

        <div class="chart-header">

            <div>

                <h2>
                    📈 حركة المبيعات خلال السنة
                </h2>

            </div>

            <span>
                المبيعات الشهرية لعام {{ $year }}
            </span>

        </div>


        <div class="chart-container">

            <canvas id="salesChart"></canvas>

        </div>

    </div>


    {{-- ================= MONTH TABLE ================= --}}

    <div class="months-card">

        <h2>
            📅 تفاصيل المبيعات الشهرية
        </h2>

        <div class="months-table-wrapper">

            <table class="months-table">

                <thead>

                    <tr>

                        <th>
                            الشهر
                        </th>

                        <th>
                            إجمالي المبيعات
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($months as $index => $month)

                        @php
                            $revenue = $monthlyRevenue[$index] ?? 0;
                        @endphp

                        <tr>

                            <td>
                                {{ $month }}
                            </td>

                            <td>

                                @if($revenue > 0)

                                    <span class="revenue-value">
                                        {{ number_format($revenue, 2) }} جنيه
                                    </span>

                                @else

                                    <span class="zero-revenue">
                                        لا توجد مبيعات
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>


<script>

    const months = @json($months);

    const revenues = @json($monthlyRevenue);


    const canvas = document.getElementById('salesChart');

    const ctx = canvas.getContext('2d');


    function drawChart() {

        const container = canvas.parentElement;

        const isSmallScreen = window.innerWidth <= 600;

        const availableWidth = container.clientWidth - 30;

        const width = isSmallScreen
            ? Math.max(availableWidth, 650)
            : availableWidth;

        const height = container.clientHeight - 30;


        canvas.width = width;
        canvas.height = height;

        canvas.style.width = width + 'px';
        canvas.style.height = height + 'px';


        /* ================= المسافات ================= */

        const paddingLeft = 70;
        const paddingRight = 30;
        const paddingTop = 45;
        const paddingBottom = 65;


        const chartWidth =
            width - paddingLeft - paddingRight;

        const chartHeight =
            height - paddingTop - paddingBottom;


        ctx.clearRect(
            0,
            0,
            width,
            height
        );


        /* ================= أعلى قيمة ================= */

        const maxRevenue = Math.max(...revenues);


        /*
        لو المبيعات قليلة:
        نخلي أعلى رقم مناسب للقيم الفعلية
        بدل ما نعمل مساحة كبيرة جدًا.
        */

        let maxValue;

        if (maxRevenue <= 0) {

            maxValue = 10;

        } else if (maxRevenue <= 10) {

            maxValue = 10;

        } else if (maxRevenue <= 20) {

            maxValue = 20;

        } else if (maxRevenue <= 50) {

            maxValue = 50;

        } else if (maxRevenue <= 100) {

            maxValue = 100;

        } else {

            maxValue =
                Math.ceil(maxRevenue / 50) * 50;

        }


        /* ================= خطوط الشبكة ================= */

        const gridLines = 5;


        ctx.font = '12px Arial';

        ctx.textAlign = 'right';

        ctx.textBaseline = 'middle';


        for (let i = 0; i <= gridLines; i++) {

            const y =
                paddingTop +
                (chartHeight / gridLines) * i;


            ctx.beginPath();

            ctx.moveTo(
                paddingLeft,
                y
            );

            ctx.lineTo(
                width - paddingRight,
                y
            );


            ctx.strokeStyle = '#E5DAD2';

            ctx.lineWidth = 1;

            ctx.stroke();


            const value =
                maxValue -
                (maxValue / gridLines) * i;


            ctx.fillStyle = '#6D5147';


            ctx.fillText(
                Math.round(value).toLocaleString('ar-EG'),
                paddingLeft - 10,
                y
            );

        }


        /* ================= نقاط الرسم ================= */

        const points = revenues.map(
            (revenue, index) => {

                const x =
                    paddingLeft +
                    (chartWidth / 11) * index;


                const y =
                    paddingTop +
                    chartHeight -
                    (revenue / maxValue) * chartHeight;


                return {
                    x: x,
                    y: y,
                    value: Number(revenue)
                };

            }
        );


        /* ================= المساحة أسفل الخط ================= */

        if (points.length > 0) {

            ctx.beginPath();

            ctx.moveTo(
                points[0].x,
                paddingTop + chartHeight
            );


            points.forEach(point => {

                ctx.lineTo(
                    point.x,
                    point.y
                );

            });


            ctx.lineTo(
                points[points.length - 1].x,
                paddingTop + chartHeight
            );


            ctx.closePath();


            ctx.fillStyle =
                'rgba(62, 39, 35, 0.08)';

            ctx.fill();

        }


        /* ================= خط المبيعات ================= */

        if (points.length > 0) {

            ctx.beginPath();


            points.forEach(
                (point, index) => {

                    if (index === 0) {

                        ctx.moveTo(
                            point.x,
                            point.y
                        );

                    } else {

                        ctx.lineTo(
                            point.x,
                            point.y
                        );

                    }

                }
            );


            ctx.strokeStyle = '#3E2723';

            ctx.lineWidth = 3;

            ctx.lineJoin = 'round';

            ctx.lineCap = 'round';

            ctx.stroke();

        }


        /* ================= النقاط + قيمة المبيعات ================= */

        points.forEach(point => {

            /* النقطة */

            ctx.beginPath();

            ctx.arc(
                point.x,
                point.y,
                6,
                0,
                Math.PI * 2
            );

            ctx.fillStyle = '#3E2723';

            ctx.fill();


            /* الدائرة الداخلية */

            ctx.beginPath();

            ctx.arc(
                point.x,
                point.y,
                3,
                0,
                Math.PI * 2
            );

            ctx.fillStyle = '#FFFFFF';

            ctx.fill();


            /*
            إظهار قيمة المبيعات فوق النقطة
            فقط لو فيه مبيعات
            */

            if (point.value > 0) {

                ctx.font = 'bold 12px Arial';

                ctx.textAlign = 'center';

                ctx.textBaseline = 'bottom';

                ctx.fillStyle = '#3E2723';


                ctx.fillText(
                    point.value.toLocaleString('ar-EG') + ' جنيه',
                    point.x,
                    point.y - 12
                );

            }

        });


        /* ================= أسماء الشهور ================= */

        ctx.textAlign = 'center';

        ctx.textBaseline = 'top';

        ctx.font = '13px Arial';

        ctx.fillStyle = '#3E2723';


        points.forEach(
            (point, index) => {

                ctx.fillText(
                    months[index],
                    point.x,
                    paddingTop + chartHeight + 18
                );

            }
        );

    }


    drawChart();


    window.addEventListener(
        'resize',
        drawChart
    );

</script>

@endsection