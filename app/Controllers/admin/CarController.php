<?php
namespace App\Controllers\Admin;

use App\Services\CarService;
use App\Repositories\CarRepository;
use App\Framework\View;
use App\Helpers\Flash;
use App\Models\CarVersions;

class CarController
{
    private $carService;
    private $carRepo;

    public function __construct()
    {
        $this->carService = new CarService();
        $this->carRepo = new CarRepository();
    }

    public function index()
    {
        $allCar = $this->carRepo->getAllCars();
        return View::render('base/admin/listCar', ['allCar' => $allCar]);
    }

    public function create()
    {
        $danhSachModel = $this->carService->getFormData();
        return View::render('base/admin/createCar', [
            'danhSachModel' => $danhSachModel
        ]);
    }

    public function store()
    {
        $this->carService->handleSaveCar($_POST, $_FILES['image'] ?? null);
        Flash::set('success', 'Vehicle added successfully!');
        header("Location: /admin/cars");
        exit();
    }

    public function edit($id)
    {
        $xe = $this->carRepo->findById($id);
        $danhSachModel = $this->carService->getFormData();
        return View::render('base/admin/editCar', [
            'xe' => $xe,
            'danhSachModel' => $danhSachModel
        ]);
    }

    public function update($id)
    {
        $this->carService->handleSaveCar($_POST, $_FILES['image'] ?? null, $id);
        Flash::set('success', 'Vehicle updated successfully!');
        header("Location: /admin/cars");
        exit();
    }

    public function destroy($id)
    {
        $this->carService->handleDeleteCar($id);
        Flash::set('warning', 'Vehicle deleted successfully!');
        header("Location: /admin/cars");
        exit();
    }

    public function show($id)
    {
        $xe = $this->carRepo->findById($id);
        return View::render('base/admin/showCar', ['xe' => $xe]);
    }

    public function getAll($id)
    {
        header('Content-Type: application/json');
        try {
            $data = CarVersions::getAllByModelId($id);

            echo json_encode([
                "status" => "success",
                "message" => "Thành công",
                "data" => $data
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
        }
    }
}