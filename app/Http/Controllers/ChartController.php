<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function getEnergyData(Request $request)
    {
        $view = $request->query('view', 'day');

        if ($view === 'day') {
            $data = DB::table('energy_data')
                ->selectRaw("DAYNAME(date) as label, SUM(value) as value")
                ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
                ->groupBy('label')
                ->get();
        } elseif ($view === 'week') {
            $data = DB::table('energy_data')
                ->selectRaw("WEEK(date) as label, SUM(value) as value")
                ->groupBy('label')
                ->limit(4)
                ->get();
        } else {
            $data = DB::table('energy_data')
                ->selectRaw("MONTHNAME(date) as label, SUM(value) as value")
                ->groupBy('label')
                ->limit(6)
                ->get();
        }

        return response()->json($data);
    }
}
