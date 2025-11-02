<?php

function getDB()
{
    $path = __DIR__ . '/usuarios.db';

        

    $db = new SQLite3($path);
    $db->exec('CREATE TABLE IF NOT EXISTS usuarios (id INTEGER PRIMARY KEY AUTOINCREMENT, nombre TEXT NOT NULL, correo TEXT NOT NULL)');
    return $db;
}

?>
