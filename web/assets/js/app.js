import { el, clear } from "./utils/dom.js";
import { authService } from "./services/auth.service.js";
import { AUTH_REQUIRED } from "./services/api.service.js";
import { renderDashboard } from "./modules/dashboard.js";
import { renderUsers, renderUserDetail } from "./modules/users.js";
import { renderRoles, renderRoleDetail } from "./modules/roles.js";
import { renderPermissions } from "./modules/permissions.js";
import { ROLE_SUPER_ADMIN } from "./utils/validation.js";

/**
 * Contexto de autorização do frontend.
 *
 * LIMITAÇÃO DOCUMENTADA (API): não existe endpoint para obter as permissões
 * efectivas do utilizador autenticado, nem para consultar o próprio perfil.
 *
 * Estratégia: o dashboard hospedeiro pode injectar o contexto antes de carregar
 * este módulo via:
 *     window.BEATA_AUTH = { roles: ["Super Administrador"], permissions: ["users.view", ...] }
 *
 * Se o contexto não for injectado, o módulo opera em modo "fail-open" de UI:
 * apresenta os controlos e deixa o backend recusar o que não for autorizado
 * (a API é sempre a autoridade final). Este comportamento está descrito no README.
 */
export const session = {
    roles: [],
    permissions: new Set(),
    hasAuthorizationContext: false,

    init() {
        const ctx = window.BEATA_AUTH;
        this.hasAuthorizationContext = Boolean(
            ctx && Array.isArray(ctx.roles) && Array.isArray(ctx.permissions)
        );
        if (this.hasAuthorizationContext) {
            this.roles = ctx.roles;
            this.permissions = new Set(ctx.permissions);
        } else console.warn(
            "[authorization] window.BEATA_AUTH não injectado — controlos de UI em modo permissivo; o backend continua a validar tudo."
        );
    },

    isSuperAdmin() { return this.roles.includes(ROLE_SUPER_ADMIN); },

    can(permission) {
        if (!permission) return true;
        if (!this.hasAuthorizationContext) return true;
        if (this.isSuperAdmin()) return true; // Gate::before — bypass global
        return this.permissions.has(permission);
    },
};

const NAV = [
    { hash: "#overview", label: "Overview" },
    { hash: "#users", label: "Utilizadores" },
    { hash: "#roles", label: "Cargos" },
    { hash: "#permissions", label: "Permissões" },
];

function currentHash() { return location.hash || "#overview"; }

function isNavActive(hash) {
    const current = currentHash();
    return hash === "#overview" ? current === "#overview" : current.startsWith(hash);
}

function renderLayout(root) {
    const view = el("main", { class: "view", id: "view" });
    const sidebar = el("aside", { class: "sidebar" },
        el("div", { class: "sidebar__brand" },
            el("span", { class: "sidebar__logo", text: "B" }),
            el("div", {},
                el("span", { class: "sidebar__title", text: "Beata CMS" }),
                el("span", { class: "sidebar__subtitle", text: "Authorization" }),
            ),
        ),
        el("nav", { class: "sidebar__nav", id: "side-nav" }),
        el("div", { class: "sidebar__footer" },
            el("button", {
                class: "btn btn--ghost btn--block", type: "button", text: "Terminar sessão",
                onclick: async () => {
                    try { await authService.logout(); } catch { /* sessão já inválida */ }
                    location.hash = "#login";
                },
            }),
        ),
    );
    clear(root).append(
        el("div", { class: "shell" }, sidebar, view),
    );
    return view;
}

function renderNav() {
    const nav = document.getElementById("side-nav");
    if (!nav) return;
    clear(nav).append(NAV.map((item) =>
        el("a", {
            class: `nav-item${isNavActive(item.hash) ? " nav-item--active" : ""}`,
            href: item.hash,
            text: item.label,
        })
    ));
}

function renderLogin(root) {
    const email = el("input", { class: "input", type: "email", name: "email", placeholder: "email@exemplo.com", autocomplete: "username" });
    const password = el("input", { class: "input", type: "password", name: "password", placeholder: "Palavra-passe", autocomplete: "current-password" });
    const errorBox = el("p", { class: "field-error", text: "" });
    const submit = el("button", { class: "btn btn--primary btn--block", type: "submit", text: "Entrar" });

    const form = el("form", { class: "form login-form", novalidate: "novalidate" },
        el("div", { class: "login-form__brand" },
            el("span", { class: "sidebar__logo sidebar__logo--large", text: "B" }),
            el("h1", { class: "login-form__title", text: "Beata CMS" }),
            el("p", { class: "page__subtitle", text: "Módulo Authorization & Permissions" }),
        ),
        el("div", { class: "form-field" }, el("label", { class: "form-label", text: "Email" }), email),
        el("div", { class: "form-field" }, el("label", { class: "form-label", text: "Palavra-passe" }), password),
        errorBox,
        submit,
    );

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        errorBox.textContent = "";
        submit.disabled = true; submit.textContent = "A entrar…";
        try {
            await authService.login(email.value.trim(), password.value);
            location.hash = "#overview";
            await router(); // re-render pós-login
        } catch (err) {
            errorBox.textContent = err.message || "Falha na autenticação.";
            submit.disabled = false; submit.textContent = "Entrar";
        }
    });

    clear(root).append(el("div", { class: "login-screen" }, form));
}

async function route(view) {
    const hash = currentHash();
    clear(view).append(el("div", { class: "view-loading" }));

    const require = (perm, fallback) => {
        if (!session.can(perm)) {
            clear(view).append(el("div", { class: "page" },
                el("div", { class: "error-state" },
                    el("p", { class: "error-state__title", text: "Acesso não autorizado" }),
                    el("p", { class: "error-state__message", text: "Não tem permissão para consultar esta área." }),
                ),
            ));
            return null;
        }
        return fallback;
    };

    try {
        if (hash.startsWith("#users/")) {
            if (require("users.view", true)) await renderUserDetail(view, hash.split("/")[1]);
        } else if (hash.startsWith("#roles/")) {
            if (require("roles.view", true)) await renderRoleDetail(view, hash.split("/")[1]);
        } else if (hash === "#users") {
            if (require("users.view", true)) await renderUsers(view);
        } else if (hash === "#roles") {
            if (require("roles.view", true)) await renderRoles(view);
        } else if (hash === "#permissions") {
            if (require("permissions.view", true)) await renderPermissions(view);
        } else {
            await renderDashboard(view);
        }
    } catch (err) {
        clear(view);
        if (err.code === AUTH_REQUIRED || err.status === 401) {
            location.hash = "#login";
            return;
        }
        view.append(el("div", { class: "page" },
            el("div", { class: "error-state" },
                el("p", { class: "error-state__title", text: "Erro ao carregar" }),
                el("p", { class: "error-state__message", text: err.message }),
                el("button", { class: "btn btn--ghost", text: "Tentar novamente", onclick: () => route(view) }),
            ),
        ));
    }
}

async function router() {
    const root = document.getElementById("app");
    if (currentHash() === "#login") {
        renderLogin(root);
        return;
    }
    let view = document.getElementById("view");
    if (!view) view = renderLayout(root);
    renderNav();
    await route(view);
}

session.init();
window.addEventListener("hashchange", router);
if (!location.hash) location.hash = "#overview";
router();
