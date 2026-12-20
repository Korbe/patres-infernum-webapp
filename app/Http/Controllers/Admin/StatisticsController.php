<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatisticsPeriod;
use App\Http\Controllers\Controller;
use App\Services\Statistics\CountryLookup;
use App\Services\Statistics\Report;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StatisticsController extends Controller
{
    public function __invoke(Request $request, CountryLookup $countries): Response
    {
        $period = $request->enum('zeitraum', StatisticsPeriod::class) ?? StatisticsPeriod::Month;

        return Inertia::render('admin/statistics/Index', [
            'period' => $period->value,
            'periods' => array_map(fn (StatisticsPeriod $case) => [
                'value' => $case->value,
                'label' => $case->label(),
            ], StatisticsPeriod::cases()),
            'countriesAvailable' => $countries->available(),
            'report' => (new Report($period))->toArray(),
        ]);
    }
}
