<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default to today
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Query Orders (Paid only)
        $query = Order::where('payment_status', 'paid')
                      ->whereDate('created_at', '>=', $startDate)
                      ->whereDate('created_at', '<=', $endDate);

        $orders = $query->with(['details.menu', 'table'])->orderBy('created_at', 'desc')->get();

        // Calculate Summaries
        $totalIncome = $orders->sum('total_price');
        $totalOrders = $orders->count();
        $totalCash = $orders->where('payment_method', 'tunai')->sum('total_price');
        $totalQris = $orders->where('payment_method', 'qris')->sum('total_price');

        return view('admin.reports.index', compact('orders', 'startDate', 'endDate', 'totalIncome', 'totalOrders', 'totalCash', 'totalQris'));
    }
}
