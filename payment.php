<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate payment processing
    $card_number = $_POST['card_number'];
    $expiry = $_POST['expiry'];
    $cvv = $_POST['cvv'];
    
    // Basic validation
    if (strlen($card_number) === 16 && strlen($cvv) === 3) {
        $message = "Payment successful! Order confirmed.";
    } else {
        $message = "Payment failed. Please check your card details.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment - ShopEasy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="form-container">
        <h2>Payment</h2>
        <?php if (isset($message)) echo "<p>$message</p>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Card Number:</label>
                <input type="text" name="card_number" placeholder="1234 5678 9012 3456" required>
            </div>
            <div class="form-group">
                <label>Expiry Date:</label>
                <input type="text" name="expiry" placeholder="MM/YY" required>
            </div>
            <div class="form-group">
                <label>CVV:</label>
                <input type="text" name="cvv" placeholder="123" required>
            </div>
            <button type="submit" class="btn">Pay Now</button>
        </form>
    </div>
</body>
</html>
