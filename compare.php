<?php
include 'includes/db.php';
include 'includes/header.php';

$mobiles = $conn->query("SELECT * FROM mobiles");
?>

<section class="compare-section">
    <h2>Compare Mobiles</h2>
    <form method="GET">
    <select name="mobile1">
        <?php 
        while($m = $mobiles->fetch_assoc()){
            $selected = (isset($_GET['mobile1']) && $_GET['mobile1']==$m['id']) ? 'selected' : '';
            echo "<option value='{$m['id']}' $selected>{$m['name']}</option>";
        } 
        ?>
    </select>
    
    <?php $mobiles->data_seek(0); ?>
    
    <select name="mobile2">
        <?php while($m = $mobiles->fetch_assoc()) echo "<option value='{$m['id']}'>{$m['name']}</option>"; ?>
    </select>
    
    <button type="submit">Compare</button>
</form>

    <?php
    if(isset($_GET['mobile1'], $_GET['mobile2'])){
        $id1 = $_GET['mobile1']; $id2 = $_GET['mobile2'];
        $m1 = $conn->query("SELECT m.*, s.* FROM mobiles m JOIN specifications s ON m.id=s.mobile_id WHERE m.id=$id1")->fetch_assoc();
        $m2 = $conn->query("SELECT m.*, s.* FROM mobiles m JOIN specifications s ON m.id=s.mobile_id WHERE m.id=$id2")->fetch_assoc();

        echo "<table class='compare-table'>
                <tr><th>Feature</th><th>{$m1['name']}</th><th>{$m2['name']}</th></tr>
                <tr><td>RAM</td><td>{$m1['ram']}</td><td>{$m2['ram']}</td></tr>
                <tr><td>Storage</td><td>{$m1['storage']}</td><td>{$m2['storage']}</td></tr>
                <tr><td>Battery</td><td>{$m1['battery']}</td><td>{$m2['battery']}</td></tr>
                <tr><td>Camera</td><td>{$m1['camera']}</td><td>{$m2['camera']}</td></tr>
                <tr><td>Display</td><td>{$m1['display']}</td><td>{$m2['display']}</td></tr>
                <tr><td>Processor</td><td>{$m1['processor']}</td><td>{$m2['processor']}</td></tr>
                <tr><td>OS</td><td>{$m1['os']}</td><td>{$m2['os']}</td></tr>
              </table>";
    }
    ?>
</section>

<?php include 'includes/footer.php'; ?>