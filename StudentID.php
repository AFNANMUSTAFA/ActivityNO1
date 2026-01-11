<?php
// Afnan Mustafa AlShrihi 2149011075
//  Q2: Declare membership array
$membership = array('free', 'premium', 'unlimited');
//print_r($membership);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Membership Registration</title>
</head>
<body>

<h3>To register, Fill the following Membership Form :</h3>
<form action="output.php" method="post">
    <label>Full Name: </label>
    <input type="text" name="fullname"><br><br>

    <label>Email Address: </label>
    <input type="email" name="email"><br><br>

    <label>Password: </label>
    <input type="password" name="password"><br><br>

    <label>Confirm Password: </label>
    <input type="password" name="confirm_password"><br><br>

    <label>Gender: </label>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female<br><br>

    <label>Membership Type: </label>
    <select name="membership_type">

        // Q3 - Use membership array to fill select control
        <?php
        foreach ($membership as $type) {
            echo "<option value='$type'>$type</option>";
        }
        ?>
    </select>
    <br><br>
    <input type="submit" value="Submit">
</form>
</body>
</html>
