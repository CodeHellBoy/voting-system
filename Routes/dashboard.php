<?php
    session_start();

    if (!isset($_SESSION['userdata'])) {
        header("location: ../");
    }

    $userdata = $_SESSION['userdata'];
    $groupsdata = $_SESSION['groupsdata'];

    if ($_SESSION['userdata']['status']==0) {
        $status = '<b style="color:red">Not Voted</b>';
    }
    else{
        $status = '<b style="color:green">Voted</b>';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Dashboard</title>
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

        #profile{
            background-color: white;
            padding: 20px;
            width: 30%;
            float: left;
        }

        #group{
            background-color: white;
            width: 60%;
            padding: 20px;
            float: right;
        }

        #voted{
            background-color: green;
        }

        img{
            display: block;
            margin: auto;
        }

        #gdata img{
            float: right;
        }
    </style>
</head>
<body>
    <div id="mainSection">
        <div id="headerSection">
            <a href="../"><button id="backbtn">Back</button></a>
            <h1>Online Voting System</h1>
            <a href="../api/display_data.php"><button id="datadispbtn">Display</button></a>
            <a href="logout.php"><button id="logoutbtn">Logout</button></a>
        </div>
        <hr>
        <div id="mainpanel">            
            <div id="profile">
                <img src="../uploads/<?php echo $userdata['photo'] ?>" height="100" width="100"><br>
                <b>Name : </b><?php echo $userdata['name']?><br><br>
                <b>Mobile : </b><?php echo $userdata['mobile']?><br><br>
                <b>Address : </b><?php echo $userdata['address']?><br><br>
                <b>Status : </b><?php echo $status?><br><br>
            </div>
            <div id="group">
                <?php
                    if($_SESSION['groupsdata']){
                        for ($i=0; $i<count($groupsdata) ; $i++) { 
                            ?>
                            <div id="gdata">
                                <img src="../uploads/<?php echo $groupsdata[$i]['photo'] ?>" height="100" width="100"><br>
                                <b>Group Name : </b><?php echo $groupsdata[$i]['name']?><br><br>
                                <b>Votes : </b><?php echo $groupsdata[$i]['votes']?><br><br> 
                                <form action="../api/vote.php" method="post">
                                    <input type="hidden" name="gvotes" value="<?php echo $groupsdata[$i]['votes'] ?>">
                                    <input type="hidden" name="gid" value="<?php echo $groupsdata[$i]['id'] ?>">
                                    <?php
                                        if($_SESSION['userdata']['status']==0){
                                            ?>
                                            <input type="submit" name="votebtn" value="vote" id="votebtn">
                                            <?php
                                        }
                                        else{
                                            ?>
                                            <button disabled type="button" name="votebtn" value="voted" id="voted">Voted</button>
                                            <?php
                                        }
                                    ?>
                                </form>
                            </div>
                            <hr>
                            <?php
                        }
                    }
                    else{
    
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>