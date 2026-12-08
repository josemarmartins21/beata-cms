import { el } from "../utils/dom.js";

export function badge(text, variant = "neutral") {
    return el("span", { class: `badge badge--${variant}`, text: String(text) });
}

export function statusBadge(isActive) {
    return badge(isActive ? "Activo" : "Inactivo", isActive ? "success" : "neutral");
}

export function roleBadge(roleName) {
    const variant = roleName === "Super Administrador" ? "danger"
        : roleName === "Administrador" ? "primary"
        : "neutral";
    return badge(roleName, variant);
}
