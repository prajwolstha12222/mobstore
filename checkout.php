<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch cart items
$cart_items = [];
$total_amount = 0;

$res = $conn->query("
    SELECT c.quantity, m.name, m.price, m.image
    FROM cart c
    JOIN mobiles m ON c.mobile_id = m.id
    WHERE c.user_id = $user_id
");

while($row = $res->fetch_assoc()){
    $cart_items[] = $row;
    $total_amount += $row['price'] * $row['quantity'];
}

// Handle order submission
$message = '';
if(isset($_POST['place_order'])){
    if(empty($cart_items)){
        $message = "Your cart is empty.";
    } else {
        // Insert order into orders table
        $stmt = $conn->prepare("INSERT INTO orders(user_id, total_amount, status) VALUES(?,?,?)");
        $status = 'Pending';
        $stmt->bind_param("ids", $user_id, $total_amount, $status);
        $stmt->execute();

        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id = $user_id");

        $message = "Order placed successfully!";
        $cart_items = [];
        $total_amount = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.checkout-container { max-width: 900px; margin: 50px auto; display: flex; gap: 20px; }
.cart-summary { flex: 2; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
.order-form { flex: 1; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
.cart-item { display: flex; gap: 15px; margin-bottom: 15px; }
.cart-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 6px; }
.cart-item-info { flex: 1; }
button.place-order { width: 100%; padding: 12px; background: #1db954; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
button.place-order:hover { background: #169944; }
</style>
</head>
<body>
<h2 style="text-align:center;">Checkout</h2>
<?php if($message) echo "<p style='text-align:center;color:green;font-weight:bold;'>$message</p>"; ?>
<div class="checkout-container">
    <div class="cart-summary">
        <h3>Your Cart</h3>
        <?php if(empty($cart_items)): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
            <?php foreach($cart_items as $item): ?>
                <div class="cart-item">
                    <img src="assets/images/mobile_photos/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                    <div class="cart-item-info">
                        <strong><?= $item['name'] ?></strong><br>
                        Price: $<?= $item['price'] ?><br>
                        Quantity: <?= $item['quantity'] ?><br>
                        Subtotal: $<?= number_format($item['price'] * $item['quantity'],2) ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <hr>
            <p><strong>Total: $<?= number_format($total_amount,2) ?></strong></p>
        <?php endif; ?>
    </div>

    <div class="order-form">
        <h3>Shipping Info</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" value="<?= htmlspecialchars($user_name) ?>" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <textarea name="address" placeholder="Address" rows="4" required></textarea><br><br>
            <input type="text" name="phone" placeholder="Phone Number" required><br><br>
            <button type="submit" name="place_order" class="place-order">Place Order</button>
        </form>
    </div>
</div>
</body>
</html>