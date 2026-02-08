<?php
namespace App\Models;

class CarVersions extends BaseModel
{
    protected static $table = 'car_versions';

    public static function getAllByModelId($modelId)
    {
        $sql = "SELECT id, version_name AS name FROM car_versions WHERE model_id = ?";
        return self::rawQuery($sql, $modelId);
    }
}
?>