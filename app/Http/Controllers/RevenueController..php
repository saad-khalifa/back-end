<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    public function getMonthlyRevenue()
    {
        $result = DB::select("
            SELECT
                MONTH(created_at) AS month,
                SUM(total) AS revenue
            FROM orders
            WHERE created_at > NOW() - INTERVAL 6 MONTH
            GROUP BY month
            ORDER BY month DESC
        ");

        return response()->json($result);
    }
}
