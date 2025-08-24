<?php

    $dsn = "mysql:host=localhost; dbname=postarray; charset=utf8mb4";
    $user = 'root';
    $password = '';

    $db = new PDO($dsn, $user, $password);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);