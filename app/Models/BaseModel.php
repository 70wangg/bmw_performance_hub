<?php

namespace App\Models;

use App\Framework\Database;

abstract class BaseModel
{
    protected static $table; // Tên bảng, mỗi model con sẽ tự định nghĩa

    protected static function getTable()
    {
        if (!isset(static::$table)) {
            throw new \Exception("Table name is not defined in " . static::class);
        }
        return static::$table;
    }

    public static function all()
    {
        return Database::query("SELECT * FROM " . self::getTable());
    }

    public static function find($id)
    {
        return Database::queryOne("SELECT * FROM " . self::getTable() . " WHERE id = ?", $id);
    }

    public static function create($data)
    {
        if (empty($data)) {
            throw new \Exception("Data for insert cannot be empty.");
        }

        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO " . self::getTable() . " ($columns) VALUES ($placeholders)";

        Database::execute($sql, ...array_values($data));
        return Database::getLastInsertId();
    }

    public static function update($id, $data)
    {
        if (empty($data)) {
            throw new \Exception("Update data cannot be empty.");
        }

        $setClause = implode(", ", array_map(fn($key) => "$key = ?", array_keys($data)));
        $sql = "UPDATE " . self::getTable() . " SET $setClause WHERE id = ?";

        $params = array_values($data);
        $params[] = $id; // Thêm id vào cuối

        return Database::execute($sql, ...$params);
    }

    public static function delete($id)
    {
        return Database::execute("DELETE FROM " . self::getTable() . " WHERE id = ?", $id);
    }

    public static function rawQuery($sql, ...$params)
    {
        return Database::query($sql, ...$params);
    }

    public static function rawQueryOne($sql, ...$params)
    {
        return Database::queryOne($sql, ...$params);
    }

    public static function executeRaw($sql, ...$params)
    {
        return Database::execute($sql, ...$params);
    }

    public static function count()
    {
        $sql = "SELECT COUNT(*) as total FROM " . static::getTable();
        $result = static::rawQueryOne($sql);
        return $result['total'] ?? 0;
    }

    public static function sum($column, $where = "")
    {
        $sql = "SELECT SUM($column) as total FROM " . static::getTable() . " " . $where;
        $result = static::rawQueryOne($sql);
        return $result['total'] ?? 0;
    }
}
