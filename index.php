<?php 
include 'includes/db.php';
include 'includes/header.php'; 
?>

<section class="hero">
    <div class="hero-content">
        <h1>Discover & Compare Your Favorite Mobiles</h1>
        <p>Find specs, prices, and compare different brands in one place.</p>

        <!-- Live Search -->
        <input type="text" id="searchBox" placeholder="Search phones...">
        <div id="suggestions" class="search-suggestions"></div>
    </div>
</section>

<section class="brands" id="brands">
    <h2>Top Brands</h2>
    <div class="brand-grid">
    <?php
        $result = $conn->query("SELECT * FROM brands");
        while($brand = $result->fetch_assoc()){
            echo '<a href="brand.php?id='.$brand['id'].'" class="brand-card">';
            echo '<img src="assets/images/brand_logo/'.$brand['logo'].'" alt="'.$brand['name'].'">';
            echo '</a>';
        }
    ?>
    </div>
</section>

<section class="mobiles" id="mobiles">
    <h2>Latest Mobiles</h2>
    <div class="mobile-grid" id="mobile-grid">
    <?php
        $mobiles = $conn->query("SELECT m.*, b.name as brand_name FROM mobiles m JOIN brands b ON m.brand_id=b.id ORDER BY RAND() LIMIT 5");
        while($mobile = $mobiles->fetch_assoc()){
            echo '<div class="mobile-card">';
            echo '<img src="assets/images/mobile_photos/'.$mobile['image'].'" alt="'.$mobile['name'].'">';
            echo '<h4>'.$mobile['brand_name'].' '.$mobile['name'].'</h4>';
            echo '<p>Price: $'.$mobile['price'].'</p>';

            // View details and compare button
            echo '<a href="mobile.php?id='.$mobile['id'].'" class="btn">View Details</a> ';
            echo '<a href="compare.php?mobile1='.$mobile['id'].'" class="btn compare-btn">Compare</a>';

            echo '</div>';
        }
    ?>
    </div>
</section>

<!-- Recommended Phones Section -->
<section class="recommended">
    <h2>Recommended For You</h2>
    <div class="mobile-grid">
    <?php
        // Example: recommended by price <= 700 and ram >= 8GB
        $result = $conn->query("
            SELECT m.*, b.name as brand_name 
            FROM mobiles m 
            JOIN brands b ON m.brand_id=b.id 
            WHERE price <= 700 AND CAST(REPLACE(ram,'GB','') AS UNSIGNED) >= 8
            ORDER BY price DESC LIMIT 5
        ");

        while($m = $result->fetch_assoc()){
            echo '<div class="mobile-card">';
            echo '<img src="assets/images/mobile_photos/'.$m['image'].'" alt="'.$m['name'].'">';
            echo '<h4>'.$m['brand_name'].' '.$m['name'].'</h4>';
            echo '<p>Price: $'.$m['price'].'</p>';
            echo '<a href="mobile.php?id='.$m['id'].'" class="btn">View Details</a>';
            echo '<a href="compare.php?mobile1='.$m['id'].'" class="btn compare-btn">Compare</a>';
            echo '</div>';
        }
    ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- Live Search JS -->
<script>
const searchBox = document.getElementById('searchBox');
const suggestions = document.getElementById('suggestions');

searchBox.addEventListener('input', async () => {
    let q = searchBox.value;
    if(q.length < 1){
        suggestions.innerHTML = '';
        return;
    }

    const res = await fetch(`api/search.api.php?q=${q}`);
    const data = await res.json();

    suggestions.innerHTML = data.map(item => 
        `<div class="suggestion-item" onclick="window.location='mobile.php?id=${item.id}'">${item.name}</div>`
    ).join('');
});
</script>

<style>
/* Simple style for live search suggestions */
.search-suggestions {
    background: #f16969;
    border: 1px solid #ccc;
    max-height: 250px;
    overflow-y: auto;
    position: absolute;
    width: 300px;
    z-index: 1000;
}
.suggestion-item {
    padding: 10px;
    cursor: pointer;
}
.suggestion-item:hover {
    background: #f1f1f1;
}
</style>