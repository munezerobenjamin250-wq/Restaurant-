<?php
$pageTitle = "About Us";
include "includes/header.php";
?>

<main>
    <section>
        <h2>Our History</h2>
        <p>Green Plate started in 2025 as a small food stand with only four tables.
        People liked our food, so in early 2016 we moved to a bigger building in the city
        centre. Today we serve many customers every week.</p>
    </section>

    <section>
        <h2>Our Mission</h2>
        <p>To serve fresh and tasty food at a fair price, with good customer service.</p>

        <h2>Our Vision</h2>
        <p>To be the favourite family restaurant in our city.</p>
    </section>

    <section>
        <h2>Photos</h2>
        <div class="cards">
            <div class="card">
                <img src="images/dining.png" alt="Dining room">
                <p>Our dining room</p>
            </div>
            <div class="card">
                <img src="images/kitchen.png" alt="Kitchen">
                <p>Our kitchen</p>
            </div>
            <div class="card">
                <img src="images/outside.png" alt="Outside of the restaurant">
                <p>Our building</p>
            </div>
        </div>
    </section>

    <section>
        <h2>Our Services</h2>
        <ul>
            <li>Dine in</li>
            <li>Take away</li>
            <li>Table reservations</li>
            <li>Birthday parties and small events</li>
            <li>Outside catering</li>
        </ul>
    </section>

    <section>
        <h2>Opening Hours</h2>
        <table>
            <tr>
                <th>Day</th>
                <th>Hours</th>
            </tr>
            <tr>
                <td>Monday - Friday</td>
                <td>08:00 - 22:00</td>
            </tr>
            <tr>
                <td>Saturday</td>
                <td>09:00 - 23:00</td>
            </tr>
            <tr>
                <td>Sunday</td>
                <td>10:00 - 21:00</td>
            </tr>
        </table>
    </section>
</main>

<?php include "includes/footer.php"; ?>