import { el, clear } from "../utils/dom.js";

let openStack = [];

/**
 * Modal genérico. Devolve { close, element }.
 * options: { title, content (Node), actions: [{label, className, onClick, closeOnClick}], dismissible }
 */
export function openModal({ title, content, actions = [], dismissible = true, wide = false } = {}) {
    const body = el("div", { class: "modal__body" });
    if (content) body.append(content);

    const footer = el("div", { class: "modal__footer" });
    const modal = el(
        "div",
        { class: `modal${wide ? " modal--wide" : ""}`, role: "dialog", "aria-modal": "true" },
        el(
            "div",
            { class: "modal__header" },
            el("h3", { class: "modal__title", text: title || "" }),
            dismissible
                ? el("button", { class: "modal__close", type: "button", "aria-label": "Fechar", text: "×",
                    onclick: () => close() })
                : null,
        ),
        body,
        footer,
    );

    const overlay = el("div", { class: "modal-overlay" }, modal);
    if (dismissible) {
        overlay.addEventListener("mousedown", (event) => {
            if (event.target === overlay) close();
        });
    }

    function close(result) {
        overlay.classList.remove("modal-overlay--visible");
        setTimeout(() => overlay.remove(), 200);
        openStack = openStack.filter((m) => m !== api);
        document.removeEventListener("keydown", onKey);
        return result;
    }

    function onKey(event) {
        if (event.key === "Escape" && dismissible) close();
    }
    document.addEventListener("keydown", onKey);

    const api = { close, element: modal, body, footer };
    openStack.push(api);

    for (const action of actions) {
        const btn = el("button", {
            class: `btn ${action.className || "btn--ghost"}`,
            type: "button",
            text: action.label,
        });
        btn.addEventListener("click", async () => {
            if (action.onClick) {
                const result = await action.onClick(api);
                if (result !== false && action.closeOnClick !== false) close();
            } else if (action.closeOnClick !== false) close();
        });
        footer.append(btn);
    }

    document.body.append(overlay);
    requestAnimationFrame(() => overlay.classList.add("modal-overlay--visible"));
    return api;
}

/**
 * Confirmação para operações destrutivas/sensíveis.
 * Devolve Promise<boolean>.
 */
export function confirmDialog({ title = "Confirmar operação", message, confirmLabel = "Confirmar", danger = false } = {}) {
    return new Promise((resolve) => {
        const content = el("p", { class: "modal__text", text: message });
        const modal = openModal({
            title,
            content,
            actions: [
                { label: "Cancelar", className: "btn--ghost", onClick: () => { resolve(false); } },
                {
                    label: confirmLabel,
                    className: danger ? "btn--danger" : "btn--primary",
                    onClick: () => { resolve(true); },
                },
            ],
        });
        // Fechar por overlay/Escape conta como cancelar
        const origClose = modal.close;
        modal.close = (r) => { resolve(false); return origClose(r); };
    });
}
