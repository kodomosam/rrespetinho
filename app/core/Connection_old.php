<?php

class Connection
{
    private static $instance;

    public static function getInstance()
    {
        if (!self::$instance) {
            self::$instance = new PDO(
                "mysql:host=localhost;dbname=castingc_rrespetinhoPROD;charset=utf8",
                "castingc_rrespetinho",
                "#86Sjjuxn86sjjuxn",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }

        return self::$instance;
    }
}

