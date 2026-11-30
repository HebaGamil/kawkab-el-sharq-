@extends('layouts.app')

@section('page-title', 'تفاصيل المكون')

@section('content')

    <div style="
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    ">

        <div>

            <h1 style="
                margin: 0;
                font-size: 27px;
                font-weight: 800;
            ">
                {{ $ingredient->name }}
            </h1>

            <p style="
                margin: 7px 0 0;
                color: #6d5749;
                font-size: 13px;
            ">
                تفاصيل المكون والمخزون الخاص به
            </p>

        </div>

        <div style="
            display: flex;
            gap: 10px;
        ">

            <a href="{{ route('admin.ingredients.edit', $ingredient) }}"
               style="
                    text-decoration: none;
                    background: #b88a4a;
                    color: white;
                    padding: 11px 18px;
                    border-radius: 9px;
                    font-size: 13px;
                    font-weight: 700;
               ">
                تعديل
            </a>

            <a href="{{ route('admin.ingredients.index') }}"
               style="
                    text-decoration: none;
                    background: #f6f0e7;
                    color: #3b2a22;
                    padding: 11px 18px;
                    border-radius: 9px;
                    font-size: 13px;
               ">
                العودة للمخزون
            </a>

        </div>

    </div>

    <div class="stats-grid">

        <div class="stat-card">

            <div class="stat-label">
                الكمية الحالية
            </div>

            <div class="stat-value">
                {{ number_format((float) $ingredient->quantity, 2) }}
            </div>

            <div class="stat-description">
                {{ $ingredient->unit }}
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-label">
                الحد الأدنى
            </div>

            <div class="stat-value">
                {{ number_format((float) $ingredient->minimum_quantity, 2) }}
            </div>

            <div class="stat-description">
                {{ $ingredient->unit }}
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-label">
                حالة المخزون
            </div>

            <div class="stat-value" style="font-size: 19px;">

                @if($ingredient->isLowStock())
                    منخفض
                @else
                    جيد
                @endif

            </div>

            <div class="stat-description">
                بناءً على الحد الأدنى المحدد
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-label">
                حالة المكون
            </div>

            <div class="stat-value" style="font-size: 19px;">

                {{ $ingredient->is_active ? 'نشط' : 'غير نشط' }}

            </div>

            <div class="stat-description">
                حالة الاستخدام
            </div>

        </div>

    </div>

    <div class="dashboard-card" style="margin-top: 22px;">

        <div class="card-header">

            <div>

                <div class="card-title">
                    المنتجات المرتبطة
                </div>

                <div class="card-subtitle">
                    المنتجات التي تستخدم هذا المكون
                </div>

            </div>

        </div>

        @if($ingredient->products->count())

            <div style="
                display: grid;
                gap: 12px;
            ">

                @foreach($ingredient->products as $product)

                    <div style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 15px;
                        padding: 15px;
                        background: #f6f0e7;
                        border-radius: 10px;
                    ">

                        <div>

                            <div style="
                                font-weight: 700;
                                font-size: 14px;
                            ">
                                {{ $product->name }}
                            </div>

                            <div style="
                                color: #6d5749;
                                font-size: 12px;
                                margin-top: 4px;
                            ">
                                الكمية المستخدمة:
                                {{ number_format((float) $product->pivot->quantity, 3) }}
                                {{ $ingredient->unit }}
                            </div>

                        </div>

                        <a href="{{ route('admin.products.show', $product) }}"
                           style="
                                text-decoration: none;
                                color: #b88a4a;
                                font-size: 12px;
                                font-weight: 700;
                           ">
                            عرض المنتج
                        </a>

                    </div>

                @endforeach

            </div>

        @else

            <div style="
                text-align: center;
                padding: 35px 20px;
                color: #6d5749;
            ">

                لا يوجد منتج مرتبط بهذا المكون حتى الآن.

            </div>

        @endif

    </div>

@endsection