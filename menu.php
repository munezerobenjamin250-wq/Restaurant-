<?php
$pageTitle = "Our Menu";
include "includes/db_connect.php";
include "includes/header.php";
?>

<main>
    <h2>Our Menu</h2>

   
    <input type="text" id="searchBox" placeholder="Search for food..." onkeyup="searchMenu()">

    <div class="filters">
        <button class="active" onclick="filterMenu('All', this)">All</button>
        <button onclick="filterMenu('Starters', this)">Starters</button>
        <button onclick="filterMenu('Main Course', this)">Main Course</button>
        <button onclick="filterMenu('Desserts', this)">Desserts</button>
        <button onclick="filterMenu('Drinks', this)">Drinks</button>
    </div>

    <p id="noResult">No food found.</p>

    <?php
    
    $categories = array("Starters", "Main Course", "Desserts", "Drinks");

    foreach ($categories as $category) {
       
        $sql = "SELECT * FROM menu_items WHERE category = '$category'";
        $result = mysqli_query($conn, $sql);
    ?>
        <section class="menu-section">
            <h3><?php echo $category; ?></h3>
            <div class="cards">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="card menu-item" data-category="<?php echo htmlspecialchars($row['category']); ?>">
                    <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['item_name']); ?>">
                    <h4><?php echo htmlspecialchars($row['item_name']); ?></h4>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <p class="price">$<?php echo $row['price']; ?></p>
                </div>
            <?php } ?>
            </div>
        </section>
    <?php
    }
    ?>
</main>

<?php include "includes/footer.php"; ?>