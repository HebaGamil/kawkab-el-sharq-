@extends('layouts.app')

@section('page-title', 'إدارة المنتجات')

@section('content')

<style>
    .products-page {
        width: 100%;
        min-width: 0;
    }

    .products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .products-title h1 {
        margin: 0 0 8px;
        font-size: 30px;
        color: var(--brown);
    }

    .products-title p {
        margin: 0;
        color: var(--brown-light);
        font-size: 15px;
    }

    .add-product-btn {
        display: inline-block;
        background: var(--gold);
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 15px;
        transition: .2s ease;
        white-space: nowrap;
    }

    .add-product-btn:hover {
        background: #9d733d;
        color: white;
        transform: translateY(-1px);
    }

    .products-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .products-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(59,42,34,.05);
        overflow: hidden;
        min-width: 0;
    }

    .products-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .products-table th {
        background: #f8f3ec;
        color: var(--brown);
        font-size: 14px;
        font-weight: bold;
        padding: 16px;
        text-align: right;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .products-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #f1e9df;
        vertical-align: middle;
        font-size: 14px;
    }

    .products-table tr:last-child td {
        border-bottom: none;
    }

    .products-table tbody tr:hover {
        background: #fcfaf7;
    }

    .product-image {
        width: 65px;
        height: 65px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--border);
    }

    .no-image {
        width: 65px;
        height: 65px;
        border-radius: 10px;
        background: #f1ece5;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #918278;
        font-size: 12px;
        text-align: center;
    }

    .product-name {
        font-weight: bold;
        color: var(--brown);
        margin-bottom: 4px;
    }

    .product-description {
        color: #918278;
        font-size: 12px;
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .product-price {
        font-weight: bold;
        color: var(--brown);
        white-space: nowrap;
    }

    .product-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .product-status.available {
        background: #dcfce7;
        color: #166534;
    }

    .product-status.unavailable {
        background: #fee2e2;
        color: #991b1b;
    }

    .product-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-edit-btn {
        background: #f5eee5;
        color: #76522f;
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 13px;
        transition: .2s ease;
    }

    .product-edit-btn:hover {
        background: #eadcc9;
        color: var(--brown);
    }

    .product-delete-btn {
        background: #fef2f2;
        color: #dc2626;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
    }

    .product-delete-btn:hover {
        background: #fee2e2;
    }

    .products-empty {
        text-align: center;
        padding: 60px 20px;
        color: var(--brown-light);
    }

    .products-empty-icon {
        font-size: 50px;
        margin-bottom: 15px;
    }

    .products-empty h3 {
        margin: 0 0 8px;
        color: var(--brown);
    }

    .products-empty p {
        margin: 0 0 20px;
    }

    /* ================= TABLET ================= */

    @media (max-width: 1000px) {

        .products-page {
            min-width: 0;
        }

        .products-header {
            gap: 15px;
        }

        .products-table-wrapper {
            max-width: 100%;
        }

        .products-empty {
            padding: 45px 18px;
        }

    }

    /* ================= MOBILE ================= */

    @media (max-width: 700px) {

        .products-header {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
            margin-bottom: 20px;
        }

        .products-title h1 {
            font-size: 24px;
        }

        .products-title p {
            font-size: 14px;
            line-height: 1.7;
        }

        .add-product-btn {
            display: block;
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }

        .products-success {
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.7;
        }

        .products-card {
            border-radius: 13px;
        }

        .products-table-wrapper {
            overflow-x: auto;
            overflow-y: hidden;
        }

        .products-table {
            min-width: 950px;
        }

        .products-table th {
            padding: 13px 12px;
            font-size: 13px;
        }

        .products-table td {
            padding: 12px;
            font-size: 13px;
        }

        .products-empty {
            padding: 40px 15px;
        }

        .products-empty-icon {
            font-size: 42px;
        }

        .products-empty h3 {
            font-size: 17px;
        }

        .products-empty p {
            font-size: 13px;
            line-height: 1.7;
        }

    }

    /* ================= SMALL MOBILE ================= */

    @media (max-width: 480px) {

        .products-title h1 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .products-title p {
            font-size: 13px;
        }

        .add-product-btn {
            padding: 11px 14px;
            font-size: 14px;
        }

        .products-success {
            padding: 11px 12px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .products-card {
            border-radius: 11px;
        }

        .products-table {
            min-width: 950px;
        }

        .products-empty {
            padding: 35px 12px;
        }

        .products-empty-icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .products-empty h3 {
            font-size: 16px;
        }

        .products-empty p {
            font-size: 12px;
        }

        .products-empty .add-product-btn {
            max-width: 100%;
        }

    }

    /* ================= EXTRA SMALL MOBILE ================= */

    @media (max-width: 360px) {

        .products-title h1 {
            font-size: 20px;
        }

        .products-title p {
            font-size: 12px;
        }

        .add-product-btn {
            padding: 10px 12px;
            font-size: 13px;
        }

        .products-success {
            padding: 10px;
            font-size: 11px;
        }

        .products-empty {
            padding: 30px 10px;
        }

        .products-empty h3 {
            font-size: 15px;
        }

    }

</style>


<div class="products-page">

    {{-- ================= HEADER ================= --}}

    <div class="products-header">

        <div class="products-title">

            <h1>
                إدارة المنتجات
            </h1>

            <p>
                إضافة وتعديل وحذف منتجات الكافيه
            </p>

        </div>

        <a
            href="{{ route('admin.products.create') }}"
            class="add-product-btn"
        >
            + إضافة منتج جديد
        </a>

    </div>


    {{-- ================= SUCCESS MESSAGE ================= --}}

    @if(session('success'))

        <div class="products-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- ================= PRODUCTS CARD ================= --}}

    <div class="products-card">

        @if($products->count() > 0)

            <div class="products-table-wrapper">

                <table class="products-table">

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                الصورة
                            </th>

                            <th>
                                المنتج
                            </th>

                            <th>
                                التصنيف
                            </th>

                            <th>
                                سعر البيع
                            </th>

                            <th>
                                سعر التكلفة
                            </th>

                            <th>
                                الحالة
                            </th>

                            <th>
                                الإجراءات
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($products as $product)

                            <tr>

                                {{-- الرقم --}}

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- الصورة --}}

                                <td>

                                    @if($product->image)

                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="product-image"
                                        >

                                    @else

                                        <div class="no-image">
                                            لا توجد صورة
                                        </div>

                                    @endif

                                </td>


                                {{-- المنتج --}}

                                <td>

                                    <div class="product-name">
                                        {{ $product->name }}
                                    </div>

                                    @if($product->description)

                                        <div class="product-description">
                                            {{ $product->description }}
                                        </div>

                                    @endif

                                </td>


                                {{-- التصنيف --}}

                                <td>
                                    {{ $product->category->name ?? 'بدون تصنيف' }}
                                </td>


                                {{-- سعر البيع --}}

                                <td>

                                    <span class="product-price">

                                        {{ number_format($product->selling_price, 2) }}

                                        جنيه

                                    </span>

                                </td>


                                {{-- سعر التكلفة --}}

                                <td>

                                    <span class="product-price">

                                        {{ number_format($product->cost_price ?? 0, 2) }}

                                        جنيه

                                    </span>

                                </td>


                                {{-- الحالة --}}

                                <td>

                                    @if($product->is_available)

                                        <span class="product-status available">
                                            متاح
                                        </span>

                                    @else

                                        <span class="product-status unavailable">
                                            غير متاح
                                        </span>

                                    @endif

                                </td>


                                {{-- الإجراءات --}}

                                <td>

                                    <div class="product-actions">

                                        <a
                                            href="{{ route('admin.products.edit', $product) }}"
                                            class="product-edit-btn"
                                        >
                                            تعديل
                                        </a>


                                        <form
                                            action="{{ route('admin.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="product-delete-btn"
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

        @else

            {{-- ================= EMPTY ================= --}}

            <div class="products-empty">

                <div class="products-empty-icon">
                    ☕
                </div>

                <h3>
                    لا توجد منتجات حتى الآن
                </h3>

                <p>
                    ابدأ بإضافة أول منتج للكافيه.
                </p>

                <a
                    href="{{ route('admin.products.create') }}"
                    class="add-product-btn"
                >
                    + إضافة أول منتج
                </a>

            </div>

        @endif

    </div>

</div>

@endsection

