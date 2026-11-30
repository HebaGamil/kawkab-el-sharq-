<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TableController extends Controller
{
    /**
     * عرض جميع الطاولات
     */
    public function index(): View
    {
        $tables = Table::with([
            'activeOrders' => function ($query) {
                $query->latest();
            },
        ])
            ->orderBy('table_number')
            ->get();

        return view('admin.tables.index', compact('tables'));
    }

    /**
     * عرض صفحة إضافة طاولة
     */
    public function create(): View
    {
        return view('admin.tables.create');
    }

    /**
     * حفظ طاولة جديدة
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'integer',
                'min:1',
                'unique:tables,table_number',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Table::create($validated);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'تم إضافة الطاولة بنجاح.');
    }

    /**
     * عرض تفاصيل الطاولة
     */
    public function show(Table $table): View
    {
        $table->load([
            'orders' => function ($query) {
                $query->latest();
            },
        ]);

        return view('admin.tables.show', compact('table'));
    }

    /**
     * عرض صفحة تعديل الطاولة
     */
    public function edit(Table $table): View
    {
        return view('admin.tables.edit', compact('table'));
    }

    /**
     * تحديث بيانات الطاولة
     */
    public function update(
        Request $request,
        Table $table
    ): RedirectResponse {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('tables', 'table_number')
                    ->ignore($table->id),
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $table->update($validated);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'تم تعديل الطاولة بنجاح.');
    }

    /**
     * إنهاء الطلب الحالي للطاولة
     */
    public function completeOrder(Table $table): RedirectResponse
    {
        $order = $table->activeOrders()
            ->latest()
            ->first();

        if (!$order) {
            return redirect()
                ->route('admin.tables.index')
                ->with('error', 'لا يوجد طلب حالي لهذه الطاولة.');
        }

        $order->update([
            'status' => Order::STATUS_COMPLETED,
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with(
                'success',
                'تم إنهاء الطلب رقم ' . $order->order_number . ' بنجاح، والطاولة أصبحت متاحة الآن.'
            );
    }

    /**
     * حذف الطاولة
     */
    public function destroy(Table $table): RedirectResponse
    {
        if ($table->orders()->exists()) {
            return redirect()
                ->route('admin.tables.index')
                ->with(
                    'error',
                    'لا يمكن حذف الطاولة لأنها مرتبطة بطلبات موجودة.'
                );
        }

        $table->delete();

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'تم حذف الطاولة بنجاح.');
    }
}