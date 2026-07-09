<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>CEMS Login</title>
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
        <a class="navbar-brand fw-bold" href="../PUBLIC/Index.php">CEMS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#cemsNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="cemsNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="../PUBLIC/Index.php" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#signup-section" class="nav-link">Register</a>
                </li>
                <li class="nav-item">
                    <a href="#login-section" class="nav-link active">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5" id="login-section">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <h2 class="text-center fw-bold mb-2">Login</h2>
                    <p class="text-center text-muted mb-4">Access your CEMS account</p>

                    <form action="ProcessCEMS.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="Email" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="Password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <input type="submit" name="LoginButton" value="Login" class="btn btn-dark btn-lg">
                        </div>

                    </form>

                    <p class="text-center mt-4 mb-0">
                        Don't have an account?
                        <a href="#signup-section" class="fw-semibold">Register here</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

<div class="container py-5" id="signup-section">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <h2 class="text-center fw-bold mb-2">Create New Account</h2>
                    <p class="text-center text-muted mb-4">Register as student, staff, or public user</p>

                    <form action="ProcessCEMS.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="Category" class="form-select" required>
                                <option value="student">Student</option>
                                <option value="staff">Staff</option>
                                <option value="public">Public</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="Name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="Email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="Phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Organization</label>
                            <input type="text" name="Organization" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="Password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <input type="submit" name="SignUpButton" value="Register" class="btn btn-primary btn-lg">
                        </div>

                    </form>

                    <p class="text-center mt-4 mb-0">
                        Already have an account?
                        <a href="#login-section" class="fw-semibold">Login here</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    © 2026 Campus Event Management System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>