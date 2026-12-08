import Swal from "sweetalert2";
import "sweetalert2/dist/sweetalert2.min.css";

const BRAND_COLOR = "#145c55";
const DANGER_COLOR = "#b91c1c";

const icons = new Set(["success", "error", "warning", "info", "question"]);

function validIcon(type) {
    return icons.has(type) ? type : "info";
}

// Diseño común para los mensajes de Nantli.
const NantliSwal = Swal.mixin({
    customClass: {
        popup: "nantli-swal-popup",
    },
    confirmButtonColor: BRAND_COLOR,
});

// Mensajes breves, sin interrumpir al usuario.
const Toast = NantliSwal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
    showCloseButton: true,
});
// Cola de ventanas modales: confirmaciones y avisos.
const modalQueue = [];
let modalRunning = false;

function openModal(options) {
    return new Promise((resolve, reject) => {
        modalQueue.push({ options, resolve, reject });
        void flushModalQueue();
    });
}

async function flushModalQueue() {
    if (modalRunning) return;

    modalRunning = true;

    try {
        while (modalQueue.length > 0) {
            const modal = modalQueue.shift();

            // Priorizar las ventanas de decisión.
            if (
                NantliSwal.isVisible() &&
                NantliSwal.getPopup()?.classList.contains("swal2-toast")
            ) {
                NantliSwal.close();
            }

            try {
                const result = await NantliSwal.fire(modal.options);
                modal.resolve(result);
            } catch (error) {
                modal.reject(error);
            }
        }
    } finally {
        modalRunning = false;
        void flushNotifications();
    }
}

// Cola de notificaciones pendientes.
const notificationQueue = [];
let notificationRunning = false;

// Procesa las notificaciones una por una.
async function flushNotifications() {
    if (confirmationInProgress || modalRunning || notificationRunning) {
        return;
    }

    notificationRunning = true;

    try {
        while (
            !confirmationInProgress &&
            !modalRunning &&
            notificationQueue.length > 0
        ) {
            const notification = notificationQueue.shift();

            try {
                const result = await Toast.fire({
                    icon: validIcon(notification.type),
                    title: notification.message,
                });

                notification.resolve(result);
            } catch (error) {
                notification.reject(error);
            }
        }
    } finally {
        notificationRunning = false;
    }
}

// Agrega notificaciones a la cola.
function notify({ type = "success", message = "" } = {}) {
    const text = String(message ?? "").trim();

    if (!text) {
        return Promise.resolve();
    }

    return new Promise((resolve, reject) => {
        notificationQueue.push({
            type,
            message: text,
            resolve,
            reject,
        });

        void flushNotifications();
    });
}

// Alertas informativas que requieren ser cerradas.
function alertModal({ type = "info", title = "Aviso", message = "" } = {}) {
    return openModal({
        icon: validIcon(type),
        title: String(title),
        text: String(message),
        confirmButtonText: "Entendido",
    });
}

// Evita confirmaciones simultáneas desde diferentes botones.
let confirmationInProgress = false;

// Confirmación de acciones sensibles.
async function confirmAction({
    title = "¿Confirmar acción?",
    message = "",
    confirmText = "Confirmar",
    danger = false,
} = {}) {
    // Ignorar nuevas confirmaciones mientras exista una abierta.
    if (confirmationInProgress) {
        return { isConfirmed: false };
    }

    confirmationInProgress = true;

    // Cerrar cualquier toast activo antes de abrir
    // una confirmación, para priorizar la decisión.
    if (
        NantliSwal.isVisible() &&
        NantliSwal.getPopup()?.classList.contains("swal2-toast")
    ) {
        NantliSwal.close();
    }

    try {
        return await openModal({
            title: String(title),
            text: String(message),
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: String(confirmText),
            cancelButtonText: "Cancelar",
            confirmButtonColor: danger ? DANGER_COLOR : BRAND_COLOR,
            cancelButtonColor: "#64748b",
            reverseButtons: true,
            focusCancel: danger,
        });
    } finally {
        confirmationInProgress = false;

        // Reanudar las notificaciones pendientes.
        void flushNotifications();
    }
}

// Eventos emitidos desde Livewire.
window.addEventListener("nantli:notify", (event) => {
    notify(event.detail);
});

window.addEventListener("nantli:alert", (event) => {
    alertModal(event.detail);
});

// Interfaz reutilizable desde JavaScript.
window.NantliAlerts = {
    notify,
    alert: alertModal,
    confirm: confirmAction,
};

/**
 * Mostrar mensajes de sesión enviados por Laravel
 * después de una redirección.
 */
function showSessionNotification() {
    const element = document.querySelector("[data-nantli-flash]");

    if (!element) {
        return;
    }

    // Obtener el mensaje antes de retirar el elemento.
    const message = (element.dataset.message || "").trim();
    const type = element.dataset.type || "success";

    // Consumir el mensaje para evitar volver a procesarlo.
    element.remove();

    if (!message) {
        return;
    }

    notify({ type, message });
}

// Carga inicial.
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", showSessionNotification);
} else {
    showSessionNotification();
}

// Compatibilidad con navegación Livewire.
document.addEventListener("livewire:navigated", showSessionNotification);

// Formularios autorizados para su reenvío inmediato.
const confirmedForms = new WeakSet();

// Formularios con una confirmación pendiente.
const pendingForms = new WeakSet();

document.addEventListener(
    "submit",
    async (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (!form.hasAttribute("data-nantli-confirm")) {
            return;
        }

        // Permitir el reenvío previamente confirmado.
        if (confirmedForms.has(form)) {
            return;
        }

        event.preventDefault();

        // Evitar confirmaciones simultáneas.
        if (pendingForms.has(form)) {
            return;
        }

        pendingForms.add(form);

        const submitter = event.submitter;

        try {
            const result = await confirmAction({
                title: form.dataset.nantliTitle || "¿Confirmar acción?",

                message: form.dataset.nantliConfirm || "",

                confirmText: form.dataset.nantliConfirmText || "Confirmar",

                danger: form.dataset.nantliDanger === "true",
            });

            if (!result.isConfirmed || !form.isConnected) {
                return;
            }

            confirmedForms.add(form);

            try {
                if (submitter && submitter.form === form) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }
            } finally {
                confirmedForms.delete(form);
            }
        } finally {
            pendingForms.delete(form);
        }
    },
    true,
);
