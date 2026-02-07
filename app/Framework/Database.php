<?php
namespace App\Framework;

use PDO;
use PDOException;

class Database
{
    private static $conn = null;

    private static function getConfig($key)
    {
        return $_ENV[$key] ?? null;
    }

    private static function connect()
    {
        if (self::$conn === null) {
            self::$conn = new PDO(
                "mysql:host=" . self::getConfig('DB_HOST') . ";dbname=" . self::getConfig('DB_NAME') . ";charset=utf8",
                self::getConfig('DB_USERNAME'),
                self::getConfig('DB_PASSWORD')
            );
        }
        return self::$conn;
    }

    public static function query($sql, ...$params)
    {
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function queryOne($sql, ...$params)
    {
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function execute($sql, ...$params)
    {
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        return $stmt->execute($params);
    }

    public static function getLastInsertId()
    {
        return self::connect()->lastInsertId();
    }
}
?>