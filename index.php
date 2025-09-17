<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="main.css">
    <title>PolicyPilot</title>
    <style>
        :root {
            --primary-color: #17aa79;
            --secondary-color: #082c16;
            --background-color: #f0f2f5;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--background-color);
        }
        .header-bg {
            background-color: var(--secondary-color);
            color: #fff;
        }
        .logo-img {
            width: 150px;
            height: auto;
        }
        .btn-outline-light, .btn-outline-light:hover {
            color: #fff !important;
            border-color: #fff !important;
        }
        .btn-outline-light:hover {
            background-color: #fff !important;
            color: var(--secondary-color) !important;
        }
        .nav-link {
            font-weight: 500;
            color: #fff !important;
        }
        .nav-link:hover {
            color: #d1f7e3 !important;
        }
        .jumbotron-bg {
            background-color: var(--primary-color);
            background-image: url('https://picsum.photos/1200/500');
            background-position: center;
            background-size: cover;
            color: white;
            padding: 5rem 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .card {
            border: none;
            border-radius: 0.75rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .card-img-top {
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        footer {
            background-color: var(--secondary-color);
            color: #fff;
        }
        /* Your logo and image styles */
        #logo {
            width: 180px; 
            height: 80px;
        }
        .card-img-top {
            height: 350px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<header class="header-bg py-3 shadow-sm">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="col-4">
                <h4 class="mb-0 text-white">WELCOME</h4>
            </div>
            <div class="col-4 text-center">
                <img src="pngwing.com.png" alt="PolicyPilot Logo" class="logo-img" id="logo">
            </div>
            <div class="col-4 text-end">
                <button class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i class="bi bi-person-fill"></i> Log In
                </button>
                <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#registerModal">
                    <i class="bi bi-person-plus-fill"></i> Register
                </button>
            </div>
        </div>
    </div>
</header>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <h5 class="navbar-brand text-white fw-bold">PolicyPilot</h5>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav nav-fill w-100">
                <li class="nav-item"><a class="nav-link" href="#" onclick="toggleDashboard()"><i class="bi bi-house-door-fill"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="profile()"><i class="bi bi-person-fill"></i> Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="appointment()"><i class="bi bi-calendar-check-fill"></i> Appointment</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="claim()"><i class="bi bi-journal-check"></i> Claim</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="payment()"><i class="bi bi-credit-card-fill"></i> Payments</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="FAQ()"><i class="bi bi-question-circle-fill"></i> FAQ</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="jumbotron-bg text-center">
        <h1 class="display-4 fw-bold">POLICY PILOT</h1>
        <p class="lead my-3">Welcome to a revolution in insurance management. Our platform combines innovation and simplicity to redefine your protection journey.</p>
        <p class="lead">Experience the ease of policy handling, instant updates, and comprehensive coverage. Your peace of mind is our priority.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row row-cols-1 row-cols-md-2 g-4">
        <div class="col">
            <div class="card h-100">
                <img class="card-img-top" src="pngwing.com (1).png" alt="Car Insurance">
                <div class="card-body">
                    <h5 class="card-title">Car Insurance</h5>
                    <p class="card-text text-muted">What is car insurance?</p>
                    <p class="card-text">Car insurance is effectively a contract between yourself and an insurance company in which you agree to pay premiums in exchange for protection against financial losses stemming from an accident or other damage to the vehicle.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <img class="card-img-top" src="pngwing.com (2).png" alt="Health Insurance">
                <div class="card-body">
                    <h5 class="card-title">Health Insurance</h5>
                    <p class="card-text text-muted">What is health insurance?</p>
                    <p class="card-text">Health insurance is a contract between a company and a consumer. The company agrees to pay all or some of the insured person's healthcare costs in return for payment of a monthly premium.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <img class="card-img-top" src="pngwing.com (4).png" alt="Home Insurance">
                <div class="card-body">
                    <h5 class="card-title">Home Insurance</h5>
                    <p class="card-text text-muted">What is home insurance?</p>
                    <p class="card-text">Home insurance provides you with financial protection if your home or its contents is unexpectedly damaged. Buildings insurance helps cover the costs of any unavoidable harm to your home, like fire or flood damage, while contents insurance can help in replacing possession's if you're burgled or they get damaged.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <img class="card-img-top" src="pngwing.com (3).png" alt="Life Insurance">
                <div class="card-body">
                    <h5 class="card-title">Life Insurance</h5>
                    <p class="card-text text-muted">What is life insurance?</p>
                    <p class="card-text">Life Insurance can be defined as a contract between an insurance policy holder and an insurance company, where the insurer promises to pay a sum of money in exchange for a premium, upon the death of an insured person or after a set period.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container py-3 text-center">
        <p class="mb-0">&copy; PolicyPilot. All rights reserved. 2025</p>
    </div>
</footer>

<?php include 'login_modal.php'; ?>
<?php include 'register_modal.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // function toggleDashboard() {
    //     window.location.href = 'dashboard.php';
    // }
    // function payment() {
    //     window.location.href = 'Payment.html';
    // }
    // function profile() {
    //     window.location.href = 'profile_management.html';
    // }
    // function appointment() {
    //     window.location.href = 'appointment.html';
    // }
    // function claim() {
    //     window.location.href = 'claim.html';
    // }
    function FAQ() {
        window.location.href = 'FAQ.html';
    }
</script>

</body>
</html>