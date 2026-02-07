<?php
namespace App\Repositories;

use App\Models\BaseModel;

class OrderRepository {
    /**
     * Calculate total revenue from paid orders
     */
    public function getTotalRevenue() {
        $query = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE status = 'paid'";
        $result = BaseModel::rawQuery($query);
        // Assuming rawQuery returns an array, we take the first row
        return $result[0]['total_revenue'] ?? 0;
    }

    /**
     * Fetch the most recent orders for dashboard display
     */
    public function getLatestOrders($limit = 5) {
        $query = "SELECT 
                        o.id, 
                        o.customer_name as customer, 
                        o.total_amount as amount, 
                        o.status,
                        c.license_plate as license_plate 
                    FROM orders o
                    JOIN cars c ON o.car_id = c.id
                    ORDER BY o.order_date DESC 
                    LIMIT $limit";
        
        return BaseModel::rawQuery($query) ?? [];
    }

    /**
     * Count new orders within a specific day range (default: 7 days)
     */
    public function countRecentOrders($daysLimit = 7) {
        $query = "SELECT COUNT(*) as total_orders 
                  FROM orders 
                  WHERE order_date >= DATE_SUB(NOW(), INTERVAL $daysLimit DAY)";
        $result = BaseModel::rawQuery($query);
        return $result[0]['total_orders'] ?? 0;
    }
}