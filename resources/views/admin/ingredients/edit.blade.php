@extends('layouts.app')

@section('page-title', 'تعديل المكون')

@section('content')


<div style="margin-bottom: 25px;">

    <h1 style="
        margin: 0;
        font-size: 27px;
        font-weight: 800;
    ">
        تعديل المكون
    </h1>

    <p style="
        margin: 7px 0 0;
        color: #6d5749;
        font-size: 13px;
    ">
        تعديل بيانات {{ $ingredient->name }}
    </p>

</div>


@if($errors->any())

    <div style="
        background: #ffebee;
        color: #c62828;
        padding: 15px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    ">

        <ul style="margin: 0; padding-right: 20px;">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<div class="dashboard-card">

    <form
        method="POST"
        action="{{ route('admin.ingredients.update', $ingredient) }}"
    >

        @csrf
        @method('PUT')


        <div style="
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        ">


            {{-- اسم المكون --}}

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    اسم المكون
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $ingredient->name) }}"
                    required
                    style="
                        width: 100%;
                        border: 1px solid #e7ddd0;
                        border-radius: 9px;
                        padding: 12px;
                        font-family: inherit;
                        background: #fffdf9;
                    "
                >

            </div>


            {{-- وحدة القياس --}}

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    وحدة القياس
                </label>

                <select
                    name="unit"
                    required
                    style="
                        width: 100%;
                        border: 1px solid #e7ddd0;
                        border-radius: 9px;
                        padding: 12px;
                        font-family: inherit;
                        background: #fffdf9;
                    "
                >

                    <option value="">
                        اختر وحدة القياس
                    </option>

                    <option
                        value="جرام"
                        {{ old('unit', $ingredient->unit) == 'جرام' ? 'selected' : '' }}
                    >
                        جرام
                    </option>

                    <option
                        value="كيلو"
                        {{ old('unit', $ingredient->unit) == 'كيلو' ? 'selected' : '' }}
                    >
                        كيلو
                    </option>

                    <option
                        value="مل"
                        {{ old('unit', $ingredient->unit) == 'مل' ? 'selected' : '' }}
                    >
                        مل
                    </option>

                    <option
                        value="لتر"
                        {{ old('unit', $ingredient->unit) == 'لتر' ? 'selected' : '' }}
                    >
                        لتر
                    </option>

                    <option
                        value="قطعة"
                        {{ old('unit', $ingredient->unit) == 'قطعة' ? 'selected' : '' }}
                    >
                        قطعة
                    </option>

                    <option
                        value="عبوة"
                        {{ old('unit', $ingredient->unit) == 'عبوة' ? 'selected' : '' }}
                    >
                        عبوة
                    </option>

                    <option
                        value="زجاجة"
                        {{ old('unit', $ingredient->unit) == 'زجاجة' ? 'selected' : '' }}
                    >
                        زجاجة
                    </option>

                </select>

            </div>


            {{-- الكمية الحالية --}}

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    الكمية الحالية
                </label>

                <input
                    type="number"
                    name="quantity"
                    value="{{ old('quantity', $ingredient->quantity) }}"
                    min="0"
                    step="1"
                    required
                    placeholder="مثال: 2"
                    style="
                        width: 100%;
                        border: 1px solid #e7ddd0;
                        border-radius: 9px;
                        padding: 12px;
                        font-family: inherit;
                        background: #fffdf9;
                    "
                >

                <small style="
                    display: block;
                    margin-top: 6px;
                    color: #8b8179;
                    font-size: 11px;
                ">
                    مثال: 2 جرام أو 10 قطع
                </small>

            </div>


            {{-- الحد الأدنى للمخزون --}}

            <div>

                <label style="
                    display: block;
                    margin-bottom: 8px;
                    font-size: 13px;
                    font-weight: 700;
                ">
                    الحد الأدنى للمخزون
                </label>

                <input
                    type="number"
                    name="minimum_quantity"
                    value="{{ old('minimum_quantity', $ingredient->minimum_quantity) }}"
                    min="0"
                    step="1"
                    required
                    placeholder="مثال: 2"
                    style="
                        width: 100%;
                        border: 1px solid #e7ddd0;
                        border-radius: 9px;
                        padding: 12px;
                        font-family: inherit;
                        background: #fffdf9;
                    "
                >

                <small style="
                    display: block;
                    margin-top: 6px;
                    color: #8b8179;
                    font-size: 11px;
                ">
                    عند الوصول لهذا الرقم يظهر تنبيه نقص المخزون.
                </small>

            </div>

        </div>


        {{-- الحالة --}}

        <div style="
            margin-top: 22px;
            padding: 15px;
            background: #f6f0e7;
            border-radius: 10px;
        ">

            <label style="
                display: flex;
                align-items: center;
                gap: 10px;
                cursor: pointer;
                font-size: 13px;
                font-weight: 700;
            ">

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $ingredient->is_active) ? 'checked' : '' }}
                >

                المكون نشط ويمكن استخدامه

            </label>

        </div>


        {{-- الأزرار --}}

        <div style="
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        ">

            <a
                href="{{ route('admin.ingredients.index') }}"
                style="
                    text-decoration: none;
                    background: #f6f0e7;
                    color: #3b2a22;
                    padding: 11px 18px;
                    border-radius: 9px;
                    font-size: 13px;
                "
            >
                إلغاء
            </a>


            <button
                type="submit"
                style="
                    border: 0;
                    background: #b88a4a;
                    color: white;
                    padding: 11px 20px;
                    border-radius: 9px;
                    cursor: pointer;
                    font-family: inherit;
                    font-size: 13px;
                    font-weight: 700;
                "
            >
                حفظ التعديلات
            </button>

        </div>

    </form>

</div>


<style>

    @media (max-width: 700px) {

        .dashboard-card form > div:first-child {
            grid-template-columns: 1fr !important;
        }

    }

</style>


@endsection
