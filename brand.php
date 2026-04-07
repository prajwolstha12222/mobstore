<?php
include 'includes/db.php';
include 'includes/header.php';

$brand_id = $_GET['id'];

$brand = $conn->query("SELECT * FROM brands WHERE id=$brand_id")->fetch_assoc();

$mobiles = $conn->query("SELECT * FROM mobiles WHERE brand_id=$brand_id");
?>

<section class="brand-page">

<h2><?php echo $brand['name']; ?> Phones</h2>

<div class="mobile-grid">

<?php
while($mobile = $mobiles->fetch_assoc()){
?>

<div class="mobile-card">

<img src="assets/images/mobile_photos/<?php echo $mobile['image']; ?>">

<h4><?php echo $mobile['name']; ?></h4>

<a href="mobile.php?id=<?php echo $mobile['id']; ?>" class="btn">View Details</a>

</div>

<?php } ?>

</div>

</section>

<?php include 'includes/footer.php'; ?>