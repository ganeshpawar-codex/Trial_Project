<?php

session_start();
//create empty contact array

if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

// add contact

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $mobile = $_POST['mobile'];

    if (!empty($name) && !empty($mobile)) {
        $_SESSION['contacts'][] = [
            "name" => $name,
            "mobile" => $mobile
        ];
    }

    header("location: index.php");
    exit;
}

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="contact.css">
</head>

<body>
    <div class="section">

        <h1>PHP CONTACT BOOK</h1>


        <form method="POST">
            <input type="text" name="name" placeholder="Enter name" required><br><br>

            <input type="text" name="mobile" placeholder="Enter mobile number" required><br><br>

            <button type="submit" name="add" class="b1"> add contact </button>
    

    </form>
    <hr>

    <h3>search contact</h3>
    <form method="GET">
        <input type="text" name="search" placeholder="search by name"
        value="<?php echo htmlspecialchars($search);?>">

        <button type="submit">search</button>

        <a href="index.php">show all</a>
    </form>

    <hr>

    <!--display contacts-->

    <h3>contact list</h3>
    <?php

    $found = false;

    foreach ($_SESSION['contacts'] as $key => $contact) {

        if (
            $search == "" ||
            stripos($contact['name'], $search) !== false
        ) {
            $found = true;
            echo "<div class='contact'>";
            echo "<h3>" . htmlspecialchars($contact['name']) . "</h3>";

            echo "<p>mobile: " . htmlspecialchars($contact['mobile']) . "</p>";

    ?>
            <form action="delete.php" method="POST">

                <input type="hidden" name="index" value="<?php echo $key;?>">

                <button type="submit" class="delete">
                    delete
                </button>
            </form>


        

    <?php

            echo "</div>";
        }
    }

    if (!$found) {
        echo "<p> no contacts found!</p>";
    }
    ?>
    </div>
</body>

</html>