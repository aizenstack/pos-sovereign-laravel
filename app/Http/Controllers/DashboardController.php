<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionModel;
use App\Models\ProductModel;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todayTransactions = TransactionModel::whereDate('created_at', $today)->count();
        $todayRevenue = TransactionModel::whereDate('created_at', $today)->sum('total_price');
        $totalProducts = ProductModel::count();
        $totalUsers = User::count();

        return view('dashboard', compact(
            'todayTransactions',
            'todayRevenue',
            'totalProducts',
            'totalUsers'
        ));
    }
}
