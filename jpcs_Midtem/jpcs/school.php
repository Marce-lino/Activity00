<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 80%;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h1, p {
            text-align: center;
        }
        .message {
            text-align: center;
            padding: 10px;
            margin: 10px auto;
            width: 50%;
            border-radius: 5px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn {
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
        }
        .btn-delete {
            background-color: #f44336;
            color: white;
            border: none;
        }
        .btn-edit {
            background-color: #2196F3;
            color: white;
            border: none;
        }
        .search-box {
            text-align: center;
            margin: 20px;
        }
        input[type="text"], input[type="submit"] {
            padding: 8px;
            margin: 5px;
        }
    </style>
</head>
<body>
    <h1>School Management System</h1>
    
    <?php
    // Display messages
    if (isset($_SESSION['message'])) {
        echo "<div class='message success'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    if (isset($_SESSION['error'])) {
        echo "<div class='message error'>" . $_SESSION['error'] . "</div>";
        unset($_SESSION['error']);
    }
    ?>

    <!-- CREATE FORM -->
    <h2 style="text-align: center;">Add New School</h2>
    <form action="process.php" method="post">
        <table border="1">
            <tr>
                <td><strong>Code</strong></td>
                <td><input type="text" name="code" placeholder="Enter school code" required></td>
            </tr>
            <tr>
                <td><strong>Description</strong></td>
                <td><input type="text" name="description" placeholder="Enter school name" required></td>
            </tr>
            <tr>
                <td><strong>Address</strong></td>
                <td><input type="text" name="address" placeholder="Enter address" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input class="btn" onclick="return confirm('Are you sure you want to add this school?')" 
                           type="submit" name="submit" value="Add School" />
                </td>
            </tr>
        </table>
    </form>

    <!-- SEARCH FORM -->
    <div class="search-box">
        <h2>Search Schools</h2>
        <form method="post" action="">
            <input type="text" name="search" placeholder="Search by code, name, or address" 
                   value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
            <input type="submit" name="submit_search" value="Search">
            <input type="submit" name="clear_search" value="Clear">
        </form>
    </div>

    <!-- READ - Display Schools -->
    <h2 style="text-align: center;">List of Schools</h2>
    <?php
    include_once 'connect.php';

    if (isset($_POST['submit_search']) && !empty($_POST['search'])) {
        $search = $conn->real_escape_string($_POST['search']);
        $sql = "SELECT * FROM school
                WHERE code LIKE '%$search%'
                OR description LIKE '%$search%'
                OR address LIKE '%$search%'
                ORDER BY code ASC";
    } else {
        $sql = "SELECT * FROM school ORDER BY code ASC";
    }

    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Description</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>";
        
        while ($row = $res->fetch_object()) {
            echo "<tr>
            <td>" . $row->id . "</td>
            <td>" . htmlspecialchars($row->code) . "</td>
            <td>" . htmlspecialchars($row->description) . "</td>
            <td>" . htmlspecialchars($row->address) . "</td>
            <td>
                <form method='post' action='update_school.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row->id . "' />
                    <input type='submit' class='btn btn-edit' value='Edit' />
                </form>
                
                <form method='post' action='process.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row->id . "' />
                    <input type='submit' class='btn btn-delete' name='submit_delete_school' value='Delete' 
                        onclick='return confirm(\"Are you sure you want to delete " . htmlspecialchars($row->description) . "?\")' />
                </form>
            </td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No schools found.</p>";
    }
    
    $conn->close();
    ?>

</body>
</html>