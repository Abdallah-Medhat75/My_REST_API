<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Read</title>
        <link rel="stylesheet" href="assets/css/show.css">
    </head>
    <body data-http-host="<?php echo $_SERVER['HTTP_HOST']; ?>" data-script-name="<?php echo $_SERVER['SCRIPT_NAME']; ?>" data-file-name="<?php echo basename(__FILE__); ?>">
        <?php
            if (isset($_SESSION['delete_success'])) {
                echo "<div id=data-added>{$_SESSION['delete_success']}</div>";
                unset($_SESSION['delete_success']);
            }
        ?>
        <!-- <input type="checkbox"> -->
        <h1>Show Users From The Database</h1>
        <table>
            <thead>
                <tr>
                    <!-- <th>Check</th> -->
                    <th>#</th>
                    <th>Name</th>
                    <th>Country</th>
                    <th>Gender</th>
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $editLink = str_replace(basename(__FILE__), 'edit.php?noRows=1', "https://{$_SERVER['HTTP_HOST']}{$_SERVER['SCRIPT_NAME']}");
                    $readLink = str_replace(basename(__FILE__), 'api/read.php', "https://{$_SERVER['HTTP_HOST']}{$_SERVER['SCRIPT_NAME']}");

                    $readArr = json_decode(file_get_contents($readLink), true);
                    if (isset($readArr['empty'])) {
                        echo "<tr>{$readArr['empty']}</tr>";
                    } else {
                        foreach ($readArr as $userdata) {
                            $editLink .= "&ids[]={$userdata['id']}";
                            echo "
                                <tr>
                                    <td class=idHolders>{$userdata['id']}</td>
                                    <td>{$userdata['name']}</td>
                                    <td>{$userdata['country']}</td>
                                    <td>{$userdata['gender']}</td>
                                    <td>
                                        <a class='operation' class=operation href=edit.php?id={$userdata['id']}><i class='fa-solid fa-pen'></i>
                                        <a class='operation singleDeletor' data-username='" . $userdata['name'] . "' href=api/delete.php?id={$userdata['id']}><i class='fa-solid fa-trash-can'></i>
                                    </td>
                                </tr>
                            ";
                        }
                    } 
                ?>
            </tbody>
        </table>
        <div id="operations">
            <button>Delete Select</button>
            <button>Edit Select</button>
            <a id="deletor" href="<?php echo "https://{$_SERVER['HTTP_HOST']}/postArray/api_based/api/delete.php?deletAll=1"; ?>">Delete All</a>
            <a id="editor" href="<?php echo $editLink; ?>">Edit All</a>
        </div>
    </body>
    <script src="assets/js/show.js"></script>
    <script src="https://kit.fontawesome.com/ed80b4c56c.js" crossorigin="anonymous"></script>
</html>