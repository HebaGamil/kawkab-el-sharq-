@extends('layouts.app')

@section('page-title', 'إدارة المخزون')

@section('content')

    <style>
        .ingredients-page {
            width: 100%;
            min-width: 0;
        }

        .ingredients-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
            min-width: 0;
        }

        .ingredients-header > div {
            min-width: 0;
        }

        .ingredients-add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #b88a4a;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            max-width: 100%;
        }

        .ingredients-table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .ingredients-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .ingredients-actions {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: nowrap;
        }

        .ingredients-actions form {
            margin: 0;
            flex-shrink: 0;
        }

        .ingredients-actions a,
        .ingredients-actions button {
            white-space: nowrap;
        }

        .ingredients-empty {
            text-align: center;
            padding: 60px 20px;
        }

        .ingredients-message {
            max-width: 100%;
            overflow-wrap: break-word;
        }

        @media (max-width: 1000px) {
            .ingredients-header {
                gap: 12px;
            }

            .ingredients-table th,
            .ingredients-table td {
                padding: 13px 9px !important;
            }
        }

        @media (max-width: 700px) {
            .ingredients-header {
                align-items: flex-start;
            }

            .ingredients-header h1 {
                font-size: 24px !important;
            }

            .ingredients-add-button {
                padding: 10px 14px;
                font-size: 13px;
            }

            .ingredients-empty {
                padding: 45px 15px;
            }
        }

        @media (max-width: 480px) {
            .ingredients-header {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
                margin-bottom: 20px;
            }

            .ingredients-header h1 {
                font-size: 22px !important;
            }

            .ingredients-header p {
                font-size: 12px !important;
            }

            .ingredients-add-button {
                width: 100%;
                justify-content: center;
            }

            .ingredients-empty {
                padding: 35px 12px;
            }

            .ingredients-empty h3 {
                font-size: 18px !important;
            }

            .ingredients-empty p {
                font-size: 12px !important;
            }
        }

        @media (max-width: 360px) {
            .ingredients-header h1 {
                font-size: 20px !important;
            }

            .ingredients-add-button {
                padding: 9px 12px;
                font-size: 12px;
            }

            .ingredients-empty {
                padding: 30px 10px;
            }
        }
    </style>

    <div class="ingredients-page">

        @if(session('success'))
            <div class="ingredients-message" style="
                background: #e8f5e9;
                color: #2e7d32;
                padding: 14px 18px;
                border-radius: 10px;
                margin-bottom: 20px;
            ">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="ingredients-message" style="
                background: #ffebee;
                color: #c62828;
                padding: 14px 18px;
                border-radius: 10px;
                margin-bottom: 20px;
            ">
                {{ session('error') }}
            </div>
        @endif

        <div class="ingredients-header">

            <div>
                <h1 style="margin: 0; font-size: 27px; font-weight: 800;">
                    المخزون
                </h1>

                <p style="
                    margin: 7px 0 0;
                    color: #6d5749;
                    font-size: 13px;
                ">
                    إدارة المكونات والكميات الموجودة في المخزون
                </p>
            </div>

            <a href="{{ route('admin.ingredients.create') }}"
               class="ingredients-add-button">
                <span>+</span>
                إضافة مكون
            </a>

        </div>

        <div class="dashboard-card">

            @if($ingredients->count())

                <div class="ingredients-table-wrapper">

                    <table class="ingredients-table">

                        <thead>
                            <tr style="
                                border-bottom: 1px solid #e7ddd0;
                                text-align: right;
                            ">
                                <th style="padding: 15px 10px;">المكون</th>
                                <th style="padding: 15px 10px;">الوحدة</th>
                                <th style="padding: 15px 10px;">الكمية الحالية</th>
                                <th style="padding: 15px 10px;">الحد الأدنى</th>
                                <th style="padding: 15px 10px;">الحالة</th>
                                <th style="padding: 15px 10px;">الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($ingredients as $ingredient)

                                <tr style="
                                    border-bottom: 1px solid #eee5db;
                                ">

                                    <td style="
                                        padding: 16px 10px;
                                        font-weight: 700;
                                    ">
                                        {{ $ingredient->name }}
                                    </td>

                                    <td style="
                                        padding: 16px 10px;
                                        color: #6d5749;
                                    ">
                                        {{ $ingredient->unit }}
                                    </td>

                                    <td style="padding: 16px 10px;">

                                        {{ number_format((float) $ingredient->quantity, 2) }}

                                        {{ $ingredient->unit }}

                                    </td>

                                    <td style="padding: 16px 10px;">

                                        {{ number_format((float) $ingredient->minimum_quantity, 2) }}

                                        {{ $ingredient->unit }}

                                    </td>

                                    <td style="padding: 16px 10px;">

                                        @if(!$ingredient->is_active)

                                            <span style="
                                                background: #eeeeee;
                                                color: #666;
                                                padding: 6px 10px;
                                                border-radius: 20px;
                                                font-size: 12px;
                                            ">
                                                غير نشط
                                            </span>

                                        @elseif($ingredient->isLowStock())

                                            <span style="
                                                background: #fff3cd;
                                                color: #856404;
                                                padding: 6px 10px;
                                                border-radius: 20px;
                                                font-size: 12px;
                                                font-weight: 700;
                                            ">
                                                مخزون منخفض
                                            </span>

                                        @else

                                            <span style="
                                                background: #e8f5e9;
                                                color: #2e7d32;
                                                padding: 6px 10px;
                                                border-radius: 20px;
                                                font-size: 12px;
                                            ">
                                                متوفر
                                            </span>

                                        @endif

                                    </td>

                                    <td style="padding: 16px 10px;">

                                        <div class="ingredients-actions">

                                            <a href="{{ route('admin.ingredients.show', $ingredient) }}"
                                               style="
                                                    background: #f6f0e7;
                                                    color: #3b2a22;
                                                    text-decoration: none;
                                                    padding: 7px 10px;
                                                    border-radius: 7px;
                                                    font-size: 12px;
                                               ">
                                                عرض
                                            </a>

                                            <a href="{{ route('admin.ingredients.edit', $ingredient) }}"
                                               style="
                                                    background: #f6f0e7;
                                                    color: #3b2a22;
                                                    text-decoration: none;
                                                    padding: 7px 10px;
                                                    border-radius: 7px;
                                                    font-size: 12px;
                                               ">
                                                تعديل
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.ingredients.destroy', $ingredient) }}"
                                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا المكون؟');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        style="
                                                            border: 0;
                                                            background: #ffebee;
                                                            color: #c62828;
                                                            padding: 7px 10px;
                                                            border-radius: 7px;
                                                            font-size: 12px;
                                                            cursor: pointer;
                                                            font-family: inherit;
                                                        ">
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

                <div class="ingredients-empty">

                    <div style="
                        font-size: 50px;
                        margin-bottom: 15px;
                    ">
                        📦
                    </div>

                    <h3 style="
                        margin: 0;
                        font-size: 20px;
                    ">
                        لا توجد مكونات حتى الآن
                    </h3>

                    <p style="
                        color: #6d5749;
                        font-size: 13px;
                        margin: 8px 0 20px;
                    ">
                        ابدأ بإضافة أول مكون إلى المخزون.
                    </p>

                    <a href="{{ route('admin.ingredients.create') }}"
                       style="
                            display: inline-block;
                            background: #b88a4a;
                            color: white;
                            text-decoration: none;
                            padding: 11px 18px;
                            border-radius: 9px;
                            font-size: 13px;
                            font-weight: 700;
                       ">
                        إضافة أول مكون
                    </a>

                </div>

            @endif

        </div>

    </div>

@endsection