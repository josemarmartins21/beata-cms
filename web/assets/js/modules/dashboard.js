import { el } from "../utils/dom.js";
import { loader, emptyState } from "../components/loader.js";
import { userService } from "../services/user.service.js";
import { roleService } from "../services/role.service.js";
import { permissionService } from "../services/permission.service.js";

const QUICK_LINKS = [
    { hash: "#users", title: "Gestão de utilizadores", desc: "Listar, criar, editar e gerir estados" },
    { hash: "#roles", title: "Gestão de cargos", desc: "Consultar cargos e permissões associadas" },
    { hash: "#permissions", title: "Gestão de permissões", desc: "Catálogo de permissões por recurso" },
];

export async function renderDashboard(container) {
    container.append(el("div", { class: "page" },
        el("header", { class: "page__header" },
            el("h1", { class: "page__title", text: "Overview" }),
            el("p", { class: "page__subtitle", text: "Indicadores administrativos do módulo de autorizações" }),
        ),
        el("div", { id: "dashboard-stats" }, loader()),
        el("section", { class: "quick-links" },
            el("h2", { class: "section-title", text: "Acesso rápido" }),
            el("div", { class: "quick-links__grid" },
                QUICK_LINKS.map((link) =>
                    el("a", { class: "quick-link", href: link.hash },
                        el("span", { class: "quick-link__title", text: link.title }),
                        el("span", { class: "quick-link__desc", text: link.desc }),
                    )
                )
            ),
        ),
    ));

    const statsNode = container.querySelector("#dashboard-stats");
    try {
        // Os indicadores são calculados a partir das respostas reais — sem dados fictícios.
        const [users, roles, permissions] = await Promise.all([
            userService.list(),
            roleService.list(),
            permissionService.list(),
        ]);
        const active = users.filter((u) => u.status === true).length;
        const stats = [
            { label: "Total de utilizadores", value: users.length },
            { label: "Utilizadores activos", value: active },
            { label: "Utilizadores inactivos", value: users.length - active },
            { label: "Total de cargos", value: roles.length },
            { label: "Permissões disponíveis", value: permissions.length },
        ];
        statsNode.textContent = "";
        statsNode.append(el("div", { class: "stats-grid" },
            stats.map((s) =>
                el("div", { class: "stat-card" },
                    el("span", { class: "stat-card__value", text: String(s.value) }),
                    el("span", { class: "stat-card__label", text: s.label }),
                )
            ),
        ));
    } catch (err) {
        statsNode.textContent = "";
        statsNode.append(emptyState(
            "Indicadores indisponíveis",
            err.message || "Não foi possível carregar os dados administrativos.",
        ));
    }
}
