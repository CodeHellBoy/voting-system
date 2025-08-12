<?php
include("../api/connection.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete = "DELETE FROM user WHERE id='$id'";
    if (mysqli_query($con, $delete)) {
        echo '<script>
                alert("User deleted successfully.");
                window.location.href="display_data.php";
              </script>';
    } else {
        echo '<script>
                alert("Delete failed.");
                window.location.href="display_data.php";
              </script>';
    }
}
?>
