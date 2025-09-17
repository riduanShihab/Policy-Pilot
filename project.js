// Function for page navigation, starting from the root directory.
function home() {
    window.location.href = "/dashboard.php";
}

// Function to toggle the visibility of an element using a CSS class.
function toggleDashboard() {
    const policyDashboard = document.getElementById('policyDashboard');
    
    // Use classList.toggle() for a clean and efficient way to add/remove the 'hidden' class.
    if (policyDashboard) {
        policyDashboard.classList.toggle('hidden');
    }
}