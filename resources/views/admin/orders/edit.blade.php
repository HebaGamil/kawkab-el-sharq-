@extends('layouts.app')

@section('page-title', 'تعديل الطلب')

@section('content')

<style>
    .order-edit-page {
        direction: rtl;
        font-family: inherit;
    }

    .page-header {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 24px;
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

    .error-list {
        margin: 8px 0 0;
        padding-right: 20px;
    }

    .order-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 20px;
        margin-bottom: 20px;
        overflow: hidden;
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

    .form-label {
        display: block;
        margin-bottom: 9px;
        color: var(--brown);
        font-size: 14px;
        font-weight: 700;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #d9cec2;
        border-radius: 12px;
        background: #fffdf9;
        color: var(--brown);
        padding: 13px 14px;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    .form-control:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(184, 138, 74, 0.12);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 110px;
    }

    .disabled-note {
        margin-top: 10px;
        color: var(--brown-light);
        font-size: 13px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .info-item {
        background: var(--cream);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px;
    }

    .info-label {
        color: var(--brown-light);
        font-size: 13px;
        margin-bottom: 7px;
    }

    .info-value {
        color: var(--brown);
        font-size: 16px;
        font-weight: 800;
    }

    .products-list {
        padding: 0;
    }

    .product-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
    }

    .product-row:last-child {
        border-bottom: none;
    }

    .product-name {
        color: var(--brown);
        font-size: 15px;
        font-weight: 800;
    }

    .product-details {
        margin-top: 5px;
        color: var(--brown-light);
        font-size: 13px;
    }

    .product-total {
        color: var(--brown);
        font-size: 15px;
        font-weight: 800;
        white-space: nowrap;
    }

    .actions {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: flex-start;
        margin-top: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 140px;
        padding: 13px 20px;
        border-radius: 12px;
        border: none;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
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

    @media (max-width: 768px) {

        .info-grid {
            grid-template-columns: 1fr;
        }

        .product-row {
            align-items: flex-start;
            flex-direction: column;
        }

        .product-total {
            width: 100%;
        }

        .actions {
            flex-direction: column;
            width: 100%;
        }

        .btn {
            width: 100%;
        }
    }
</style>

<div class="order-edit-page">

    {{-- العنوان --}}
    <div class="page-header">

        <h1>
            تعديل الطلب
        </h1>

        <p>
            رقم الطلب: {{ $order->order_number }}
        </p>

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


    {{-- أخطاء التحقق --}}

    @if ($errors->any())

        <div class="alert alert-error">

            <strong>
                يوجد بعض الأخطاء:
            </strong>

            <ul class="error-list">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('admin.orders.update', $order) }}"
        method="POST"
    >

        @csrf

        @method('PUT')


        {{-- حالة الطلب --}}

        <div class="order-card">

            <div class="card-header">

                <h2>
                    حالة الطلب
                </h2>

            </div>

            <div class="card-body">

                <label
                    for="status"
                    class="form-label"
                >
                    الحالة الحالية
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    {{ in_array($order->status, ['completed', 'cancelled']) ? 'disabled' : '' }}
                    class="form-control"
                >

                    @foreach ($statuses as $key => $label)

                        <option
                            value="{{ $key }}"
                            {{ old('status', $order->status) === $key ? 'selected' : '' }}
                        >
                            {{ $label }}
                        </option>

                    @endforeach

                </select>


                @if (in_array($order->status, ['completed', 'cancelled']))

                    <p class="disabled-note">
                        لا يمكن تغيير حالة الطلب بعد إغلاقه.
                    </p>

                    {{-- لأن select disabled لا يتم إرساله --}}

                    <input
                        type="hidden"
                        name="status"
                        value="{{ $order->status }}"
                    >

                @endif

            </div>

        </div>


        {{-- معلومات الطلب --}}

        <div class="order-card">

            <div class="card-header">

                <h2>
                    معلومات الطلب
                </h2>

            </div>

            <div class="card-body">

                <div class="info-grid">

                    <div class="info-item">

                        <div class="info-label">
                            رقم الطلب
                        </div>

                        <div class="info-value">
                            {{ $order->order_number }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            الطاولة
                        </div>

                        <div class="info-value">
                            طاولة {{ $order->table->table_number }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            الإجمالي
                        </div>

                        <div class="info-value">
                            {{ number_format($order->total, 2) }}
                            جنيه
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- المنتجات --}}

        <div class="order-card">

            <div class="card-header">

                <h2>
                    المنتجات
                </h2>

            </div>


            <div class="products-list">

                @forelse ($order->items as $item)

                    <div class="product-row">

                        <div>

                            <div class="product-name">
                                {{ $item->product->name }}
                            </div>

                            <div class="product-details">

                                {{ number_format($item->unit_price, 2) }}

                                جنيه ×

                                {{ $item->quantity }}

                            </div>

                        </div>


                        <div class="product-total">

                            {{ number_format($item->total_price, 2) }}

                            جنيه

                        </div>

                    </div>

                @empty

                    <div style="padding: 25px; text-align: center; color: var(--brown-light);">
                        لا توجد منتجات داخل هذا الطلب.
                    </div>

                @endforelse

            </div>

        </div>


        {{-- ملاحظات --}}

        <div class="order-card">

            <div class="card-header">

                <h2>
                    ملاحظات الطلب
                </h2>

            </div>

            <div class="card-body">

                <label
                    for="notes"
                    class="form-label"
                >
                    الملاحظات
                </label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                    placeholder="أضف ملاحظات على الطلب..."
                    class="form-control"
                >{{ old('notes', $order->notes) }}</textarea>

            </div>

        </div>


        {{-- الأزرار --}}

        <div class="actions">

            <a
                href="{{ route('admin.orders.show', $order) }}"
                class="btn btn-secondary"
            >
                إلغاء
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                حفظ التعديلات
            </button>

        </div>

    </form>

</div>

@endsection