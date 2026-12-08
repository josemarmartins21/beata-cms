import { el, clear } from "../utils/dom.js";

let container = null;

function ensureContainer() {
    if (!container) {
        container = el("div", { class: "toast-container", role: "status", "aria-live": "polite" });
        document.body.append(container);
    }
    return container;
}

/**
 * Notificação toast.
 * type: "success" | "error" | "info"
 */
export function toast(message, type = "info", { duration = 4000 } = {}) {
    const node = el(
        "div",
        { class: `toast toast--${type}` },
        el("span", { class: "toast__icon", "aria-hidden": "true" }),
        el("span", { class: "toast__message", text: message }),
    );
    node.addEventListener("click", () => dismiss(node));
    ensureContainer().append(node);
    requestAnimationFrame(() => node.classList.add("toast--visible"));
    const timer = setTimeout(() => dismiss(node), duration);
    function dismiss(n) {
        clearTimeout(timer);
        n.classList.remove("toast--visible");
        setTimeout(() => n.remove(), 250);
    }
    return node;
}

toast.success = (msg, opts) => toast(msg, "success", opts);
toast.error = (msg, opts) => toast(msg, "error", { duration: 6000, ...opts });
toast.info = (msg, opts) => toast(msg, "info", opts);
