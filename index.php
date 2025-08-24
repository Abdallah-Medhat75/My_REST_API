<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>POST Array Send</title>
        <link rel="stylesheet" href="assets/css/master.css">
    </head>
    <body data-http-host="<?php echo $_SERVER['HTTP_HOST']; ?>" data-request-uri="<?php echo $_SERVER['REQUEST_URI']; ?>">
        <?php
            if (isset($_SESSION['user_added'])) {
                echo "<div id=data-added>{$_SESSION['user_added']}</div>";
                unset($_SESSION['user_added']);
            }
        ?>
        <h1>Multiple Submit Form</h1>
        <form action="api/create.php" method="POST">
            <div id="row-container">
                <div class="row-holder">
                    <input type="text" name="user[0][name]" placeholder="Enter Your Name" value="Abdallah">
                    <input type="text" name="user[0][country]" placeholder="Enter Your Country" value="Egypt">
                    <input type="text" name="user[0][gender]" placeholder="Enter Your Gender" value="Male">
                    <br><br>
                </div>
            </div>
            <button type="button" id="add-more">More row</button>
            <input type="submit" value="Send">
        </form>
        <script src="assets/js/main.js"></script>
    </body>
</html>