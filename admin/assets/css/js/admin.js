// ===============================
// Admin Panel JavaScript
// ===============================

document.addEventListener("DOMContentLoaded", function () {

    // ===============================
    // Toggle Password
    // ===============================
    console.log("Admin JS Loaded");
    const toggleBtn = document.getElementById("togglePassword");
    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (toggleBtn && password && eyeIcon) {

        toggleBtn.addEventListener("click", function () {

            if (password.type === "password") {

                password.type = "text";
                eyeIcon.classList.remove("bi-eye");
                eyeIcon.classList.add("bi-eye-slash");

            } else {

                password.type = "password";
                eyeIcon.classList.remove("bi-eye-slash");
                eyeIcon.classList.add("bi-eye");

            }

        });

    }


    // ===============================
    // Auto Close Alerts
    // ===============================
    setTimeout(function () {

        let alerts = document.querySelectorAll(".alert");

        alerts.forEach(function (alert) {

            alert.style.transition = "0.5s";
            alert.style.opacity = "0";

            setTimeout(function () {
                alert.remove();
            }, 500);

        });

    }, 3000);

});


// ===============================
// Confirm Delete
// ===============================
function confirmDelete(message = "Are you sure you want to delete this record?") {

    return confirm(message);

}


// ===============================
// Preview Product Image
// ===============================
function previewImage(input) {

    const preview = document.getElementById("previewImage");

    if (!preview || !input.files || input.files.length === 0)
        return;

    const reader = new FileReader();

    reader.onload = function (e) {

        preview.src = e.target.result;

    };

    reader.readAsDataURL(input.files[0]);

}


// ===============================
// Sidebar Toggle
// ===============================
function toggleSidebar() {

    document.body.classList.toggle("sidebar-open");

}