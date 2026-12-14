<?php
$conn = mysqli_connect("localhost","root","","car_rental");

if(!$conn){
   die("Connection Failed");
}

include 'connect.php';

$sql="SELECT * FROM deals";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){
?>
<div class="deals__card">
   <img src="images/<?php echo $row['image']; ?>">
   <h3><?php echo $row['car_name']." ".$row['variant']; ?></h3>
   <p><?php echo $row['seats']; ?> peoples</p>
   <p><?php echo $row['transmission']; ?></p>
   <p><?php echo $row['fuel']; ?></p>
   <h2><?php echo $row['price_per_day']; ?> Rs/Per Day</h2>
</div>
<?php } ?>