import { el, clear } from "../utils/dom.js";
import { splitPermissionName, resourceLabel } from "../utils/formatters.js";
import { dataTable } from "../components/table.js";
import { loader, emptyState, errorState } from "../components/loader.js";
import { badge } from "../components/badge.js";
import { permissionService } from "../services/permission.service.js";

const OPERATION_LABELS = {
    view: "view", create: "create", update: "update", delete: "delete",
    toggle: "toggle", reorder: "reorder", assign: "assign", remove: "remove",
};

export async function renderPermissions(container) {
    const page = el("div", { class: "page" },
        el("header", { class: "page__header" },
            el("h1", { class: "page__title", text: "Permissões" }),
            el("p", { class: "page__subtitle", text: "Catálogo de permissões organizado por recurso (só leitura — sem criação/edição por contrato da API)" }),
        ),
        el("div", { id: "permissions-content" }, loader()),
    );
    container.append(page);
    const node = page.querySelector("#permissions-content");

    async function load() {
        clear(node).append(loader());
        try {
            const perms = await permissionService.list();
            clear(node);
            if (!perms.length) {
                node.append(emptyState("Sem permissões", "A base de dados não contém permissões seedadas."));
                return;
            }
            // Agrupamentos derivados do nome da permissão — nada inventado.
            const groups = new Map();
            for (const p of perms) {
                const { resource } = splitPermissionName(p.name);
                if (!groups.has(resource)) groups.set(resource, []);
                groups.get(resource).push(p);
            }
            node.append(el("div", { class: "perm-groups" },
                [...groups.entries()].map(([resource, items]) =>
                    el("div", { class: "perm-group" },
                        el("h3", { class: "perm-group__title", text: resourceLabel(resource) }),
                        dataTable([
                            { key: "name", label: "Permissão", render: (p) => el("code", { class: "perm-name", text: p.name }) },
                            { key: "op", label: "Operação", render: (p) => badge(splitPermissionName(p.name).operation || "—", "neutral") },
                            { key: "id", label: "ID" },
                        ], items),
                    )
                ),
            ));
        } catch (err) {
            clear(node).append(errorState(err.message, load));
        }
    }
    await load();
}
