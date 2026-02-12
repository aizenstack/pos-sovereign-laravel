<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionModel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-d'));

        $transactions = TransactionModel::with(['customer', 'details'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $totalSales = $transactions->sum('total_price');
        $totalTransactions = $transactions->count();
        $totalItems = $transactions->sum(function ($trx) {
            return $trx->details->sum('total_product');
        });

        return view('report.laporan', compact(
            'transactions',
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'totalItems'
        ));
    }
}
