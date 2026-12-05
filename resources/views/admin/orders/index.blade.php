
@extends('layouts.app')

@section('page-title', 'إدارة الطلبات')

@section('content')

<div dir="rtl">


<style>
    .orders-page {
        background: #C8B6A6;
        min-height: calc(100vh - 80px);
        padding: 10px;
    }

    .orders-card {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.08);
    }

    .orders-title {
        color: #3E2723;
    }

    .orders-subtitle {
        color: #6D5147;
    }

    .stat-card {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, 0.08);
        transition: all .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(62, 39, 35, .08);
    }

    .orders-table {
        background: #F8F4F0;
    }

    .orders-table thead {
        background: #E9DED3;
    }

    .orders-table tbody tr {
        border-bottom: 1px solid #E7DDD0;
        transition: background .2s ease;
    }

    .orders-table tbody tr:hover {
        background: #F2EAE3;
    }

    .btn-brown {
        background: #3E2723;
        color: white;
        transition: all .2s ease;
    }

    .btn-brown:hover {
        background: #2F1D19;
    }

    .btn-light {
        background: #EDE3DA;
        color: #3E2723;
        transition: all .2s ease;
    }

    .btn-light:hover {
        background: #E3D6CA;
    }

    .filter-button {
        transition: all .2s ease;
    }

    .filter-active {
        background: #3E2723;
        color: white;
        box-shadow: 0 5px 15px rgba(62, 39, 35, .18);
    }

    .filter-inactive {
        background: #EDE3DA;
        color: #3E2723;
    }

    .filter-inactive:hover {
        background: #E3D6CA;
    }

    /* ================= TABLET ================= */

    @media (max-width: 1000px) {

        .orders-page {
            padding: 8px;
        }

        .orders-card {
            min-width: 0;
        }

        .stat-card {
            min-width: 0;
        }

        .orders-table {
            max-width: 100%;
        }

        .orders-table table {
            min-width: 850px;
        }

    }

    /* ================= MOBILE ================= */

    @media (max-width: 750px) {

        .orders-page {
            padding: 7px;
            min-height: auto;
        }

        .orders-card {
            padding: 18px;
        }

        .orders-page h1 {
            font-size: 25px;
            line-height: 1.5;
        }

        .orders-page .orders-subtitle {
            line-height: 1.7;
        }

        .orders-page .btn-brown {
            width: 100%;
            justify-content: center;
            text-align: center;
        }

        .orders-page .flex.items-center.gap-3 {
            flex-wrap: wrap;
        }

        .orders-page .filter-button {
            text-align: center;
            flex: 1 1 auto;
            min-width: fit-content;
        }

        .orders-page .overflow-x-auto {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .orders-table table {
            min-width: 850px;
        }

        .orders-table th,
        .orders-table td {
            padding: 14px 12px;
        }

        .orders-page .stat-card {
            padding: 16px;
        }

        .orders-page .stat-card .text-3xl {
            font-size: 26px;
        }

        .orders-page .rounded-3xl {
            border-radius: 18px;
        }

    }

    /* ================= SMALL MOBILE ================= */

    @media (max-width: 480px) {

        .orders-page {
            padding: 5px;
        }

        .orders-card {
            padding: 14px;
            margin-bottom: 14px;
        }

        .orders-page h1 {
            font-size: 21px;
        }

        .orders-page .orders-title {
            overflow-wrap: anywhere;
        }

        .orders-page .w-14.h-14 {
            width: 46px;
            height: 46px;
            font-size: 24px;
            flex-shrink: 0;
        }

        .orders-page .flex.items-center.gap-4 {
            gap: 10px;
        }

        .orders-page .stat-card {
            padding: 14px;
        }

        .orders-page .stat-card .w-12.h-12 {
            width: 40px;
            height: 40px;
            font-size: 20px;
            flex-shrink: 0;
        }

        .orders-page .stat-card .text-3xl {
            font-size: 23px;
        }

        .orders-page .filter-button {
            padding: 9px 12px;
            font-size: 12px;
        }

        .orders-page .overflow-x-auto {
            max-width: 100%;
        }

        .orders-table table {
            min-width: 820px;
        }

        .orders-page .px-6.py-16 {
            padding: 40px 16px;
        }

        .orders-page .px-5.py-4 {
            padding: 12px;
        }

    }

    /* ================= EXTRA SMALL MOBILE ================= */

    @media (max-width: 360px) {

        .orders-page {
            padding: 4px;
        }

        .orders-card {
            padding: 11px;
        }

        .orders-page h1 {
            font-size: 19px;
        }

        .orders-page .orders-subtitle {
            font-size: 12px;
        }

        .orders-page .stat-card {
            padding: 11px;
        }

        .orders-page .stat-card .text-3xl {
            font-size: 21px;
        }

        .orders-page .filter-button {
            padding: 8px 10px;
            font-size: 11px;
        }

        .orders-page .btn-brown {
            padding: 11px 14px;
            font-size: 13px;
        }

    }

</style>


<div class="orders-page rounded-3xl">


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="orders-card rounded-3xl p-6 md:p-8 mb-6 shadow-sm">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>

                <div class="flex items-center gap-4">

                    <div
                        class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl"
                        style="background:#E9DED3;"
                    >
                        🛒
                    </div>

                    <div>

                        <h1 class="text-3xl md:text-4xl font-extrabold orders-title">
                            إدارة الطلبات
                        </h1>

                        <p class="mt-1 orders-subtitle">
                            متابعة وإدارة جميع طلبات الكافيه
                        </p>

                    </div>

                </div>

            </div>


            <a
                href="{{ route('admin.orders.create') }}"
                class="btn-brown inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl font-bold shadow-sm"
            >
                <span class="text-xl">+</span>
                إنشاء طلب جديد
            </a>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MESSAGES --}}
    {{-- ========================================================= --}}

    @if (session('success'))

        <div class="mb-6 flex items-center gap-3 rounded-2xl px-5 py-4"
             style="background:#E7F3EA; border:1px solid #C9E4CF; color:#356B42;">

            <div class="w-9 h-9 rounded-full flex items-center justify-center"
                 style="background:#D5EBD9;">
                ✓
            </div>

            <span class="font-semibold">
                {{ session('success') }}
            </span>

        </div>

    @endif


    @if (session('error'))

        <div class="mb-6 flex items-center gap-3 rounded-2xl px-5 py-4"
             style="background:#F9E7E5; border:1px solid #EBC7C3; color:#8A3934;">

            <div class="w-9 h-9 rounded-full flex items-center justify-center"
                 style="background:#F2D6D2;">
                !
            </div>

            <span class="font-semibold">
                {{ session('error') }}
            </span>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- STATISTICS --}}
    {{-- ========================================================= --}}

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">


        {{-- كل الطلبات --}}

        <div class="stat-card rounded-3xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-semibold orders-subtitle">
                        كل الطلبات
                    </p>

                    <p class="text-3xl font-black mt-2 orders-title">
                        {{ $totalOrders }}
                    </p>

                </div>

                <div
                    class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                    style="background:#E9DED3;"
                >
                    🧾
                </div>

            </div>

        </div>


        {{-- الطلبات الجديدة --}}

        <div class="stat-card rounded-3xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-semibold orders-subtitle">
                        طلبات جديدة
                    </p>

                    <p class="text-3xl font-black mt-2"
                       style="color:#A67C2E;">
                        {{ $pendingOrders }}
                    </p>

                </div>

                <div
                    class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                    style="background:#F5EBD5;"
                >
                    🔔
                </div>

            </div>

        </div>


        {{-- قيد التحضير --}}

        <div class="stat-card rounded-3xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-semibold orders-subtitle">
                        قيد التحضير
                    </p>

                    <p class="text-3xl font-black mt-2"
                       style="color:#8B5E3C;">
                        {{ $confirmedOrders }}
                    </p>

                </div>

                <div
                    class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                    style="background:#EDE0D4;"
                >
                    ☕
                </div>

            </div>

        </div>


        {{-- المكتملة --}}

        <div class="stat-card rounded-3xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-semibold orders-subtitle">
                        الطلبات المكتملة
                    </p>

                    <p class="text-3xl font-black mt-2"
                       style="color:#4E7658;">
                        {{ $completedOrders }}
                    </p>

                </div>

                <div
                    class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                    style="background:#E4EFE5;"
                >
                    ✓
                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- FILTER --}}
    {{-- ========================================================= --}}

    <div class="orders-card rounded-3xl p-5 mb-6 shadow-sm">

        <div class="flex items-center gap-3 mb-4">

            <div
                class="w-10 h-10 rounded-xl flex items-center justify-center"
                style="background:#E9DED3;"
            >
                🔎
            </div>

            <div>

                <h3 class="font-extrabold orders-title">
                    تصفية الطلبات
                </h3>

                <p class="text-xs orders-subtitle mt-1">
                    اختر حالة الطلب التي تريد عرضها
                </p>

            </div>

        </div>


        <div class="flex flex-wrap gap-2">

            {{-- كل الطلبات --}}

            <a
                href="{{ route('admin.orders.index') }}"
                class="filter-button rounded-xl px-4 py-2.5 text-sm font-bold
                {{ !$status ? 'filter-active' : 'filter-inactive' }}"
            >
                كل الطلبات
            </a>


            {{-- الحالات --}}

            @foreach ($statuses as $key => $label)

                <a
                    href="{{ route('admin.orders.index', ['status' => $key]) }}"
                    class="filter-button rounded-xl px-4 py-2.5 text-sm font-bold
                    {{ $status === $key ? 'filter-active' : 'filter-inactive' }}"
                >
                    {{ $label }}
                </a>

            @endforeach

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- ORDERS --}}
    {{-- ========================================================= --}}

    <div class="orders-table overflow-hidden rounded-3xl shadow-sm">


        @if ($orders->count())


            <div class="overflow-x-auto">

                <table class="w-full text-right">

                    <thead>

                        <tr>

                            <th class="px-6 py-4 text-sm font-extrabold orders-title">
                                رقم الطلب
                            </th>

                            <th class="px-6 py-4 text-sm font-extrabold orders-title">
                                الطاولة
                            </th>

                            <th class="px-6 py-4 text-sm font-extrabold orders-title">
                                المنتجات
                            </th>

                            <th class="px-6 py-4 text-sm font-extrabold orders-title">
                                الإجمالي
                            </th>

                            <th class="px-6 py-4 text-sm font-extrabold orders-title">
                                الحالة
                            </th>

                            <th class="px-6 py-4 text-sm font-extrabold orders-title">
                                التاريخ
                            </th>

                            <th class="px-6 py-4 text-sm font-extrabold orders-title">
                                الإجراءات
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach ($orders as $order)

                            <tr>


                                {{-- رقم الطلب --}}

                                <td class="px-6 py-5 whitespace-nowrap">

                                    <div class="font-black orders-title">
                                        {{ $order->order_number }}
                                    </div>

                                    <div class="text-xs orders-subtitle mt-1">
                                        #{{ $order->id }}
                                    </div>

                                </td>


                                {{-- الطاولة --}}

                                <td class="px-6 py-5 whitespace-nowrap">

                                    @if ($order->table)

                                        <span
                                            class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-bold"
                                            style="background:#E9DED3; color:#3E2723;"
                                        >
                                            🪑
                                            طاولة {{ $order->table->table_number }}
                                        </span>

                                    @else

                                        <span class="text-sm text-gray-500">
                                            غير محددة
                                        </span>

                                    @endif

                                </td>


                                {{-- المنتجات --}}

                                <td class="px-6 py-5">

                                    <div class="space-y-2">

                                        @foreach ($order->items->take(3) as $item)

                                            <div class="flex items-center gap-2">

                                                <span
                                                    class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold"
                                                    style="background:#EDE3DA; color:#3E2723;"
                                                >
                                                    {{ $item->quantity }}
                                                </span>

                                                <span class="text-sm font-semibold orders-title">
                                                    {{ $item->product->name ?? 'منتج محذوف' }}
                                                </span>

                                            </div>

                                        @endforeach


                                        @if ($order->items->count() > 3)

                                            <div class="text-xs font-semibold orders-subtitle">
                                                + {{ $order->items->count() - 3 }} منتجات أخرى
                                            </div>

                                        @endif

                                    </div>

                                </td>


                                {{-- الإجمالي --}}

                                <td class="px-6 py-5 whitespace-nowrap">

                                    <div class="font-black text-lg orders-title">
                                        {{ number_format((float) $order->total, 2) }}
                                    </div>

                                    <div class="text-xs orders-subtitle">
                                        جنيه
                                    </div>

                                </td>


                                {{-- الحالة --}}

                                <td class="px-6 py-5 whitespace-nowrap">

                                    @php

                                        $statusClasses = [

                                            'pending' =>
                                                'background:#F7EED8;color:#92702D;',

                                            'confirmed' =>
                                                'background:#E7EEF3;color:#4D6878;',

                                            'preparing' =>
                                                'background:#F2E3D4;color:#8B5E3C;',

                                            'ready' =>
                                                'background:#E9E0EF;color:#765A83;',

                                            'served' =>
                                                'background:#E0ECEC;color:#507777;',

                                            'completed' =>
                                                'background:#E4EFE5;color:#4E7658;',

                                            'cancelled' =>
                                                'background:#F4DEDC;color:#944D47;',

                                        ];

                                    @endphp


                                    <span
                                        class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-extrabold"
                                        style="{{ $statusClasses[$order->status] ?? 'background:#EEEEEE;color:#666666;' }}"
                                    >

                                        <span
                                            class="w-2 h-2 rounded-full"
                                            style="background:currentColor;"
                                        ></span>

                                        {{ $order->status_label ?? ($statuses[$order->status] ?? $order->status) }}

                                    </span>

                                </td>


                                {{-- التاريخ --}}

                                <td class="px-6 py-5 whitespace-nowrap">

                                    <div class="text-sm font-semibold orders-title">
                                        {{ $order->created_at->format('Y-m-d') }}
                                    </div>

                                    <div class="text-xs orders-subtitle mt-1">
                                        {{ $order->created_at->format('h:i A') }}
                                    </div>

                                </td>


                                {{-- الإجراءات --}}

                                <td class="px-6 py-5 whitespace-nowrap">

                                    <div class="flex items-center gap-2">


                                        {{-- عرض --}}

                                        <a
                                            href="{{ route('admin.orders.show', $order) }}"
                                            class="btn-light rounded-xl px-3 py-2 text-xs font-bold"
                                        >
                                            عرض
                                        </a>


                                        {{-- تعديل --}}

                                        <a
                                            href="{{ route('admin.orders.edit', $order) }}"
                                            class="rounded-xl px-3 py-2 text-xs font-bold"
                                            style="background:#E8DDD4;color:#6D5147;"
                                        >
                                            تعديل
                                        </a>


                                        {{-- حذف --}}

                                        @if ($order->status === \App\Models\Order::STATUS_PENDING)

                                            <form
                                                action="{{ route('admin.orders.destroy', $order) }}"
                                                method="POST"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟');"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-xl px-3 py-2 text-xs font-bold"
                                                    style="background:#F4DEDC;color:#944D47;"
                                                >
                                                    حذف
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


        @else


            {{-- ================================================= --}}
            {{-- EMPTY STATE --}}
            {{-- ================================================= --}}

            <div class="px-6 py-16 text-center">

                <div
                    class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl text-4xl"
                    style="background:#E9DED3;"
                >
                    🧾
                </div>

                <h2 class="text-2xl font-extrabold orders-title">
                    لا توجد طلبات
                </h2>

                <p class="mt-2 text-sm orders-subtitle">
                    لم يتم إنشاء أي طلبات حتى الآن.
                </p>

                <a
                    href="{{ route('admin.orders.create') }}"
                    class="btn-brown mt-6 inline-flex items-center gap-2 rounded-2xl px-6 py-3.5 text-sm font-bold"
                >
                    <span class="text-xl">+</span>
                    إنشاء أول طلب
                </a>

            </div>

        @endif

    </div>

</div>


</div>

@endsection
