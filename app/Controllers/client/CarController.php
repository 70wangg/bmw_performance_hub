<?php 
namespace App\Controllers\client;
use App\Services\CarService;
use App\Framework\View;

class CarController {
    public function index() {
        $carService = new CarService();
        $allCar = $carService->getCarListData();
        View::render('base/client/list', ['allCar' => $allCar]);
    }
}
?>