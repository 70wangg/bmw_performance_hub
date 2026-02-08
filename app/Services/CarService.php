<?php
namespace App\Services;

use App\Repositories\CarRepository;

class CarService
{
    private $carRepo;

    public function __construct()
    {
        $this->carRepo = new CarRepository();
    }

    public function handleSaveCar($formData, $imageFile, $existingCarId = null)
    {
        $imagePath = '';
        if ($existingCarId) {
            $existingCar = $this->carRepo->findById($existingCarId);
            $imagePath = $existingCar['image'] ?? '';
        }

        if (isset($imageFile) && $imageFile['error'] === 0) {
            $newFileName = 'image/' . uniqid() . '_' . $imageFile['name'];
            if (move_uploaded_file($imageFile['tmp_name'], $newFileName)) {
                if ($existingCarId && !empty($imagePath) && file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $imagePath = $newFileName;
            }
        }

        $dataPayload = [
            'version_id' => $formData['version_id'],
            'model_id' => $formData['model_id'],
            'owner_name' => $formData['owner_name'],
            'license_plate' => $formData['license_plate'],
            'color' => $formData['color'],
            'description' => $formData['description'] ?? '',
            'image' => $imagePath
        ];

        return $existingCarId
            ? $this->carRepo->update($existingCarId, $dataPayload)
            : $this->carRepo->create($dataPayload);
    }

    public function handleDeleteCar($id)
    {
        $car = $this->carRepo->findById($id);
        if ($car && !empty($car['image']) && file_exists($car['image'])) {
            unlink($car['image']);
        }
        return $this->carRepo->delete($id);
    }

    public function getFormData()
    {
        return $this->carRepo->getModelList();
    }

    public function getVersionsForSelect($modelId)
    {
        if (empty($modelId))
            return [];

        $data = $this->carRepo->getVersionsByModelId($modelId);

        if (!$data)
            return [];

        return array_map(function ($item) {
            // Ép kiểu mảng để chắc chắn dùng được ['id']
            $item = (array) $item;
            return [
                'id' => $item['id'],
                'name' => $item['name']
            ];
        }, $data);
    }
}