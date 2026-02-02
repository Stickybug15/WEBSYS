<?php
include 'server.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Register Form</h1>
        <form action="register.php" method="post">
            <div class="form-group mb-3">
                <label for="Username" class="form-label">Username:</label>
                <input type="text" class="form-control" id="Username" name="Username" placeholder="Enter Your Username" required>
            </div>
            <div class="form-group mb-3">
                <label for="Name" class="form-label">Name:</label>
                <input type="text" class="form-control" id="Name" name="Name"  placeholder="Enter Your Name"  required>
            </div>
            <div class="form-group mb-3">
                <label for="Password" class="form-label">Password:</label>
                <input type="Password" class="form-control" id="Password" name="Password" placeholder="Enter Your Password" required>
            </div>
            <button type="submit" class="btn btn-success"><a href="login.php"></a>Register</button>
            <button type = "submit" class="btn btn-danger" value="Cancel">Cancel</button>
        </form>
    </div>
</body>
</html>