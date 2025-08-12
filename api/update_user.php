<?php
include("../api/connection.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM user WHERE id='$id'";
    $result = mysqli_query($con, $query);
    $user = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $role = $_POST['role'];

    $update = "UPDATE user SET name='$name', mobile='$mobile', address='$address', role='$role' WHERE id='$id'";
    if (mysqli_query($con, $update)) {
        echo '<script>
                alert("User updated successfully.");
                window.location.href="display_data.php";
              </script>';
    } else {
        echo '<script>
                alert("Update failed.");
              </script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
    <style>
        #headerSection{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
        }

        #headerSection h1 {
            margin: 0;
            flex-grow: 1;
            text-align: center;
            font-size: 1.5em;
            font-family: 'Courier New', Courier, monospace;
        }

        #backbtn1{
            background-color: #3498db;
            color: white;
            font-size: 15px;
            border: none;
            cursor: pointer;
            margin: 10px;
            padding: 5px;
            border-radius: 5px;
        }

        #backbtn1:hover{
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div id="headerSection">
        <a href="../api/display_data.php"><button id="backbtn1">Back</button></a>
        <h1>Update User</h1>
    </div>
    <div id="bodySection">
        <form action="" method="POST">
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br>
            <input type="number" name="mobile" value="<?php echo $user['mobile']; ?>" required><br>
            <input type="text" name="address" value="<?php echo $user['address']; ?>" required><br>
            <select name="role" required>
                <option value="1" <?php echo $user['role'] == 1 ? 'selected' : ''; ?>>Voter</option>
                <option value="2" <?php echo $user['role'] == 2 ? 'selected' : ''; ?>>Group</option>
            </select><br>
            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>
</html>
