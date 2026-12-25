<?php
session_start();

if (isset($_POST ['index'])) {

    $index = $_POST['index'];

    if (isset($_SESSION['contacts'][$index]))
         {
        unset($_SESSION['contacts'][$index]);
    }
}

header("Location: index.php");
exit;

?>