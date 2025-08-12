<?php
    session_start();
    include("connection.php");

    $mobile = $_POST['mobile']; 
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    $result = mysqli_query($con, "SELECT * FROM user WHERE mobile='$mobile' AND password='$password' AND role='$role' ");

    if (mysqli_num_rows($result)>0) {
        $userdata = mysqli_fetch_array($result);

        $groups = mysqli_query($con, "SELECT * FROM user WHERE role=2");
        $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);

        $_SESSION['userdata'] = $userdata;
        $_SESSION['groupsdata'] = $groupsdata;

        echo '<script>
					window.location.href="../Routes/dashboard.php";
				</script>';
    }
    else {
        echo '<script>
					alert("Invalid Credentials or User not found!!");
					window.location.href="../";
				</script>';
    }
?>