<?php

function getConnectionConfig(): array
{
    return [
        "database" => [
            "test" => [
                "url" => "mysql:host=localhost:3306;dbname=db_kuncoro_test",
                "username" => "root",
                "password" => "ganteng123",

            ],
            "prod" => [
                "url" => "mysql:host=localhost:3306;dbname=db_kuncoro",
                "username" => "root",
                "password" => "ganteng123",
            ],
            
        ]
    ];
}