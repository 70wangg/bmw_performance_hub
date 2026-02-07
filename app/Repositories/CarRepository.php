<?php
namespace App\Repositories;

use App\Models\Car;
use App\Models\CarModel;

class CarRepository {
    public function findById($id) {
        $id = (int)$id; 
        $query = "SELECT c.*, cm.name AS ten_dong_xe, cm.generation AS the_he, cm.from_year AS nam_bat_dau, cm.to_year AS nam_ket_thuc 
                  FROM cars c JOIN carmodels cm ON c.model_id = cm.id WHERE c.id = $id";
        $result = Car::rawQuery($query);
        return !empty($result) ? $result[0] : null;
    }

    public function create(array $data) {
        $data['created_at'] = date('Y-m-d H:i:s'); 
        return Car::create($data);
    }

    public function update($id, array $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return Car::update($id, $data);
    }

    public function delete($id) {
        return Car::delete($id);
    }

    public function getAllCars() {
        $query = "SELECT c.*, 
                 cm.name AS ten_dong_xe, 
                 cm.generation AS the_he, 
                 cm.from_year, 
                 cm.to_year 
          FROM cars c 
          JOIN carmodels cm ON c.model_id = cm.id 
          ORDER BY c.id DESC";
        return Car::rawQuery($query);
    }

    public function getModelList() {
        $query = "SELECT id, name AS ten_dong_xe, generation AS the_he FROM carmodels ORDER BY name ASC";
        return CarModel::rawQuery($query);
    }

    public function getVersionsByModel($modelId) {
        $id = (int)$modelId;
        $query = "SELECT version_name FROM car_versions WHERE model_id = $id";
        return Car::rawQuery($query);
    }

    public function countTotalCars() {
        $query = "SELECT COUNT(*) as total FROM cars";
        $result = Car::rawQuery($query); 
        return $result[0]['total'] ?? 0;
    }

    public function getStatsByModel() {
        $query = "SELECT cm.name as label, COUNT(*) as value FROM cars c 
                  JOIN carmodels cm ON c.model_id = cm.id GROUP BY cm.name";
        return Car::rawQuery($query);
    }
}