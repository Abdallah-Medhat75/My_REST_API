<?php
    // Comments For Debugging
    // echo "https://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
    // echo "<pre>";
    //     print_r($createApiResonse);                
    // echo "</pre>";
    // echo isset($createApiResonse['add_success']) ? "Yes" : "No";   
    $createApiResonse = json_decode(file_get_contents("https://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}api/create.php"), true);
    if (isset($createApiResonse['add_success'])) {
        echo "<div id=data-added>{$createApiResonse['add_success']}</div>";
    }

    // Activate it if you will send to itself
    if (isset($_POST['user'])) {
        echo "<pre>";
            print_r($_POST['user']);
        echo "</pre>";
        foreach ($_POST['user'] as $userdata) {
            echo $userdata['name'] . "<br>";
            echo $userdata['country'] . "<br>";
            echo $userdata['gender'] . "<br><br>";
        }
    }


    if (isset($_SESSION['user_added'])) {
        echo "<div id=data-added>{$_SESSION['user_added']}</div>";
        unset($_SESSION['user_added']);
    }

    // Activate it if you will send to itself
    if (isset($_POST['user'])) {
        echo "<pre>";
            print_r($_POST['user']);
        echo "</pre>";
        foreach ($_POST['user'] as $userdata) {
            echo $userdata['name'] . "<br>";
            echo $userdata['country'] . "<br>";
            echo $userdata['gender'] . "<br><br>";
        }
    }

    // Debugging The Content Type
    if ($contentType == 'application/json') {
        echo json_encode(['json_success' => "The Content Type is $contentType and mostly from JavaScript"]);
        exit;
    } else {
        echo json_encode(['json_fail' => "The Content Type is $contentType, mostly from HTML form"]);
        exit;
    }