<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Display Data</title>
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            text-align: left;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .search-box {
            width: 100%;
            max-width: 400px;
            margin: 20px auto;
            display: flex;
            justify-content: center;
        }
        .search-box input[type="text"] {
            padding: 10px;
            width: calc(100% - 60px);
            border: 1px solid #ccc;
            border-radius: 5px 0 0 5px;
        }
        .search-box button {
            padding: 10px;
            width: 60px;
            border: none;
            border-radius: 0 5px 5px 0;
            background-color: #3498db;
            color: white;
            cursor: pointer;
        }
        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .edit-btn {
            background-color: #f39c12;
            color: white;
        }
        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>
    <div id="headerSection">
        <a href="../Routes/dashboard.php"><button id="backbtn1">Back</button></a>
        <h1>Manage Users</h1>
    </div>
    <div class="search-box">
        <form action="" method="GET">
            <input type="text" name="search" placeholder="Search by name or mobile">
            <button type="submit">Search</button>
        </form>
    </div>
    <div id="bodySection">
        <table>
            <tr>
                <th>Name</th>
                <th>Mobile</th>
                <th>Address</th>
                <th>Role</th>
                <th>Status</th>
                <th>Votes</th>
                <th>Actions</th>
            </tr>
            <?php
                include("../api/connection.php");

                $search = isset($_GET['search']) ? $_GET['search'] : '';

                $query = "SELECT * FROM user WHERE name LIKE '%$search%' OR mobile LIKE '%$search%'";
                $result = mysqli_query($con, $query);

                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['mobile'] . "</td>";
                        echo "<td>" . $row['address'] . "</td>";
                        echo "<td>" . ($row['role'] == 1 ? 'Voter' : 'Group') . "</td>";
                        echo "<td>" . ($row['status'] == 0 ? 'Not Voted' : 'Voted') . "</td>";
                        echo "<td>" . $row['votes'] . "</td>";
                        echo "<td>
                                <a href='update_user.php?id=" . $row['id'] . "'><button class='action-btn edit-btn'>Edit</button></a>
                                <a href='delete_user.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'><button class='action-btn delete-btn'>Delete</button></a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No results found</td></tr>";
                }
            ?>
        </table>
    </div>
</body>
</html>
