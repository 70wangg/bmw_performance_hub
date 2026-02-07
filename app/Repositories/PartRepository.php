<?php
namespace App\Repositories;

use App\Models\Parts;

class PartRepository {
    /**
     * Count total number of parts in inventory
     */
    public function countTotalParts() {
        $query = "SELECT COUNT(*) as total FROM parts";
        $result = Parts::rawQuery($query);
        // Assuming rawQuery returns an array of arrays
        return $result[0]['total'] ?? 0;
    }

    /**
     * Get items that are running low on stock (Threshold < 5)
     */
    public function getLowStockItems() {
        $query = "SELECT name AS part_name, stock AS stock_quantity 
                    FROM parts 
                    WHERE stock < 5 
                    ORDER BY stock ASC";
        return Parts::rawQuery($query);
    }
}