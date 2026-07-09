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

if(strtolower($userRole) == "admin"){
    header("Location: ../ADMIN/AdminDashboard.php");
    exit();
}

$totalEvents = GetUserTotalEvents($_SESSION['user_id']);
$totalRegistrations = GetUserTotalRegistrations($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>CEMS User Dashboard</title>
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
        <a class="navbar-brand fw-bold" href="CEMS_HOMEPAGE.php">CEMS Dashboard</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="dashboardNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="../PUBLIC/Index.php" class="nav-link">Browse Events</a>
                </li>
                <li class="nav-item">
                    <a href="Profile.php" class="nav-link">Profile</a>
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
            <h5 class="text-white fw-bold mb-4">CEMS Menu</h5>

            <div class="list-group list-group-flush">
                <a href="CEMS_HOMEPAGE.php" class="list-group-item list-group-item-action active">Dashboard</a>
                <a href="Profile.php" class="list-group-item list-group-item-action">My Profile</a>
                <a href="EditProfile.php" class="list-group-item list-group-item-action">Edit Profile</a>
                <a href="../EVENTS/CreateEvent.php" class="list-group-item list-group-item-action">Create Event</a>
                <a href="../EVENTS/MyEvents.php" class="list-group-item list-group-item-action">My Events</a>
                <a href="../PARTICIPANTS/viewParticipants.php" class="list-group-item list-group-item-action">View Participants</a>
                <a href="../FEEDBACK/MyFeedback.php" class="list-group-item list-group-item-action">Feedback & Rating</a>
                <a href="../NOTIFICATIONS/Notifications.php" class="list-group-item list-group-item-action">Notifications</a>
                <a href="../REPORTS/Reports.php" class="list-group-item list-group-item-action">Reports</a>
                <a href="../PUBLIC/Index.php" class="list-group-item list-group-item-action">Browse Events</a>
                <a href="Logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>

        <div class="col-lg-10 col-md-9 p-4">

            <div class="bg-primary text-white rounded-4 p-4 shadow-sm mb-4">
                <h1 class="fw-bold mb-1">Welcome, <?php echo clean($user['name']); ?></h1>
                <p class="mb-0">Manage your events, profile, registrations, feedback, and notifications.</p>
            </div>

            <div class="row g-4 mb-4">

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body text-center">
                            <h5 class="text-muted">Total Events</h5>
                            <h2 class="fw-bold text-primary"><?php echo $totalEvents; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body text-center">
                            <h5 class="text-muted">Total Registrations</h5>
                            <h2 class="fw-bold text-success"><?php echo $totalRegistrations; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body text-center">
                            <h5 class="text-muted">Account Role</h5>
                            <h2 class="fw-bold text-dark"><?php echo clean($userRole); ?></h2>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-white">
                    <h4 class="fw-bold mb-0">My Profile</h4>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Name:</strong>
                            <p class="text-muted mb-0"><?php echo clean($user['name']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Role:</strong>
                            <p class="text-muted mb-0"><?php echo clean($userRole); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Email:</strong>
                            <p class="text-muted mb-0"><?php echo clean($user['email']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Phone:</strong>
                            <p class="text-muted mb-0"><?php echo clean($user['phone']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Organization:</strong>
                            <p class="text-muted mb-0"><?php echo clean($user['organization']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Status:</strong>
                            <p class="mb-0">
                                <span class="badge bg-success">Active User</span>
                            </p>
                        </div>

                    </div>

                    <div class="mt-3">
                        <a href="../EVENTS/MyEvents.php" class="btn btn-primary">My Events</a>
                        <a href="../NOTIFICATIONS/Notifications.php" class="btn btn-info text-white">Notifications</a>
                        <a href="../PUBLIC/Index.php" class="btn btn-dark">Browse Events</a>
                    </div>

                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white">
                    <h4 class="fw-bold mb-0">Quick Access</h4>
                </div>

                <div class="card-body">
                    <div class="row g-4">

                        <div class="col-md-4">
                            <a href="../EVENTS/CreateEvent.php" class="text-decoration-none">
                                <div class="card h-100 border-0 bg-light shadow-sm rounded-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-dark">Create Event</h5>
                                        <p class="text-muted mb-0">Organize a new campus event.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="../EVENTS/MyEvents.php" class="text-decoration-none">
                                <div class="card h-100 border-0 bg-light shadow-sm rounded-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-dark">My Events</h5>
                                        <p class="text-muted mb-0">Manage created and registered events.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="../FEEDBACK/MyFeedback.php" class="text-decoration-none">
                                <div class="card h-100 border-0 bg-light shadow-sm rounded-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-dark">Feedback & Rating</h5>
                                        <p class="text-muted mb-0">Rate events you have joined.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="../NOTIFICATIONS/Notifications.php" class="text-decoration-none">
                                <div class="card h-100 border-0 bg-light shadow-sm rounded-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-dark">Notifications</h5>
                                        <p class="text-muted mb-0">View event updates and alerts.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="../REPORTS/Reports.php" class="text-decoration-none">
                                <div class="card h-100 border-0 bg-light shadow-sm rounded-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-dark">Reports</h5>
                                        <p class="text-muted mb-0">View your organizer analytics.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="../PUBLIC/Index.php" class="text-decoration-none">
                                <div class="card h-100 border-0 bg-light shadow-sm rounded-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-dark">Browse Events</h5>
                                        <p class="text-muted mb-0">Explore campus events.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>