<?php
include 'includes/db.php';
include 'includes/header.php';

// Get mobile ID safely
$mobile_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch mobile info
$mobile_result = $conn->query("SELECT m.*, b.name as brand_name FROM mobiles m JOIN brands b ON m.brand_id=b.id WHERE m.id=$mobile_id");
$mobile = $mobile_result->fetch_assoc();

if (!$mobile) {
    echo "<h2>Mobile not found!</h2>";
    exit;
}

// Fetch specs
$specs_result = $conn->query("SELECT * FROM specifications WHERE mobile_id=$mobile_id");
$specs = $specs_result->fetch_assoc();

// If specs are missing, fill defaults
if (!$specs) {
    $specs = [
        'ram' => 'N/A',
        'storage' => 'N/A',
        'battery' => 'N/A',
        'camera' => 'N/A',
        'display' => 'N/A',
        'processor' => 'N/A',
        'os' => 'N/A'
    ];
}
?>

<section class="mobile-detail">
    <div class="mobile-image">
        <img src="assets/images/mobile_photos/<?= htmlspecialchars($mobile['image']) ?>" alt="<?= htmlspecialchars($mobile['name']) ?>">
    </div>
    <div class="mobile-info">
        <h2><?= htmlspecialchars($mobile['brand_name'].' '.$mobile['name']) ?></h2>
        <p>Price: $<?= number_format($mobile['price'], 2) ?></p>
        <ul>
            <li>RAM: <?= htmlspecialchars($specs['ram']) ?></li>
            <li>Storage: <?= htmlspecialchars($specs['storage']) ?></li>
            <li>Battery: <?= htmlspecialchars($specs['battery']) ?></li>
            <li>Camera: <?= htmlspecialchars($specs['camera']) ?></li>
            <li>Display: <?= htmlspecialchars($specs['display']) ?></li>
            <li>Processor: <?= htmlspecialchars($specs['processor']) ?></li>
            <li>OS: <?= htmlspecialchars($specs['os']) ?></li>
        </ul>
       <a href="compare.php?mobile1=<?= $mobile['id'] ?>" class="btn">Compare This Mobile</a>
       <button onclick="addToCart(<?= $mobile['id'] ?>)">Add to Cart</button>
    </div>
</section>

<?php include 'includes/footer.php'; ?>