<?php
$pageTitle = "Reservation";
include "includes/db_connect.php";

$name = $email = $phone = $date = $time = $guests = "";
$errors = array();
$success = "";


if (isset($_GET['success'])) {
    $success = "Thank you! Your reservation has been saved.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $date = $_POST['reservation_date'];
    $time = $_POST['reservation_time'];
    $guests = $_POST['guests'];

   
    if ($name == "" || strlen($name) > 100) {
        $errors[] = "Please enter your full name.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!preg_match("/^[0-9+ ]{7,20}$/", $phone)) {
        $errors[] = "Please enter a valid phone number.";
    }
    if ($date == "" || $date < date("Y-m-d")) {
        $errors[] = "Please choose today or a future date.";
    }
    if ($time == "") {
        $errors[] = "Please choose a time.";
    }
    if ($guests < 1 || $guests > 20) {
        $errors[] = "Number of guests must be between 1 and 20.";
    }

   
    if (count($errors) == 0) {
       
        $sql = "INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssi", $name, $email, $phone, $date, $time, $guests);

        if (mysqli_stmt_execute($stmt)) {
            
            header("Location: reservation.php?success=1");
            exit();
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}

include "includes/header.php";
?>

<main>
    <h2>Table Reservation</h2>
    <p>Fill in the form below to book a table.</p>

    <?php if ($success != "") { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <div class="error">
            <?php foreach ($errors as $error) { echo "<p>$error</p>"; } ?>
        </div>
    <?php } ?>

    
    <div id="jsError" class="error hidden"></div>

    <form method="post" action="reservation.php" id="reservationForm" onsubmit="return checkReservation()" novalidate>
        <label for="customer_name">Full Name</label>
        <input type="text" name="customer_name" id="customer_name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>">

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" maxlength="100" value="<?php echo htmlspecialchars($email); ?>">

        <label for="phone">Telephone Number</label>
        <input type="tel" name="phone" id="phone" maxlength="20" value="<?php echo htmlspecialchars($phone); ?>">

        <label for="reservation_date">Date</label>
        <input type="date" name="reservation_date" id="reservation_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($date); ?>">

        <label for="reservation_time">Time</label>
        <input type="time" name="reservation_time" id="reservation_time" value="<?php echo htmlspecialchars($time); ?>">

        <label for="guests">Number of Guests</label>
        <input type="number" name="guests" id="guests" min="1" max="20" value="<?php echo htmlspecialchars($guests); ?>">

        <button type="submit">Reserve Table</button>
    </form>
</main>

<?php include "includes/footer.php"; ?>