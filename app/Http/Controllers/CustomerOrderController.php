<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    /**
     * صفحة الطلب للعميل.
     */
    public function create(): View
    {
        $categories = \App\Models\Category::where('is_active', true)
            ->with([
                'products' => function ($query) {
                    $query->where('is_available', true)
                        ->orderBy('name');
                }
            ])
            ->orderBy('name')
            ->get();

        return view('customer.order', compact('categories'));
    }

    /**
     * إنشاء طلب جديد من العميل.
     */
    public function store(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'integer',
                'min:1',
                'exists:tables,table_number',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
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
                'max:1000',
            ],
        ]);

        $order = DB::transaction(function () use ($validated) {

            /*
             * نجيب الطاولة ونقفلها مؤقتًا أثناء إنشاء الطلب.
             *
             * مهم:
             * هذا القفل لا يمنع الطلبات المتكررة من نفس الطاولة.
             * هو فقط يمنع تعارض عمليتين في نفس اللحظة أثناء إنشاء الطلب.
             */
            $table = Table::where('table_number', $validated['table_number'])
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * نتأكد فقط أن الطاولة مفعلة.
             *
             * لا نهتم إذا كان عليها طلبات سابقة أو حالية،
             * لأن نفس الطاولة مسموح لها بإنشاء أكثر من طلب.
             */
            if (!$table->is_active) {
                throw ValidationException::withMessages([
                    'table_number' => 'هذه الطاولة غير مفعلة حاليًا.',
                ]);
            }

            /*
             * المنتجات المطلوبة.
             */
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->all();

            $products = Product::whereIn('id', $productIds)
                ->where('is_available', true)
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($productIds)) {
                throw ValidationException::withMessages([
                    'items' => 'أحد المنتجات المختارة غير متاح حاليًا.',
                ]);
            }

            /*
             * حساب الإجمالي.
             */
            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);

                $subtotal +=
                    (float) $product->selling_price
                    * (int) $item['quantity'];
            }

            /*
             * إنشاء الطلب.
             *
             * user_id = null
             * لأن العميل القادم من QR لا يحتاج إلى تسجيل دخول.
             */
            $order = Order::create([
                'order_number' => 'TEMP-' . Str::upper(Str::random(10)),
                'table_id' => $table->id,
                'user_id' => null,
                'status' => Order::STATUS_PENDING,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'notes' => $validated['notes'] ?? null,
            ]);

            /*
             * إضافة المنتجات إلى الطلب.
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
             * بعد إنشاء الطلب أصبح عندنا ID حقيقي،
             * فنستخدمه في رقم الطلب.
             */
            $order->update([
                'order_number' => 'ORD-' . str_pad(
                    $order->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);

            return $order;
        });

        return view('customer.order-success', compact('order'));
    }

    /**
     * متابعة حالة الطلب.
     */
    public function track(Order $order): View
    {
        $order->load([
            'table',
            'items.product',
        ]);

        return view('customer.order-track', compact('order'));
    }
}