<?php
session_start();

// ==================== SCHOOL CRUD OPERATIONS ====================

// CREATE - Add new school
if (isset($_POST['submit'])) {
    include_once 'connect.php';

    $code = $conn->real_escape_string($_POST['code']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);

    $sql = "INSERT INTO school (code, description, address)
            VALUES ('$code', '$description', '$address')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "School added successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
    
    $conn->close();
    header("Location: school.php");
    exit();
}

// DELETE - Remove school
if (isset($_POST['submit_delete_school'])) {
    include_once 'connect.php';
    
    $id = (int)$_POST['id'];

    $sql = "DELETE FROM school WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "School deleted successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    $conn->close();
    header("Location: school.php");
    exit();
}

// UPDATE - Edit school
if (isset($_POST['submit_update_school'])) {
    include_once 'connect.php';

    $code = $conn->real_escape_string($_POST['code']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);
    $id = (int)$_POST['id'];

    $sql = "UPDATE school SET
            code='$code',
            description='$description',
            address='$address'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "School updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating record: " . $conn->error;
    }
    
    $conn->close();
    header("Location: school.php");
    exit();
}

// ==================== STUDENT CRUD OPERATIONS ====================

// CREATE - Add new student with address and school
if (isset($_POST['submit_student'])) {
    include_once 'connect.php';
    
    // Start transaction para consistent yung data
    $conn->begin_transaction();
    
    try {
        // Insert address first (kung may laman)
        $address_id = NULL;
        $street = $conn->real_escape_string($_POST['street']);
        $brgy = $conn->real_escape_string($_POST['brgy']);
        $municipality = $conn->real_escape_string($_POST['municipality']);
        $province = $conn->real_escape_string($_POST['province']);
        
        // Only insert address if at least one field has value
        if (!empty($street) || !empty($brgy) || !empty($municipality) || !empty($province)) {
            $address_sql = "INSERT INTO address (street, brgy, municipality, province)
                           VALUES ('$street', '$brgy', '$municipality', '$province')";
            
            if ($conn->query($address_sql) === TRUE) {
                $address_id = $conn->insert_id;
            } else {
                throw new Exception("Error inserting address: " . $conn->error);
            }
        }
        
        // Insert student info
        $name = $conn->real_escape_string($_POST['name']);
        $birthdate = $conn->real_escape_string($_POST['bday']);
        $email = $conn->real_escape_string($_POST['email']);
        $cpnumber = $conn->real_escape_string($_POST['cpnum']);
        $school_id = !empty($_POST['school_id']) ? (int)$_POST['school_id'] : NULL;
        
        $sql = "INSERT INTO studinfo (name, birthdate, email, cpnumber, address_id, school_id)
                VALUES ('$name', '$birthdate', '$email', '$cpnumber', " . 
                ($address_id ? $address_id : "NULL") . ", " . 
                ($school_id ? $school_id : "NULL") . ")";

        if ($conn->query($sql) === TRUE) {
            $conn->commit();
            $_SESSION['message'] = "Student added successfully!";
        } else {
            throw new Exception("Error inserting student: " . $conn->error);
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = $e->getMessage();
    }
    
    $conn->close();
    header("Location: studinfo.php");
    exit();
}

// DELETE - Remove student
if (isset($_POST['submit_delete_student'])) {
    include_once 'connect.php';
    
    $id = (int)$_POST['id'];
    
    // Get address_id before deleting student
    $get_address = "SELECT address_id FROM studinfo WHERE id = $id";
    $result = $conn->query($get_address);
    $address_id = NULL;
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $address_id = $row['address_id'];
    }

    // Delete student
    $sql = "DELETE FROM studinfo WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        // Delete associated address if exists
        if ($address_id) {
            $conn->query("DELETE FROM address WHERE id = $address_id");
        }
        $_SESSION['message'] = "Student deleted successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    $conn->close();
    header("Location: studinfo.php");
    exit();
}

// UPDATE - Edit student
if (isset($_POST['submit_update_student'])) {
    include_once 'connect.php';
    
    $conn->begin_transaction();
    
    try {
        $id = (int)$_POST['id'];
        
        // Get current address_id
        $get_student = "SELECT address_id FROM studinfo WHERE id = $id";
        $result = $conn->query($get_student);
        $current_address_id = NULL;
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $current_address_id = $row['address_id'];
        }
        
        // Handle address update/insert
        $street = $conn->real_escape_string($_POST['street']);
        $brgy = $conn->real_escape_string($_POST['brgy']);
        $municipality = $conn->real_escape_string($_POST['municipality']);
        $province = $conn->real_escape_string($_POST['province']);
        
        $address_id = NULL;
        
        // If may laman yung address fields
        if (!empty($street) || !empty($brgy) || !empty($municipality) || !empty($province)) {
            if ($current_address_id) {
                // Update existing address
                $address_sql = "UPDATE address SET
                               street='$street',
                               brgy='$brgy',
                               municipality='$municipality',
                               province='$province'
                               WHERE id=$current_address_id";
                $conn->query($address_sql);
                $address_id = $current_address_id;
            } else {
                // Insert new address
                $address_sql = "INSERT INTO address (street, brgy, municipality, province)
                               VALUES ('$street', '$brgy', '$municipality', '$province')";
                if ($conn->query($address_sql) === TRUE) {
                    $address_id = $conn->insert_id;
                }
            }
        } else {
            // Kung walang laman, delete old address if exists
            if ($current_address_id) {
                $conn->query("DELETE FROM address WHERE id = $current_address_id");
            }
        }
        
        // Update student info
        $name = $conn->real_escape_string($_POST['name']);
        $birthdate = $conn->real_escape_string($_POST['bday']);
        $email = $conn->real_escape_string($_POST['email']);
        $cpnumber = $conn->real_escape_string($_POST['cpnum']);
        $school_id = !empty($_POST['school_id']) ? (int)$_POST['school_id'] : NULL;

        $sql = "UPDATE studinfo SET
                name='$name',
                birthdate='$birthdate',
                email='$email',
                cpnumber='$cpnumber',
                address_id=" . ($address_id ? $address_id : "NULL") . ",
                school_id=" . ($school_id ? $school_id : "NULL") . "
                WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            $conn->commit();
            $_SESSION['message'] = "Student updated successfully!";
        } else {
            throw new Exception("Error updating student: " . $conn->error);
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = $e->getMessage();
    }
    
    $conn->close();
    header("Location: studinfo.php");
    exit();
}
?>