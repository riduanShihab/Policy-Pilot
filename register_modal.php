<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
            
                <h5 class="modal-title w-100 text-center" id="registerModalLabel">Create an Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="register.php" method="post">
                    <div class="mb-3">
                        <label for="reg_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="reg_name" name="name" required placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label for="reg_email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="reg_email" name="email" required placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="reg_password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="reg_password" name="password" required placeholder="Enter password">
                    </div>
                    <div class="mb-3">
                        <label for="reg_cpassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="reg_cpassword" name="cpassword" required placeholder="Confirm your password">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Register</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-center">
                <p class="mb-0">Already have an account? <a href="login.php" class="btn btn-link p-0">Log in</a></p>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-content {
        border-radius: 1rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border: none;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .modal-header {
        background-color: #0d6efd; /* Modern blue */
        border-bottom: none;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        padding: 1.5rem 2rem;
    }
    .modal-title {
        font-weight: 600;
        font-size: 1.5rem;
        color: white;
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
    }
    .btn-link:hover {
        color: #0a58ca;
        text-decoration: underline;
    }
</style>