<?php
include __DIR__ . '/Function_CEMS.php';

if(!isset($_SESSION['user_id'])){
    header("Location: Login.php");
    exit();
}

$user = GetUserById($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Profile - CEMS</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5.3.0 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Your Custom CSS -->
    <link rel="stylesheet" href="../CSS/style.css?v=<?php echo time(); ?>">
</head>

<body class="bg-light">

<?php include __DIR__ . '/../INCLUDES/Alert.php'; ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="CEMS_HOMEPAGE.php">CEMS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#profileNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="profileNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="CEMS_HOMEPAGE.php" class="nav-link">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="Profile.php" class="nav-link">My Profile</a>
                </li>
                <li class="nav-item">
                    <a href="EditProfile.php" class="nav-link active">Edit Profile</a>
                </li>
                <li class="nav-item">
                    <a href="Logout.php" class="nav-link text-warning">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card shadow border-0 rounded-4">

                <div class="card-header bg-primary text-white rounded-top-4 p-4">
                    <h3 class="fw-bold mb-1">Edit Profile</h3>
                    <p class="mb-0">Update your personal account information</p>
                </div>

                <div class="card-body p-4 p-md-5">

                    <form action="ProcessCEMS.php" method="POST">

                        <input type="hidden" name="user_id" value="<?php echo clean($user['user_id']); ?>">

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="Name" value="<?php echo clean($user['name']); ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="Email" value="<?php echo clean($user['email']); ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="Phone" value="<?php echo clean($user['phone']); ?>" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Organization</label>
                            <input type="text" name="Organization" value="<?php echo clean($user['organization']); ?>" class="form-control" required>
                        </div>

                        <div class="d-flex gap-2">
                            <input type="submit" name="UpdateProfileButton" value="Update Profile" class="btn btn-primary">
                            <a href="Profile.php" class="btn btn-dark">Cancel</a>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>