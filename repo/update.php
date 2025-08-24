<?php
    session_start();
    header('Content-Type: application/json');
    header("Access-Control-Allow-Origin: *");
    include('../JsonError.php');

    $data = [];
    $isJson = NULL;
    $contentType = $_SERVER['CONTENT_TYPE'] ?? NULL;
    
    if ($contentType == 'application/json') {
        $isJson = true;
        if (array_key_exists('user', json_decode(file_get_contents('php://input'), true))) {
            $data = json_decode(file_get_contents('php://input'), true)['user'];
        }
    } else if ($contentType == 'application/x-www-form-urlencoded') {
        $isJson = false;
        $data = $_POST['user'];
    } else {
        $isJson = false;
    }

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        http_response_code(403); // Forbidden
        if (!$isJson) {
            include('../errors/403.html');
            die;
        }
        echo json_encode(['Error' => "The {$_SERVER['REQUEST_METHOD']} method is Not ALlowed, onlyl allowed method is POST"]);
        die;
    }
    include '../connect.php';

    $mainId = json_decode(file_get_contents('php://input'), true);
    if (array_key_exists('mainOffset_id', $mainId)) {
        $stmt = $db->prepare('SELECT COUNT(*) FROM users WHERE id < :id');
        $stmt->bindValue(':id', $mainId['mainOffset_id'], PDO::PARAM_INT);
        $stmt->execute();
        echo json_encode(['mainOffset' => $stmt->fetchColumn()]);
        exit;
    }
    
    $fetchAPIjson = json_decode(file_get_contents('php://input'), true);
    if ($fetchAPIjson !== NULL) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE id < :targeted_id");
        $stmt->bindValue(':targeted_id', $fetchAPIjson['edit_offset'], PDO::PARAM_INT);
        $stmt->execute();
        // + 1 Because I want to get the offset after it not the offset of it itself
        $counting = $stmt->fetchColumn();

        $stmt2 = $db->query('SELECT MAX(id) FROM users');
        $maxid = $stmt2->fetchColumn();

        $stmt3 = $db->query('SELECT MIN(id) FROM users');
        $firstid = $stmt3->fetchColumn();

        $data_querying = $db->prepare('SELECT * FROM users LIMIT 1 OFFSET :limitation');
        $data_querying->bindValue(':limitation', $counting, PDO::PARAM_INT);
        $data_querying->execute();
        $userdata = $data_querying->fetch();

        echo json_encode([
            'offset' => $counting,
            'maxid' => $maxid,
            'firstid' => $firstid,
            'userdata' => $userdata,
            'Content-Type' => $contentType
        ]);
        exit;
    }
    // echo "<pre>";
    //     foreach ($data as $userdata) {
    //         print_r($userdata);
    //     }
    // echo "</pre>";
    foreach ($data as $userdata) {
        $stmt = $db->prepare('UPDATE users SET name = :name, country = :country, gender = :gender WHERE id = :id');
        $stmt->bindValue(':name', $userdata['name'], PDO::PARAM_STR);
        $stmt->bindValue(':gender', $userdata['gender'], PDO::PARAM_STR);
        $stmt->bindValue(':country', $userdata['country'], PDO::PARAM_STR);
        $stmt->bindValue(':id', $userdata['id'], PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt) {
            $editSuccessMessage = ['edit_success' => 'The Data has been edited Successfully'];
            echo json_encode($editSuccessMessage);
            $_SESSION['edit_success'] = $editSuccessMessage['edit_success'];
        }
    }
    if (!$isJson) {
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit;
    }