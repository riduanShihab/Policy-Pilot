<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white text-center">
                <h5 class="modal-title w-100" id="loginModalLabel">Policy Pilot</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="login-process.php" method="post">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" id="email" name="email" required class="form-control" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" required class="form-control" placeholder="Password">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Login</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-center">
                <p class="mb-0">Don't have an account? <a href="register.php" class="btn btn-link p-0">Register here</a></p>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-content {
        border-radius: 1rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border: none;
    }
    .modal-header {
        background-color: #0d6efd; /* A modern blue */
        border-bottom: none;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        padding: 1.5rem 2rem;
        position: relative;
    }
    .modal-title {
        font-weight: 600;
        font-size: 1.5rem;
    }
    .btn-close-white {
        filter: invert(1);
    }
    .modal-body {
        padding: 2rem;
    }
    .form-label {
        font-weight: 500;
        color: #555;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        font-weight: 600;
        transition: transform 0.2s ease-in-out;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
    }
    .modal-footer {
        border-top: none;
        padding-top: 0;
        padding-bottom: 2rem;
    }
    .btn-link {
        color: #0d6efd;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s ease-in-out;
    }
    .btn-link:hover {
        color: #0a58ca;
        text-decoration: underline;
    }
</style>