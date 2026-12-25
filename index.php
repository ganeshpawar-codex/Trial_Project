<?php
session_start();

$products = [
    1 => [
        "name" => "Headphones",
        "price" => 1200,
        "image" => "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
    ],
    2 => [
        "name" => "Watch",
        "price" => 800,
        "image" => "https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
    ],
    3 => [
        "name" => "Shoes",
        "price" => 1500,
        "image" => "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500"
    ],
    4 => [
        "name" => "Bag",
        "price" => 900,
        "image" => "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500"
    ]
];

if (isset($_POST['add_to_cart'])) {

    $id = $_POST['product_id'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }

}


if (isset($_POST['action'], $_POST['product_id'])) {

    $id = (int) $_POST['product_id'];
    $action = $_POST['action'];

    if (isset($products[$id])) {

        if ($action == "add" || $action == "increase") {
            $_SESSION['cart'][$id] =
                ($_SESSION['cart'][$id] ?? 0) + 1;
        }

        if ($action == "decrease" && isset($_SESSION['cart'][$id])) {

            $_SESSION['cart'][$id]--;

            if ($_SESSION['cart'][$id] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Mini Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>My Shopping Store</h1>

    <div class="products">

        <?php foreach ($products as $id => $product) { ?>

            <div class="product">

                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">

                <h2><?php echo $product['name']; ?></h2>

                <p>Price: ₹<?php echo $product['price']; ?></p>

                <?php if (isset($_SESSION['cart'][$id])) { ?>

    <div class="quantity-controls">

        <form method="POST">
            <input type="hidden" name="product_id"
                   value="<?php echo $id; ?>">

            <button type="submit" name="action"
                    value="decrease">−</button>
        </form>

        <span><?php echo $_SESSION['cart'][$id]; ?></span>

        <form method="POST">
            <input type="hidden" name="product_id"
                   value="<?php echo $id; ?>">

            <button type="submit" name="action"
                    value="increase">+</button>
        </form>

    </div>

<?php } else { ?>

    <form method="POST">
        <input type="hidden" name="product_id"
               value="<?php echo $id; ?>">

        <button type="submit" name="action" value="add">
            Add to Cart
        </button>
    </form>

<?php } ?>

            </div>

        <?php } ?>

    </div>

    <a href="cart.php">View Shopping Cart</a>

</body>
</html>