<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Info</title>
       <style>
        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 50%;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h1
        {
            text-align: center;
        }
        
    </style>
</head>
<body>

<h1>Students Information</h1>
<form action="process.php" method="post">
<table border="1">
        <tr>
            <td>Name</td>
            <td><input type="text" name="name" placeholder="Enter Name"></td>
        </tr>
        <tr>
            <td>Birthdate</td>
            <td><input type="date" name="bday"></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="text" name="email" placeholder="Enter Email"></td>
        </tr>
        <tr>
            <td>Cp Number</td>
            <td><input type="text" name="cpnum" placeholder="Enter CP NO."></td>
        </tr>
        <tr>
            <td></td>
            <td><input onclick="return confirm('Are You Sure!?')" type="Submit" name="submit" value="Submit"></td>
        </tr>
</table>
    </form>
    <?php 
        include_once 'connect.php';

        $sql = "Select * from studinfo";
        $res = $conn->query($sql);
        if($res->num_rows > 0)
        {
            echo "<table border='1'>
            <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Birthdate</th>
                    <th>Email</th>
                    <th>CP Number</th>
            </tr>";
        while($row = $res->fetch_assoc())
        {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['name'] . "</td>     
                        <td>" . $row['birthdate'] . "</td>  
                        <td>" . $row['email'] . "</td>  
                        <td>" . $row['cpnumber'] . "</td>  
                      </tr>";
        }
                echo"</table>";
        }
        else
        {
                echo"0 result";
        }
    ?>

</body>
</html>