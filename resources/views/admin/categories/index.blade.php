@extends('layouts.app')

@section('page-title', 'إدارة التصنيفات')

@section('content')

<style>
    .categories-page {
        width: 100%;
        min-width: 0;
    }

    .categories-page * {
        box-sizing: border-box;
    }

    .categories-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        min-width: 0;
    }

    .categories-title {
        min-width: 0;
    }

    .categories-title h1 {
        margin: 0 0 8px;
        font-size: 30px;
        color: var(--brown);
    }

    .categories-title p {
        margin: 0;
        color: var(--brown-light);
        font-size: 15px;
    }

    .add-category-btn {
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

    .add-category-btn:hover {
        background: #9d733d;
        color: white;
        transform: translateY(-1px);
    }

    .categories-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        overflow-wrap: anywhere;
    }

    .categories-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        overflow-wrap: anywhere;
    }

    .categories-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(59,42,34,.05);
        overflow: hidden;
        min-width: 0;
    }

    .categories-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .categories-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .categories-table th {
        background: #f8f3ec;
        color: var(--brown);
        font-size: 14px;
        font-weight: bold;
        padding: 16px;
        text-align: right;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .categories-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #f1e9df;
        vertical-align: middle;
        font-size: 14px;
    }

    .categories-table tr:last-child td {
        border-bottom: none;
    }

    .categories-table tbody tr:hover {
        background: #fcfaf7;
    }

    .category-number {
        font-weight: bold;
        color: var(--brown-light);
    }

    .category-name {
        font-weight: bold;
        color: var(--brown);
    }

    .category-description {
        color: #918278;
        font-size: 13px;
        max-width: 350px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .category-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        white-space: nowrap;
    }

    .category-status.active {
        background: #dcfce7;
        color: #166534;
    }

    .category-status.inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .category-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .category-actions form {
        margin: 0;
    }

    .category-edit-btn {
        background: #f5eee5;
        color: #76522f;
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 13px;
        transition: .2s ease;
        display: inline-block;
    }

    .category-edit-btn:hover {
        background: #eadcc9;
        color: var(--brown);
    }

    .category-delete-btn {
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

    .category-delete-btn:hover {
        background: #fee2e2;
    }

    .categories-empty {
        text-align: center;
        padding: 60px 20px;
        color: var(--brown-light);
    }

    .categories-empty-icon {
        font-size: 50px;
        margin-bottom: 15px;
    }

    .categories-empty h3 {
        margin: 0 0 8px;
        color: var(--brown);
    }

    .categories-empty p {
        margin: 0 0 20px;
    }

    /* ============================= */
    /* RESPONSIVE - TABLET */
    /* ============================= */

    @media (max-width: 1000px) {

        .categories-header {
            gap: 15px;
        }

        .categories-title h1 {
            font-size: 27px;
        }

        .categories-table th {
            padding: 14px;
        }

        .categories-table td {
            padding: 13px 14px;
        }

    }

    /* ============================= */
    /* RESPONSIVE - MOBILE */
    /* ============================= */

    @media (max-width: 700px) {

        .categories-header {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
            margin-bottom: 20px;
        }

        .categories-title h1 {
            font-size: 24px;
        }

        .categories-title p {
            font-size: 13px;
            line-height: 1.7;
        }

        .add-category-btn {
            width: 100%;
            display: block;
            text-align: center;
            box-sizing: border-box;
        }

        .categories-card {
            border-radius: 12px;
        }

        .categories-table {
            min-width: 700px;
        }

        .categories-table th {
            padding: 13px 12px;
            font-size: 13px;
        }

        .categories-table td {
            padding: 12px;
            font-size: 13px;
        }

        .category-description {
            max-width: 220px;
        }

        .categories-empty {
            padding: 40px 15px;
        }

        .categories-empty-icon {
            font-size: 42px;
        }

        .categories-empty h3 {
            font-size: 17px;
        }

        .categories-empty p {
            font-size: 13px;
            line-height: 1.7;
        }

    }

    /* ============================= */
    /* RESPONSIVE - SMALL MOBILE */
    /* ============================= */

    @media (max-width: 480px) {

        .categories-title h1 {
            font-size: 21px;
        }

        .categories-title p {
            font-size: 12px;
        }

        .add-category-btn {
            padding: 11px 14px;
            font-size: 13px;
        }

        .categories-success,
        .categories-error {
            padding: 12px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .categories-table {
            min-width: 650px;
        }

        .categories-table th {
            padding: 11px 10px;
            font-size: 12px;
        }

        .categories-table td {
            padding: 11px 10px;
            font-size: 12px;
        }

        .category-description {
            max-width: 170px;
            font-size: 12px;
        }

        .category-status {
            padding: 5px 9px;
            font-size: 11px;
        }

        .category-edit-btn,
        .category-delete-btn {
            padding: 7px 10px;
            font-size: 12px;
        }

        .categories-empty {
            padding: 30px 12px;
        }

        .categories-empty-icon {
            font-size: 38px;
        }

        .categories-empty h3 {
            font-size: 15px;
        }

        .categories-empty p {
            font-size: 12px;
        }

    }

    /* ============================= */
    /* RESPONSIVE - EXTRA SMALL */
    /* ============================= */

    @media (max-width: 360px) {

        .categories-title h1 {
            font-size: 19px;
        }

        .categories-header {
            gap: 12px;
        }

        .categories-card {
            border-radius: 10px;
        }

        .categories-empty {
            padding: 25px 10px;
        }

    }

</style>


<div class="categories-page">

    {{-- ================= HEADER ================= --}}

    <div class="categories-header">

        <div class="categories-title">

            <h1>
                إدارة التصنيفات
            </h1>

            <p>
                إضافة وتعديل وحذف تصنيفات منتجات الكافيه
            </p>

        </div>

        <a
            href="{{ route('admin.categories.create') }}"
            class="add-category-btn"
        >
            + إضافة تصنيف جديد
        </a>

    </div>


    {{-- ================= SUCCESS ================= --}}

    @if(session('success'))

        <div class="categories-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- ================= ERRORS ================= --}}

    @if($errors->any())

        <div class="categories-error">

            @foreach($errors->all() as $error)

                <div>
                    {{ $error }}
                </div>

            @endforeach

        </div>

    @endif


    {{-- ================= CARD ================= --}}

    <div class="categories-card">

        @if($categories->count() > 0)

            <div class="categories-table-wrapper">

                <table class="categories-table">

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                اسم التصنيف
                            </th>

                            <th>
                                الوصف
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

                        @foreach($categories as $category)

                            <tr>

                                {{-- الرقم --}}

                                <td>
                                    <span class="category-number">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>


                                {{-- الاسم --}}

                                <td>

                                    <div class="category-name">
                                        {{ $category->name }}
                                    </div>

                                </td>


                                {{-- الوصف --}}

                                <td>

                                    @if($category->description)

                                        <div class="category-description">
                                            {{ $category->description }}
                                        </div>

                                    @else

                                        <span style="color:#aaa;">
                                            لا يوجد وصف
                                        </span>

                                    @endif

                                </td>


                                {{-- الحالة --}}

                                <td>

                                    @if($category->is_active)

                                        <span class="category-status active">
                                            نشط
                                        </span>

                                    @else

                                        <span class="category-status inactive">
                                            غير نشط
                                        </span>

                                    @endif

                                </td>


                                {{-- الإجراءات --}}

                                <td>

                                    <div class="category-actions">

                                        <a
                                            href="{{ route('admin.categories.edit', $category) }}"
                                            class="category-edit-btn"
                                        >
                                            تعديل
                                        </a>


                                        <form
                                            action="{{ route('admin.categories.destroy', $category) }}"
                                            method="POST"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذا التصنيف؟');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="category-delete-btn"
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

            <div class="categories-empty">

                <div class="categories-empty-icon">
                    ▦
                </div>

                <h3>
                    لا توجد تصنيفات حتى الآن
                </h3>

                <p>
                    ابدأ بإضافة أول تصنيف لمنتجات الكافيه.
                </p>

                <a
                    href="{{ route('admin.categories.create') }}"
                    class="add-category-btn"
                >
                    + إضافة أول تصنيف
                </a>

            </div>

        @endif

    </div>

</div>

 @endsection