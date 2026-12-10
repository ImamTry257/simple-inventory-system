<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        \Illuminate\Support\Facades\Gate::authorize('dashboard.view');
        $data = [
            'totalProducts' => Product::count(),
            'lowStock' => Product::where('stock', '<', 5)->count(),
            'totalIn' => StockLog::where('type', 'IN')->whereMonth('created_at', date('m'))->sum('quantity'),
            'totalOut' => StockLog::where('type', 'OUT')->whereMonth('created_at', date('m'))->sum('quantity'),
        ];

        return view('dashboard', compact('data'));
    }
}