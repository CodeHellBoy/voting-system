<?php
include("connection.php");

$mobile = $_POST['mobile'];

$result = mysqli_query($con, "SELECT * FROM user WHERE mobile='$mobile'");

if (mysqli_num_rows($result) > 0) {
    // In a real application, you'd send an email or SMS with a reset link or code.
    echo '<script>
            alert("A reset link has been sent to your mobile.");
            window.location.href="../";
          </script>';
} else {
    echo '<script>
            alert("Mobile number not found.");
            window.location.href="../Routes/forgot_password.html";
          </script>';
}
?>
