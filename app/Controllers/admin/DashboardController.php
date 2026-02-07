<?php
namespace App\Controllers\Admin;

use App\Services\DashboardService;
use App\Framework\View;

class DashboardController {
    private DashboardService $dashboardService;

    public function __construct() {
        $this->dashboardService = new DashboardService();
    }

    public function index() {
        $data = $this->dashboardService->getDashboardData();

        return View::render('base/admin/dashboard', [
            'statistics'    => $data['statistics'],
            'chart_data'    => $data['chart_data'],
            'recent_orders' => $data['recent_orders']
        ]);
    }
}