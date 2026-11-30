<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportsController extends Controller
{
    /**
     * عرض التقارير السنوية.
     */
    public function index(Request $request): View
    {
        // السنة المختارة، ولو مفيش سنة نستخدم السنة الحالية
        $year = (int) $request->input('year', now()->year);

        // التأكد أن السنة رقم صحيح
        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        /*
        |--------------------------------------------------------------------------
        | أسماء الشهور
        |--------------------------------------------------------------------------
        */

        $months = [
            1  => 'يناير',
            2  => 'فبراير',
            3  => 'مارس',
            4  => 'أبريل',
            5  => 'مايو',
            6  => 'يونيو',
            7  => 'يوليو',
            8  => 'أغسطس',
            9  => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر',
        ];

        /*
        |--------------------------------------------------------------------------
        | المبيعات الشهرية
        |--------------------------------------------------------------------------
        |
        | بنجيب إجمالي الطلبات لكل شهر من جدول orders.
        | الطلبات الملغاة لا تدخل في المبيعات.
        |
        */

        $orders = Order::query()
            ->whereYear('created_at', $year)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->selectRaw('MONTH(created_at) as month')
            ->selectRaw('SUM(total) as total')
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | تجهيز الـ 12 شهر
        |--------------------------------------------------------------------------
        |
        | لو شهر مفيهوش مبيعات، قيمته هتكون 0.
        |
        */

        $monthlyRevenue = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyRevenue[] = (float) (
                $orders->firstWhere('month', $month)->total ?? 0
            );
        }

        /*
        |--------------------------------------------------------------------------
        | إجمالي مبيعات السنة
        |--------------------------------------------------------------------------
        */

        $totalRevenue = array_sum($monthlyRevenue);

        /*
        |--------------------------------------------------------------------------
        | عدد الطلبات في السنة
        |--------------------------------------------------------------------------
        */

        $ordersCount = Order::query()
            ->whereYear('created_at', $year)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | السنوات المتاحة في قاعدة البيانات
        |--------------------------------------------------------------------------
        */

        $years = Order::query()
            ->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($item) => (int) $item)
            ->values()
            ->toArray();

        // نضيف السنة الحالية لو مش موجودة
        if (!in_array(now()->year, $years)) {
            $years[] = now()->year;
        }

        rsort($years);

        return view('admin.reports.index', [
            'year' => $year,
            'months' => array_values($months),
            'monthlyRevenue' => $monthlyRevenue,
            'totalRevenue' => $totalRevenue,
            'ordersCount' => $ordersCount,
            'years' => $years,
        ]);
    }
}