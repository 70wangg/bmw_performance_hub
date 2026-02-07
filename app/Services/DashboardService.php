<?php
namespace App\Services;


use App\Repositories\CarRepository;
use App\Repositories\PartRepository;
use App\Repositories\OrderRepository;

class DashboardService {
    private CarRepository $carRepo;
    private PartRepository $partRepo;
    private OrderRepository $orderRepo;

    public function __construct() {
        $this->carRepo = new CarRepository();
        $this->partRepo = new PartRepository();
        $this->orderRepo = new OrderRepository();
    }

    public function getDashboardData(): array {
        return [
            'statistics' => [
                'total_cars'        => $this->carRepo->countTotalCars(),
                'total_parts'       => $this->partRepo->countTotalParts(),
                'total_revenue'     => $this->orderRepo->getTotalRevenue(),
                'low_stock_count'   => count($this->partRepo->getLowStockItems()),
                'new_orders_count'  => $this->orderRepo->countRecentOrders(7),
            ],
            'chart_data' => $this->carRepo->getStatsByModel(),
            'recent_orders' => $this->orderRepo->getLatestOrders(5)
        ];
    }
}