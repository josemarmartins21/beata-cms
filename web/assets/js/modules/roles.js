import { el, clear } from "../utils/dom.js";
import { splitPermissionName, resourceLabel } from "../utils/formatters.js";
import { isWebsitePermission, ROLE_ADMIN, ROLE_SUPER_ADMIN } from "../utils/validation.js";
import { dataTable } from "../components/table.js";
import { loader, emptyState, errorState } from "../components/loader.js";
import { badge, roleBadge } from "../components/badge.js";
import { toast } from "../components/toast.js";
import { confirmDialog } from "../components/modal.js";
import { roleService } from "../services/role.service.js";
import { permissionService } from "../services/permission.service.js";
import { session } from "../app.js";

export async function renderRoles(container) {
    const page = el("div", { class: "page" },
        el("header", { class: "page__header" },
            el("h1", { class: "page__title", text: "Cargos" }),
            el("p", { class: "page__subtitle", text: "Consulta de cargos e gestão das permissões associadas" }),
        ),
        el("div", { id: "roles-content" }, loader()),
    );
    container.append(page);
    const node = page.querySelector("#roles-content");

    async function load() {
        clear(node).append(loader());
        try {
            const roles = await roleService.list();
            clear(node);
            if (!roles.length) {
                node.append(emptyState("Sem cargos", "Não existem cargos registados na base de dados."));
                return;
            }
            node.append(dataTable([
                { key: "name", label: "Cargo", render: (r) => el("button", { class: "link-button", text: r.name, onclick: () => location.hash = `#roles/${r.id}` }) },
                { key: "id", label: "ID" },
                { key: "_actions", label: "", render: (r) => el("button", { class: "btn btn--ghost btn--sm", text: "Detalhes", onclick: () => location.hash = `#roles/${r.id}` }) },
            ], roles));
        } catch (err) {
            clear(node).append(errorState(err.message, load));
        }
    }
    await load();
}

export async function renderRoleDetail(container, roleId) {
    const page = el("div", { class: "page" },
        el("a", { class: "back-link", href: "#roles", text: "← Voltar aos cargos" }),
        el("div", { id: "role-detail" }, loader()),
    );
    container.append(page);
    const node = page.querySelector("#role-detail");

    async function load() {
        clear(node).append(loader());
        try {
            const [role, allPerms] = await Promise.all([
                roleService.get(roleId),
                session.can("permissions.view") ? permissionService.list() : [],
            ]);
            clear(node);
            node.append(renderRoleCard(role, allPerms, load));
        } catch (err) {
            clear(node).append(errorState(err.message, load));
        }
    }
    await load();
}

function renderRoleCard(role, allPerms, reload) {
    const assigned = role.permissions || [];
    const assignedIds = new Set(assigned.map((p) => p.id));
    const privileged = role.name === ROLE_ADMIN || role.name === ROLE_SUPER_ADMIN;

    // Agrupar permissões do cargo por recurso
    const groups = new Map();
    for (const p of assigned) {
        const { resource } = splitPermissionName(p.name);
        if (!groups.has(resource)) groups.set(resource, []);
        groups.get(resource).push(p);
    }

    const canAssign = session.can("permissions.assign");
    const canRemove = session.can("permissions.remove");

    // Restrições do backend: cargos não privilegiados só recebem website.*
    const assignable = allPerms.filter((p) =>
        !assignedIds.has(p.id) && (privileged || isWebsitePermission(p.name)));

    const select = el("select", { class: "input" },
        el("option", { value: "", text: "Seleccionar permissão…" }),
        assignable.map((p) => el("option", { value: p.id, text: p.name })),
    );
    const assignBtn = el("button", {
        class: "btn btn--primary", type: "button", text: "Atribuir",
        onclick: async (e) => {
            if (!select.value) { toast.info("Seleccione uma permissão."); return; }
            e.currentTarget.disabled = true;
            try {
                await roleService.assignPermission(role.id, select.value);
                toast.success("Permissão atribuída ao cargo.");
                reload();
            } catch (err) { toast.error(err.message); e.currentTarget.disabled = false; }
        },
    });

    return el("section", { class: "card" },
        el("div", { class: "card__header" },
            el("div", {},
                el("h1", { class: "page__title" }, roleBadge(role.name)),
                el("p", { class: "page__subtitle", text: `ID: ${role.id}` }),
            ),
            canAssign ? el("div", { class: "inline-form" }, select, assignBtn) : null,
        ),
        privileged
            ? el("p", { class: "hint-text", text: "Cargo privilegiado: sem restrições de âmbito na atribuição de permissões." })
            : el("p", { class: "hint-text", text: "Cargos não privilegiados apenas podem receber permissões website.* (restrição do backend)." }),
        groups.size === 0
            ? el("p", { class: "meta-text", text: "Este cargo não tem permissões associadas." })
            : el("div", { class: "perm-groups" },
                [...groups.entries()].map(([resource, perms]) =>
                    el("div", { class: "perm-group" },
                        el("h3", { class: "perm-group__title", text: resourceLabel(resource) }),
                        el("div", { class: "list" }, perms.map((p) => {
                            const { operation } = splitPermissionName(p.name);
                            const protectedPerm = privileged; // serviço protege cargos privilegiados
                            const removable = canRemove && !protectedPerm;
                            return el("div", { class: "list-row" },
                                el("div", {},
                                    el("code", { class: "perm-name", text: p.name }),
                                    operation ? badge(operation, "neutral") : null,
                                ),
                                removable
                                    ? el("button", {
                                        class: "btn btn--ghost btn--sm btn--danger-text", type: "button", text: "Remover",
                                        onclick: async (e) => {
                                            const ok = await confirmDialog({
                                                title: "Remover permissão do cargo",
                                                message: `Remover "${p.name}" do cargo "${role.name}"?`,
                                                confirmLabel: "Remover",
                                                danger: true,
                                            });
                                            if (!ok) return;
                                            e.currentTarget.disabled = true;
                                            try {
                                                await roleService.removePermission(role.id, p.id);
                                                toast.success("Permissão removida.");
                                                reload();
                                            } catch (err) { toast.error(err.message); e.currentTarget.disabled = false; }
                                        },
                                    })
                                    : el("span", { class: "meta-text", text: privileged ? "Protegido" : "" }),
                            );
                        })),
                    )
                ),
            ),
        el("p", { class: "hint-text", text: "Não existem endpoints para criar, editar ou eliminar cargos — estas operações não estão disponíveis por contrato da API." }),
    );
}
