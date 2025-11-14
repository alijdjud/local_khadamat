<?php
session_start();
if (!isset($_SESSION['isallow'])) {
    header("location: login.php?error:sessionNotSet");
    exit();
} else {
    if ($_SESSION['isallow'] != true) {
        header("location: login.php?error:نام کاربری یا رمز عبور اشتباه است");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="login.php" method="post">
        <input type="hidden" name="btn_logout" value="logout">
        <button>logout</button>
    </form>
</body>

</html>