<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | اليوم الحالي
        |--------------------------------------------------------------------------
        */

        $today = now()->toDateString();


        /*
        |--------------------------------------------------------------------------
        | تحديد التاريخ والشهر المختار
        |--------------------------------------------------------------------------
        */

        if ($request->filled('date')) {

            try {
                $selectedDateObject = Carbon::parse(
                    $request->query('date')
                );
            } catch (\Exception $e) {
                $selectedDateObject = now();
            }

        } elseif (
            $request->filled('month') &&
            $request->filled('year')
        ) {

            $selectedMonthFromRequest =
                (int) $request->query('month');

            $selectedYearFromRequest =
                (int) $request->query('year');

            if (
                $selectedMonthFromRequest >= 1 &&
                $selectedMonthFromRequest <= 12 &&
                $selectedYearFromRequest >= 2000 &&
                $selectedYearFromRequest <= 2100
            ) {
                $selectedDateObject = Carbon::create(
                    $selectedYearFromRequest,
                    $selectedMonthFromRequest,
                    1
                );
            } else {
                $selectedDateObject = now();
            }

        } else {

            $selectedDateObject = now();

        }


        $selectedDate = $selectedDateObject->toDateString();


        /*
        |--------------------------------------------------------------------------
        | الشهر المختار
        |--------------------------------------------------------------------------
        */

        $selectedMonth = $selectedDateObject->month;
        $selectedYear = $selectedDateObject->year;


        /*
        |--------------------------------------------------------------------------
        | بداية ونهاية الشهر
        |--------------------------------------------------------------------------
        */

        $startOfMonth = Carbon::create(
            $selectedYear,
            $selectedMonth,
            1
        )->startOfMonth();

        $endOfMonth = $startOfMonth->copy()->endOfMonth();


        /*
        |--------------------------------------------------------------------------
        | أسماء الشهور بالعربي
        |--------------------------------------------------------------------------
        */

        $arabicMonths = [
            1 => 'يناير',
            2 => 'فبراير',
            3 => 'مارس',
            4 => 'أبريل',
            5 => 'مايو',
            6 => 'يونيو',
            7 => 'يوليو',
            8 => 'أغسطس',
            9 => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر',
        ];

        $monthName = $arabicMonths[$selectedMonth];


        /*
        |--------------------------------------------------------------------------
        | الشهر السابق والتالي
        |--------------------------------------------------------------------------
        */

        $previousMonth = $startOfMonth->copy()->subMonth();
        $nextMonth = $startOfMonth->copy()->addMonth();


        /*
        |--------------------------------------------------------------------------
        | أول يوم في الشهر
        |--------------------------------------------------------------------------
        */

        $firstDayOfWeek = $startOfMonth->dayOfWeek;


        /*
        |--------------------------------------------------------------------------
        | ==========================================================
        |                    ملخص اليوم الحالي
        | ==========================================================
        */

        $todayOrdersQuery = Order::where(
            'status',
            Order::STATUS_COMPLETED
        )->whereDate(
            'created_at',
            $today
        );


        /*
        | مبيعات اليوم
        */

        $todaySales = (clone $todayOrdersQuery)->sum('total');


        /*
        | عدد طلبات اليوم
        */

        $todayOrders = (clone $todayOrdersQuery)->count();


        /*
        | مصروفات اليوم
        */

        $todayExpenses = Expense::whereDate(
            'expense_date',
            $today
        )->sum('amount');


        /*
        | صافي ربح اليوم
        */

        $todayProfit =
            $todaySales - $todayExpenses;


        /*
        |--------------------------------------------------------------------------
        | أكثر منتج مبيعًا اليوم
        |--------------------------------------------------------------------------
        */

        $todayOrdersList = (clone $todayOrdersQuery)
            ->with('items.product')
            ->get();

        $todayProductQuantities = [];

        foreach ($todayOrdersList as $order) {

            foreach ($order->items as $item) {

                if (!$item->product) {
                    continue;
                }

                $productId = $item->product->id;

                $todayProductQuantities[$productId] =
                    ($todayProductQuantities[$productId] ?? 0)
                    + (int) $item->quantity;
            }
        }


        $todayBestSellingProduct = null;

        if (!empty($todayProductQuantities)) {

            arsort($todayProductQuantities);

            $bestProductId = array_key_first(
                $todayProductQuantities
            );

            foreach ($todayOrdersList as $order) {

                foreach ($order->items as $item) {

                    if (
                        $item->product &&
                        $item->product->id === $bestProductId
                    ) {

                        $todayBestSellingProduct = [
                            'name' =>
                                $item->product->name,

                            'quantity' =>
                                $todayProductQuantities[$bestProductId],
                        ];

                        break 2;
                    }
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | ==========================================================
        |                    طلبات الشهر
        | ==========================================================
        */

        $monthlyOrdersQuery = Order::where(
            'status',
            Order::STATUS_COMPLETED
        )->whereBetween(
            'created_at',
            [
                $startOfMonth,
                $endOfMonth,
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | ملخص الشهر
        |--------------------------------------------------------------------------
        */

        $monthlySales =
            (clone $monthlyOrdersQuery)->sum('total');


        $monthlyOrders =
            (clone $monthlyOrdersQuery)->count();


        /*
        | مصروفات الشهر
        */

        $monthlyExpenses = Expense::whereBetween(
            'expense_date',
            [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString(),
            ]
        )->sum('amount');


        /*
        | صافي ربح الشهر
        */

        $monthlyProfit =
            $monthlySales - $monthlyExpenses;


        /*
        |--------------------------------------------------------------------------
        | مبيعات كل يوم في الشهر
        |--------------------------------------------------------------------------
        */

        $dailySales = [];

        for (
            $date = $startOfMonth->copy();
            $date->lte($endOfMonth);
            $date->addDay()
        ) {

            $dateString = $date->toDateString();


            $sales = (clone $monthlyOrdersQuery)
                ->whereDate(
                    'created_at',
                    $dateString
                )
                ->sum('total');


            $ordersCount = (clone $monthlyOrdersQuery)
                ->whereDate(
                    'created_at',
                    $dateString
                )
                ->count();


            $dailyExpenses = Expense::whereDate(
                'expense_date',
                $dateString
            )->sum('amount');


            $dailyProfit =
                $sales - $dailyExpenses;


            $dailySales[] = [
                'date' => $dateString,
                'day' => $date->day,
                'sales' => (float) $sales,
                'orders' => $ordersCount,
                'expenses' => (float) $dailyExpenses,
                'profit' => (float) $dailyProfit,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | أكثر المنتجات مبيعًا في الشهر
        |--------------------------------------------------------------------------
        */

        $monthlyOrdersList = (clone $monthlyOrdersQuery)
            ->with('items.product')
            ->get();

        $monthlyProductQuantities = [];

        foreach ($monthlyOrdersList as $order) {

            foreach ($order->items as $item) {

                if (!$item->product) {
                    continue;
                }

                $productId = $item->product->id;

                $monthlyProductQuantities[$productId] =
                    ($monthlyProductQuantities[$productId] ?? 0)
                    + (int) $item->quantity;
            }
        }


        $monthlyBestSellingProducts = [];

        if (!empty($monthlyProductQuantities)) {

            arsort($monthlyProductQuantities);

            $topProducts = array_slice(
                $monthlyProductQuantities,
                0,
                5,
                true
            );

            foreach ($topProducts as $productId => $quantity) {

                foreach ($monthlyOrdersList as $order) {

                    foreach ($order->items as $item) {

                        if (
                            $item->product &&
                            $item->product->id === $productId
                        ) {

                            $monthlyBestSellingProducts[] = [
                                'name' =>
                                    $item->product->name,

                                'quantity' =>
                                    $quantity,
                            ];

                            break 2;
                        }
                    }
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | ==========================================================
        |                  تفاصيل اليوم المختار
        | ==========================================================
        */

        $selectedDayOrdersQuery = Order::where(
            'status',
            Order::STATUS_COMPLETED
        )->whereDate(
            'created_at',
            $selectedDate
        );


        /*
        | مبيعات اليوم المختار
        */

        $selectedDaySales =
            (clone $selectedDayOrdersQuery)->sum('total');


        /*
        | عدد الطلبات
        */

        $selectedDayOrders =
            (clone $selectedDayOrdersQuery)->count();


        /*
        | مصروفات اليوم المختار
        */

        $selectedDayExpenses = Expense::whereDate(
            'expense_date',
            $selectedDate
        )->sum('amount');


        /*
        | صافي ربح اليوم المختار
        */

        $selectedDayProfit =
            $selectedDaySales - $selectedDayExpenses;


        /*
        |--------------------------------------------------------------------------
        | أكثر منتج مبيعًا في اليوم المختار
        |--------------------------------------------------------------------------
        */

        $selectedDayOrdersList =
            (clone $selectedDayOrdersQuery)
            ->with('items.product')
            ->get();

        $selectedDayProductQuantities = [];

        foreach ($selectedDayOrdersList as $order) {

            foreach ($order->items as $item) {

                if (!$item->product) {
                    continue;
                }

                $productId = $item->product->id;

                $selectedDayProductQuantities[$productId] =
                    ($selectedDayProductQuantities[$productId] ?? 0)
                    + (int) $item->quantity;
            }
        }


        $selectedDayBestSellingProduct = null;

        if (!empty($selectedDayProductQuantities)) {

            arsort($selectedDayProductQuantities);

            $bestProductId = array_key_first(
                $selectedDayProductQuantities
            );

            foreach ($selectedDayOrdersList as $order) {

                foreach ($order->items as $item) {

                    if (
                        $item->product &&
                        $item->product->id === $bestProductId
                    ) {

                        $selectedDayBestSellingProduct = [
                            'name' =>
                                $item->product->name,

                            'quantity' =>
                                $selectedDayProductQuantities[$bestProductId],
                        ];

                        break 2;
                    }
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | إرسال البيانات للـ Dashboard
        |--------------------------------------------------------------------------
        */

        return view('dashboard', [

            /*
            | ملخص اليوم الحالي
            */

            'today' => $today,

            'todaySales' =>
                $todaySales,

            'todayOrders' =>
                $todayOrders,

            'todayExpenses' =>
                $todayExpenses,

            'todayProfit' =>
                $todayProfit,

            'todayBestSellingProduct' =>
                $todayBestSellingProduct,


            /*
            | التقويم
            */

            'selectedDate' =>
                $selectedDate,

            'selectedDateObject' =>
                $selectedDateObject,

            'selectedMonth' =>
                $selectedMonth,

            'selectedYear' =>
                $selectedYear,

            'monthName' =>
                $monthName,

            'startOfMonth' =>
                $startOfMonth,

            'endOfMonth' =>
                $endOfMonth,

            'previousMonth' =>
                $previousMonth,

            'nextMonth' =>
                $nextMonth,

            'firstDayOfWeek' =>
                $firstDayOfWeek,


            /*
            | تفاصيل اليوم المختار
            */

            'selectedDaySales' =>
                $selectedDaySales,

            'selectedDayOrders' =>
                $selectedDayOrders,

            'selectedDayExpenses' =>
                $selectedDayExpenses,

            'selectedDayProfit' =>
                $selectedDayProfit,

            'selectedDayBestSellingProduct' =>
                $selectedDayBestSellingProduct,


            /*
            | ملخص الشهر المختار
            */

            'monthlySales' =>
                $monthlySales,

            'monthlyOrders' =>
                $monthlyOrders,

            'monthlyExpenses' =>
                $monthlyExpenses,

            'monthlyProfit' =>
                $monthlyProfit,

            'dailySales' =>
                $dailySales,

            'monthlyBestSellingProducts' =>
                $monthlyBestSellingProducts,
        ]);
    }
}