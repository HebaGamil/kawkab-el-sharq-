<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * عرض قائمة المصروفات.
     */
    public function index(): View
    {
        $expenses = Expense::orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(10);

        $todayExpenses = Expense::whereDate(
            'expense_date',
            today()
        )->sum('amount');

        $monthExpenses = Expense::whereMonth(
            'expense_date',
            now()->month
        )
        ->whereYear(
            'expense_date',
            now()->year
        )
        ->sum('amount');

        return view('admin.expenses.index', [
            'expenses' => $expenses,
            'todayExpenses' => $todayExpenses,
            'monthExpenses' => $monthExpenses,
        ]);
    }


    /**
     * صفحة الخزنة والتقارير المالية.
     */
    public function cashier(): View
    {
        /*
        |--------------------------------------------------------------------------
        | إيرادات اليوم
        |--------------------------------------------------------------------------
        */

        $todayRevenue = Order::whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled', 'canceled'])
            ->sum('total');


        /*
        |--------------------------------------------------------------------------
        | مصروفات اليوم
        |--------------------------------------------------------------------------
        */

        $todayExpenses = Expense::whereDate(
            'expense_date',
            today()
        )->sum('amount');


        /*
        |--------------------------------------------------------------------------
        | صافي اليوم
        |--------------------------------------------------------------------------
        */

        $todayNet = $todayRevenue - $todayExpenses;


        /*
        |--------------------------------------------------------------------------
        | إيرادات الشهر
        |--------------------------------------------------------------------------
        */

        $monthRevenue = Order::whereMonth(
            'created_at',
            now()->month
        )
        ->whereYear(
            'created_at',
            now()->year
        )
        ->whereNotIn('status', ['cancelled', 'canceled'])
        ->sum('total');


        /*
        |--------------------------------------------------------------------------
        | مصروفات الشهر
        |--------------------------------------------------------------------------
        */

        $monthExpenses = Expense::whereMonth(
            'expense_date',
            now()->month
        )
        ->whereYear(
            'expense_date',
            now()->year
        )
        ->sum('amount');


        /*
        |--------------------------------------------------------------------------
        | صافي الشهر
        |--------------------------------------------------------------------------
        */

        $monthNet = $monthRevenue - $monthExpenses;


        /*
        |--------------------------------------------------------------------------
        | عدد طلبات اليوم
        |--------------------------------------------------------------------------
        */

        $todayOrders = Order::whereDate(
            'created_at',
            today()
        )
        ->whereNotIn('status', ['cancelled', 'canceled'])
        ->count();


        /*
        |--------------------------------------------------------------------------
        | عدد طلبات الشهر
        |--------------------------------------------------------------------------
        */

        $monthOrders = Order::whereMonth(
            'created_at',
            now()->month
        )
        ->whereYear(
            'created_at',
            now()->year
        )
        ->whereNotIn('status', ['cancelled', 'canceled'])
        ->count();


        return view('admin.cashier.index', [
            'todayRevenue' => $todayRevenue,
            'todayExpenses' => $todayExpenses,
            'todayNet' => $todayNet,

            'monthRevenue' => $monthRevenue,
            'monthExpenses' => $monthExpenses,
            'monthNet' => $monthNet,

            'todayOrders' => $todayOrders,
            'monthOrders' => $monthOrders,
        ]);
    }


    /**
     * صفحة إضافة مصروف.
     */
    public function create(): View
    {
        return view('admin.expenses.create');
    }


    /**
     * حفظ المصروف.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                'string',
                'max:255',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'expense_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        Expense::create($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'تم إضافة المصروف بنجاح.');
    }


    /**
     * صفحة تعديل المصروف.
     */
    public function edit(Expense $expense): View
    {
        return view('admin.expenses.edit', [
            'expense' => $expense,
        ]);
    }


    /**
     * تحديث المصروف.
     */
    public function update(
        Request $request,
        Expense $expense
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                'string',
                'max:255',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'expense_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $expense->update($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'تم تعديل المصروف بنجاح.');
    }


    /**
     * حذف المصروف.
     */
    public function destroy(
        Expense $expense
    ): RedirectResponse {
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'تم حذف المصروف بنجاح.');
    }
}