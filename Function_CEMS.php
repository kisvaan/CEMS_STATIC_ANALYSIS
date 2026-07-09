<?php
session_start();

function dbConnect(){
    return mysqli_connect("localhost", "Boss", "Boss", "cems");
}

/* =========================
   CLEAN OUTPUT
========================= */

function clean($data){
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/* =========================
   FIX EMPTY USER ROLE
========================= */

function FixUserRoleIfEmpty($user_id){

    $con = dbConnect();

    $sql = "UPDATE users
            SET role = category
            WHERE user_id = '$user_id'
            AND (role IS NULL OR role = '')";

    mysqli_query($con, $sql);
}

/* =========================
   SIGN UP
========================= */

function SignUp($Recommend){

    $con = dbConnect();

    $Category = $_POST['Category'];
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Phone = $_POST['Phone'];
    $Organization = $_POST['Organization'];
    $Password = $_POST['Password'];

    $Role = $Category;

    $sql = "INSERT INTO users(category, name, email, phone, password, role, created_at, organization)
            VALUES('$Category', '$Name', '$Email', '$Phone', '$Password', '$Role', NOW(), '$Organization')";

    mysqli_query($con, $sql);

    $user_id = mysqli_insert_id($con);

    if(!empty($Recommend)){
        $sqlRecommend = "INSERT INTO user_event_recommend(user_id, name)
                         VALUES('$user_id', '$Recommend')";

        mysqli_query($con, $sqlRecommend);
    }
}

/* =========================
   LOGIN
========================= */

function Login(){

    $con = dbConnect();

    $Email = $_POST['Email'];
    $Password = $_POST['Password'];

    $sql = "SELECT * FROM users
            WHERE email = '$Email'
            AND password = '$Password'";

    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        FixUserRoleIfEmpty($row['user_id']);

        $role = $row['role'];

        if(empty($role)){
            $role = $row['category'];
        }

        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $role;

        $_SESSION['alert_type'] = "success";
        $_SESSION['alert_message'] = "Login successful. Welcome back, " . $row['name'] . ".";

        if(strtolower($role) == "admin"){
            header("Location: ../ADMIN/AdminDashboard.php");
            exit();
        }

        header("Location: CEMS_HOMEPAGE.php");
        exit();

    } else {

        $_SESSION['alert_type'] = "error";
        $_SESSION['alert_message'] = "Invalid email or password. Please try again.";

        header("Location: Login.php#login-section");
        exit();
    }
}

/* =========================
   GET USER BY ID
========================= */

function GetUserById($user_id){

    FixUserRoleIfEmpty($user_id);

    $con = dbConnect();

    $sql = "SELECT * FROM users
            WHERE user_id = '$user_id'";

    $result = mysqli_query($con, $sql);

    return mysqli_fetch_assoc($result);
}

/* =========================
   UPDATE PROFILE
========================= */

function UpdateProfile(){

    $con = dbConnect();

    $user_id = $_POST['user_id'];
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Phone = $_POST['Phone'];
    $Organization = $_POST['Organization'];

    $sql = "UPDATE users
            SET name = '$Name',
                email = '$Email',
                phone = '$Phone',
                organization = '$Organization'
            WHERE user_id = '$user_id'";

    mysqli_query($con, $sql);

    $_SESSION['name'] = $Name;
    $_SESSION['email'] = $Email;

    FixUserRoleIfEmpty($user_id);
}

/* =========================
   DELETE ACCOUNT
========================= */

function DeleteAccount(){

    $con = dbConnect();

    $user_id = $_POST['user_id'];

    $sql = "DELETE FROM users
            WHERE user_id = '$user_id'
            AND LOWER(role) != 'admin'";

    mysqli_query($con, $sql);

    session_destroy();

    session_start();

    $_SESSION['alert_type'] = "warning";
    $_SESSION['alert_message'] = "Your account has been deleted.";

    header("Location: ../PUBLIC/Index.php");
    exit();
}

/* =========================
   DASHBOARD COUNTS
========================= */

function GetUserTotalEvents($user_id){

    $con = dbConnect();

    $sql = "SELECT COUNT(*) AS total
            FROM events
            WHERE created_by = '$user_id'
            AND is_archived = 0";

    $result = mysqli_query($con, $sql);

    return mysqli_fetch_assoc($result)['total'];
}

function GetUserTotalRegistrations($user_id){

    $con = dbConnect();

    $sql = "SELECT COUNT(*) AS total
            FROM event_registrations
            WHERE user_id = '$user_id'";

    $result = mysqli_query($con, $sql);

    return mysqli_fetch_assoc($result)['total'];
}
?>