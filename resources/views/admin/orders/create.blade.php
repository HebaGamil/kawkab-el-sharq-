@extends('layouts.app')

@section('page-title', 'إنشاء طلب جديد')

@section('content')

<div dir="rtl">


<style>
    .create-order-page {
        background: #C8B6A6;
        min-height: calc(100vh - 80px);
        padding: 10px;
    }

    .order-card {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, .08);
    }

    .order-title {
        color: #3E2723;
    }

    .order-subtitle {
        color: #6D5147;
    }

    .input-style {
        width: 100%;
        border: 1px solid #DCCFC3;
        background: #FFFDF9;
        color: #3E2723;
        border-radius: 14px;
        padding: 12px 14px;
        outline: none;
        transition: all .2s ease;
    }

    .input-style:focus {
        border-color: #8B6A58;
        box-shadow: 0 0 0 3px rgba(139, 106, 88, .12);
    }

    .product-row {
        background: #F2EAE3;
        border: 1px solid #E2D5C9;
    }

    .btn-main {
        background: #3E2723;
        color: white;
        transition: all .2s ease;
    }

    .btn-main:hover {
        background: #2F1D19;
    }

    .btn-secondary {
        background: #E8DDD4;
        color: #3E2723;
        transition: all .2s ease;
    }

    .btn-secondary:hover {
        background: #DED0C5;
    }

    .btn-danger {
        background: #F4DEDC;
        color: #944D47;
        transition: all .2s ease;
    }

    .btn-danger:hover {
        background: #EFD0CD;
    }

    .total-box {
        background: #E9DED3;
        border: 1px solid #DCCFC3;
    }
</style>


<div class="create-order-page rounded-3xl">


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="order-card rounded-3xl p-6 md:p-8 mb-6 shadow-sm">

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

                        <h1 class="text-3xl md:text-4xl font-extrabold order-title">
                            إنشاء طلب جديد
                        </h1>

                        <p class="mt-1 order-subtitle">
                            إنشاء طلب جديد للطاولة واختيار المنتجات المطلوبة
                        </p>

                    </div>

                </div>

            </div>


            <a
                href="{{ route('admin.orders.index') }}"
                class="btn-secondary inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl font-bold"
            >
                ← العودة للطلبات
            </a>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- ERRORS --}}
    {{-- ========================================================= --}}

    @if ($errors->any())

        <div
            class="mb-6 rounded-2xl p-5"
            style="background:#F9E7E5; border:1px solid #EBC7C3; color:#8A3934;"
        >

            <div class="flex items-center gap-2 mb-3">

                <div
                    class="w-9 h-9 rounded-full flex items-center justify-center"
                    style="background:#F2D6D2;"
                >
                    !
                </div>

                <div class="font-bold">
                    يوجد بعض الأخطاء:
                </div>

            </div>


            <ul class="list-disc list-inside space-y-1 text-sm">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('admin.orders.store') }}"
        method="POST"
        id="order-form"
    >

        @csrf


        {{-- ========================================================= --}}
        {{-- TABLE --}}
        {{-- ========================================================= --}}

        <div class="order-card rounded-3xl p-6 mb-6 shadow-sm">

            <div class="flex items-center gap-3 mb-5">

                <div
                    class="w-11 h-11 rounded-xl flex items-center justify-center text-xl"
                    style="background:#E9DED3;"
                >
                    🪑
                </div>

                <div>

                    <h2 class="text-lg font-extrabold order-title">
                        بيانات الطلب
                    </h2>

                    <p class="text-sm order-subtitle mt-1">
                        اختر الطاولة التي سيتم تسجيل الطلب عليها
                    </p>

                </div>

            </div>


            <div>

                <label
                    for="table_id"
                    class="mb-2 block text-sm font-bold order-title"
                >
                    رقم الطاولة
                </label>


                <select
                    name="table_id"
                    id="table_id"
                    required
                    class="input-style"
                >

                    <option value="">
                        اختر الطاولة
                    </option>


                    @forelse ($tables as $table)

                        <option
                            value="{{ $table->id }}"
                            {{ old('table_id') == $table->id ? 'selected' : '' }}
                        >
                            طاولة {{ $table->table_number }}
                        </option>

                    @empty

                        <option value="" disabled>
                            لا توجد طاولات متاحة حاليًا
                        </option>

                    @endforelse

                </select>


                @if ($tables->isEmpty())

                    <p class="mt-2 text-sm" style="color:#944D47;">
                        لا توجد طاولات متاحة حاليًا لإنشاء طلب جديد.
                    </p>

                @endif

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- PRODUCTS --}}
        {{-- ========================================================= --}}

        <div class="order-card rounded-3xl p-6 mb-6 shadow-sm">


            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">

                <div>

                    <div class="flex items-center gap-3">

                        <div
                            class="w-11 h-11 rounded-xl flex items-center justify-center text-xl"
                            style="background:#E9DED3;"
                        >
                            ☕
                        </div>

                        <div>

                            <h2 class="text-lg font-extrabold order-title">
                                المنتجات
                            </h2>

                            <p class="text-sm order-subtitle mt-1">
                                اختر المنتجات وحدد الكمية المطلوبة
                            </p>

                        </div>

                    </div>

                </div>


                <button
                    type="button"
                    id="add-product"
                    class="btn-main inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold"
                >
                    <span class="text-xl">+</span>
                    إضافة منتج
                </button>

            </div>


            <div
                id="products-container"
                class="space-y-4"
            >

                {{-- أول منتج --}}

                <div class="product-row product-item rounded-2xl p-5">

                    <div class="grid gap-4 md:grid-cols-12 md:items-end">


                        {{-- المنتج --}}

                        <div class="md:col-span-7">

                            <label class="mb-2 block text-sm font-bold order-title">
                                المنتج
                            </label>


                            <select
                                name="items[0][product_id]"
                                required
                                class="product-select input-style"
                            >

                                <option value="">
                                    اختر المنتج
                                </option>


                                @foreach ($products as $product)

                                    <option
                                        value="{{ $product->id }}"
                                        data-price="{{ $product->selling_price }}"
                                        {{ old('items.0.product_id') == $product->id ? 'selected' : '' }}
                                    >
                                        {{ $product->name }}
                                        -
                                        {{ number_format((float) $product->selling_price, 2) }}
                                        جنيه
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- الكمية --}}

                        <div class="md:col-span-3">

                            <label class="mb-2 block text-sm font-bold order-title">
                                الكمية
                            </label>


                            <input
                                type="number"
                                name="items[0][quantity]"
                                value="{{ old('items.0.quantity', 1) }}"
                                min="1"
                                required
                                class="quantity-input input-style"
                            >

                        </div>


                        {{-- حذف --}}

                        <div class="md:col-span-2">

                            <button
                                type="button"
                                class="remove-product hidden w-full btn-danger rounded-xl px-4 py-3 text-sm font-bold"
                            >
                                حذف
                            </button>

                        </div>

                    </div>

                </div>

            </div>


            @if ($products->isEmpty())

                <div
                    class="mt-4 rounded-2xl p-4 text-sm"
                    style="background:#F9E7E5; color:#8A3934; border:1px solid #EBC7C3;"
                >
                    لا توجد منتجات متاحة حاليًا. يجب إضافة منتجات أولًا من قسم المنتجات.
                </div>

            @endif

        </div>


        {{-- ========================================================= --}}
        {{-- NOTES --}}
        {{-- ========================================================= --}}

        <div class="order-card rounded-3xl p-6 mb-6 shadow-sm">

            <div class="flex items-center gap-3 mb-4">

                <div
                    class="w-11 h-11 rounded-xl flex items-center justify-center text-xl"
                    style="background:#E9DED3;"
                >
                    📝
                </div>

                <div>

                    <h2 class="text-lg font-extrabold order-title">
                        ملاحظات الطلب
                    </h2>

                    <p class="text-sm order-subtitle mt-1">
                        أضف أي ملاحظات خاصة بالطلب
                    </p>

                </div>

            </div>


            <textarea
                name="notes"
                id="notes"
                rows="4"
                placeholder="مثال: بدون سكر، زيادة ثلج..."
                class="input-style"
            >{{ old('notes') }}</textarea>

        </div>


        {{-- ========================================================= --}}
        {{-- TOTAL --}}
        {{-- ========================================================= --}}

        <div class="total-box rounded-3xl p-6 mb-6 shadow-sm">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>

                    <p class="text-sm font-semibold order-subtitle">
                        إجمالي الطلب
                    </p>

                    <p class="text-xl font-extrabold order-title mt-1">
                        المبلغ المطلوب
                    </p>

                </div>


                <div class="text-right">

                    <span
                        id="order-total"
                        class="text-4xl font-black order-title"
                    >
                        0.00
                    </span>

                    <span class="mr-1 text-sm font-bold order-subtitle">
                        جنيه
                    </span>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- BUTTONS --}}
        {{-- ========================================================= --}}

        <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-start">

            <a
                href="{{ route('admin.orders.index') }}"
                class="btn-secondary rounded-2xl px-7 py-3.5 text-center text-sm font-bold"
            >
                إلغاء
            </a>


            <button
                type="submit"
                {{ $tables->isEmpty() || $products->isEmpty() ? 'disabled' : '' }}
                class="btn-main rounded-2xl px-7 py-3.5 text-sm font-bold disabled:cursor-not-allowed disabled:opacity-50"
            >
                إنشاء الطلب
            </button>

        </div>


    </form>

</div>

</div>

{{-- ========================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ========================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('products-container');
    const addButton = document.getElementById('add-product');
    const totalElement = document.getElementById('order-total');

    let rowIndex = 1;


    // =========================================================
    // حساب الإجمالي
    // =========================================================

    function updateTotal() {

        let total = 0;

        const rows = container.querySelectorAll('.product-row');

        rows.forEach(function (row) {

            const select = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity-input');

            if (!select || !quantityInput) {
                return;
            }

            const selectedOption =
                select.options[select.selectedIndex];

            const price =
                parseFloat(
                    selectedOption?.dataset.price || 0
                );

            const quantity =
                parseInt(
                    quantityInput.value || 0
                );

            total += price * quantity;

        });


        totalElement.textContent =
            total.toFixed(2);

    }


    // =========================================================
    // إظهار وإخفاء زر الحذف
    // =========================================================

    function updateRemoveButtons() {

        const rows =
            container.querySelectorAll('.product-row');

        rows.forEach(function (row) {

            const removeButton =
                row.querySelector('.remove-product');

            if (!removeButton) {
                return;
            }

            if (rows.length > 1) {

                removeButton.classList.remove('hidden');

            } else {

                removeButton.classList.add('hidden');

            }

        });

    }


    // =========================================================
    // منع اختيار نفس المنتج مرتين
    // =========================================================

    function updateProductOptions() {

        const selects =
            container.querySelectorAll('.product-select');

        const selectedValues = [];


        selects.forEach(function (select) {

            if (select.value) {

                selectedValues.push(select.value);

            }

        });


        selects.forEach(function (select) {

            const currentValue =
                select.value;


            Array.from(select.options).forEach(function (option) {

                if (!option.value) {
                    return;
                }


                if (
                    selectedValues.includes(option.value)
                    &&
                    option.value !== currentValue
                ) {

                    option.disabled = true;

                } else {

                    option.disabled = false;

                }

            });

        });

    }


    // =========================================================
    // إضافة منتج
    // =========================================================

    addButton.addEventListener('click', function () {

        const row =
            document.createElement('div');

        row.className =
            'product-row product-item rounded-2xl p-5';


        row.innerHTML = `

            <div class="grid gap-4 md:grid-cols-12 md:items-end">

                <div class="md:col-span-7">

                    <label class="mb-2 block text-sm font-bold order-title">
                        المنتج
                    </label>

                    <select
                        name="items[${rowIndex}][product_id]"
                        required
                        class="product-select input-style"
                    >

                        <option value="">
                            اختر المنتج
                        </option>

                        @foreach ($products as $product)

                            <option
                                value="{{ $product->id }}"
                                data-price="{{ $product->selling_price }}"
                            >
                                {{ $product->name }}
                                -
                                {{ number_format((float) $product->selling_price, 2) }}
                                جنيه
                            </option>

                        @endforeach

                    </select>

                </div>


                <div class="md:col-span-3">

                    <label class="mb-2 block text-sm font-bold order-title">
                        الكمية
                    </label>

                    <input
                        type="number"
                        name="items[${rowIndex}][quantity]"
                        value="1"
                        min="1"
                        required
                        class="quantity-input input-style"
                    >

                </div>


                <div class="md:col-span-2">

                    <button
                        type="button"
                        class="remove-product btn-danger w-full rounded-xl px-4 py-3 text-sm font-bold"
                    >
                        حذف
                    </button>

                </div>

            </div>

        `;


        container.appendChild(row);

        rowIndex++;

        updateRemoveButtons();
        updateProductOptions();
        updateTotal();

    });


    // =========================================================
    // تغيير المنتج أو الكمية
    // =========================================================

    container.addEventListener('change', function (event) {

        if (
            event.target.classList.contains('product-select')
            ||
            event.target.classList.contains('quantity-input')
        ) {

            updateTotal();
            updateProductOptions();

        }

    });


    container.addEventListener('input', function (event) {

        if (
            event.target.classList.contains('quantity-input')
        ) {

            updateTotal();

        }

    });


    // =========================================================
    // حذف منتج
    // =========================================================

    container.addEventListener('click', function (event) {

        if (
            event.target.classList.contains('remove-product')
        ) {

            const row =
                event.target.closest('.product-row');


            if (row) {

                row.remove();

            }


            updateRemoveButtons();
            updateTotal();
            updateProductOptions();

        }

    });


    // =========================================================
    // التشغيل الأول
    // =========================================================

    updateRemoveButtons();
    updateTotal();
    updateProductOptions();

});

</script>

@endsection
