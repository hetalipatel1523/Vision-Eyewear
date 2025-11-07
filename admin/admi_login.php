<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="L&Rstyles.css">
</head>
<body>
    <div class="container">
    <div id="create-account-form" class="box">
    <?php
            require('connection.php');
            session_start();
            if (isset($_POST['admin_name'])) {
                $admin_name = stripslashes($_REQUEST['admin_name']);// removes backslashes
                $admin_name = mysqli_real_escape_string($conn, $admin_name);
                $admin_password = stripslashes($_REQUEST['admin_password']);
                $admin_password = mysqli_real_escape_string($conn, $admin_password);
                // Check user is exist in the database
                $query    = "SELECT * FROM `admin_login` WHERE admin_name='$admin_name'
                            AND admin_password='$admin_password'";
                $result = mysqli_query($conn, $query);
                $rows = mysqli_num_rows($result);
                if ($rows == 1) {
                    $_SESSION['admin_name'] = $admin_name;
                    header("Location: adminpanel.php");
                } else 
                {
                    echo "<div class='alert alert-danger'>
                        <h3>Incorrect Username/password.</h3><br/>
                        <p class='link'>Click here to <a href='admi_login.php'>tryagain.</a></p>
                        </div>";
                }
            } else 
            {

            }
        ?>
        <h2>Admin Login</h2>
      <form  method="post">
        <div class="form-group">
            <input type="text" placeholder="Enter name:" name="admin_name" class="form-control">
        </div>
        <br>
        <div class="form-group">
            <input type="password" placeholder="Enter Password:" name="admin_password" class="form-control">
        </div>
        <br>
        <div class="form-btn">
            <input type="submit" value="Login" name="login" class="btn btn-primary">
        </div>
      </form>
    </div>
</
</body>
</html>