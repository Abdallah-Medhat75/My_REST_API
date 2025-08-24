<?php 
    session_start();
    if (!isset($_GET['id']) && !isset($_GET['ids'])) {
        http_response_code(400); // Bad Request;
        include('errors/400.html');
        die;
    }
    if (isset($_GET['id'])) {
        $updateLink = str_replace(basename(__FILE__), "api/read.php?id={$_GET['id']}", "https://{$_SERVER['HTTP_HOST']}{$_SERVER['SCRIPT_NAME']}");
        $updateArr = json_decode(file_get_contents($updateLink), true) ?? NULL;
    } else if (isset($_GET['ids'])) {
        $fetchDataLink = str_replace('edit.php', 'api/read.php', "https://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}");
        $updateArr = json_decode(file_get_contents($fetchDataLink), true) ?? NULL;
    }

    if (!isset($_GET['noRows'])) {
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/json',
                'content' => json_encode(['mainOffset_id' => $_GET['id']])
            ]
        ];
        $context = stream_context_create($options);
        $mainOffsetLink = str_replace(basename(__FILE__), 'api/update.php', "https://{$_SERVER['HTTP_HOST']}{$_SERVER['SCRIPT_NAME']}");
        $mainOffset = json_decode(file_get_contents($mainOffsetLink, false, $context), true)['mainOffset'];
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>POST Array Send</title>
        <link rel="stylesheet" href="assets/css/master.css">
    </head>
    <body data-http-host="<?php echo $_SERVER['HTTP_HOST']; ?>" data-script-name="<?php echo $_SERVER['SCRIPT_NAME']; ?>" data-file-name="<?php echo basename(__FILE__); ?>" data-main-offset="<?php echo $mainOffset ?? NULL; ?>">
        <?php
            if (isset($_SESSION['edit_success'])) {
                echo "<div id=data-added>{$_SESSION['edit_success']}</div>";
                unset($_SESSION['edit_success']);
            }
        ?>
        <h1>Multiple Submit Form</h1>
        <form action="api/update.php" method="POST">
            <div id="row-container">
                <?php foreach($updateArr as $singleUserData) { ?>
                    <div class="row-holder">
                        <input type="hidden" name="user[0][id]" placeholder="Enter Your Name" value="<?php echo $singleUserData['id'] ?>">
                        <input type="text" name="user[0][name]" placeholder="Enter Your Name" value="<?php echo $singleUserData['name'] ?>">
                        <input type="text" name="user[0][country]" placeholder="Enter Your Country" value="<?php echo $singleUserData['country'] ?>">
                        <input type="text" name="user[0][gender]" placeholder="Enter Your Gender" value="<?php echo $singleUserData['gender'] ?>">
                        <br><br>
                    </div>
                <?php } ?>
            </div>
            <?php if (!isset($_GET['noRows'])) { ?>
                <button type="button" id="add-more">More row</button>
            <?php } ?>
            <input type="submit" value="Send">
        </form>
        <script src="assets/js/update.js"></script>
    </body>
</html>