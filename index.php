<?php 
$conn = mysqli_connect("localhost","root","","car_rental");

if(!$conn){
   die("Connection Failed");
}
include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Car Rental</title>
    <link rel="stylesheet" href="style.css"> <!-- Your existing CSS -->
</head>
<body>
    <!-- Your existing navbar code -->
    <nav>
        <h2>Car Rental</h2>
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#deals">Rental Deals</a>
        <a href="#why">Why Choose Us</a>
        <a href="#testimonials">Testimonials</a>
        <a href="register.php">Register</a>
    </nav>

    <!-- Your existing hero section with car image -->

    <!-- Rental Deals Section - Backend Code -->
    <section id="deals">
        <h2>Rental Deals</h2>
        <div class="deals_container">
            <?php
            $sql = "SELECT * FROM cars WHERE status = 'available'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)){
            ?>
                <div class="deals_card">
                    <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['car_name']; ?>">
                    <h3><?php echo $row['car_name'] . " " . $row['variant']; ?></h3>
                    <p><?php echo $row['seats']; ?> Seats</p>
                    <p><?php echo $row['transmission']; ?></p>
                    <p><?php echo $row['fuel']; ?></p>
                    <h2>₹<?php echo $row['price_per_day']; ?>/Day</h2>
                    <button>Rent Now</button>
                </div>
            <?php 
                }
            } else {
                echo "<p>No cars available right now</p>";
            }
            ?>
        </div>
    </section>
</body>
</html>
<?php mysqli_close($conn); ?>