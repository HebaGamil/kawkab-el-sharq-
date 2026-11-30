@extends('layouts.app')

@section('page-title', 'تفاصيل الطاولة')

@section('content')

<style>
    .table-show-page {
        direction: rtl;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
    }

    .page-title-box h1 {
        margin: 0;
        color: #3E2723;
        font-size: 30px;
        font-weight: 800;
    }

    .page-title-box p {
        margin: 8px 0 0;
        color: #6D5147;
        font-size: 15px;
    }

    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 12px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: 0.2s;
    }

    .edit-btn {
        background: #8B5E34;
        color: #fff;
    }

    .edit-btn:hover {
        background: #704923;
        transform: translateY(-1px);
    }

    .back-btn {
        background: #F8F4F0;
        color: #3E2723;
        border: 1px solid #E7DDD0;
    }

    .back-btn:hover {
        background: #E9DFD1;
    }

    /* ================= STATS ================= */

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .info-card {
        background: #F8F4F0;
        border: 1px solid #E7DDD0;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 6px 20px rgba(62, 39, 35, 0.05);
    }

    .info-content {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .info-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        background: #E9DFD1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }

    .info-label {
        margin: 0 0 6px;
        color: #6D5147;
        font-size: 13px;
    }

    .info-value {
        margin: 0;
        color: #3E2723;
        font-size: 25px;
        font-weight: 800;
    }

    /* ================= STATUS ================= */

    .status-card {
        background: #F8F4F0;
        border: 1px solid #E7DDD0;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 6px 20px rgba(62, 39, 35, 0.05);
    }

    .status-title {
        margin: 0 0 14px;
        color: #6D5147;
        font-size: 13px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
    }

    .status-active {
        background: #E3F2E7;
        color: #39734A;
    }

    .status-inactive {
        background: #F7E2E0;
        color: #A84B45;
    }

    /* ================= ORDERS ================= */

    .orders-card {
        background: #F8F4F0;
        border: 1px solid #E7DDD0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(62, 39, 35, 0.05);
    }

    .orders-header {
        padding: 22px 25px;
        border-bottom: 1px solid #E7DDD0;
    }

    .orders-header h2 {
        margin: 0;
        color: #3E2723;
        font-size: 21px;
        font-weight: 800;
    }

    .orders-header p {
        margin: 7px 0 0;
        color: #6D5147;
        font-size: 13px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table thead {
        background: #E9DFD1;
    }

    .orders-table th {
        padding: 15px 20px;
        color: #3E2723;
        font-size: 13px;
        font-weight: 800;
        text-align: right;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 16px 20px;
        color: #6D5147;
        font-size: 14px;
        border-bottom: 1px solid #E7DDD0;
        white-space: nowrap;
    }

    .orders-table tbody tr:hover {
        background: #FFFDF9;
    }

    .order-number {
        color: #3E2723 !important;
        font-weight: 800;
    }

    .order-total {
        color: #8B5E34 !important;
        font-weight: 800;
    }

    /* ================= STATUS ORDER ================= */

    .order-status {
        display: inline-flex;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-pending {
        background: #FFF1D6;
        color: #9A6A1F;
    }

    .status-confirmed {
        background: #E3EDF7;
        color: #416A91;
    }

    .status-preparing {
        background: #FBE8D7;
        color: #A8642A;
    }

    .status-ready {
        background: #E3F2E7;
        color: #39734A;
    }

    .status-served {
        background: #E8E1F3;
        color: #67518A;
    }

    .status-completed {
        background: #E9E7E4;
        color: #5F5A55;
    }

    .status-cancelled {
        background: #F7E2E0;
        color: #A84B45;
    }

    /* ================= EMPTY ================= */

    .empty-state {
        padding: 60px 25px;
        text-align: center;
    }

    .empty-icon {
        font-size: 50px;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        margin: 0 0 8px;
        color: #3E2723;
        font-size: 19px;
        font-weight: 800;
    }

    .empty-state p {
        margin: 0;
        color: #6D5147;
        font-size: 14px;
    }

    /* ================= RESPONSIVE ================= */

    @media (max-width: 850px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-actions {
            width: 100%;
        }
    }

    @media (max-width: 600px) {
        .page-title-box h1 {
            font-size: 24px;
        }

        .header-actions {
            flex-direction: column;
        }

        .action-btn {
            width: 100%;
        }

        .info-card,
        .status-card {
            padding: 18px;
        }
    }
</style>

<div class="table-show-page">

    {{-- ================= HEADER ================= --}}

    <div class="page-header">

        <div class="page-title-box">

            <h1>
                🪑 طاولة رقم {{ $table->table_number }}
            </h1>

            <p>
                تفاصيل وحالة الطاولة والطلبات المرتبطة بها
            </p>

        </div>

        <div class="header-actions">

            <a
                href="{{ route('admin.tables.edit', $table) }}"
                class="action-btn edit-btn"
            >
                ✏️ تعديل الطاولة
            </a>

            <a
                href="{{ route('admin.tables.index') }}"
                class="action-btn back-btn"
            >
                → العودة للطاولات
            </a>

        </div>

    </div>


    {{-- ================= INFORMATION ================= --}}

    <div class="info-grid">

        {{-- رقم الطاولة --}}
        <div class="info-card">

            <div class="info-content">

                <div class="info-icon">
                    🪑
                </div>

                <div>

                    <p class="info-label">
                        رقم الطاولة
                    </p>

                    <p class="info-value">
                        {{ $table->table_number }}
                    </p>

                </div>

            </div>

        </div>


        {{-- حالة الطاولة --}}
        <div class="status-card">

            <p class="status-title">
                حالة الطاولة
            </p>

            @if ($table->is_active)

                <span class="status-badge status-active">
                    ● نشطة
                </span>

            @else

                <span class="status-badge status-inactive">
                    ● غير نشطة
                </span>

            @endif

        </div>


        {{-- عدد الطلبات --}}
        <div class="info-card">

            <div class="info-content">

                <div class="info-icon">
                    📋
                </div>

                <div>

                    <p class="info-label">
                        إجمالي الطلبات
                    </p>

                    <p class="info-value">
                        {{ $table->orders->count() }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= ORDERS ================= --}}

    <div class="orders-card">

        <div class="orders-header">

            <h2>
                طلبات الطاولة
            </h2>

            <p>
                جميع الطلبات المرتبطة بهذه الطاولة
            </p>

        </div>


        @if ($table->orders->count())

            <div class="table-wrapper">

                <table class="orders-table">

                    <thead>

                        <tr>

                            <th>
                                رقم الطلب
                            </th>

                            <th>
                                الحالة
                            </th>

                            <th>
                                الإجمالي
                            </th>

                            <th>
                                التاريخ
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($table->orders as $order)

                            <tr>

                                <td class="order-number">
                                    {{ $order->order_number }}
                                </td>


                                <td>

                                    @php

                                        $statusLabels = [
                                            'pending' => 'قيد الانتظار',
                                            'confirmed' => 'تم التأكيد',
                                            'preparing' => 'جاري التحضير',
                                            'ready' => 'جاهز',
                                            'served' => 'تم التقديم',
                                            'completed' => 'مكتمل',
                                            'cancelled' => 'ملغي',
                                        ];

                                        $statusClasses = [
                                            'pending' => 'status-pending',
                                            'confirmed' => 'status-confirmed',
                                            'preparing' => 'status-preparing',
                                            'ready' => 'status-ready',
                                            'served' => 'status-served',
                                            'completed' => 'status-completed',
                                            'cancelled' => 'status-cancelled',
                                        ];

                                        $status = $order->status;

                                    @endphp

                                    <span
                                        class="order-status {{ $statusClasses[$status] ?? 'status-completed' }}"
                                    >
                                        {{ $statusLabels[$status] ?? $status }}
                                    </span>

                                </td>


                                <td class="order-total">

                                    {{ number_format((float) $order->total, 2) }}

                                    جنيه

                                </td>


                                <td>

                                    {{ $order->created_at?->format('Y-m-d H:i') }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-state">

                <div class="empty-icon">
                    📋
                </div>

                <h3>
                    لا توجد طلبات
                </h3>

                <p>
                    لا توجد طلبات مرتبطة بهذه الطاولة حتى الآن.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection