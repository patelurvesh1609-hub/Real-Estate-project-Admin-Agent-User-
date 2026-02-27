/* ======================================================
   Agent Panel JavaScript
   Works with your admin/agent CSS layout
====================================================== */

document.addEventListener("DOMContentLoaded", function () {

    console.log("Agent Panel JS Loaded ✅");

    /* =====================================
       1. Auto Close Alerts
    ===================================== */
    const alerts = document.querySelectorAll(".alert");

    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = "0.4s";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 400);
        }, 3000);
    });


    /* =====================================
       2. Delete Confirmation
    ===================================== */
    const deleteForms = document.querySelectorAll("form.inline-form");

    deleteForms.forEach(form => {
        form.addEventListener("submit", function (e) {

            const confirmDelete = confirm("Are you sure you want to delete this item?");

            if (!confirmDelete) {
                e.preventDefault();
            }
        });
    });


    /* =====================================
       3. Image Preview Before Upload
    ===================================== */
    const imageInputs = document.querySelectorAll('input[type="file"]');

    imageInputs.forEach(input => {

        input.addEventListener("change", function () {

            const file = this.files[0];
            if (!file) return;

            const preview = document.createElement("img");
            preview.style.marginTop = "10px";
            preview.style.maxWidth = "200px";
            preview.style.borderRadius = "12px";
            preview.style.display = "block";

            preview.src = URL.createObjectURL(file);

            // remove old preview
            if (this.nextElementSibling?.classList?.contains("preview-img")) {
                this.nextElementSibling.remove();
            }

            preview.classList.add("preview-img");
            this.after(preview);
        });
    });


    /* =====================================
       4. Active Menu Highlight (Auto)
    ===================================== */
    const currentURL = window.location.href;
    const menuLinks = document.querySelectorAll(".nav a");

    menuLinks.forEach(link => {
        if (currentURL.includes(link.getAttribute("href"))) {
            link.classList.add("active");
        }
    });


    /* =====================================
       5. Simple Table Search
    ===================================== */
    const searchInput = document.querySelector("#tableSearch");

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {

            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll("table tbody tr");

            rows.forEach(row => {
                row.style.display =
                    row.innerText.toLowerCase().includes(value)
                        ? ""
                        : "none";
            });
        });
    }


    /* =====================================
       6. Mobile Sidebar Toggle
    ===================================== */
    const toggleBtn = document.querySelector("#menuToggle");
    const sidebar = document.querySelector(".sidebar");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("show");
        });
    }


    /* =====================================
       7. Prevent Double Form Submit
    ===================================== */
    const forms = document.querySelectorAll("form");

    forms.forEach(form => {
        form.addEventListener("submit", function () {

            const btn = form.querySelector("button[type='submit']");

            if (btn) {
                btn.disabled = true;
                btn.innerText = "Processing...";
            }
        });
    });

});