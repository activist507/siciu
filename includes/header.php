<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
</head>
<style>
    header {
        background-color: #3498db;
    }
    .logo h1 {
        font-size: 1.2rem;
        margin-bottom: 0.2rem;
    }
    .container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .container p {
        font-weight: 600;
    }
    
</style>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>SICIU</h1>
            </div>
            <nav>
                <button class="mobile-menu-btn" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
                 <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="imams.php">Imams</a></li>
                    <li><a href="children.php">Children</a></li>
                    <li><a href="marriages.php">Marriages</a></li>
                    <li><a href="contact copy.php">Newsletter</a></li>
                    <!-- <li><a href="contact.php">Contact</a></li> -->
                    <li><a href="StaffLogin.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>