<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School</title>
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
        th 
        {
            background-color: #f2f2f2;
        }
        h1
        {
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>School Information</h1>
    <form action="process.php" method="post">
    <table border="1">
            <tr>
                <td>Code</td>
                <td><input type="text" name="code" placeholder="Enter Code"></td>
            </tr>
            <tr>
                <td>Description</td>
                <td><input type="text" name="description" placeholder="Enter Description"></td>
            </tr>
            <tr>
                <td>Address</td>
                <td><input type="text" name="address" placeholder="Enter Address"></td>
            </tr>
            <tr>
                <td></td>
                <td><input onclick="return confirm('Are You Sure!?')" type="Submit" name="submit" value="Submit"></td>
            </tr>
    </table>
    </form>
    <?php 
            include_once 'connect.php';

            $sql = "SELECT * from school";
            $res = $conn->query($sql);
            if($res->num_rows > 0)
            {
                echo "<table border='1'>
                <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Address</th>
                </tr>";
            while($row = $res->fetch_assoc())
            {
                    echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . $row['code'] . "</td>     
                            <td>" . $row['description'] . "</td>  
                            <td>" . $row['address'] . "</td>  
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