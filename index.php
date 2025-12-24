<?php include 'includes/header.php'; ?>

<section class="banner">
<?php
$banners = mysqli_query($conn,"select * from banners");
while($b=mysqli_fetch_assoc($banners)){
?>
<img src="assets/uploads/<?php echo $b['image']; ?>">
<?php } ?>
</section>

<section class="section">
<h2>Most Searched Cars</h2>
<div class="cars">
<?php
$cars = mysqli_query($conn,"select * from cars where type='popular'");
while($c=mysqli_fetch_assoc($cars)){
?>
<div class="car-card">
<img src="assets/uploads/<?php echo $c['image']; ?>">
<h4><?php echo $c['name']; ?></h4>
</div>
<?php } ?>
</div>
</section>

<section class="section">
<h2>Latest Cars</h2>
<div class="cars">
<?php
$cars = mysqli_query($conn,"select * from cars where type='latest'");
while($c=mysqli_fetch_assoc($cars)){
?>
<div class="car-card">
<img src="assets/uploads/<?php echo $c['image']; ?>">
<h4><?php echo $c['name']; ?></h4>
</div>
<?php } ?>
</div>
</section>

<section class="section">
<h2>Find Your Car</h2>
<form method="post" action="submit.php" class="form">
<input type="text" name="name" placeholder="Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<input type="email" name="email" placeholder="Email" required>
<textarea name="address" placeholder="Address"></textarea>

<div class="checkboxes">
<label><input type="checkbox" name="cars[]" value="Hatchback"> Hatchback</label>
<label><input type="checkbox" name="cars[]" value="Sedan"> Sedan</label>
<label><input type="checkbox" name="cars[]" value="SUV"> SUV</label>
</div>

<button type="submit">Submit</button>
</form>
</section>

<?php include 'includes/footer.php'; ?>
