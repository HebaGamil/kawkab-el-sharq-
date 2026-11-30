@extends('layouts.app')

@section('page-title', 'التقارير')

@section('content')

<style>
    .reports-page {
        direction: rtl;
        min-height: 100vh;
        background: #C8B6A6;
        padding: 25px;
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
    }

    .year-form label {
        color: #3E2723;
        font-weight: 700;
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
    }

    .year-form button:hover {
        background: #5D4037;
    }

    /* ================= STAT CARDS ================= */

    .reports-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 25px;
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
    }

    .stat-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        background: #E8DDD5;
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
    }

    /* ================= CHART ================= */

    .chart-card {
        background: #F8F4F0;
        border: 1px solid #D8C8BB;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(62, 39, 35, 0.06);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
        flex-wrap: wrap;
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
    }

    #salesChart {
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
    }

    .months-card h2 {
        margin: 0 0 20px;
        color: #3E2723;
        font-size: 21px;
    }

    .months-table-wrapper {
        overflow-x: auto;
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
        }

        .chart-container {
            height: 350px;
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

        const width = container.clientWidth - 30;

        const height = container.clientHeight - 30;


        canvas.width = width;
        canvas.height = height;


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