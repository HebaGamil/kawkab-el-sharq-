@extends('layouts.app')

@section('page-title', 'تفاصيل الطلب')

@section('content')

<style>
    .order-show-page {
        direction: rtl;
        font-family: inherit;
    }

    .page-header {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .page-header h1 {
        margin: 0;
        color: var(--brown);
        font-size: 28px;
        font-weight: 800;
    }

    .page-header p {
        margin: 8px 0 0;
        color: var(--brown-light);
        font-size: 14px;
    }

    .header-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 18px;
        border-radius: 12px;
        text-decoration: none;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        transition: 0.2s;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--brown);
        color: white;
    }

    .btn-primary:hover {
        background: #2d1f19;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: var(--cream-dark);
        color: var(--brown);
    }

    .btn-secondary:hover {
        background: #ddd0c0;
    }

    .alert {
        padding: 15px 18px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-success {
        background: #e9f7ed;
        color: #397045;
        border: 1px solid #c9e8d1;
    }

    .alert-error {
        background: #fff0ef;
        color: #9d403b;
        border: 1px solid #f0c9c5;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }

    .info-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 22px;
    }

    .info-label {
        color: var(--brown-light);
        font-size: 13px;
        margin-bottom: 8px;
    }

    .info-value {
        color: var(--brown);
        font-size: 20px;
        font-weight: 800;
    }

    .order-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }

    .card-header h2 {
        margin: 0;
        color: var(--brown);
        font-size: 18px;
        font-weight: 800;
    }

    .card-body {
        padding: 24px;
    }

    .customer-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .customer-label {
        color: var(--brown-light);
        font-size: 13px;
        margin-bottom: 7px;
    }

    .customer-value {
        color: var(--brown);
        font-size: 15px;
        font-weight: 700;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        text-align: right;
    }

    .products-table thead {
        background: var(--cream);
    }

    .products-table th {
        padding: 16px 20px;
        color: var(--brown);
        font-size: 13px;
        font-weight: 800;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .products-table td {
        padding: 18px 20px;
        color: var(--brown);
        font-size: 14px;
        border-bottom: 1px solid var(--border);
    }

    .products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-name {
        font-weight: 800;
    }

    .product-category {
        margin-top: 5px;
        color: var(--brown-light);
        font-size: 12px;
    }

    .price {
        white-space: nowrap;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .notes-text {
        color: var(--brown);
        font-size: 14px;
        line-height: 1.9;
        white-space: pre-line;
    }

    .empty-text {
        color: #a99a8d;
        font-size: 14px;
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 0;
    }

    .summary-label {
        color: var(--brown-light);
        font-size: 14px;
    }

    .summary-value {
        color: var(--brown);
        font-size: 15px;
        font-weight: 700;
    }

    .summary-total {
        border-top: 1px solid var(--border);
        margin-top: 8px;
        padding-top: 18px;
    }

    .summary-total .summary-label {
        color: var(--brown);
        font-size: 18px;
        font-weight: 800;
    }

    .summary-total .summary-value {
        color: var(--gold);
        font-size: 24px;
        font-weight: 900;
    }

    .dates-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .date-label {
        color: var(--brown-light);
        font-size: 13px;
        margin-bottom: 7px;
    }

    .date-value {
        color: var(--brown);
        font-size: 14px;
        font-weight: 700;
    }

    @media (max-width: 768px) {

        .page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .customer-grid,
        .summary-grid,
        .dates-grid {
            grid-template-columns: 1fr;
        }

        .products-table {
            min-width: 650px;
        }
    }
</style>


<div class="order-show-page">

    {{-- العنوان والأزرار --}}

    <div class="page-header">

        <div>

            <h1>
                تفاصيل الطلب
            </h1>

            <p>
                رقم الطلب: {{ $order->order_number }}
            </p>

        </div>


        <div class="header-actions">

            <a
                href="{{ route('admin.orders.edit', $order) }}"
                class="btn btn-primary"
            >
                تعديل الطلب
            </a>

            <a
                href="{{ route('admin.orders.index') }}"
                class="btn btn-secondary"
            >
                رجوع
            </a>

        </div>

    </div>


    {{-- الرسائل --}}

    @if (session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    @if (session('error'))

        <div class="alert alert-error">
            {{ session('error') }}
        </div>

    @endif


    {{-- معلومات الطلب الأساسية --}}

    @php

        $statusClasses = [

            'pending' => [
                'background: #fff4d6',
                'color: #9a7200'
            ],

            'confirmed' => [
                'background: #e5f0ff',
                'color: #3569a8'
            ],

            'preparing' => [
                'background: #fff0dc',
                'color: #a56216'
            ],

            'ready' => [
                'background: #eee5ff',
                'color: #7045a8'
            ],

            'served' => [
                'background: #e3f7fa',
                'color: #267b87'
            ],

            'completed' => [
                'background: #e5f5e9',
                'color: #397045'
            ],

            'cancelled' => [
                'background: #fff0ef',
                'color: #9d403b'
            ],

        ];

        $currentStatusStyle = $statusClasses[$order->status] ?? [
            'background: #f1f1f1',
            'color: #666'
        ];

    @endphp


    <div class="info-grid">

        {{-- رقم الطلب --}}

        <div class="info-card">

            <div class="info-label">
                رقم الطلب
            </div>

            <div class="info-value">
                {{ $order->order_number }}
            </div>

        </div>


        {{-- الطاولة --}}

        <div class="info-card">

            <div class="info-label">
                الطاولة
            </div>

            <div class="info-value">
                طاولة {{ $order->table->table_number }}
            </div>

        </div>


        {{-- الحالة --}}

        <div class="info-card">

            <div class="info-label">
                حالة الطلب
            </div>

            <div>

                <span
                    style="
                        display:inline-flex;
                        margin-top:10px;
                        padding:9px 15px;
                        border-radius:999px;
                        font-size:13px;
                        font-weight:800;
                        background: {{ $currentStatusStyle[0] === 'background: #fff4d6' ? '#fff4d6' : '' }};
                        color: {{ $currentStatusStyle[1] === 'color: #9a7200' ? '#9a7200' : '' }};
                    "
                    class="order-status-badge"
                >
                    {{ $order->status_label }}
                </span>

            </div>

        </div>

    </div>


    {{-- بيانات العميل --}}

    <div class="order-card">

        <div class="card-header">

            <h2>
                بيانات العميل
            </h2>

        </div>

        <div class="card-body">

            @if ($order->user)

                <div class="customer-grid">

                    <div>

                        <div class="customer-label">
                            الاسم
                        </div>

                        <div class="customer-value">
                            {{ $order->user->name }}
                        </div>

                    </div>


                    <div>

                        <div class="customer-label">
                            البريد الإلكتروني
                        </div>

                        <div class="customer-value">
                            {{ $order->user->email }}
                        </div>

                    </div>

                </div>

            @else

                <p class="empty-text">
                    هذا الطلب تم إنشاؤه بدون حساب عميل.
                </p>

            @endif

        </div>

    </div>


    {{-- المنتجات --}}

    <div class="order-card">

        <div class="card-header">

            <h2>
                المنتجات
            </h2>

        </div>

        <div class="table-wrapper">

            <table class="products-table">

                <thead>

                    <tr>

                        <th>
                            المنتج
                        </th>

                        <th>
                            سعر الوحدة
                        </th>

                        <th>
                            الكمية
                        </th>

                        <th>
                            الإجمالي
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($order->items as $item)

                        <tr>

                            <td>

                                <div class="product-name">
                                    {{ $item->product->name }}
                                </div>

                                @if ($item->product->category)

                                    <div class="product-category">
                                        {{ $item->product->category->name }}
                                    </div>

                                @endif

                            </td>


                            <td class="price">

                                {{ number_format($item->unit_price, 2) }}

                                جنيه

                            </td>


                            <td class="price">

                                {{ $item->quantity }}

                            </td>


                            <td class="price">

                                <strong>

                                    {{ number_format($item->total_price, 2) }}

                                    جنيه

                                </strong>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="4"
                                style="text-align:center; color:#a99a8d; padding:30px;"
                            >
                                لا توجد منتجات داخل هذا الطلب.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- الإجمالي والملاحظات --}}

    <div class="summary-grid">

        {{-- الملاحظات --}}

        <div class="order-card">

            <div class="card-header">

                <h2>
                    ملاحظات الطلب
                </h2>

            </div>

            <div class="card-body">

                @if ($order->notes)

                    <div class="notes-text">
                        {{ $order->notes }}
                    </div>

                @else

                    <div class="empty-text">
                        لا توجد ملاحظات على هذا الطلب.
                    </div>

                @endif

            </div>

        </div>


        {{-- الحساب --}}

        <div class="order-card">

            <div class="card-header">

                <h2>
                    ملخص الحساب
                </h2>

            </div>

            <div class="card-body">

                <div class="summary-row">

                    <span class="summary-label">
                        المجموع الفرعي
                    </span>

                    <span class="summary-value">

                        {{ number_format($order->subtotal, 2) }}

                        جنيه

                    </span>

                </div>


                <div class="summary-row summary-total">

                    <span class="summary-label">
                        الإجمالي
                    </span>

                    <span class="summary-value">

                        {{ number_format($order->total, 2) }}

                        جنيه

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- تاريخ الطلب --}}

    <div class="order-card">

        <div class="card-body">

            <div class="dates-grid">

                <div>

                    <div class="date-label">
                        تاريخ إنشاء الطلب
                    </div>

                    <div class="date-value">
                        {{ $order->created_at->format('Y-m-d h:i A') }}
                    </div>

                </div>


                <div>

                    <div class="date-label">
                        آخر تحديث
                    </div>

                    <div class="date-value">
                        {{ $order->updated_at->format('Y-m-d h:i A') }}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection