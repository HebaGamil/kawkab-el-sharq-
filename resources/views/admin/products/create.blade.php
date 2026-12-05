@extends('layouts.app')

@section('page-title', 'إضافة منتج جديد')

@section('content')

<div dir="rtl">

```
<style>

    .product-create-page {
        background: #C8B6A6;
        min-height: calc(100vh - 80px);
        padding: 10px;
        box-sizing: border-box;
        min-width: 0;
    }

    .product-card {
        background: #F8F4F0;
        border: 1px solid rgba(62, 39, 35, .08);
        min-width: 0;
        box-sizing: border-box;
    }

    .product-title {
        color: #3E2723;
    }

    .product-subtitle {
        color: #6D5147;
    }

    .form-group {
        margin-bottom: 22px;
        min-width: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #3E2723;
    }

    .required {
        color: #A84B45;
    }

    .input-style {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        border: 1px solid #DCCFC3;
        border-radius: 14px;
        background: #FFFDF9;
        color: #3E2723;
        padding: 13px 14px;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: all .2s ease;
    }

    .input-style:focus {
        border-color: #8B6A58;
        box-shadow: 0 0 0 3px rgba(139, 106, 88, .12);
    }

    textarea.input-style {
        min-height: 130px;
        resize: vertical;
    }

    .hint {
        margin-top: 6px;
        color: #8B8179;
        font-size: 12px;
        line-height: 1.6;
    }

    .error {
        margin-top: 6px;
        color: #A84B45;
        font-size: 13px;
    }

    .section-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: #E9DED3;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .ingredients-section {
        margin-top: 30px;
        padding: 24px;
        background: #F2EAE3;
        border: 1px solid #E2D5C9;
        border-radius: 20px;
        box-sizing: border-box;
        min-width: 0;
    }

    .ingredients-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .ingredients-title {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #3E2723;
    }

    .ingredients-description {
        margin: 5px 0 0;
        color: #6D5147;
        font-size: 12px;
        line-height: 1.7;
    }

    .add-ingredient-btn {
        border: none;
        background: #3E2723;
        color: white;
        border-radius: 12px;
        padding: 11px 17px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .add-ingredient-btn:hover {
        background: #2F1D19;
    }

    .ingredient-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 180px 45px;
        gap: 12px;
        align-items: end;
        background: #FFFDF9;
        border: 1px solid #E5DDD4;
        border-radius: 14px;
        padding: 15px;
        margin-bottom: 12px;
        box-sizing: border-box;
        min-width: 0;
    }

    .ingredient-field {
        min-width: 0;
    }

    .ingredient-field label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 700;
        color: #3E2723;
    }

    .remove-ingredient-btn {
        width: 42px;
        height: 42px;
        border: none;
        border-radius: 10px;
        background: #F4DEDC;
        color: #A84B45;
        font-size: 20px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .remove-ingredient-btn:hover {
        background: #EFD0CD;
    }

    .empty-ingredients {
        text-align: center;
        padding: 25px 15px;
        color: #8B8179;
        font-size: 13px;
        line-height: 1.8;
        background: #FFFDF9;
        border: 1px dashed #D8CEC3;
        border-radius: 12px;
    }

    .availability-box {
        margin-top: 25px;
        padding: 17px;
        background: #E9DED3;
        border: 1px solid #DCCFC3;
        border-radius: 15px;
        box-sizing: border-box;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .checkbox-group input {
        width: 18px;
        height: 18px;
        accent-color: #3E2723;
        flex-shrink: 0;
    }

    .checkbox-group label {
        margin: 0;
        color: #3E2723;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .buttons {
        display: flex;
        gap: 12px;
        margin-top: 28px;
    }

    .save-btn {
        border: none;
        background: #3E2723;
        color: white;
        border-radius: 14px;
        padding: 13px 25px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s ease;
    }

    .save-btn:hover {
        background: #2F1D19;
    }

    .cancel-btn {
        background: #E8DDD4;
        color: #3E2723;
        border-radius: 14px;
        padding: 13px 25px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
    }

    .cancel-btn:hover {
        background: #DED0C5;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        color: #3E2723;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    .back-btn:hover {
        color: #6D5147;
    }

    /* ============================= */
    /* RESPONSIVE - TABLETS */
    /* ============================= */

    @media (max-width: 900px) {

        .product-create-page {
            padding: 8px;
        }

        .product-card {
            padding: 22px !important;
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

    @media (max-width: 650px) {

        .product-create-page {
            padding: 5px;
        }

        .product-card {
            padding: 16px !important;
            border-radius: 20px;
        }

        .product-card .flex.items-center.gap-4.mb-8 {
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 22px;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            font-size: 19px;
        }

        .product-title {
            font-size: 23px !important;
            line-height: 1.5;
        }

        .product-subtitle {
            font-size: 12px !important;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .input-style {
            padding: 12px;
            font-size: 13px;
        }

        .ingredients-section {
            margin-top: 22px;
            padding: 15px;
            border-radius: 16px;
        }

        .ingredients-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }

        .ingredients-title {
            font-size: 17px;
        }

        .ingredients-description {
            font-size: 12px;
        }

        .add-ingredient-btn {
            width: 100%;
            padding: 12px;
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

        .empty-ingredients {
            padding: 18px 10px;
            font-size: 12px;
        }

        .availability-box {
            margin-top: 20px;
            padding: 14px;
        }

        .checkbox-group label {
            font-size: 13px;
        }

        .buttons {
            flex-direction: column;
            gap: 10px;
            margin-top: 22px;
        }

        .save-btn,
        .cancel-btn {
            display: block;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
            padding: 13px 15px;
        }

        .back-btn {
            margin-bottom: 12px;
            font-size: 13px;
        }

    }

    /* ============================= */
    /* RESPONSIVE - SMALL MOBILE */
    /* ============================= */

    @media (max-width: 480px) {

        .product-create-page {
            padding: 3px;
        }

        .product-card {
            padding: 13px !important;
        }

        .product-title {
            font-size: 20px !important;
        }

        .section-icon {
            width: 36px;
            height: 36px;
            font-size: 17px;
        }

        .form-label {
            font-size: 13px;
        }

        .input-style {
            padding: 11px;
            font-size: 13px;
            border-radius: 11px;
        }

        .ingredients-section {
            padding: 12px;
            margin-top: 18px;
        }

        .ingredient-row {
            padding: 11px;
            gap: 10px;
        }

        .availability-box {
            padding: 12px;
        }

        .error {
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .hint {
            font-size: 11px;
            overflow-wrap: anywhere;
        }

    }

    /* ============================= */
    /* RESPONSIVE - EXTRA SMALL */
    /* ============================= */

    @media (max-width: 360px) {

        .product-card {
            padding: 10px !important;
        }

        .product-title {
            font-size: 18px !important;
        }

        .product-subtitle {
            font-size: 11px !important;
        }

        .ingredients-section {
            padding: 10px;
        }

        .ingredients-title {
            font-size: 15px;
        }

        .ingredients-description {
            font-size: 11px;
        }

        .back-btn {
            font-size: 12px;
        }

        .save-btn,
        .cancel-btn {
            font-size: 13px;
            padding: 12px;
        }

    }

</style>


<div class="product-create-page rounded-3xl">


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <a
        href="{{ route('admin.products.index') }}"
        class="back-btn"
    >
        ← العودة إلى المنتجات
    </a>


    <div class="product-card rounded-3xl p-6 md:p-8 shadow-sm">


        <div class="flex items-center gap-4 mb-8">

            <div class="section-icon">
                ☕
            </div>

            <div>

                <h1 class="text-3xl font-extrabold product-title">
                    إضافة منتج جديد
                </h1>

                <p class="mt-1 text-sm product-subtitle">
                    أضف بيانات المنتج والمكونات المستخدمة في تحضيره
                </p>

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

                <div class="font-bold mb-2">
                    يوجد بعض الأخطاء:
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
            action="{{ route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- ========================================================= --}}
            {{-- CATEGORY --}}
            {{-- ========================================================= --}}

            <div class="form-group">

                <label
                    for="category_id"
                    class="form-label"
                >
                    التصنيف
                    <span class="required">*</span>
                </label>


                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="input-style"
                >

                    <option value="">
                        اختر التصنيف
                    </option>


                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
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


            {{-- ========================================================= --}}
            {{-- PRODUCT NAME --}}
            {{-- ========================================================= --}}

            <div class="form-group">

                <label
                    for="name"
                    class="form-label"
                >
                    اسم المنتج
                    <span class="required">*</span>
                </label>


                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="مثال: قهوة تركي"
                    required
                    class="input-style"
                >


                @error('name')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ========================================================= --}}
            {{-- DESCRIPTION --}}
            {{-- ========================================================= --}}

            <div class="form-group">

                <label
                    for="description"
                    class="form-label"
                >
                    وصف المنتج
                </label>


                <textarea
                    id="description"
                    name="description"
                    placeholder="اكتب وصفًا مختصرًا للمنتج..."
                    class="input-style"
                >{{ old('description') }}</textarea>


                @error('description')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ========================================================= --}}
            {{-- IMAGE --}}
            {{-- ========================================================= --}}

            <div class="form-group">

                <label
                    for="image"
                    class="form-label"
                >
                    صورة المنتج
                </label>


                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="input-style"
                >


                <div class="hint">
                    الصيغ المسموحة: JPG, JPEG, PNG, WEBP — الحد الأقصى 2MB.
                </div>


                @error('image')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ========================================================= --}}
            {{-- PRICE --}}
            {{-- ========================================================= --}}

            <div class="form-group">

                <label
                    for="selling_price"
                    class="form-label"
                >
                    سعر البيع
                    <span class="required">*</span>
                </label>


                <input
                    type="number"
                    id="selling_price"
                    name="selling_price"
                    value="{{ old('selling_price') }}"
                    min="0"
                    step="0.01"
                    placeholder="مثال: 50"
                    required
                    class="input-style"
                >


                @error('selling_price')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ========================================================= --}}
            {{-- INGREDIENTS --}}
            {{-- ========================================================= --}}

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
                        $oldIngredients = old('ingredients', []);
                    @endphp


                    @if(count($oldIngredients) > 0)

                        @foreach($oldIngredients as $index => $oldIngredient)

                            <div class="ingredient-row">

                                <div class="ingredient-field">

                                    <label>
                                        المكون
                                    </label>


                                    <select
                                        name="ingredients[{{ $index }}][ingredient_id]"
                                        required
                                        class="input-style"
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
                                        class="input-style"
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

                    @else

                        <div
                            class="empty-ingredients"
                            id="emptyIngredients"
                        >
                            لم تتم إضافة أي مكونات بعد.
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


            {{-- ========================================================= --}}
            {{-- AVAILABILITY --}}
            {{-- ========================================================= --}}

            <div class="availability-box">

                <div class="checkbox-group">

                    <input
                        type="checkbox"
                        id="is_available"
                        name="is_available"
                        value="1"
                        {{ old('is_available', true) ? 'checked' : '' }}
                    >

                    <label for="is_available">
                        المنتج متاح للبيع
                    </label>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- BUTTONS --}}
            {{-- ========================================================= --}}

            <div class="buttons">

                <button
                    type="submit"
                    class="save-btn"
                >
                    حفظ المنتج
                </button>


                <a
                    href="{{ route('admin.products.index') }}"
                    class="cancel-btn"
                >
                    إلغاء
                </a>

            </div>


        </form>

    </div>

</div>
```

</div>

{{-- ========================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ========================================================= --}}

<script>

let ingredientIndex =
    {{ count(old('ingredients', [])) }};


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
                class="input-style"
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
                class="input-style"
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
            لم تتم إضافة أي مكونات بعد.
            <br>
            اضغط على «إضافة مكون» لربط مكونات المنتج بالمخزون.
        `;


        ingredientsContainer.appendChild(emptyMessage);

    }

}

</script>

@endsection