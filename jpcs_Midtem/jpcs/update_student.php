<?php
session_start();
include_once 'connect.php';

// Get student data with address and school
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $sql = "SELECT s.*, 
                   a.street, a.brgy, a.municipality, a.province
            FROM studinfo s
            LEFT JOIN address a ON s.address_id = a.id
            WHERE s.id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $student = $result->fetch_object();
    } else {
        $_SESSION['error'] = "Student not found!";
        header("Location: studinfo.php");
        exit();
    }
} else {
    header("Location: studinfo.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link rel="stylesheet" href="https://unpkg.com/boltcss/bolt.min.css">
</head>
<body>
    <h1>Update Student Information</h1>
    
    <form action="process.php" method="post">
        <input type="hidden" name="id" value="<?php echo $student->id; ?>">
        
        <table border="1">
            <tr>
                <th colspan="2">Edit Student Details</th>
            </tr>
            <tr>
                <td><strong>Name</strong></td>
                <td>
                    <input type="text" name="name" 
                           value="<?php echo htmlspecialchars($student->name); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>Birthdate</strong></td>
                <td>
                    <input type="date" name="bday" 
                           value="<?php echo htmlspecialchars($student->birthdate); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>Email</strong></td>
                <td>
                    <input type="email" name="email" 
                           value="<?php echo htmlspecialchars($student->email); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>CP Number</strong></td>
                <td>
                    <input type="text" name="cpnum" 
                           value="<?php echo htmlspecialchars($student->cpnumber); ?>" 
                           required>
                </td>
            </tr>
            <!-- Address Fields -->
            <tr>
                <td><strong>Street</strong></td>
                <td>
                    <input type="text" name="street" 
                           value="<?php echo htmlspecialchars(isset($student->street) ? $student->street : ''); ?>" 
                           placeholder="Enter Street">
                </td>
            </tr>
            <tr>
                <td><strong>Barangay</strong></td>
                <td>
                    <input type="text" name="brgy" 
                           value="<?php echo htmlspecialchars(isset($student->brgy) ? $student->brgy : ''); ?>" 
                           placeholder="Enter Barangay">
                </td>
            </tr>
            <tr>
                <td><strong>Municipality</strong></td>
                <td>
                    <input type="text" name="municipality" 
                           value="<?php echo htmlspecialchars(isset($student->municipality) ? $student->municipality : ''); ?>" 
                           placeholder="Enter Municipality">
                </td>
            </tr>
            <tr>
                <td><strong>Province</strong></td>
                <td>
                    <input type="text" name="province" 
                           value="<?php echo htmlspecialchars(isset($student->province) ? $student->province : ''); ?>" 
                           placeholder="Enter Province">
                </td>
            </tr>
            <!-- School Dropdown -->
            <tr>
                <td><strong>School</strong></td>
                <td>
                    <select name="school_id" required>
                        <option value="">-- Select School --</option>
                        <?php
                        $school_sql = "SELECT id, code, description FROM school ORDER BY description ASC";
                        $school_result = $conn->query($school_sql);
                        while ($school = $school_result->fetch_assoc()) {
                            $selected = ($student->school_id == $school['id']) ? 'selected' : '';
                            echo "<option value='" . $school['id'] . "' $selected>" . 
                                 htmlspecialchars($school['code']) . " - " . 
                                 htmlspecialchars($school['description']) . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
        </table>
        
        <div class="button-container">
            <input class="btn btn-update" type="submit" name="submit_update_student" value="Update Student" 
                   onclick="return confirm('Are you sure you want to update this student?')">
            <button class="btn btn-cancel" type="button" 
                    onclick="window.location.href='studinfo.php'">Cancel</button>
        </div>
    </form>

</body>
</html>
<?php
$conn->close();
?>