<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * عرض جميع الطلبات
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        /*
        |--------------------------------------------------------------------------
        | جميع الطلبات
        |--------------------------------------------------------------------------
        */

        $query = Order::with([
            'table',
            'user',
            'items.product',
        ])->latest();

        /*
        |--------------------------------------------------------------------------
        | فلترة حسب الحالة
        |--------------------------------------------------------------------------
        */

        if ($status && array_key_exists($status, Order::statuses())) {
            $query->where('status', $status);
        }

        $orders = $query->get();

        /*
        |--------------------------------------------------------------------------
        | حالات الطلبات
        |--------------------------------------------------------------------------
        */

        $statuses = Order::statuses();

        /*
        |--------------------------------------------------------------------------
        | إحصائيات الطلبات
        |--------------------------------------------------------------------------
        */

        $totalOrders = Order::count();

        $pendingOrders = Order::where(
            'status',
            Order::STATUS_PENDING
        )->count();

        $confirmedOrders = Order::where(
            'status',
            Order::STATUS_CONFIRMED
        )->count();

        $completedOrders = Order::where(
            'status',
            Order::STATUS_COMPLETED
        )->count();

        /*
        |--------------------------------------------------------------------------
        | إرجاع الصفحة
        |--------------------------------------------------------------------------
        */

        return view('admin.orders.index', compact(
            'orders',
            'statuses',
            'status',
            'totalOrders',
            'pendingOrders',
            'confirmedOrders',
            'completedOrders'
        ));
    }

    /**
     * صفحة إنشاء طلب جديد يدويًا من الأدمن
     */
    public function create(): View
    {
        $tables = Table::where('is_active', true)
            ->orderBy('table_number')
            ->get()
            ->filter(function (Table $table) {
                return $table->isAvailableForOrder();
            });

        $products = Product::with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('admin.orders.create', compact(
            'tables',
            'products'
        ));
    }

    /**
     * حفظ الطلب
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'table_id' => [
                'required',
                'exists:tables,id',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'exists:products,id',
                'distinct',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $order = DB::transaction(function () use ($validated) {

            /*
            |--------------------------------------------------------------------------
            | التأكد من أن الطاولة ما زالت متاحة
            |--------------------------------------------------------------------------
            */

            $table = Table::whereKey($validated['table_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$table->is_active) {
                throw ValidationException::withMessages([
                    'table_id' => 'هذه الطاولة غير مفعلة.',
                ]);
            }

            if ($table->activeOrders()->exists()) {
                throw ValidationException::withMessages([
                    'table_id' => 'هذه الطاولة مشغولة حاليًا بطلب آخر.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | جلب المنتجات
            |--------------------------------------------------------------------------
            */

            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->all();

            $products = Product::whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            /*
            |--------------------------------------------------------------------------
            | التأكد من أن المنتجات متاحة
            |--------------------------------------------------------------------------
            */

            foreach ($validated['items'] as $item) {

                $product = $products->get($item['product_id']);

                if (!$product || !$product->is_available) {
                    throw ValidationException::withMessages([
                        'items' => 'أحد المنتجات المختارة غير متاح حاليًا.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | حساب الإجمالي
            |--------------------------------------------------------------------------
            */

            $subtotal = 0;

            foreach ($validated['items'] as $item) {

                $product = $products->get($item['product_id']);

                $subtotal +=
                    (float) $product->selling_price
                    * (int) $item['quantity'];
            }

            /*
            |--------------------------------------------------------------------------
            | إنشاء الطلب
            |--------------------------------------------------------------------------
            */

            $order = Order::create([
                // سيتم استبداله بعد إنشاء الطلب بالـ ID الحقيقي
                'order_number' => '0',

                'table_id' => $table->id,

                'user_id' => auth()->id(),

                'status' => Order::STATUS_PENDING,

                'subtotal' => $subtotal,

                'total' => $subtotal,

                'notes' => $validated['notes'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | إنشاء تفاصيل الطلب
            |--------------------------------------------------------------------------
            */

            foreach ($validated['items'] as $item) {

                $product = $products->get($item['product_id']);

                $quantity = (int) $item['quantity'];

                $unitPrice = (float) $product->selling_price;

                $totalPrice = $unitPrice * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,

                    'quantity' => $quantity,

                    'unit_price' => $unitPrice,

                    'total_price' => $totalPrice,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | رقم الطلب = ID فقط
            |--------------------------------------------------------------------------
            */

            $order->update([
                'order_number' => (string) $order->id,
            ]);

            return $order;
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'تم إنشاء الطلب بنجاح.');
    }

    /**
     * عرض تفاصيل الطلب
     */
    public function show(Order $order): View
    {
        $order->load([
            'table',
            'user',
            'items.product',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * صفحة تعديل الطلب
     */
    public function edit(Order $order): View
    {
        $order->load([
            'table',
            'user',
            'items.product',
        ]);

        $statuses = Order::statuses();

        return view('admin.orders.edit', compact(
            'order',
            'statuses'
        ));
    }

    /**
     * تحديث الطلب
     */
    public function update(
        Request $request,
        Order $order
    ): RedirectResponse {

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(array_keys(Order::statuses())),
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | منع إعادة فتح الطلب بعد إغلاقه
        |--------------------------------------------------------------------------
        */

        if (
            in_array($order->status, [
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ])
            &&
            $validated['status'] !== $order->status
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'لا يمكن تغيير حالة طلب مكتمل أو ملغي.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | خصم المخزون عند تأكيد الطلب
        |--------------------------------------------------------------------------
        */

        if (
            $order->status === Order::STATUS_PENDING
            &&
            $validated['status'] === Order::STATUS_CONFIRMED
        ) {

            try {

                DB::transaction(function () use (
                    $order,
                    $validated
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | تحميل المنتجات والمكونات
                    |--------------------------------------------------------------------------
                    */

                    $order->load([
                        'items.product.ingredients',
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | تجميع الكميات المطلوبة من كل مكون
                    |--------------------------------------------------------------------------
                    */

                    $requiredIngredients = [];

                    foreach ($order->items as $item) {

                        $product = $item->product;

                        if (!$product) {
                            throw ValidationException::withMessages([
                                'status' => 'يوجد منتج غير موجود داخل الطلب.',
                            ]);
                        }

                        foreach ($product->ingredients as $ingredient) {

                            $ingredientId = $ingredient->id;

                            $quantityPerProduct =
                                (float) $ingredient->pivot->quantity;

                            $orderQuantity =
                                (int) $item->quantity;

                            $requiredQuantity =
                                $quantityPerProduct * $orderQuantity;

                            if (!isset($requiredIngredients[$ingredientId])) {
                                $requiredIngredients[$ingredientId] = 0;
                            }

                            $requiredIngredients[$ingredientId]
                                += $requiredQuantity;
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | التأكد من توفر كل المكونات
                    |--------------------------------------------------------------------------
                    */

                    foreach (
                        $requiredIngredients
                        as $ingredientId => $requiredQuantity
                    ) {

                        $ingredient = \App\Models\Ingredient::whereKey(
                            $ingredientId
                        )
                            ->lockForUpdate()
                            ->first();

                        if (!$ingredient) {
                            throw ValidationException::withMessages([
                                'status' =>
                                    'أحد مكونات المنتجات غير موجود في المخزون.',
                            ]);
                        }

                        if (
                            (float) $ingredient->quantity
                            <
                            $requiredQuantity
                        ) {

                            throw ValidationException::withMessages([
                                'status' =>
                                    'المخزون غير كافٍ للمكون: '
                                    . $ingredient->name
                                    . '. المتاح: '
                                    . $ingredient->quantity
                                    . ' '
                                    . $ingredient->unit
                                    . '، والمطلوب: '
                                    . $requiredQuantity
                                    . ' '
                                    . $ingredient->unit
                                    . '.',
                            ]);
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | خصم المكونات من المخزون
                    |--------------------------------------------------------------------------
                    */

                    foreach (
                        $requiredIngredients
                        as $ingredientId => $requiredQuantity
                    ) {

                        $ingredient = \App\Models\Ingredient::whereKey(
                            $ingredientId
                        )
                            ->lockForUpdate()
                            ->first();

                        $ingredient->quantity =
                            (float) $ingredient->quantity
                            - $requiredQuantity;

                        $ingredient->save();
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | تحديث حالة الطلب
                    |--------------------------------------------------------------------------
                    */

                    $order->update([
                        'status' => $validated['status'],
                        'notes' => $validated['notes'] ?? null,
                    ]);
                });

            } catch (ValidationException $exception) {

                return redirect()
                    ->back()
                    ->withErrors($exception->errors())
                    ->withInput();
            }

            return redirect()
                ->route('admin.orders.show', $order)
                ->with(
                    'success',
                    'تم تأكيد الطلب وخصم المكونات من المخزون بنجاح.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | تحديث عادي للحالات الأخرى
        |--------------------------------------------------------------------------
        */

        $order->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'تم تحديث الطلب بنجاح.');
    }

    /**
     * حذف الطلب
     */
    public function destroy(Order $order): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | السماح بحذف الطلب فقط إذا كان قيد الانتظار
        |--------------------------------------------------------------------------
        */

        if ($order->status !== Order::STATUS_PENDING) {
            return redirect()
                ->route('admin.orders.index')
                ->with(
                    'error',
                    'لا يمكن حذف هذا الطلب. يمكنك إلغاؤه بدلًا من حذفه.'
                );
        }

        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'تم حذف الطلب بنجاح.');
    }
}