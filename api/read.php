<?php
    header('Content-Type: application/json');
    header("Access-Control-Allow-Origin: *");
    include('../JsonError.php');

    if ($_SERVER['REQUEST_METHOD'] != 'GET') {
        echo json_encode(['Error' => "The {$_SERVER['REQUEST_METHOD']} method, is not Allowed, only Allowed method is GET"]);
        die;
    }

    include '../connect.php';
    if (isset($_GET['id'])) {
        $stmt = $db->prepare('SELECT * FROM users WHERE id = :num');
        $stmt->bindValue(':num', $_GET['id'], PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetchAll();
        echo json_encode($row);
        exit;
    }

    if (isset($_GET['ids'])) { // The Ids Sent As An Array
        $users = [];
        foreach ($_GET['ids'] as $id) {
            $stmt = $db->prepare('SELECT * FROM users WHERE id = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $users[] = $stmt->fetch();
        }
        echo json_encode($users);
        exit;
    }
    $stmt = $db->query('SELECT * FROM users');
    $userdata = $stmt->fetchAll();
    if ($userdata == []) {
        echo json_encode(['empty' => "There's no data found in the database"]);
        exit;
    }
    echo json_encode($userdata);