// Bootstrap JS
import * as bootstrap from "bootstrap";
import { initSipsrFilters } from "./sipsr-filters";
import { initShortcuts } from "./shortcuts";
import { initSipsrTruncate } from "./sipsr-truncate";
// Make bootstrap available globally
window.bootstrap = bootstrap;

// ─── Sidebar Toggle (Mobile) ───────────────────────────────
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebar-overlay");
    const toggler = document.getElementById("sidebar-toggler");

    function openSidebar() {
        sidebar?.classList.add("show");
        overlay?.classList.add("show");
        document.body.style.overflow = "hidden";
    }

    function closeSidebar() {
        sidebar?.classList.remove("show");
        overlay?.classList.remove("show");
        document.body.style.overflow = "";
    }

    toggler?.addEventListener("click", function () {
        if (sidebar?.classList.contains("show")) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay?.addEventListener("click", closeSidebar);

    // ─── Sidebar Toggle (Desktop) ──────────────────────────────
    const desktopSidebarBtn = document.getElementById("sidebar-toggle-btn");
    const desktopSidebarIcon = document.getElementById("sidebar-toggle-icon");

    desktopSidebarBtn?.addEventListener("click", function () {
        sidebar?.classList.toggle("collapsed");
        if (sidebar?.classList.contains("collapsed")) {
            desktopSidebarIcon?.classList.replace("bi-x-lg", "bi-list");
        } else {
            desktopSidebarIcon?.classList.replace("bi-list", "bi-x-lg");
        }
    });

    // ─── Global Form Submit Loading State ──────────────────
    /*
    document.querySelectorAll("form").forEach((form) => {
        // Prevent duplicate listeners from Vite HMR
        if (form.dataset.submitListenerAttached === "true") return;
        form.dataset.submitListenerAttached = "true";

        form.addEventListener("submit", function (e) {
            // Jangan jalankan loading jika aksi sudah dibatalkan (misal oleh confirm dialog)
            if (e.defaultPrevented) return;

            // Jangan jalankan loading untuk form download/cetak yang tidak me-reload halaman
            if (
                this.target === "_blank" ||
                this.classList.contains("no-global-loading")
            ) {
                return;
            }

            // Jika form valid, disable tombol submit dan tampilkan loading
            if (this.checkValidity()) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    // Prevent double submit on btn
                    if (submitBtn.dataset.submitting === "true") {
                        e.preventDefault();
                        return;
                    }
                    submitBtn.dataset.submitting = "true";
                }
            }
        });
    });
    */

    // Initialize global SIPSR filters logic
    initSipsrFilters();

    // Initialize Keyboard Shortcuts
    initShortcuts();

    // Initialize adaptive text truncation
    initSipsrTruncate();
});
