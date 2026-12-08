import "./bootstrap";
import "./nantli-alerts";

/*
 * Nantli Education
 * Mostrar u ocultar contraseñas en formularios.
 */

function initPasswordToggles() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');

    passwordInputs.forEach((input) => {
        if (input.closest(".nantli-password-field")) {
            return;
        }

        const wrapper = document.createElement("div");
        wrapper.className = "nantli-password-field";

        const button = document.createElement("button");

        button.type = "button";
        button.className = "nantli-password-toggle";
        button.setAttribute("aria-label", "Mostrar contraseña");
        button.setAttribute("aria-pressed", "false");
        button.title = "Mostrar contraseña";

        const eyeIcon = `
            <svg xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        `;

        const eyeOffIcon = `
            <svg xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="m3 3 18 18"/>
                <path d="M10.6 5.1A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.4 15.4 0 0 1-3.3 4"/>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.4 10.4 0 0 0 4.4-.9"/>
                <path d="M10 10a3 3 0 0 0 4 4"/>
            </svg>
        `;

        button.innerHTML = eyeIcon;

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);
        wrapper.appendChild(button);

        button.addEventListener("click", () => {
            const isVisible = input.type === "text";

            input.type = isVisible ? "password" : "text";

            button.innerHTML = isVisible ? eyeIcon : eyeOffIcon;

            const label = isVisible
                ? "Mostrar contraseña"
                : "Ocultar contraseña";

            button.setAttribute("aria-label", label);
            button.setAttribute("aria-pressed", String(!isVisible));

            button.title = label;
        });
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initPasswordToggles);
} else {
    initPasswordToggles();
}
