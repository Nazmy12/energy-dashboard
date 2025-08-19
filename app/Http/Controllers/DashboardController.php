<?php

namespace App\Http\Controllers;

use App\Models\EnergyReading;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $readings = EnergyReading::orderBy('created_at')->take(50)->get();

        if ($readings->isEmpty()) {
            return Inertia::render('Dashboard', [
                'multiLineChart' => [
                    'labels' => [],
                    'voltage' => [],
                    'current' => [],
                    'energy' => [],
                ],
            ]);
        }

        return Inertia::render('Dashboard', [
            'multiLineChart' => [
                'labels' => $readings->pluck('created_at')->map->format('H:i'),
                'voltage' => $readings->pluck('voltage'),
                'current' => $readings->pluck('current'),
                'energy' => $readings->pluck('energy'),
            ],
        ]);
    }
}
