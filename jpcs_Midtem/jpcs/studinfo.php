<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Management</title>
    <link rel="stylesheet" href="https://unpkg.com/boltcss/bolt.min.css">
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
    
    // Connect to database ONCE at the top
    include_once 'connect.php';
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
            <!-- NEW: Address Fields -->
            <tr>
                <td><strong>Street</strong></td>
                <td><input type="text" name="street" placeholder="Enter Street"></td>
            </tr>
            <tr>
                <td><strong>Barangay</strong></td>
                <td><input type="text" name="brgy" placeholder="Enter Barangay"></td>
            </tr>
            <tr>
                <td><strong>Municipality</strong></td>
                <td><input type="text" name="municipality" placeholder="Enter Municipality"></td>
            </tr>
            <tr>
                <td><strong>Province</strong></td>
                <td><input type="text" name="province" placeholder="Enter Province"></td>
            </tr>
            <!-- NEW: School Dropdown -->
            <tr>
                <td><strong>School</strong></td>
                <td>
                    <select name="school_id" required>
                        <option value="">-- Select School --</option>
                        <?php
                        // Get schools for dropdown (connection is already open)
                        $school_sql = "SELECT id, code, description FROM school ORDER BY description ASC";
                        $school_result = $conn->query($school_sql);
                        
                        if ($school_result && $school_result->num_rows > 0) {
                            while ($school = $school_result->fetch_assoc()) {
                                echo "<option value='" . $school['id'] . "'>" . 
                                     htmlspecialchars($school['code']) . " - " . 
                                     htmlspecialchars($school['description']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </td>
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
    // Use the same connection - DON'T include connect.php again
    if (isset($_POST['submit_search_student']) && !empty($_POST['search'])) {
        $search = $conn->real_escape_string($_POST['search']);
        $sql = "SELECT s.*, 
                       a.street, a.brgy, a.municipality, a.province,
                       sc.code as school_code, sc.description as school_name
                FROM studinfo s
                LEFT JOIN address a ON s.address_id = a.id
                LEFT JOIN school sc ON s.school_id = sc.id
                WHERE s.name LIKE '%$search%'
                OR s.email LIKE '%$search%'
                OR s.cpnumber LIKE '%$search%'
                ORDER BY s.name ASC";
    } else {
        $sql = "SELECT s.*, 
                       a.street, a.brgy, a.municipality, a.province,
                       sc.code as school_code, sc.description as school_name
                FROM studinfo s
                LEFT JOIN address a ON s.address_id = a.id
                LEFT JOIN school sc ON s.school_id = sc.id
                ORDER BY s.name ASC";
    }

    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {
        echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Birthdate</th>
            <th>Email</th>
            <th>CP Number</th>
            <th>Address</th>
            <th>School</th>
            <th>Actions</th>
        </tr>";
        
        while ($row = $res->fetch_assoc()) {
            // Build address string
            $address_parts = array_filter([
                $row['street'],
                $row['brgy'],
                $row['municipality'],
                $row['province']
            ]);
            $address = !empty($address_parts) ? implode(', ', $address_parts) : 'N/A';
            
            // Build school string
            $school = $row['school_code'] ? 
                     htmlspecialchars($row['school_code']) . " - " . htmlspecialchars($row['school_name']) : 
                     'N/A';
            
            echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . htmlspecialchars($row['name']) . "</td>     
            <td>" . htmlspecialchars($row['birthdate']) . "</td>    
            <td>" . htmlspecialchars($row['email']) . "</td>  
            <td>" . htmlspecialchars($row['cpnumber']) . "</td>
            <td>" . htmlspecialchars($address) . "</td>
            <td>" . $school . "</td>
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
    
    // Close connection once lang sa dulo
    $conn->close();
    ?>

</body>
</html>