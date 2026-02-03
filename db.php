<?php
    $MYSQL_ROOT_PASSWORD = "rootpassword";
    $MYSQL_DATABASE = "myapp_db";
    $MYSQL_USER = "myuser";
    $MYSQL_PASSWORD = "mypassword";

    // Connessione basilare con mysqli
    $conn = new mysqli("localhost", $MYSQL_USER, $MYSQL_PASSWORD, $MYSQL_DATABASE);

    // Verifica errori di connessione
    if ($conn->connect_error) {
        die("Connessione fallita: " . $conn->connect_error);
    }
?>