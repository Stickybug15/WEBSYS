<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <?php
        include 'config.php';
        $result = mysqli_query($db_config, "SELECT * FROM tbl_users");


if (isset($_POST['Submit'])) {
    $Username = $_POST['Username'];
    $Name = $_POST['Name'];
    $Password = $_POST['Password'];

    if (empty($Username) || empty($Name) || empty($Password)) {
        echo "All fields are required.";
    } else {
        $query = "INSERT INTO tbl_users (Username, Name, Password) VALUES ('$Username', '$Name', '$Password')";
        $result = mysqli_query($db_config, $query);
        if ($result) {
            echo "Registration successful.";
        } else {
            $sql = "INSERT INTO tbl_users (Username, Name, Password) VALUES ('$Username', '$Name', '$Password')";
            mysqli_query($db_config, $sql);
            header("Location: index.php");
        }
    }
}
?>
<body>
    
</body>
</html>
