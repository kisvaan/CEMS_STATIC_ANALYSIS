<?php
include __DIR__ . '/Function_CEMS.php';

if(isset($_POST["SignUpButton"])){

    $Recommend = "";

    if(isset($_POST['Recommend'])){
        $Recommend = implode(",", $_POST['Recommend']);
    }

    SignUp($Recommend);

    $_SESSION['alert_type'] = "success";
    $_SESSION['alert_message'] = "Registration successful. Please login to continue.";

    header("Location: Login.php#login-section");
    exit();
}

if(isset($_POST["LoginButton"])){
    Login();
    exit();
}

if(isset($_POST["UpdateProfileButton"])){

    UpdateProfile();

    $_SESSION['alert_type'] = "success";
    $_SESSION['alert_message'] = "Your profile has been updated successfully.";

    header("Location: Profile.php");
    exit();
}

if(isset($_POST["DeleteAccountButton"])){

    $_SESSION['alert_type'] = "warning";
    $_SESSION['alert_message'] = "Your account has been deleted.";

    DeleteAccount();
    exit();
}

header("Location: Login.php");
exit();
?>