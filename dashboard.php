<?php
session_start();
$conn = new mysqli("localhost", "root", "", "car_rentaldb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Logout logic
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.html");
    exit();
}

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Booking logic
if (isset($_POST['book'])) {

    $car_id = $_POST['car_id'];
    $user_id = $_SESSION['user_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Validate dates
    if ($start_date > $end_date) {
        echo "Invalid date selection!";
        exit();
    }

    // Check if car already booked in selected dates
    $check = $conn->query("
        SELECT * FROM bookings 
        WHERE car_id = '$car_id'
        AND (
            ('$start_date' BETWEEN start_date AND end_date)
            OR
            ('$end_date' BETWEEN start_date AND end_date)
            OR
            (start_date BETWEEN '$start_date' AND '$end_date')
        )
    ");

    if ($check->num_rows > 0) {
        echo "<p style='color:red;'>Car not available for selected dates!</p>";
    } else {

        // Insert booking
        $conn->query("
            INSERT INTO bookings (user_id, car_id, start_date, end_date)
            VALUES ('$user_id', '$car_id', '$start_date', '$end_date')
        ");

        header("Location: dashboard.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['email']; ?></h2>

<h3>Available Cars</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Car Name</th>
    <th>Price (per day)</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$sql = "SELECT * FROM car_rent";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['car_name']."</td>";
    echo "<td>".$row['price_per_day']."</td>";
    echo "<td>".$row['status']."</td>";

    if ($row['status'] == 'Available'){
        echo "<td>
<form method='POST' action='payment.php'>

    <input type='hidden' name='car_id' value='".$row['id']."'>
    <input type='hidden' name='price' value='".$row['price_per_day']."'>
    
    Start: <input type='date' name='start_date' required>
    End: <input type='date' name='end_date' required>

    <button type='submit'>Book</button>

</form>
</td>";

    } else {
        echo "<td>Not Available</td>";
    }

    echo "</tr>";
}
?>

</table>

<br><br>

<h3>My Bookings</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Car Name</th>
    <th>Date</th>
</tr>

<?php
$user_id = $_SESSION['user_id'];

$sql = "SELECT car_rent.car_name, bookings.start_date, bookings.end_date 
        FROM bookings 
        JOIN car_rent ON bookings.car_id = car_rent.id 
        WHERE bookings.user_id='$user_id'";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['car_name']."</td>";
   echo "<td>".$row['start_date']." to ".$row['end_date']."</td>";
    echo "</tr>";
}
?>

</table>

<br><br>

<a href="dashboard.php?logout=true">Logout</a>

</body>
</html>