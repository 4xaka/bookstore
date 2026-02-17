<?php require "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact</title>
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
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card shadow p-4">
                <h2>Contact Me</h2>
                <p>Feel free to reach out for collaborations or just a friendly chat!</p>
                
                <form action="send_contact.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required minlength="2">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Your Email</label>
                        <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Your message here..." required minlength="10"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="text-center p-4 bg-dark text-white mt-5">
    <p class="mb-0">&copy; 2026 Ak Portfolio. All rights reserved.</p>
</footer>

</body>
</html>
