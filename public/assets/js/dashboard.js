/* ===================================
   DASHBOARD JS
===================================*/

document.addEventListener("DOMContentLoaded", function () {

    /* ===============================
       AUTO HIDE ALERTS
    ===============================*/
    const alerts = document.querySelectorAll(".alert");

    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = "0";
            alert.style.transform = "translateY(-10px)";
            setTimeout(() => alert.remove(), 400);
        }, 3500);
    });


    /* ===============================
       ACTIVE SIDEBAR LINK
    ===============================*/
    const currentUrl = window.location.href;
    const navLinks = document.querySelectorAll(".nav a");

    navLinks.forEach(link => {
        if (currentUrl.includes(link.getAttribute("href"))) {
            link.classList.add("active");
        }
    });


    /* ===============================
       CONFIRM DELETE BUTTON
    ===============================*/
    const deleteBtns = document.querySelectorAll(".btn-delete");

    deleteBtns.forEach(btn => {
        btn.addEventListener("click", function (e) {

            const confirmDelete = confirm("Are you sure you want to delete this item?");

            if (!confirmDelete) {
                e.preventDefault();
            }
        });
    });


    /* ===============================
       MOBILE SIDEBAR TOGGLE
    ===============================*/
    const toggleBtn = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("open");
        });
    }


    /* ===============================
       CARD HOVER EFFECT
    ===============================*/
    const cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        card.addEventListener("mouseenter", () => {
            card.style.transform = "translateY(-3px)";
        });

        card.addEventListener("mouseleave", () => {
            card.style.transform = "translateY(0)";
        });
    });

});

document.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", function () {

        const href = this.getAttribute("href");

        if (href && !href.startsWith("#") && !this.hasAttribute("target")) {
            loader.classList.remove("hide");
        }
    });
});