<?php require "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Projects</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="p-3 bg-dark text-white text-center">
    <a href="index.php" class="mx-2 text-white text-decoration-none">Home</a>
    <a href="about.php" class="mx-2 text-white text-decoration-none">About</a>
    <a href="projects.php" class="mx-2 text-white text-decoration-none">Projects</a>
    <a href="contact.php" class="mx-2 text-white text-decoration-none">Contact</a>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="mx-2 text-white text-decoration-none">Dashboard</a>
        <a href="edit_profile.php" class="mx-2 text-white text-decoration-none">Profile</a>
        <a href="logout.php" class="mx-2 text-white text-decoration-none">Logout</a>
    <?php else: ?>
        <a href="login.php" class="mx-2 text-white text-decoration-none">Login</a>
        <a href="register.php" class="mx-2 text-white text-decoration-none">Register</a>
    <?php endif; ?>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">My Projects</h2>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Project 1</h5>
                    <p class="card-text">Description of your first project. What technologies did you use?</p>
                    <a href="#" class="btn btn-primary btn-sm">View Demo</a>
                    <a href="#" class="btn btn-secondary btn-sm">GitHub</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Project 2</h5>
                    <p class="card-text">Description of your second project. What problem does it solve?</p>
                    <a href="#" class="btn btn-primary btn-sm">View Demo</a>
                    <a href="#" class="btn btn-secondary btn-sm">GitHub</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Project 3</h5>
                    <p class="card-text">Description of your third project. What did you learn?</p>
                    <a href="#" class="btn btn-primary btn-sm">View Demo</a>
                    <a href="#" class="btn btn-secondary btn-sm">GitHub</a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center p-4 bg-dark text-white mt-5">
    <p class="mb-0">&copy; 2026 Ak Portfolio. All rights reserved.</p>
</footer>

</body>
</html>
