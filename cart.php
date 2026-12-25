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

// Increase, decrease or remove product

if (isset($_POST['action']) && isset($_POST['id'])) {

    $id = $_POST['id'];
    $action = $_POST['action'];

    if (isset($products[$id]) && isset($_SESSION['cart'][$id])) {

        if ($action == "increase") {

            $_SESSION['cart'][$id]++;

        } elseif ($action == "decrease") {

            $_SESSION['cart'][$id]--;

            if ($_SESSION['cart'][$id] <= 0) {
                unset($_SESSION['cart'][$id]);
            }

        } elseif ($action == "remove") {

            unset($_SESSION['cart'][$id]);

        }

    }

    header("Location: cart.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>My Shopping Cart 🛒</h1>

<div class="cart-container">

<?php if (!empty($_SESSION['cart'])) { ?>

    <?php foreach ($_SESSION['cart'] as $id => $quantity) { ?>

        <?php if (isset($products[$id])) { ?>

            <?php
                $name = $products[$id]['name'];
                $price = $products[$id]['price'];
                $image = $products[$id]['image'];

                $subtotal = $price * $quantity;

                $total = $total + $subtotal;
            ?>

            <div class="cart-item">

                <img src="<?php echo $image; ?>"
                     alt="<?php echo $name; ?>">

                <div class="cart-details">

                    <h2><?php echo $name; ?></h2>

                    <p>Price: ₹<?php echo $price; ?></p>

                    <p>Quantity: <?php echo $quantity; ?></p>

                    <h3>
                        Subtotal: ₹<?php echo $subtotal; ?>
                    </h3>

                    <div class="quantity-buttons">

                        <form method="POST">

                            <input type="hidden" name="id"
                                   value="<?php echo $id; ?>">

                            <button type="submit"
                                    name="action"
                                    value="decrease">
                                -
                            </button>

                        </form>

                        <span><?php echo $quantity; ?></span>

                        <form method="POST">

                            <input type="hidden" name="id"
                                   value="<?php echo $id; ?>">

                            <button type="submit"
                                    name="action"
                                    value="increase">
                                +
                            </button>

                        </form>

                    </div>

                    <form method="POST">

                        <input type="hidden" name="id"
                               value="<?php echo $id; ?>">

                        <button type="submit"
                                name="action"
                                value="remove"
                                class="remove-btn">
                            Remove
                        </button>

                    </form>

                </div>

            </div>

        <?php } ?>

    <?php } ?>

    <div class="cart-total">

        <h2>Grand Total: ₹<?php echo $total; ?></h2>

    </div>

<?php } else { ?>

    <h2>Your Shopping Cart is Empty!</h2>

<?php } ?>

<a href="index.php" class="continue-btn">
    Continue Shopping
</a>

</div>

</body>
</html>