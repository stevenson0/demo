<?php
session_start();

$username = "admin";
$password = "12345";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newusername = htmlspecialchars($_POST["Username"]);
    $newpassword = htmlspecialchars($_POST["password"]);
    
    if (empty($newusername) || empty($newpassword)) {
        $error = "please enter both username and password";
    }

    elseif($newusername === $username && $newpassword === $password) {
        $_SESSION['username'] = $newusername;
        $_SESSION['loggedin'] = true;

        $error = "Login successful ".$_SESSION["username"];
        header("location: demo.php");
        exit();
    } else {
        $error = "Invalid Username or password. ";
    }
}
?>
<?php
/*echo date("y.m.d"). '<br>';
date_default_timezone_set("america/new_york");
echo date("H.i.sa");*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="icon" type="image/x-icon" href="samtex.png">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div>
        <form class="box" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <div class="logo"><img src="samtex.png"></div>
            <h1>Login</h1>
            <?php if(isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
            <label for="Username"></label>
            <input class="boxname" type="text" id="username" name="Username" placeholder="User name">
            <label for="password"></label>
            <input class="boxname" type="password" id="password" name="password" placeholder="Password">
            <label><input type="checkbox" id="remember-me" name="remember-me">
            Remember me
            </label>
            <input class="button" type="submit" value="Login"><br>
        </form>
    </div>
</body>
</html>