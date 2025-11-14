<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style\style.css">
</head>



<body>
    <div>
        <div id="div_form">
            <form action="" method="post">
                <input class="focus" id="in_user" type="text" name="userName" placeholder="نام کاربری">
                <input class="focus" id="in_pass" type="password" name="passWord" placeholder="پسورد">
                <input class="focus" id="btn_submit" type="submit" name="Submit_login" value="ورود">
                <?php
                if(isset($error_F)){
                    echo "<span class='span_error'>".htmlspecialchars($error_F)."</span>";
                }
                ?>
                <button id="btn_signup" onclick="btn_signup()">ثبت نام</button>
            </form>
        </div>
    </div>
</body>

</html>
<?php
if (isset($_POST['userName']) && isset($_POST['passWord'])) {
    if ($_POST['userName'] != "" && $_POST['passWord'] != "") {
        if ($_POST['userName'] != "" && $_POST['passWord'] != "") {
            $user = $_POST['userName'];
            $pass = $_POST['passWord'];
            if ($user == "admin" && $pass == "1234") {
                session_start();
                $_SESSION['isallow'] = true;
                header("location: index.php");
                exit();
            } else { 
                $error_F = "نام کاربری یا رمز عبور اشتباه است";
            }
        }

    } else {
        $error_F = "لطفا فیلد هارا پر کنید";
    }

}
if (isset($_POST['btn_logout']) && $_POST['btn_logout'] == "logout") {
    session_start();
    session_unset();
    session_destroy();
}



?>