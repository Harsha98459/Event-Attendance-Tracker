/**
 * Admin Login Logic
 * Credentials: admin / admin123
 */
function login() {
    // 1. Capture input values from the HTML IDs
    const u = document.getElementById("user").value;
    const p = document.getElementById("pass").value;
    
    // 2. Reference UI elements for feedback
    const loginCard = document.querySelector(".login-card");
    const loginBtn = document.querySelector(".btn-login-glow");

    // --- SUCCESS LOGIC ---
    if (u === "admin" && p === "admin123") {
        
        // Update button to show progress (Correcting "Accessing Vault" to "LOGGING IN...")
        loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> LOGGING IN...';
        
        // Change button color to green to indicate success
        loginBtn.style.background = "#10b981"; 
        loginBtn.style.borderColor = "#10b981";

        // Redirect to dashboard after a short cinematic delay
        setTimeout(() => {
            window.location.href = "dashboard.html";
        }, 1200);
        
        return false; // Prevent default form submission
    } 

    // --- FAILURE LOGIC ---
    else {
        // Show immediate browser alert for incorrect credentials
        alert("Invalid Username or Password!");

        // Add shake animation classes (Animate.css)
        loginCard.classList.add("animate__animated", "animate__shakeX");
        
        // Highlight input borders in red to indicate error
        const userField = document.getElementById("user");
        const passField = document.getElementById("pass");
        
        userField.style.borderColor = "#ff4b2b";
        passField.style.borderColor = "#ff4b2b";

        // Cleanup: Remove red highlights and shake effect after animation ends
        setTimeout(() => {
            loginCard.classList.remove("animate__shakeX");
            userField.style.borderColor = "";
            passField.style.borderColor = "";
        }, 600);

        return false; // Stop form refresh
    }
}

/**
 * Navigation Logic
 * For the 'Back' button in view.php or Attendance Records page
 */
function goBack() {
    window.location.href = "dashboard.html";
}

/**
 * Session Security
 * For the 'Logout' button in dashboard.html
 */
function logout() {
    // Optional: Add session clearing logic here if using localStorage
    window.location.href = "index.html";
}