<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Management</title>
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
            background-color: #2196F3;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h1, h2, p {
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
            background-color: #FF9800;
            color: white;
            border: none;
        }
        .search-box {
            text-align: center;
            margin: 20px;
        }
        input[type="text"], input[type="date"], input[type="submit"] {
            padding: 8px;
            margin: 5px;
        }
        input[type="text"] {
            width: 300px;
        }
    </style>
</head>
<body>
    <h1>Student Information Management System</h1>
    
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
    <h2>Add New Student</h2>
    <form action="process.php" method="post">
        <table border="1">
            <tr>
                <td><strong>Name</strong></td>
                <td><input type="text" name="name" placeholder="Enter Full Name" required></td>
            </tr>
            <tr>
                <td><strong>Birthdate</strong></td>
                <td><input type="date" name="bday" required></td>
            </tr>
            <tr>
                <td><strong>Email</strong></td>
                <td><input type="email" name="email" placeholder="Enter Email Address" required></td>
            </tr>
            <tr>
                <td><strong>CP Number</strong></td>
                <td><input type="text" name="cpnum" placeholder="Enter Contact Number" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input class="btn" onclick="return confirm('Are you sure you want to add this student?')" 
                           type="submit" name="submit_student" value="Add Student">
                </td>
            </tr>
        </table>
    </form>

    <!-- SEARCH FORM -->
    <div class="search-box">
        <h2>Search Students</h2>
        <form method="post" action="">
            <input type="text" name="search" placeholder="Search by name, email, or contact number" 
                   value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
            <input type="submit" name="submit_search_student" value="Search">
            <input type="submit" name="clear_search_student" value="Clear">
        </form>
    </div>

    <!-- READ - Display Students -->
    <h2>List of Students</h2>
    <?php 
    include_once 'connect.php';

    if (isset($_POST['submit_search_student']) && !empty($_POST['search'])) {
        $search = $conn->real_escape_string($_POST['search']);
        $sql = "SELECT * FROM studinfo
                WHERE name LIKE '%$search%'
                OR email LIKE '%$search%'
                OR cpnumber LIKE '%$search%'
                ORDER BY name ASC";
    } else {
        $sql = "SELECT * FROM studinfo ORDER BY name ASC";
    }

    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Birthdate</th>
            <th>Email</th>
            <th>CP Number</th>
            <th>Actions</th>
        </tr>";
        
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . htmlspecialchars($row['name']) . "</td>     
            <td>" . htmlspecialchars($row['birthdate']) . "</td>  
            <td>" . htmlspecialchars($row['email']) . "</td>  
            <td>" . htmlspecialchars($row['cpnumber']) . "</td>
            <td>
                <form method='post' action='update_student.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row['id'] . "' />
                    <input type='submit' class='btn btn-edit' value='Edit' />
                </form>
                
                <form method='post' action='process.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row['id'] . "' />
                    <input type='submit' class='btn btn-delete' name='submit_delete_student' value='Delete' 
                        onclick='return confirm(\"Are you sure you want to delete " . htmlspecialchars($row['name']) . "?\")' />
                </form>
            </td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No students found.</p>";
    }
    
    $conn->close();
    ?>

</body>
</html>