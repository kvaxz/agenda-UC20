<?php
const DB_HOST = 'localhost';
const DB_NOME = 'agenda_cultural';
const DB_USUARIO = 'root';
const DB_SENHA = '';

function conectar()
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_SENHA, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $erro) {
            http_response_code(500);
            exit('Não foi possível conectar ao banco de dados.');
        }
    }
    return $pdo;
}
