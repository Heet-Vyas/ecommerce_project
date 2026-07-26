// ==========================================
// Men's Footwear E-Commerce
// Main JavaScript
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // AJAX PRODUCT SEARCH
    // ==========================================

    const searchInput = document.getElementById("searchInput");
    const productContainer = document.getElementById("productContainer");

    if (searchInput && productContainer) {

        searchInput.addEventListener("keyup", function () {

            let keyword = this.value;

            fetch("search_ajax.php", {

                method: "POST",

                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },

                body: "keyword=" + encodeURIComponent(keyword)

            })

            .then(response => response.text())

            .then(data => {

                productContainer.innerHTML = data;

            })

            .catch(error => {

                console.error("Search Error:", error);

            });

        });

    }

    // ==========================================
    // SHOW / HIDE PASSWORD
    // ==========================================

    const togglePassword = document.getElementById("togglePassword");
    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (togglePassword && password && eyeIcon) {

        togglePassword.addEventListener("click", function () {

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

    // ==========================================
    // AUTO CLOSE ALERTS
    // ==========================================

    const alerts = document.querySelectorAll(".alert");

    if (alerts.length > 0) {

        setTimeout(function () {

            alerts.forEach(function (alert) {

                alert.style.transition = "0.5s";
                alert.style.opacity = "0";

                setTimeout(function () {

                    alert.remove();

                }, 500);

            });

        }, 3000);

    }

});


// ==========================================
// CONFIRM DELETE
// ==========================================

function confirmDelete(message = "Are you sure you want to delete this record?") {

    return confirm(message);

}


// ==========================================
// IMAGE PREVIEW
// ==========================================

function previewImage(input) {

    const preview = document.getElementById("previewImage");

    if (!preview || !input.files || input.files.length === 0) {

        return;

    }

    const reader = new FileReader();

    reader.onload = function (e) {

        preview.src = e.target.result;

    };

    reader.readAsDataURL(input.files[0]);

}


// ==========================================
// SCROLL TO TOP
// ==========================================

function scrollToTop() {

    window.scrollTo({

        top: 0,

        behavior: "smooth"

    });

}