<?php
session_start();

$conn = new mysqli("localhost", "root", "", "car_rentaldb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$car_id = $_POST['car_id'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];

$card_name = $_POST['card_name'];
$card_number = $_POST['card_number'];
$expiry = $_POST['expiry'];

$amount = $_POST['amount'];


// Save payment
$conn->query("
INSERT INTO payments 
(user_id, car_id, card_name, card_number, expiry, amount)
VALUES
('$user_id', '$car_id', '$card_name', '$card_number', '$expiry', '$amount')
");


// Save booking
$conn->query("
INSERT INTO bookings (user_id, car_id, start_date, end_date)
VALUES ('$user_id', '$car_id', '$start_date', '$end_date')
");

echo "<h2>Payment Successful!</h2>";
echo "<a href='dashboard.php'>Go Back to Dashboard</a>";
?>