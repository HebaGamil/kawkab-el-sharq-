@extends('layouts.app')

@section('page-title', 'إدارة الطاولات')

@section('content')

<div dir="rtl" class="tables-page">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="tables-header">

        <div class="header-content">

            <div class="header-title">

                <div class="header-icon">
                    🪑
                </div>

                <div>
                    <h2>
                        إدارة الطاولات
                    </h2>

                    <p>
                        متابعة حالة جميع طاولات الكافيه
                    </p>
                </div>

            </div>

            <a
                href="{{ route('admin.tables.create') }}"
                class="add-table-btn"
            >
                <span>+</span>
                إضافة طاولة جديدة
            </a>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MESSAGES --}}
    {{-- ========================================================= --}}

    @if (session('success'))

        <div class="message success-message">

            <div class="message-icon">
                ✓
            </div>

            <span>
                {{ session('success') }}
            </span>

        </div>

    @endif


    @if (session('error'))

        <div class="message error-message">

            <div class="message-icon">
                !
            </div>

            <span>
                {{ session('error') }}
            </span>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- STATISTICS --}}
    {{-- ========================================================= --}}

    @php

        $totalTables = $tables->count();

        $availableTables = $tables->filter(function ($table) {
            return $table->isAvailableForOrder();
        })->count();

        $occupiedTables = $tables->filter(function ($table) {
            return $table->is_active && $table->isOccupied();
        })->count();

        $inactiveTables = $tables->where('is_active', false)->count();

    @endphp


    <div class="section-heading">

        <div>

            <h3>
                ملخص الطاولات
            </h3>

            <p>
                نظرة سريعة على حالة طاولات الكافيه
            </p>

        </div>

    </div>


    <div class="stats-grid">

        {{-- إجمالي الطاولات --}}

        <div class="stat-card">

            <div class="stat-info">

                <span class="stat-label">
                    إجمالي الطاولات
                </span>

                <div class="stat-number-row">

                    <strong>
                        {{ $totalTables }}
                    </strong>

                    <small>
                        طاولة
                    </small>

                </div>

            </div>

            <div class="stat-icon total-icon">
                🪑
            </div>

        </div>


        {{-- الطاولات الفاضية --}}

        <div class="stat-card available-stat">

            <div class="stat-info">

                <span class="stat-label">
                    الطاولات الفاضية
                </span>

                <div class="stat-number-row">

                    <strong>
                        {{ $availableTables }}
                    </strong>

                    <small>
                        متاحة
                    </small>

                </div>

            </div>

            <div class="stat-icon available-icon">
                🟢
            </div>

        </div>


        {{-- الطاولات المشغولة --}}

        <div class="stat-card occupied-stat">

            <div class="stat-info">

                <span class="stat-label">
                    الطاولات المشغولة
                </span>

                <div class="stat-number-row">

                    <strong>
                        {{ $occupiedTables }}
                    </strong>

                    <small>
                        مشغولة
                    </small>

                </div>

            </div>

            <div class="stat-icon occupied-icon">
                🟠
            </div>

        </div>


        {{-- غير المتاحة --}}

        <div class="stat-card inactive-stat">

            <div class="stat-info">

                <span class="stat-label">
                    غير متاحة
                </span>

                <div class="stat-number-row">

                    <strong>
                        {{ $inactiveTables }}
                    </strong>

                    <small>
                        موقوفة
                    </small>

                </div>

            </div>

            <div class="stat-icon inactive-icon">
                🔴
            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- TABLES SECTION HEADER --}}
    {{-- ========================================================= --}}

    <div class="tables-section-header">

        <div class="tables-title">

            <div class="tables-title-icon">
                🪑
            </div>

            <div>

                <h3>
                    طاولات الكافيه
                </h3>

                <p>
                    الحالة الحالية لكل طاولة
                </p>

            </div>

        </div>


        <div class="legend">

            <span class="legend-item available">
                <i></i>
                فاضية
            </span>

            <span class="legend-item occupied">
                <i></i>
                مشغولة
            </span>

            <span class="legend-item inactive">
                <i></i>
                غير متاحة
            </span>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- TABLES --}}
    {{-- ========================================================= --}}

    @if ($tables->count())

        <div class="tables-grid">

            @foreach ($tables as $table)

                @php

                    $activeOrder = $table->activeOrders->first();

                    if (!$table->is_active) {

                        $statusText = 'غير متاحة';
                        $statusType = 'inactive';

                    } elseif ($activeOrder) {

                        $statusText = 'مشغولة';
                        $statusType = 'occupied';

                    } else {

                        $statusText = 'فاضية';
                        $statusType = 'available';

                    }

                @endphp


                <div class="table-card {{ $statusType }}">

                    <div class="status-line"></div>

                    <div class="table-card-body">


                        {{-- ================= TABLE HEADER ================= --}}

                        <div class="table-top">

                            <div class="table-number-wrapper">

                                @if ($statusType === 'available')

                                    <div class="table-icon available-bg">
                                        🪑
                                    </div>

                                @elseif ($statusType === 'occupied')

                                    <div class="table-icon occupied-bg">
                                        🪑
                                    </div>

                                @else

                                    <div class="table-icon inactive-bg">
                                        🪑
                                    </div>

                                @endif


                                <div>

                                    <span class="table-number-label">
                                        رقم الطاولة
                                    </span>

                                    <h3>
                                        {{ $table->table_number }}
                                    </h3>

                                </div>

                            </div>


                            {{-- الحالة --}}

                            @if ($statusType === 'available')

                                <span class="status-badge available-badge">
                                    <i></i>
                                    فاضية
                                </span>

                            @elseif ($statusType === 'occupied')

                                <span class="status-badge occupied-badge">
                                    <i></i>
                                    مشغولة
                                </span>

                            @else

                                <span class="status-badge inactive-badge">
                                    <i></i>
                                    غير متاحة
                                </span>

                            @endif

                        </div>


                        {{-- ================================================= --}}
                        {{-- AVAILABLE --}}
                        {{-- ================================================= --}}

                        @if ($statusType === 'available')

                            <div class="table-status-box available-box">

                                <div class="status-box-icon">
                                    ✓
                                </div>

                                <div>

                                    <strong>
                                        الطاولة جاهزة
                                    </strong>

                                    <span>
                                        لا يوجد طلب حالي
                                    </span>

                                </div>

                            </div>


                        {{-- ================================================= --}}
                        {{-- OCCUPIED --}}
                        {{-- ================================================= --}}

                        @elseif ($statusType === 'occupied')

                            <div class="table-status-box occupied-box">

                                <div class="order-box-header">

                                    <div class="order-title">

                                        <div class="status-box-icon">
                                            📋
                                        </div>

                                        <strong>
                                            الطلب الحالي
                                        </strong>

                                    </div>

                                    <span class="order-status">
                                        {{ $activeOrder->status_label ?? $activeOrder->status }}
                                    </span>

                                </div>


                                <div class="order-details">

                                    <div>

                                        <span>
                                            رقم الطلب
                                        </span>

                                        <strong>
                                            #{{ $activeOrder->order_number }}
                                        </strong>

                                    </div>

                                    <div class="order-total">

                                        <span>
                                            الإجمالي
                                        </span>

                                        <strong>
                                            {{ number_format((float) $activeOrder->total, 2) }}
                                            جنيه
                                        </strong>

                                    </div>

                                </div>

                            </div>


                        {{-- ================================================= --}}
                        {{-- INACTIVE --}}
                        {{-- ================================================= --}}

                        @else

                            <div class="table-status-box inactive-box">

                                <div class="status-box-icon">
                                    🔒
                                </div>

                                <div>

                                    <strong>
                                        الطاولة غير متاحة
                                    </strong>

                                    <span>
                                        موقوفة حاليًا
                                    </span>

                                </div>

                            </div>

                        @endif


                        {{-- ================================================= --}}
                        {{-- ACTIONS --}}
                        {{-- ================================================= --}}

                        <div class="table-actions">

                            {{-- عرض --}}

                            <a
                                href="{{ route('admin.tables.show', $table) }}"
                                class="action-btn view-btn"
                            >
                                👁 عرض
                            </a>


                            {{-- إنهاء الطلب للطاولة المشغولة --}}

                            @if ($statusType === 'occupied')

                                <form
                                    action="{{ route('admin.tables.complete-order', $table) }}"
                                    method="POST"
                                    class="complete-form"
                                    onsubmit="return confirm('هل تريد إنهاء الطلب الحالي للطاولة رقم {{ $table->table_number }}؟');"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="action-btn complete-btn"
                                    >
                                        ✓ إنهاء الطلب
                                    </button>

                                </form>

                            @else

                                <div class="empty-action">
                                </div>

                            @endif

                        </div>


                        {{-- ================================================= --}}
                        {{-- DELETE --}}
                        {{-- ================================================= --}}

                        <form
                            action="{{ route('admin.tables.destroy', $table) }}"
                            method="POST"
                            class="delete-form"
                            onsubmit="return confirm('هل أنت متأكد من حذف الطاولة رقم {{ $table->table_number }}؟');"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="delete-btn"
                            >
                                حذف الطاولة
                            </button>

                        </form>


                    </div>

                </div>

            @endforeach

        </div>


    @else

        {{-- EMPTY STATE --}}

        <div class="empty-state">

            <div class="empty-icon">
                🪑
            </div>

            <h3>
                لا توجد طاولات
            </h3>

            <p>
                ابدأ بإضافة أول طاولة للكافيه.
            </p>

            <a
                href="{{ route('admin.tables.create') }}"
                class="empty-btn"
            >
                <span>+</span>
                إضافة أول طاولة
            </a>

        </div>

    @endif

</div>


<style>

    /* =========================================================
       PAGE
    ========================================================= */

    .tables-page {
        min-height: calc(100vh - 80px);
        background-color: #C8B6A6;
        padding: 32px;
        color: #3E2723;
    }


    /* =========================================================
       HEADER
    ========================================================= */

    .tables-header {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.10);
        border-radius: 28px;
        padding: 28px 30px;
        margin-bottom: 26px;
        box-shadow: 0 8px 25px rgba(62, 39, 35, 0.08);
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .header-title {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .header-icon {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: #E8DDD5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        flex-shrink: 0;
    }

    .header-title h2 {
        margin: 0;
        color: #3E2723;
        font-size: 28px;
        font-weight: 900;
    }

    .header-title p {
        margin: 6px 0 0;
        color: #6D5147;
        font-size: 14px;
        font-weight: 600;
    }

    .add-table-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #3E2723;
        color: white;
        padding: 13px 20px;
        border-radius: 15px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 800;
        transition: all 0.25s ease;
        white-space: nowrap;
    }

    .add-table-btn:hover {
        background: #2F1D1A;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(62, 39, 35, 0.20);
    }

    .add-table-btn span {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: rgba(255,255,255,0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }


    /* =========================================================
       MESSAGES
    ========================================================= */

    .message {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 18px;
        border-radius: 17px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 700;
    }

    .message-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
    }

    .success-message {
        background: #EDF7EF;
        border: 1px solid #CDE8D2;
        color: #2F6B3B;
    }

    .success-message .message-icon {
        background: #D8EFDC;
    }

    .error-message {
        background: #FBEDED;
        border: 1px solid #F0CCCC;
        color: #9B3D3D;
    }

    .error-message .message-icon {
        background: #F4DADA;
    }


    /* =========================================================
       SECTION
    ========================================================= */

    .section-heading {
        margin-bottom: 15px;
    }

    .section-heading h3 {
        margin: 0;
        color: #3E2723;
        font-size: 21px;
        font-weight: 900;
    }

    .section-heading p {
        margin: 5px 0 0;
        color: #6D5147;
        font-size: 13px;
        font-weight: 600;
    }


    /* =========================================================
       STATISTICS
    ========================================================= */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.09);
        border-radius: 22px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        box-shadow: 0 6px 18px rgba(62, 39, 35, 0.06);
        transition: all 0.25s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(62, 39, 35, 0.10);
    }

    .stat-label {
        display: block;
        color: #6D5147;
        font-size: 13px;
        font-weight: 800;
    }

    .stat-number-row {
        display: flex;
        align-items: baseline;
        gap: 7px;
        margin-top: 6px;
    }

    .stat-number-row strong {
        color: #3E2723;
        font-size: 31px;
        line-height: 1;
        font-weight: 900;
    }

    .stat-number-row small {
        color: #8C756C;
        font-size: 11px;
        font-weight: 700;
    }

    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .total-icon {
        background: #E8DDD5;
    }

    .available-icon {
        background: #E2F1E5;
    }

    .occupied-icon {
        background: #F8E8D8;
    }

    .inactive-icon {
        background: #F5DFDF;
    }


    /* =========================================================
       TABLE SECTION HEADER
    ========================================================= */

    .tables-section-header {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.09);
        border-radius: 23px;
        padding: 18px 21px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 5px 16px rgba(62, 39, 35, 0.05);
    }

    .tables-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tables-title-icon {
        width: 45px;
        height: 45px;
        border-radius: 14px;
        background: #E8DDD5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .tables-title h3 {
        margin: 0;
        color: #3E2723;
        font-size: 19px;
        font-weight: 900;
    }

    .tables-title p {
        margin: 4px 0 0;
        color: #806A60;
        font-size: 12px;
        font-weight: 600;
    }


    /* =========================================================
       LEGEND
    ========================================================= */

    .legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .legend-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
    }

    .legend-item i {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: block;
    }

    .legend-item.available {
        background: #E6F2E8;
        color: #397045;
    }

    .legend-item.available i {
        background: #5B9B68;
    }

    .legend-item.occupied {
        background: #F8E8D8;
        color: #8A5B35;
    }

    .legend-item.occupied i {
        background: #C68147;
    }

    .legend-item.inactive {
        background: #F5DFDF;
        color: #984B4B;
    }

    .legend-item.inactive i {
        background: #BD6666;
    }


    /* =========================================================
       TABLES GRID
    ========================================================= */

    .tables-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .table-card {
        position: relative;
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.09);
        border-radius: 23px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(62, 39, 35, 0.06);
        transition: all 0.25s ease;
    }

    .table-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(62, 39, 35, 0.12);
    }

    .status-line {
        height: 4px;
        width: 100%;
    }

    .table-card.available .status-line {
        background: #6DA875;
    }

    .table-card.occupied .status-line {
        background: #C68147;
    }

    .table-card.inactive .status-line {
        background: #BD6666;
    }

    .table-card-body {
        padding: 18px;
    }


    /* =========================================================
       TABLE TOP
    ========================================================= */

    .table-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 17px;
    }

    .table-number-wrapper {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .table-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .available-bg {
        background: #E3F0E5;
    }

    .occupied-bg {
        background: #F7E7D7;
    }

    .inactive-bg {
        background: #F3DEDE;
    }

    .table-number-label {
        display: block;
        color: #927D74;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .table-number-wrapper h3 {
        margin: 0;
        color: #3E2723;
        font-size: 25px;
        font-weight: 900;
    }


    /* =========================================================
       STATUS BADGES
    ========================================================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 900;
        white-space: nowrap;
    }

    .status-badge i {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .available-badge {
        background: #E4F1E6;
        color: #397045;
    }

    .available-badge i {
        background: #5B9B68;
    }

    .occupied-badge {
        background: #F7E6D5;
        color: #8A5B35;
    }

    .occupied-badge i {
        background: #C68147;
    }

    .inactive-badge {
        background: #F4DEDE;
        color: #984B4B;
    }

    .inactive-badge i {
        background: #BD6666;
    }


    /* =========================================================
       STATUS BOX
    ========================================================= */

    .table-status-box {
        min-height: 86px;
        border-radius: 17px;
        padding: 14px;
        margin-bottom: 16px;
    }

    .table-status-box {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .status-box-icon {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 7px rgba(62, 39, 35, 0.06);
        font-size: 15px;
    }

    .table-status-box strong {
        display: block;
        font-size: 12px;
        font-weight: 900;
    }

    .table-status-box span {
        display: block;
        margin-top: 3px;
        font-size: 10px;
        font-weight: 600;
    }


    /* =========================================================
       AVAILABLE
    ========================================================= */

    .available-box {
        background: #EAF3EB;
        border: 1px solid #D5E8D8;
    }

    .available-box strong {
        color: #397045;
    }

    .available-box span {
        color: #6B9272;
    }


    /* =========================================================
       OCCUPIED
    ========================================================= */

    .occupied-box {
        display: block;
        background: #F9EBDD;
        border: 1px solid #EED7C0;
    }

    .order-box-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }

    .order-title {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .order-title .status-box-icon {
        width: 32px;
        height: 32px;
    }

    .order-title strong {
        color: #8A5B35;
    }

    .order-status {
        background: #FFFFFF;
        color: #8A5B35 !important;
        padding: 5px 7px;
        border-radius: 8px;
        margin: 0 !important;
        box-shadow: 0 2px 5px rgba(62, 39, 35, 0.05);
    }

    .order-details {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 10px;
    }

    .order-details span {
        color: #AA7951;
        margin: 0;
    }

    .order-details strong {
        color: #3E2723;
        font-size: 13px;
        margin-top: 2px;
    }

    .order-total {
        text-align: left;
    }


    /* =========================================================
       INACTIVE
    ========================================================= */

    .inactive-box {
        background: #F7E7E7;
        border: 1px solid #EDD4D4;
    }

    .inactive-box strong {
        color: #984B4B;
    }

    .inactive-box span {
        color: #AD7070;
    }


    /* =========================================================
       ACTIONS
    ========================================================= */

    .table-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .action-btn {
        width: 100%;
        min-height: 40px;
        border: none;
        text-align: center;
        padding: 10px 8px;
        border-radius: 11px;
        text-decoration: none;
        font-family: inherit;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .view-btn {
        background: #E9E1DB;
        color: #5B4037;
    }

    .view-btn:hover {
        background: #DED2CA;
    }

    .complete-btn {
        background: #E3F0E5;
        color: #397045;
    }

    .complete-btn:hover {
        background: #D2E7D5;
        transform: translateY(-1px);
    }

    .complete-form {
        margin: 0;
        width: 100%;
    }

    .empty-action {
        width: 100%;
    }


    /* =========================================================
       DELETE
    ========================================================= */

    .delete-form {
        margin-top: 7px;
    }

    .delete-btn {
        width: 100%;
        border: none;
        background: transparent;
        color: #A45A5A;
        padding: 7px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .delete-btn:hover {
        background: #F5E1E1;
        color: #8F3F3F;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .empty-state {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.09);
        border-radius: 25px;
        padding: 55px 25px;
        text-align: center;
        box-shadow: 0 6px 18px rgba(62, 39, 35, 0.06);
    }

    .empty-icon {
        width: 90px;
        height: 90px;
        margin: 0 auto 20px;
        border-radius: 25px;
        background: #E8DDD5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
    }

    .empty-state h3 {
        margin: 0 0 7px;
        color: #3E2723;
        font-size: 23px;
        font-weight: 900;
    }

    .empty-state p {
        margin: 0 0 22px;
        color: #806A60;
        font-size: 13px;
        font-weight: 600;
    }

    .empty-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #3E2723;
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 13px;
        font-size: 13px;
        font-weight: 800;
        transition: all 0.2s ease;
    }

    .empty-btn:hover {
        background: #2F1D1A;
        transform: translateY(-2px);
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1200px) {

        .tables-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }


    @media (max-width: 850px) {

        .tables-page {
            padding: 20px;
        }

        .header-content {
            flex-direction: column;
            align-items: stretch;
        }

        .add-table-btn {
            width: 100%;
        }

        .tables-section-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .legend {
            width: 100%;
        }

        .tables-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

    }


    @media (max-width: 600px) {

        .tables-page {
            padding: 14px;
        }

        .tables-header {
            padding: 20px;
            border-radius: 22px;
        }

        .header-title {
            align-items: flex-start;
        }

        .header-icon {
            width: 52px;
            height: 52px;
            font-size: 25px;
        }

        .header-title h2 {
            font-size: 22px;
        }

        .header-title p {
            font-size: 12px;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .stat-card {
            padding: 14px;
            border-radius: 18px;
        }

        .stat-number-row strong {
            font-size: 25px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            font-size: 18px;
            border-radius: 13px;
        }

        .tables-grid {
            grid-template-columns: 1fr;
        }

        .tables-section-header {
            padding: 15px;
        }

        .legend-item {
            font-size: 10px;
        }

    }


    /* =========================================================
       ADDITIONAL RESPONSIVE
    ========================================================= */

    @media screen and (max-width: 400px) {

        .tables-page {
            width: 100%;
            min-width: 0;
            padding: 10px;
        }

        .tables-header {
            padding: 15px;
            border-radius: 18px;
        }

        .header-content {
            min-width: 0;
            flex-direction: column;
            align-items: stretch;
        }

        .header-title {
            min-width: 0;
            gap: 10px;
        }

        .header-icon {
            width: 44px;
            height: 44px;
            font-size: 21px;
            border-radius: 13px;
        }

        .header-title h2 {
            font-size: 19px;
        }

        .header-title p {
            font-size: 11px;
        }

        .add-table-btn {
            width: 100%;
            padding: 11px;
            font-size: 12px;
            white-space: normal;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .stat-card {
            min-width: 0;
            padding: 13px;
        }

        .stat-number-row strong {
            font-size: 23px;
        }

        .tables-section-header {
            padding: 12px;
            gap: 12px;
            flex-direction: column;
            align-items: flex-start;
        }

        .tables-title {
            min-width: 0;
        }

        .legend {
            width: 100%;
            gap: 6px;
        }

        .legend-item {
            padding: 7px 8px;
            font-size: 10px;
        }

        .tables-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .table-card {
            min-width: 0;
        }

        .table-card-body {
            padding: 14px;
        }

        .table-top {
            flex-wrap: wrap;
        }

        .table-status-box {
            min-width: 0;
            padding: 11px;
        }

        .order-box-header,
        .order-details {
            flex-wrap: wrap;
        }

        .table-actions {
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .action-btn {
            padding: 9px 5px;
            font-size: 10px;
        }

        .empty-state {
            padding: 35px 15px;
        }

    }


    @media screen and (max-width: 360px) {

        .tables-page {
            padding: 8px;
        }

        .tables-header {
            padding: 12px;
        }

        .header-title h2 {
            font-size: 17px;
        }

        .header-title p {
            font-size: 10px;
        }

        .section-heading h3 {
            font-size: 18px;
        }

        .stat-card {
            padding: 11px;
        }

        .stat-label {
            font-size: 11px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .tables-title h3 {
            font-size: 16px;
        }

        .tables-title p {
            font-size: 10px;
        }

        .legend-item {
            padding: 6px;
            font-size: 9px;
        }

        .table-card-body {
            padding: 12px;
        }

        .order-status {
            font-size: 9px;
        }

        .order-details strong {
            font-size: 12px;
        }

    }

</style>

@endsection