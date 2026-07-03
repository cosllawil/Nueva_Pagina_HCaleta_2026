<?php

class Database
{
    private static $connection = null;

    public static function getConnection()
    {
        if (self::$connection === null) {
            $host = getenv('DB_HOST');
            $db_name = getenv('DB_NAME');
            $username = getenv('DB_USER');
            $password = getenv('DB_PASS');

            try {
                self::$connection = new PDO("mysql:host={$host};dbname={$db_name};charset=utf8", $username, $password);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $exception) {
                // Return null on failure instead of echoing to prevent breaking JSON responses
                error_log("Connection error: " . $exception->getMessage());
                return null;
            }
        }
        return self::$connection;
    }
}
