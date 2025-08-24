<?php
    session_start();
    header('Content-Type: application/json');
    header("Access-Control-Allow-Origin: *");
    include('../JsonError.php');

    $data = [];
    $isJson = NULL;
    $contentType = $_SERVER['CONTENT_TYPE'] ?? NULL;

    if ($contentType == 'application/json') {
        $data = json_decode(file_get_contents('php://input'), true)['user'];
        $isJson = true;
    } else if ($contentType == 'application/x-www-form-urlencoded') {
        $data = $_POST['user'];
        $isJson = false;
    } else {
        $isJson = false;
    }

    if ($_SERVER['REQUEST_METHOD'] != "POST") {
        http_response_code(403); // Method Not Allowed
        if (!$isJson) {
            // For Normal Forms, Shows the error Page, Better UX, changing the Content-Type to become able to display the page itself
            header('Content-Type: text/html');
            include('../errors/403.html');
            die;
        }
        // For Normal JSON requests
        echo json_encode(['Error' => "The {$_SERVER['REQUEST_METHOD']} method is not allowed, only Allowed Method is POST"]);
        die;
    }

    include '../connect.php';
    $added = false;
    if ($data != []) {
        foreach ($data as $userdata) {
            $stmt = $db->prepare('INSERT INTO users(name, country, gender) VALUES (?, ?, ?)');
            $stmt->execute([
                $userdata['name'], 
                $userdata['country'], 
                $userdata['gender']
            ]);
            $added = $stmt ? true : false;
        }
    }
    if ($added) {
        $successArray = ['add_success' => 'The Data Has Been Added To The Database Successfully'];
        echo json_encode($successArray);
        // This For Normal Web Form, not ajax or modern ways that doesn't reload the page
        $_SESSION['user_added'] = $successArray['add_success'];
    } else {
        echo json_encode(['add_fail' => 'Something Went Wrong While Adding Data']);
    }
    // Redirect to the main page that send the request via the form
    if (!$isJson) {
        header("Location: ../index.php");
        exit;
    }