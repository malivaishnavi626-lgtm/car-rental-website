<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$car_id = $_POST['car_id'];
$price = $_POST['price'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Page</title>
</head>
<body>

<h2>Payment Details</h2>

<form action="payment_process.php" method="POST">

    <input type="hidden" name="car_id" value="<?php echo $car_id; ?>">
    <input type="hidden" name="start_date" value="<?php echo $start_date; ?>">
    <input type="hidden" name="end_date" value="<?php echo $end_date; ?>">
    <input type="hidden" name="amount" value="<?php echo $price; ?>">

    <label>Card Holder Name:</label><br>
    <input type="text" name="card_name" required><br><br>

    <label>Card Number:</label><br>
    <input type="text" name="card_number" maxlength="16" required><br><br>

    <label>Expiry Date:</label><br>
    <input type="month" name="expiry" required><br><br>

    <label>CVV:</label><br>
    <input type="password" name="cvv" maxlength="3" required><br><br>

    <h3>Amount: ₹<?php echo $price; ?></h3>

    <button type="submit" name="pay">Pay Now</button>

</form>

</body>
</html>