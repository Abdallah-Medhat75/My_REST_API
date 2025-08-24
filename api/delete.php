<?php
    session_start();
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    include '../JsonError.php';

    $data = [];
    $isJson = NULL;
    $contentType = $_SERVER['CONTENT_TYPE'] ?? NULL;
    if ($contentType == 'application/json') {
        $isJson = true;
        $jsonInput = json_decode(file_get_contents('php://input'), true);
        if (array_key_exists('user', $jsonInput)) {
            $data = $jsonInput['user'];
        }
    } else if ($contentType == 'application/x-www-form-urlencoded') {
        $isJson = false;
        if (array_key_exists('user', $_POST['user'])) {
            $data = $_POST['user'];
        }
    }

    if ($_SERVER['REQUEST_METHOD'] != 'GET') {
        http_response_code(403); // Forbidden
        if (!$isJson) {
            header('Content-Type: text/html');
            include '../errors/403.html';
            die;
        }
        echo json_encode(['Error' => "The {$_SERVER['REQUEST_METHOD']} method is not allowd, only allowed method is GET"]);
        die;
    }
    include '../connect.php';
    if (isset($_GET['deletAll']) && $_GET['deleteAll'] == 1) {
        $stmt = $db->query('DELETE FROM users');
        $deleteMessage = ['rows' => "The Number Of Rows Deleted Are: {$stmt->rowCount()}"];
        $_SESSION['delete_success'] = $deleteMessage['rows'];
        echo json_encode($deleteMessage);
    }
    if (isset($_GET['id'])) {
        $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->bindValue(':id', $_GET['id'], PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->rowCount() == 0) {
            http_response_code(404); // Not Found
            if (!$isJson) {
                header('Content-Type: text/html');
                include '../errors/404.html';
                die;
            }
            echo json_encode(['Error' => 'The id is not in the database, no data deleted']);
            die;
        }
        $deleteMessage = ['delete_success' => 'The Userdata Has been Deleted Successfully from the database'];
        echo json_encode($deleteMessage);
        $_SESSION['delete_success'] = $deleteMessage['delete_success'];
    }
    if (isset($_GET['ids'])) {
        $rows = 0;
        foreach ($_GET['ids'] as $id) {
            $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $rows += $stmt->rowCount();
        }
        $deleteMessage = ['rows' => "The Number Of Rows Deleted Are: $rows"];
        echo json_encode($deleteMessage);
        $_SESSION['delete_success'] = $deleteMessage['rows'];
    }
    if (!$isJson) {
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit;
    }
