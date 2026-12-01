<?php
$pageTitle = "Home";
include "includes/db_connect.php";
include "includes/header.php";
?>


<div class="banner">
    <h2>Welcome to Rwandan Green Plate</h2>
    <p>Fresh food, friendly people and a warm place to eat.</p>
    <a href="reservation.php" class="button">Book a Table</a>
</div>

<main>
    <section>
        <h2>About Our Restaurant</h2>
        <p>Green Plate is a family restaurant in the city. We cook your meals
        every day using fresh ingredients from local markets. You can come for lunch,
        dinner or just a cold drink with friends.</p>
    </section>

    <section>
        <h2>Featured Meals</h2>
        <div class="cards">
        <?php
        // get 3 meals from the database
        $sql = "SELECT * FROM menu_items WHERE category = 'Main Course' LIMIT 3";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="card">
                <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['item_name']); ?>">
                <h3><?php echo htmlspecialchars($row['item_name']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <p class="price">$<?php echo $row['price']; ?></p>
            </div>
        <?php
        }
        ?>
        </div>
    </section>
</main>

<?php include "includes/footer.php"; ?>