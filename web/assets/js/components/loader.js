import { el } from "../utils/dom.js";

export function loader(text = "A carregar…") {
    return el(
        "div",
        { class: "loader", role: "status" },
        el("span", { class: "loader__spinner", "aria-hidden": "true" }),
        el("span", { class: "loader__text", text }),
    );
}

export function emptyState(title, message) {
    return el(
        "div",
        { class: "empty-state" },
        el("p", { class: "empty-state__title", text: title }),
        el("p", { class: "empty-state__message", text: message }),
    );
}

export function errorState(message, onRetry) {
    const node = el(
        "div",
        { class: "error-state" },
        el("p", { class: "error-state__title", text: "Não foi possível concluir a operação" }),
        el("p", { class: "error-state__message", text: message }),
        onRetry ? el("button", { class: "btn btn--ghost", type: "button", text: "Tentar novamente", onclick: onRetry }) : null,
    );
    return node;
}
