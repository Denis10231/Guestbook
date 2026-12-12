<?php
namespace Core;

use PDO; //корневой PDO
class Database
{
    private static ?PDO $connect = null;

    public static function getConnection()
    {
        if (self::$connect === null) {
            $config = require_once __DIR__ . '/../Config/database.php';

            self::$connect = new PDO(
                $config['dsn'],
                $config['user'],
                $config['password'],
                [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }

        return  self::$connect;

    }
}
