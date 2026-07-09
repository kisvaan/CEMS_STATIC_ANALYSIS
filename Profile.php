<?php
include __DIR__ . '/Function_CEMS.php';

if(!isset($_SESSION['user_id'])){
    header("Location: Login.php");
    exit();
}

$user = GetUserById($_SESSION['user_id']);

$userRole = $user['role'];

if(empty($userRole)){
    $userRole = $user['category'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile - CEMS</title>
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
    <div class="container-fluid">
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
                    <a href="../PUBLIC/Index.php" class="nav-link">Browse Events</a>
                </li>
                <li class="nav-item">
                    <a href="Logout.php" class="nav-link text-warning">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <div class="col-lg-2 col-md-3 bg-dark min-vh-100 p-3">
            <h4 class="text-white fw-bold mb-1">CEMS</h4>
            <p class="text-white-50 small mb-4">Campus Event System</p>

            <div class="list-group list-group-flush">
                <a href="CEMS_HOMEPAGE.php" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="Profile.php" class="list-group-item list-group-item-action active">My Profile</a>
                <a href="EditProfile.php" class="list-group-item list-group-item-action">Edit Profile</a>
                <a href="../EVENTS/CreateEvent.php" class="list-group-item list-group-item-action">Create Event</a>
                <a href="../EVENTS/MyEvents.php" class="list-group-item list-group-item-action">My Events</a>
                <a href="../PARTICIPANTS/viewParticipants.php" class="list-group-item list-group-item-action">View Participants</a>
                <a href="../PUBLIC/Index.php" class="list-group-item list-group-item-action">Browse Events</a>
                <a href="Logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>

        <div class="col-lg-10 col-md-9 p-4">

            <div class="bg-primary text-white rounded-4 p-4 shadow-sm mb-4">
                <h1 class="fw-bold mb-1">My Profile</h1>
                <p class="mb-0">View your account information and personal details.</p>
            </div>

            <div class="card shadow border-0 rounded-4">

                <div class="card-body p-4 p-md-5">

                    <div class="d-flex align-items-center gap-4 mb-4">

                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                             style="width:90px; height:90px; font-size:36px;">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>

                        <div>
                            <h2 class="fw-bold mb-1"><?php echo clean($user['name']); ?></h2>
                            <p class="text-muted mb-2"><?php echo clean($userRole); ?> Account</p>
                            <span class="badge bg-success">Active User</span>
                        </div>

                    </div>

                    <hr>

                    <div class="row g-4 mt-2">

                        <div class="col-md-6">
                            <div class="card bg-light border-0 rounded-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">Name</h6>
                                    <p class="fw-semibold mb-0"><?php echo clean($user['name']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light border-0 rounded-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">Email</h6>
                                    <p class="fw-semibold mb-0"><?php echo clean($user['email']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light border-0 rounded-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">Phone</h6>
                                    <p class="fw-semibold mb-0"><?php echo clean($user['phone']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light border-0 rounded-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">Organization</h6>
                                    <p class="fw-semibold mb-0"><?php echo clean($user['organization']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light border-0 rounded-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">Category</h6>
                                    <p class="fw-semibold mb-0"><?php echo clean($user['category']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light border-0 rounded-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">Role</h6>
                                    <p class="fw-semibold mb-0"><?php echo clean($userRole); ?></p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">

                        <a href="EditProfile.php" class="btn btn-primary">
                            Edit Profile
                        </a>

                        <form action="ProcessCEMS.php" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?');">
                            <input type="hidden" name="user_id" value="<?php echo clean($user['user_id']); ?>">
                            <input type="submit" name="DeleteAccountButton" value="Delete Account" class="btn btn-danger">
                        </form>

                        <a href="CEMS_HOMEPAGE.php" class="btn btn-dark">
                            Back to Dashboard
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>