<?php
// Q4: PHP script for handling inputs
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // 1. Required Field Check
    $fullname = isset($_POST['fullname']) ? $_POST['fullname'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $membership_type = isset($_POST['membership_type']) ? $_POST['membership_type'] : '';

    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password) || empty($gender) || empty($membership_type)) {
        $errors[] = "All fields are required.";
    }

    // 2. Email Validation
    // Validates format, allows specific characters, and ensures @ and . positions
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // 3. Password Confirmation
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Q4 - Error Messages: Display if there are validation failures
    if (!empty($errors)) {
        echo "<h3>Registration Failed:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color:red;'>$error</li>";
        }
        echo "</ul>";
        echo "<a href='studentID.php'>Go Back</a>";
    } else {
        // Q4 - Success Message and Billing Logic
        $price = 0;
        $display_bill = "";

        // Determine price based on the table provided
        if ($membership_type == "Free") {
            $price = 0;
            $display_bill = "You have registered with <b>Free Membership</b>.";
        } elseif ($membership_type == "Premium") {
            $price = 20;
            $display_bill = "You have registered with <b>Premium Membership</b> and total bill is 20 euros/month.";
        } elseif ($membership_type == "Unlimited") {
            $price = 30;
            $display_bill = "You have registered with <b>Unlimited Membership</b> and total bill is 30 euros/month.";
        }

        echo "<h3>Registration Successful!</h3>";
        echo "<p>$display_bill</p>";
        echo "<p>Check your email <b>\"$email\"</b> for more information.</p>";
    }
} else {
    // Redirect back if page is accessed directly without posting
    header("Location: studentID.php");
    exit();
}
?>
