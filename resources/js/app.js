document.querySelectorAll("[data-nav-toggle]").forEach((toggle) => {
    const menu = document.getElementById(toggle.getAttribute("aria-controls"));

    if (!menu) {
        return;
    }

    const openIcon = toggle.querySelector("[data-menu-open]");
    const closeIcon = toggle.querySelector("[data-menu-close]");

    toggle.addEventListener("click", () => {
        const isExpanded = toggle.getAttribute("aria-expanded") === "true";

        toggle.setAttribute("aria-expanded", String(!isExpanded));
        menu.classList.toggle("hidden", isExpanded);
        openIcon?.classList.toggle("hidden", !isExpanded);
        closeIcon?.classList.toggle("hidden", isExpanded);
    });
});

document.querySelectorAll("#foto[type='file']").forEach((input) => {
    const container = document.querySelector("[data-photo-preview-container]");
    const image = container?.querySelector("[data-photo-preview]");
    const name = container?.querySelector("[data-photo-name]");
    let previewUrl;

    input.addEventListener("change", () => {
        const file = input.files?.[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = undefined;
        }

        if (!file || !container || !image || !name) {
            container?.classList.add("hidden");
            return;
        }

        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
        name.textContent = file.name;
        container.classList.remove("hidden");
    });
});

const adminSidebar = document.querySelector("[data-admin-sidebar]");
const adminOverlay = document.querySelector("[data-admin-overlay]");
const adminToggle = document.querySelector("[data-admin-nav-toggle]");
const adminClose = document.querySelector("[data-admin-nav-close]");

const closeAdminNavigation = () => {
    adminSidebar?.classList.add("-translate-x-full");
    adminOverlay?.classList.add("hidden");
    adminToggle?.setAttribute("aria-expanded", "false");
};

adminToggle?.addEventListener("click", () => {
    const isExpanded = adminToggle.getAttribute("aria-expanded") === "true";

    adminToggle.setAttribute("aria-expanded", String(!isExpanded));
    adminSidebar?.classList.toggle("-translate-x-full", isExpanded);
    adminOverlay?.classList.toggle("hidden", isExpanded);
});

adminClose?.addEventListener("click", closeAdminNavigation);
adminOverlay?.addEventListener("click", closeAdminNavigation);
