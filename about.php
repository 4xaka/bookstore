<?php require "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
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
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h2>About Me</h2>
            <p class="lead">I'm a passionate web developer with expertise in both frontend and backend technologies.</p>
            
            <h4 class="mt-4">Skills & Experience</h4>
            <ul>
                <li>HTML5, CSS3, JavaScript (ES6+)</li>
                <li>PHP & MySQL Database Management</li>
                <li>Bootstrap & Responsive Design</li>
                <li>Version Control with Git</li>
                <li>RESTful API Development</li>
            </ul>
            
            <h4 class="mt-4">Education</h4>
            <p>Write about your educational background here.</p>
            
            <h4 class="mt-4">Interests</h4>
            <p>Share your interests and hobbies related to technology and development.</p>
        </div>
    </div>
</div>

<footer class="text-center p-4 bg-dark text-white mt-5">
    <p class="mb-0">&copy; 2026 Ak Portfolio. All rights reserved.</p>
</footer>

</body>
</html>
