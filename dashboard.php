<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['name'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolicyPilot Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="main.css">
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
        .nav-link {
            font-weight: 500;
            color: #fff !important;
        }
        .nav-link:hover {
            color: #d1f7e3 !important;
        }
        .jumbotron-bg {
            background-color: var(--primary-color);
            background-image: url('https://picsum.photos/1200/500'); /* Use a placeholder image */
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
        .card-body {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card-body .btn {
            margin-top: 1rem;
        }
        footer {
            background-color: var(--secondary-color);
            color: #fff;
        }
    </style>
</head>
<body>

<header class="header-bg py-3 shadow-sm">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="col-4">
                <h4 class="mb-0 text-white">Welcome, <?php echo htmlspecialchars($user_name); ?></h4>
            </div>
            <div class="col-4 text-center">
                <img src="pngwing.com.png" alt="PolicyPilot Logo" class="logo-img">
            </div>
            <div class="col-4 text-end">
                <a class="btn btn-outline-light" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Sign out
                </a>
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
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="toggleDashboard()">
                        <i class="bi bi-grid-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="profile()">
                        <i class="bi bi-person-fill"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="polics()">
                        <i class="bi bi-plus-circle-fill"></i> Buy Policy
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="appointment()">
                        <i class="bi bi-calendar-check-fill"></i> Appointment
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="My()">
                        <i class="bi bi-file-earmark-text-fill"></i> My Policies
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="claim()">
                        <i class="bi bi-journal-check"></i> Claim
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="payment()">
                        <i class="bi bi-credit-card-fill"></i> Payments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="FAQ()">
                        <i class="bi bi-question-circle-fill"></i> FAQ
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4" id="policyDashboard" style="display: none;">
    <div class="card p-4">
        <h2 class="card-title text-center text-dark">Policy Dashboard</h2>
        <a href="my-policies.php" class="btn btn-success mt-3 w-100">
            <i class="bi bi-search"></i> View My Policies
        </a>
    </div>
</div>

<div class="container my-5" id="mainContent">
    <div class="jumbotron-bg text-center">
        <h1 class="display-4 fw-bold">POLICY PILOT</h1>
        <p class="lead my-3">Welcome to a revolution in insurance management. Our platform combines innovation and simplicity to redefine your protection journey.</p>
        <p class="lead">Experience the ease of policy handling, instant updates, and comprehensive coverage. Your peace of mind is our priority.</p>
    </div>
</div>

<div class="container">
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

<footer class="text-center py-3 mt-5">
    <p class="mb-0 text-white">&copy; PolicyPilot. All rights reserved. 2025</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleDashboard() {
        const dashboard = document.getElementById('policyDashboard');
        const mainContent = document.getElementById('mainContent');
        if (dashboard.style.display === 'none' || dashboard.style.display === '') {
            dashboard.style.display = 'block';
            if (mainContent) mainContent.style.display = 'none';
        } else {
            dashboard.style.display = 'none';
            if (mainContent) mainContent.style.display = 'block';
        }
    }

    function payment() {
        window.location.href = 'Payment.html';
    }

    function profile() {
        window.location.href = 'profile_management.html';
    }

    function appointment() {
        window.location.href = 'appointment.html';
    }

    function claim() {
        window.location.href = 'claim.html';
    }

    function FAQ() {
        window.location.href = 'FAQ2.html';
    }

    function polics() {
        window.location.href = 'buy-policy.html';
    }

    function My() {
        window.location.href = 'my-policies.php';
    }
</script>

</body>
</html>