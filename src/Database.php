<?php
class Database {
    public static function getConnection(): PDO {
        return new PDO(
            "mysql:host=db;dbname=sqli_lab;charset=utf8mb4",
            "sqli_user",
            "sqli_pass",
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }
}
