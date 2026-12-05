@extends('layouts.app')

@section('page-title', 'تعديل المنتج')

@section('content')

<style>
    .product-edit-page {
        direction: rtl;
        min-width: 0;
        width: 100%;
    }

    .product-edit-page * {
        box-sizing: border-box;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 25px;
        min-width: 0;
    }

    .page-title-box {
        min-width: 0;
    }

    .page-title-box h1 {
        margin: 0 0 8px;
        color: var(--brown);
        font-size: 28px;
    }

    .page-title-box p {
        margin: 0;
        color: var(--brown-light);
        font-size: 14px;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 18px;
        background: var(--white);
        color: var(--brown);
        border: 1px solid var(--border);
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.2s;
        white-space: nowrap;
    }

    .back-btn:hover {
        background: var(--cream-dark);
    }

    .edit-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 8px 30px rgba(59, 42, 34, 0.06);
        min-width: 0;
        width: 100%;
    }

    .form-group {
        margin-bottom: 22px;
        min-width: 0;
    }

    .form-group > label {
        display: block;
        margin-bottom: 8px;
        color: var(--brown);
        font-size: 14px;
        font-weight: 700;
    }

    .required {
        color: var(--danger);
    }

    .product-edit-page input,
    .product-edit-page textarea,
    .product-edit-page select {
        width: 100%;
        max-width: 100%;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 13px 14px;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        background: #fff;
        color: var(--brown);
        transition: 0.2s;
    }

    .product-edit-page input:focus,
    .product-edit-page textarea:focus,
    .product-edit-page select:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(184, 138, 74, 0.10);
    }

    .product-edit-page textarea {
        min-height: 120px;
        resize: vertical;
    }

    .error {
        color: var(--danger);
        font-size: 13px;
        margin-top: 6px;
        overflow-wrap: anywhere;
    }

    .hint {
        color: var(--brown-light);
        font-size: 12px;
        margin-top: 6px;
        line-height: 1.6;
    }

    /* الصورة الحالية */

    .current-image {
        margin-bottom: 22px;
    }

    .image-label {
        color: var(--brown);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .current-image img {
        width: 130px;
        height: 130px;
        max-width: 100%;
        object-fit: cover;
        border-radius: 14px;
        border: 1px solid var(--border);
        display: block;
    }

    /* المكونات */

    .ingredients-section {
        margin-top: 30px;
        padding: 24px;
        background: #faf7f2;
        border: 1px solid var(--border);
        border-radius: 14px;
        min-width: 0;
        width: 100%;
    }

    .ingredients-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
        min-width: 0;
    }

    .ingredients-title {
        margin: 0 0 6px;
        color: var(--brown);
        font-size: 18px;
    }

    .ingredients-description {
        margin: 0;
        color: var(--brown-light);
        font-size: 12px;
        line-height: 1.7;
    }

    .add-ingredient-btn {
        border: none;
        background: var(--brown);
        color: white;
        border-radius: 9px;
        padding: 10px 16px;
        font-family: inherit;
        font-size: 13px;
        cursor: pointer;
        white-space: nowrap;
        transition: 0.2s;
    }

    .add-ingredient-btn:hover {
        background: var(--brown-light);
    }

    .ingredient-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 180px 45px;
        gap: 12px;
        align-items: end;
        background: #fff;
        border: 1px solid #e5ddd4;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 12px;
        min-width: 0;
    }

    .ingredient-field {
        min-width: 0;
    }

    .ingredient-field label {
        display: block;
        margin-bottom: 7px;
        color: var(--brown);
        font-size: 13px;
        font-weight: 700;
    }

    .remove-ingredient-btn {
        width: 42px;
        height: 42px;
        border: none;
        border-radius: 9px;
        background: #f8e5e3;
        color: var(--danger);
        font-size: 18px;
        cursor: pointer;
        transition: 0.2s;
    }

    .remove-ingredient-btn:hover {
        background: #f1d4d1;
    }

    .empty-ingredients {
        text-align: center;
        padding: 25px 15px;
        color: #8b8179;
        font-size: 13px;
        line-height: 1.8;
        background: white;
        border: 1px dashed #d8cec3;
        border-radius: 10px;
    }

    /* الحالة */

    .availability-box {
        margin-top: 25px;
        padding: 15px;
        background: #faf7f2;
        border: 1px solid var(--border);
        border-radius: 10px;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .checkbox-group input {
        width: 18px;
        height: 18px;
        accent-color: var(--gold);
        flex-shrink: 0;
    }

    .checkbox-group label {
        margin: 0;
        color: var(--brown);
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    /* الأزرار */

    .buttons {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 1px solid var(--border);
    }

    .btn {
        border: none;
        border-radius: 10px;
        padding: 13px 24px;
        font-family: inherit;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .save-btn {
        background: var(--brown);
        color: white;
    }

    .save-btn:hover {
        background: var(--brown-light);
        transform: translateY(-1px);
    }

    .cancel-btn {
        background: var(--cream-dark);
        color: var(--brown);
    }

    .cancel-btn:hover {
        background: #ddd1c2;
    }

    /* ============================= */
    /* RESPONSIVE - TABLET */
    /* ============================= */

    @media (max-width: 1000px) {

        .edit-card {
            padding: 25px;
        }

        .ingredients-section {
            padding: 20px;
        }

        .ingredient-row {
            grid-template-columns: minmax(0, 1fr) 150px 42px;
            gap: 10px;
        }

    }

    /* ============================= */
    /* RESPONSIVE - MOBILE */
    /* ============================= */

    @media (max-width: 700px) {

        .page-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 18px;
        }

        .page-title-box h1 {
            font-size: 24px;
        }

        .page-title-box p {
            font-size: 13px;
            line-height: 1.7;
        }

        .back-btn {
            width: 100%;
            justify-content: center;
        }

        .edit-card {
            padding: 20px;
            border-radius: 15px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .ingredients-section {
            margin-top: 22px;
            padding: 16px;
        }

        .ingredients-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }

        .add-ingredient-btn {
            width: 100%;
        }

        .ingredient-row {
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
            padding: 13px;
        }

        .ingredient-field {
            width: 100%;
        }

        .remove-ingredient-btn {
            width: 100%;
            height: 40px;
        }

        .buttons {
            flex-direction: column;
            gap: 10px;
            margin-top: 22px;
            padding-top: 20px;
        }

        .btn {
            width: 100%;
        }

        .current-image img {
            width: 120px;
            height: 120px;
        }

    }

    /* ============================= */
    /* RESPONSIVE - SMALL MOBILE */
    /* ============================= */

    @media (max-width: 480px) {

        .page-title-box h1 {
            font-size: 21px;
        }

        .page-title-box p {
            font-size: 12px;
        }

        .edit-card {
            padding: 14px;
            border-radius: 13px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group > label {
            font-size: 13px;
        }

        .product-edit-page input,
        .product-edit-page textarea,
        .product-edit-page select {
            padding: 11px;
            font-size: 13px;
            border-radius: 9px;
        }

        .product-edit-page .checkbox-group input {
            width: 18px;
            height: 18px;
            padding: 0;
        }

        .ingredients-section {
            padding: 12px;
            border-radius: 12px;
        }

        .ingredients-title {
            font-size: 16px;
        }

        .ingredients-description {
            font-size: 11px;
        }

        .ingredient-row {
            padding: 11px;
            gap: 10px;
        }

        .ingredient-field label {
            font-size: 12px;
        }

        .availability-box {
            margin-top: 18px;
            padding: 12px;
        }

        .checkbox-group label {
            font-size: 13px;
        }

        .error {
            font-size: 12px;
        }

        .hint {
            font-size: 11px;
        }

        .current-image img {
            width: 105px;
            height: 105px;
        }

        .btn {
            padding: 12px 15px;
            font-size: 13px;
        }

    }

    /* ============================= */
    /* RESPONSIVE - EXTRA SMALL */
    /* ============================= */

    @media (max-width: 360px) {

        .edit-card {
            padding: 10px;
        }

        .page-title-box h1 {
            font-size: 19px;
        }

        .back-btn {
            padding: 10px;
            font-size: 12px;
        }

        .ingredients-section {
            padding: 10px;
        }

        .ingredients-title {
            font-size: 15px;
        }

        .ingredient-row {
            padding: 9px;
        }

        .empty-ingredients {
            padding: 18px 10px;
            font-size: 12px;
        }

        .buttons {
            gap: 8px;
        }

    }

</style>


<div class="product-edit-page">

    {{-- ================= الهيدر ================= --}}

    <div class="page-header">

        <div class="page-title-box">

            <h1>
                تعديل المنتج
            </h1>

            <p>
                قم بتعديل بيانات المنتج والمكونات المستخدمة في تحضيره.
            </p>

        </div>

        <a
            href="{{ route('admin.products.index') }}"
            class="back-btn"
        >
            ← العودة إلى المنتجات
        </a>

    </div>


    {{-- ================= الكارت ================= --}}

    <div class="edit-card">

        <form
            action="{{ route('admin.products.update', $product) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')


            {{-- ================= التصنيف ================= --}}

            <div class="form-group">

                <label for="category_id">

                    التصنيف

                    <span class="required">*</span>

                </label>

                <select
                    id="category_id"
                    name="category_id"
                    required
                >

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

                @error('category_id')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ================= اسم المنتج ================= --}}

            <div class="form-group">

                <label for="name">

                    اسم المنتج

                    <span class="required">*</span>

                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    required
                >

                @error('name')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ================= الوصف ================= --}}

            <div class="form-group">

                <label for="description">
                    وصف المنتج
                </label>

                <textarea
                    id="description"
                    name="description"
                >{{ old('description', $product->description) }}</textarea>

                @error('description')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ================= الصورة الحالية ================= --}}

            @if($product->image)

                <div class="form-group current-image">

                    <div class="image-label">
                        الصورة الحالية
                    </div>

                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                    >

                </div>

            @endif


            {{-- ================= تغيير الصورة ================= --}}

            <div class="form-group">

                <label for="image">
                    تغيير الصورة
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <div class="hint">
                    اترك الحقل فارغًا للاحتفاظ بالصورة الحالية.
                </div>

                @error('image')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ================= سعر البيع ================= --}}

            <div class="form-group">

                <label for="selling_price">

                    سعر البيع

                    <span class="required">*</span>

                </label>

                <input
                    type="number"
                    id="selling_price"
                    name="selling_price"
                    value="{{ old('selling_price', $product->selling_price) }}"
                    min="0"
                    step="0.01"
                    required
                >

                @error('selling_price')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ================= مكونات المنتج ================= --}}

            <div class="ingredients-section">

                <div class="ingredients-header">

                    <div>

                        <h2 class="ingredients-title">
                            مكونات المنتج
                        </h2>

                        <p class="ingredients-description">
                            حدد المكونات والكمية المستخدمة من كل مكون لتحضير وحدة واحدة من المنتج.
                        </p>

                    </div>

                    <button
                        type="button"
                        class="add-ingredient-btn"
                        id="addIngredientBtn"
                    >
                        + إضافة مكون
                    </button>

                </div>


                <div id="ingredientsContainer">

                    @php
                        $oldIngredients = old('ingredients');
                    @endphp


                    {{-- ================= بيانات قديمة بعد Validation ================= --}}

                    @if($oldIngredients !== null)

                        @foreach($oldIngredients as $index => $oldIngredient)

                            <div class="ingredient-row">

                                <div class="ingredient-field">

                                    <label>
                                        المكون
                                    </label>

                                    <select
                                        name="ingredients[{{ $index }}][ingredient_id]"
                                        required
                                    >

                                        <option value="">
                                            اختر المكون
                                        </option>

                                        @foreach($ingredients as $ingredient)

                                            <option
                                                value="{{ $ingredient->id }}"
                                                {{ ($oldIngredient['ingredient_id'] ?? '') == $ingredient->id ? 'selected' : '' }}
                                            >
                                                {{ $ingredient->name }}
                                                ({{ $ingredient->unit }})
                                            </option>

                                        @endforeach

                                    </select>

                                </div>


                                <div class="ingredient-field">

                                    <label>
                                        الكمية
                                    </label>

                                    <input
                                        type="number"
                                        name="ingredients[{{ $index }}][quantity]"
                                        value="{{ $oldIngredient['quantity'] ?? '' }}"
                                        min="1"
                                        step="1"
                                        placeholder="مثال: 2"
                                        required
                                    >

                                </div>


                                <button
                                    type="button"
                                    class="remove-ingredient-btn"
                                    onclick="removeIngredient(this)"
                                    title="حذف المكون"
                                >
                                    ×
                                </button>

                            </div>

                        @endforeach


                    {{-- ================= المكونات المحفوظة ================= --}}

                    @elseif($product->ingredients->count() > 0)

                        @foreach($product->ingredients as $index => $ingredient)

                            <div class="ingredient-row">

                                <div class="ingredient-field">

                                    <label>
                                        المكون
                                    </label>

                                    <select
                                        name="ingredients[{{ $index }}][ingredient_id]"
                                        required
                                    >

                                        <option value="">
                                            اختر المكون
                                        </option>

                                        @foreach($ingredients as $availableIngredient)

                                            <option
                                                value="{{ $availableIngredient->id }}"
                                                {{ $ingredient->id == $availableIngredient->id ? 'selected' : '' }}
                                            >
                                                {{ $availableIngredient->name }}
                                                ({{ $availableIngredient->unit }})
                                            </option>

                                        @endforeach

                                    </select>

                                </div>


                                <div class="ingredient-field">

                                    <label>
                                        الكمية
                                    </label>

                                    <input
                                        type="number"
                                        name="ingredients[{{ $index }}][quantity]"
                                        value="{{ $ingredient->pivot->quantity }}"
                                        min="1"
                                        step="1"
                                        placeholder="مثال: 2"
                                        required
                                    >

                                </div>


                                <button
                                    type="button"
                                    class="remove-ingredient-btn"
                                    onclick="removeIngredient(this)"
                                    title="حذف المكون"
                                >
                                    ×
                                </button>

                            </div>

                        @endforeach


                    {{-- ================= لا يوجد مكونات ================= --}}

                    @else

                        <div
                            class="empty-ingredients"
                            id="emptyIngredients"
                        >
                            لم تتم إضافة أي مكونات لهذا المنتج بعد.
                            <br>
                            اضغط على «إضافة مكون» لربط مكونات المنتج بالمخزون.
                        </div>

                    @endif

                </div>


                @error('ingredients')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

                @error('ingredients.*.ingredient_id')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

                @error('ingredients.*.quantity')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ================= حالة المنتج ================= --}}

            <div class="availability-box">

                <div class="checkbox-group">

                    <input
                        type="checkbox"
                        id="is_available"
                        name="is_available"
                        value="1"
                        {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                    >

                    <label for="is_available">
                        المنتج متاح للبيع
                    </label>

                </div>

            </div>


            {{-- ================= الأزرار ================= --}}

            <div class="buttons">

                <button
                    type="submit"
                    class="btn save-btn"
                >
                    حفظ التعديلات
                </button>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="btn cancel-btn"
                >
                    إلغاء
                </a>

            </div>

        </form>

    </div>

</div>


{{-- ================= JavaScript ================= --}}

<script>

    let ingredientIndex =
        {{ old('ingredients') !== null
            ? count(old('ingredients'))
            : $product->ingredients->count()
        }};


    const ingredientsContainer =
        document.getElementById('ingredientsContainer');

    const addIngredientBtn =
        document.getElementById('addIngredientBtn');


    addIngredientBtn.addEventListener('click', function () {

        const emptyMessage =
            document.getElementById('emptyIngredients');

        if (emptyMessage) {
            emptyMessage.remove();
        }


        const row =
            document.createElement('div');

        row.className =
            'ingredient-row';


        row.innerHTML = `

            <div class="ingredient-field">

                <label>
                    المكون
                </label>

                <select
                    name="ingredients[${ingredientIndex}][ingredient_id]"
                    required
                >

                    <option value="">
                        اختر المكون
                    </option>

                    @foreach($ingredients as $ingredient)

                        <option value="{{ $ingredient->id }}">
                            {{ $ingredient->name }} ({{ $ingredient->unit }})
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="ingredient-field">

                <label>
                    الكمية
                </label>

                <input
                    type="number"
                    name="ingredients[${ingredientIndex}][quantity]"
                    min="1"
                    step="1"
                    placeholder="مثال: 2"
                    required
                >

            </div>


            <button
                type="button"
                class="remove-ingredient-btn"
                onclick="removeIngredient(this)"
                title="حذف المكون"
            >
                ×
            </button>

        `;


        ingredientsContainer.appendChild(row);

        ingredientIndex++;

    });


    function removeIngredient(button) {

        const row =
            button.closest('.ingredient-row');

        if (row) {
            row.remove();
        }


        const rows =
            ingredientsContainer.querySelectorAll('.ingredient-row');


        if (rows.length === 0) {

            const emptyMessage =
                document.createElement('div');

            emptyMessage.className =
                'empty-ingredients';

            emptyMessage.id =
                'emptyIngredients';

            emptyMessage.innerHTML = `
                لم تتم إضافة أي مكونات لهذا المنتج بعد.
                <br>
                اضغط على «إضافة مكون» لربط مكونات المنتج بالمخزون.
            `;

            ingredientsContainer.appendChild(emptyMessage);
        }
    }

</script>

@endsection