<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportResource;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function profitLoss(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $reportData = $this->reportService->getProfitLossReport(
            $request->input('start_date'),
            $request->input('end_date')
        );

        return response()->json([
            'message' => 'Profit and Loss Report generated successfully',
            'data' => new ReportResource((object) $reportData)
        ]);
    }
}
