<?php   
        if (isset($_POST['submit'])) 
        {
            include_once 'connect.php';

            $code = $_POST['code'];
            $description = $_POST['description'];
            $address = $_POST['address'];

            $sql = "INSERT INTO school (code, description, address)
                    VALUES ('$code', '$description', '$address')";

            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            $conn->close();

            header("Location: school.php");
            exit();
        }
    ?>