<?php
    $con = mysqli_connect("localhost", "root", "", "VotingSystem");
    
    if (!$con) {
        die("Connection to this database failed due to " . mysqli_connect_error());
    }
?>