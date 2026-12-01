<?php
$pageTitle = "Contact Us";
include "includes/db_connect.php";

$name = $email = $subject = $message = "";
$errors = array();
$success = "";

if (isset($_GET['success'])) {
    $success = "Thank you! Your message has been sent.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    
    if ($name == "" || strlen($name) > 100) {
        $errors[] = "Please enter your name.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = "Please enter a valid email address.";
    }
    if ($subject == "" || strlen($subject) > 150) {
        $errors[] = "Please enter a subject.";
    }
    if (strlen($message) < 10) {
        $errors[] = "Your message must be at least 10 characters.";
    }

    if (count($errors) == 0) {
        $sql = "INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: contact.php?success=1");
            exit();
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}

include "includes/header.php";
?>

<main>
    <h2>Contact Us</h2>

    <section>
        <p><strong>Address:</strong> KN 456, Kigali City</p>
        <p><strong>Telephone:</strong> +250 799 546 999</p>
        <p><strong>Email:</strong> <a href="mailto:info@rwgreenplate.gmail">info@rwgreenplate.gmail.com</a></p>
    </section>

    <h2>Send Us a Message</h2>

    <?php if ($success != "") { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <div class="error">
            <?php foreach ($errors as $error) { echo "<p>$error</p>"; } ?>
        </div>
    <?php } ?>

    <div id="jsError" class="error hidden"></div>

    <form method="post" action="contact.php" id="contactForm" onsubmit="return checkContact()" novalidate>
        <label for="customer_name">Your Name</label>
        <input type="text" name="customer_name" id="customer_name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>">

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" maxlength="100" value="<?php echo htmlspecialchars($email); ?>">

        <label for="subject">Subject</label>
        <input type="text" name="subject" id="subject" maxlength="150" value="<?php echo htmlspecialchars($subject); ?>">

        <label for="message">Message</label>
        <textarea name="message" id="message" rows="5"><?php echo htmlspecialchars($message); ?></textarea>
        <p id="counter">0 characters</p>

        <button type="submit">Send Message</button>
    </form>
</main>

<?php include "includes/footer.php"; ?>