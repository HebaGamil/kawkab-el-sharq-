<!DOCTYPE html> 
<html lang="ar" dir="rtl"> 
 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
 
    <title>طلبك | كوكب الشرق</title> 
 
    <style> 
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
        } 
 
        body { 
            font-family: Arial, Tahoma, sans-serif; 
            background: #f8f4ee; 
            color: #2b211c; 
            min-height: 100vh; 
        } 
 
        button, 
        input, 
        textarea, 
        select { 
            font-family: inherit; 
        } 
 
        .header { 
            background: #2b211c; 
            color: white; 
            padding: 22px 6%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            gap: 20px; 
        } 
 
        .brand { 
            font-size: 28px; 
            font-weight: bold; 
        } 
 
        .brand span { 
            color: #c49a5a; 
        } 
 
        .brand a {
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .brand a:hover {
            opacity: 0.9;
        }
 
        .header-text { 
            color: #eadfd2; 
            font-size: 14px; 
        } 
 
        .container { 
            width: min(1200px, 92%); 
            margin: 35px auto 60px; 
        } 
 
        .welcome { 
            text-align: center; 
            margin-bottom: 30px; 
        } 
 
        .welcome h1 { 
            font-size: 32px; 
            margin-bottom: 10px; 
        } 
 
        .welcome p { 
            color: #75665c; 
            font-size: 16px; 
        } 
 
        .table-box { 
            background: white; 
            border-radius: 18px; 
            padding: 22px; 
            margin-bottom: 30px; 
            box-shadow: 0 8px 30px rgba(43, 33, 28, 0.07); 
        } 
 
        .table-box label { 
            display: block; 
            font-weight: bold; 
            margin-bottom: 10px; 
        } 
 
        .table-input { 
            width: 100%; 
            max-width: 350px; 
            padding: 14px 16px; 
            border: 1px solid #ddd1c5; 
            border-radius: 10px; 
            font-size: 16px; 
            outline: none; 
        } 
 
        .table-input:focus { 
            border-color: #c49a5a; 
        } 
 
        .error-box { 
            background: #fbe8e8; 
            color: #a33a3a; 
            padding: 14px 18px; 
            border-radius: 10px; 
            margin-bottom: 20px; 
        } 
 
        .category { 
            margin-bottom: 40px; 
        } 
 
        .category-title { 
            font-size: 24px; 
            margin-bottom: 18px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        } 
 
        .category-title::before { 
            content: ""; 
            width: 5px; 
            height: 28px; 
            background: #c49a5a; 
            border-radius: 5px; 
        } 
 
        .products { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px; 
        } 
 
        .product { 
            background: white; 
            border-radius: 18px; 
            overflow: hidden; 
            box-shadow: 0 8px 30px rgba(43, 33, 28, 0.07); 
            transition: transform 0.2s ease; 
        } 
 
        .product:hover { 
            transform: translateY(-4px); 
        } 
 
        .product-image { 
            height: 190px; 
            background: #eee4d8; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden; 
        } 
 
        .product-image img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        } 
 
        .no-image { 
            font-size: 50px; 
            opacity: 0.45; 
        } 
 
        .product-content { 
            padding: 18px; 
        } 
 
        .product-name { 
            font-size: 20px; 
            font-weight: bold; 
            margin-bottom: 8px; 
        } 
 
        .product-description { 
            color: #75665c; 
            font-size: 14px; 
            line-height: 1.7; 
            min-height: 48px; 
            margin-bottom: 14px; 
        } 
 
        .product-bottom { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            gap: 10px; 
        } 
 
        .price { 
            font-weight: bold; 
            color: #8a6334; 
            font-size: 18px; 
            white-space: nowrap; 
        } 
 
        .add-button { 
            border: none; 
            background: #2b211c; 
            color: white; 
            padding: 10px 15px; 
            border-radius: 9px; 
            cursor: pointer; 
            font-weight: bold; 
        } 
 
        .add-button:hover { 
            background: #c49a5a; 
            color: #2b211c; 
        } 
 
        .cart { 
            background: white; 
            border-radius: 20px; 
            padding: 25px; 
            margin-top: 20px; 
            box-shadow: 0 8px 30px rgba(43, 33, 28, 0.09); 
        } 
 
        .cart-title { 
            font-size: 25px; 
            margin-bottom: 20px; 
        } 
 
        .empty-cart { 
            color: #75665c; 
            text-align: center; 
            padding: 25px 0; 
        } 
 
        .cart-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            gap: 15px; 
            padding: 15px 0; 
            border-bottom: 1px solid #eee3d8; 
        } 
 
        .cart-item:last-child { 
            border-bottom: none; 
        } 
 
        .cart-item-info { 
            flex: 1; 
        } 
 
        .cart-item-name { 
            font-weight: bold; 
            margin-bottom: 5px; 
        } 
 
        .cart-item-price { 
            color: #75665c; 
            font-size: 14px; 
        } 
 
        .quantity-controls { 
            display: flex; 
            align-items: center; 
            gap: 8px; 
        } 
 
        .quantity-controls button { 
            width: 32px; 
            height: 32px; 
            border: none; 
            border-radius: 7px; 
            background: #eee4d8; 
            cursor: pointer; 
            font-size: 18px; 
        } 
 
        .quantity-controls button:hover { 
            background: #c49a5a; 
        } 
 
        .quantity { 
            min-width: 25px; 
            text-align: center; 
            font-weight: bold; 
        } 
 
        .remove-button { 
            border: none; 
            background: transparent; 
            color: #a33a3a; 
            cursor: pointer; 
            font-size: 13px; 
        } 
 
        .notes { 
            width: 100%; 
            min-height: 90px; 
            margin-top: 20px; 
            padding: 14px; 
            border: 1px solid #ddd1c5; 
            border-radius: 10px; 
            resize: vertical; 
            outline: none; 
        } 
 
        .notes:focus { 
            border-color: #c49a5a; 
        } 
 
        .cart-footer { 
            border-top: 1px solid #eee3d8; 
            margin-top: 20px; 
            padding-top: 20px; 
        } 
 
        .total { 
            display: flex; 
            justify-content: space-between; 
            font-size: 22px; 
            font-weight: bold; 
            margin-bottom: 20px; 
        } 
 
        .confirm-button { 
            width: 100%; 
            border: none; 
            background: #c49a5a; 
            color: #2b211c; 
            padding: 16px; 
            border-radius: 11px; 
            font-size: 17px; 
            font-weight: bold; 
            cursor: pointer; 
        } 
 
        .confirm-button:hover { 
            background: #2b211c; 
            color: white; 
        } 
 
        .confirm-button:disabled { 
            opacity: 0.5; 
            cursor: not-allowed; 
        } 
 
        .hidden-inputs { 
            display: none; 
        } 
 
        @media (max-width: 900px) { 
            .products { 
                grid-template-columns: repeat(2, 1fr); 
            } 
        } 
 
        @media (max-width: 600px) { 
            .header { 
                flex-direction: column; 
                text-align: center; 
            } 
 
            .products { 
                grid-template-columns: 1fr; 
            } 
 
            .welcome h1 { 
                font-size: 27px; 
            } 
 
            .cart-item { 
                flex-wrap: wrap; 
            } 
 
            .table-input { 
                max-width: 100%; 
            } 
        } 
    </style> 
</head> 
 
<body> 
 
<header class="header"> 
 
    <div class="brand"> 
        <a href="{{ route('about') }}">
            كوكب <span>الشرق</span>
        </a>
    </div> 
 
    <div class="header-text"> 
        أهلاً بك، اختر طلبك واستمتع بوقتك ☕ 
    </div> 
 
</header> 
 
<main class="container"> 
 
    <section class="welcome"> 
 
        <h1>منيو كوكب الشرق</h1> 
 
        <p> 
            اختر ما تريده من المشروبات والمنتجات، ثم أكد طلبك. 
        </p> 
 
    </section> 
 
    @if ($errors->any()) 
 
        <div class="error-box"> 
 
            @foreach ($errors->all() as $error) 
                <div>{{ $error }}</div> 
            @endforeach 
 
        </div> 
 
    @endif 
 
    <section class="table-box"> 
 
        <label for="table_number"> 
            رقم الطاولة 
        </label> 
 
        <input 
            type="number" 
            id="table_number" 
            class="table-input" 
            min="1" 
            placeholder="اكتب رقم الطاولة" 
        > 
 
    </section> 
 
    <form 
        action="{{ route('customer.order.store') }}" 
        method="POST" 
        id="order-form" 
    > 
 
        @csrf 
 
        <input 
            type="hidden" 
            name="table_number" 
            id="table_number_hidden" 
        > 
 
        <div id="items-container"></div> 
 
        @forelse ($categories as $category) 
 
            @if ($category->products->count()) 
 
                <section class="category"> 
 
                    <h2 class="category-title"> 
                        {{ $category->name }} 
                    </h2> 
 
                    <div class="products"> 
 
                        @foreach ($category->products as $product) 
 
                            <article 
                                class="product" 
                                data-product-id="{{ $product->id }}" 
                                data-product-name="{{ $product->name }}" 
                                data-product-price="{{ $product->selling_price }}" 
                            > 
 
                                <div class="product-image"> 
 
                                    @if ($product->image) 
 
                                        <img 
                                            src="{{ asset('storage/' . $product->image) }}" 
                                            alt="{{ $product->name }}" 
                                        > 
 
                                    @else 
 
                                        <div class="no-image"> 
                                            ☕ 
                                        </div> 
 
                                    @endif 
 
                                </div> 
 
                                <div class="product-content"> 
 
                                    <div class="product-name"> 
                                        {{ $product->name }} 
                                    </div> 
 
                                    <div class="product-description"> 
                                        {{ $product->description ?: 'منتج مميز من كوكب الشرق.' }} 
                                    </div> 
 
                                    <div class="product-bottom"> 
 
                                        <div class="price"> 
                                            {{ number_format($product->selling_price, 2) }} 
                                            جنيه 
                                        </div> 
 
                                        <button 
                                            type="button" 
                                            class="add-button" 
                                            onclick="addToCart( 
                                                {{ $product->id }}, 
                                                @js($product->name), 
                                                {{ $product->selling_price }} 
                                            )" 
                                        > 
                                            + إضافة 
                                        </button> 
 
                                    </div> 
 
                                </div> 
 
                            </article> 
 
                        @endforeach 
 
                    </div> 
 
                </section> 
 
            @endif 
 
        @empty 
 
            <div class="empty-cart"> 
                لا توجد منتجات متاحة حاليًا. 
            </div> 
 
        @endforelse 
 
        <section class="cart"> 
 
            <h2 class="cart-title"> 
                🛒 طلبك 
            </h2> 
 
            <div id="cart-items"> 
 
                <div class="empty-cart"> 
                    لم تضف أي منتجات بعد. 
                </div> 
 
            </div> 
 
            <textarea 
                name="notes" 
                class="notes" 
                placeholder="ملاحظات على الطلب (اختياري)" 
            ></textarea> 
 
            <div class="cart-footer"> 
 
                <div class="total"> 
 
                    <span> 
                        الإجمالي 
                    </span> 
 
                    <span id="cart-total"> 
                        0.00 جنيه 
                    </span> 
 
                </div> 
 
                <button 
                    type="submit" 
                    class="confirm-button" 
                    id="confirm-button" 
                    disabled 
                > 
                    تأكيد الطلب 
                </button> 
 
            </div> 
 
        </section> 
 
    </form> 
 
</main> 
 
<script> 
    const cart = {}; 
 
    function addToCart(id, name, price) { 
 
        if (cart[id]) { 
            cart[id].quantity++; 
        } else { 
            cart[id] = { 
                id: id, 
                name: name, 
                price: Number(price), 
                quantity: 1 
            }; 
        } 
 
        renderCart(); 
    } 
 
    function increaseQuantity(id) { 
 
        if (cart[id]) { 
            cart[id].quantity++; 
        } 
 
        renderCart(); 
    } 
 
    function decreaseQuantity(id) { 
 
        if (!cart[id]) { 
            return; 
        } 
 
        cart[id].quantity--; 
 
        if (cart[id].quantity <= 0) { 
            delete cart[id]; 
        } 
 
        renderCart(); 
    } 
 
    function removeFromCart(id) { 
 
        delete cart[id]; 
 
        renderCart(); 
    } 
 
    function renderCart() { 
 
        const cartItems = document.getElementById('cart-items'); 
        const itemsContainer = document.getElementById('items-container'); 
        const totalElement = document.getElementById('cart-total'); 
        const confirmButton = document.getElementById('confirm-button'); 
 
        const items = Object.values(cart); 
 
        itemsContainer.innerHTML = ''; 
 
        if (items.length === 0) { 
 
            cartItems.innerHTML = ` 
                <div class="empty-cart"> 
                    لم تضف أي منتجات بعد. 
                </div> 
            `; 
 
            totalElement.textContent = '0.00 جنيه'; 
 
            confirmButton.disabled = true; 
 
            return; 
        } 
 
        let total = 0; 
 
        cartItems.innerHTML = ''; 
 
        items.forEach(item => { 
 
            const itemTotal = item.price * item.quantity; 
 
            total += itemTotal; 
 
            cartItems.innerHTML += ` 
                <div class="cart-item"> 
 
                    <div class="cart-item-info"> 
 
                        <div class="cart-item-name"> 
                            ${escapeHtml(item.name)} 
                        </div> 
 
                        <div class="cart-item-price"> 
                            ${item.price.toFixed(2)} جنيه × ${item.quantity} 
                        </div> 
 
                    </div> 
 
                    <div class="quantity-controls"> 
 
                        <button 
                            type="button" 
                            onclick="increaseQuantity(${item.id})" 
                        > 
                            + 
                        </button> 
 
                        <span class="quantity"> 
                            ${item.quantity} 
                        </span> 
 
                        <button 
                            type="button" 
                            onclick="decreaseQuantity(${item.id})" 
                        > 
                            − 
                        </button> 
 
                    </div> 
 
                    <strong> 
                        ${itemTotal.toFixed(2)} جنيه 
                    </strong> 
 
                    <button 
                        type="button" 
                        class="remove-button" 
                        onclick="removeFromCart(${item.id})" 
                    > 
                        حذف 
                    </button> 
 
                </div> 
            `; 
 
            itemsContainer.innerHTML += ` 
                <input 
                    type="hidden" 
                    name="items[${item.id}][product_id]" 
                    value="${item.id}" 
                > 
 
                <input 
                    type="hidden" 
                    name="items[${item.id}][quantity]" 
                    value="${item.quantity}" 
                > 
            `; 
        }); 
 
        totalElement.textContent = 
            `${total.toFixed(2)} جنيه`; 
 
        confirmButton.disabled = false; 
    } 
 
    function escapeHtml(text) { 
 
        const div = document.createElement('div'); 
 
        div.textContent = text; 
 
        return div.innerHTML; 
    } 
 
    document 
        .getElementById('table_number') 
        .addEventListener('input', function () { 
 
            document.getElementById('table_number_hidden').value = 
                this.value; 
        }); 
 
    document 
        .getElementById('order-form') 
        .addEventListener('submit', function (event) { 
 
            const tableNumber = 
                document.getElementById('table_number').value; 
 
            const items = Object.values(cart); 
 
            if (!tableNumber) { 
 
                event.preventDefault(); 
 
                alert('من فضلك اكتب رقم الطاولة.'); 
 
                document 
                    .getElementById('table_number') 
                    .focus(); 
 
                return; 
            } 
 
            if (items.length === 0) { 
 
                event.preventDefault(); 
 
                alert('من فضلك أضف منتجًا واحدًا على الأقل.'); 
 
                return; 
            } 
 
            document.getElementById('table_number_hidden').value = 
                tableNumber; 
        }); 
</script> 
 
</body> 
 
</html>