import { el, clear, debounce } from "../utils/dom.js";
import { formatDate, splitPermissionName, resourceLabel } from "../utils/formatters.js";
import { validateUserForm, isWebsitePermission, ROLE_SUPER_ADMIN } from "../utils/validation.js";
import { dataTable } from "../components/table.js";
import { loader, emptyState, errorState } from "../components/loader.js";
import { badge, statusBadge, roleBadge } from "../components/badge.js";
import { toast } from "../components/toast.js";
import { openModal, confirmDialog } from "../components/modal.js";
import { userService } from "../services/user.service.js";
import { roleService } from "../services/role.service.js";
import { permissionService } from "../services/permission.service.js";
import { AUTH_REQUIRED } from "../services/api.service.js";
import { session } from "../app.js";

export async function renderUsers(container) {
    const page = el("div", { class: "page" },
        el("header", { class: "page__header" },
            el("div", {},
                el("h1", { class: "page__title", text: "Utilizadores" }),
                el("p", { class: "page__subtitle", text: "Administração de contas, cargos e permissões" }),
            ),
            session.can("users.create")
                ? el("button", { class: "btn btn--primary", type: "button", text: "+ Novo utilizador", onclick: () => openCreateUserModal(reload) })
                : null,
        ),
        el("div", { class: "toolbar" },
            el("input", {
                class: "input toolbar__search",
                type: "search",
                placeholder: "Pesquisar por nome…",
                oninput: debounce((e) => reload(e.target.value.trim()), 350),
            }),
        ),
        el("div", { id: "users-content" }, loader()),
    );
    container.append(page);

    async function reload(name = "") {
        const node = page.querySelector("#users-content");
        clear(node).append(loader());
        try {
            const users = await userService.list(name || undefined);
            clear(node);
            if (!users.length) {
                node.append(emptyState("Sem utilizadores", name ? `Nenhum utilizador corresponde a "${name}".` : "Ainda não existem utilizadores registados."));
                return;
            }
            node.append(dataTable([
                { key: "name", label: "Nome", render: (u) => el("button", { class: "link-button", text: u.name, onclick: () => location.hash = `#users/${u.id}` }) },
                { key: "email", label: "Email" },
                { key: "status", label: "Estado", render: (u) => statusBadge(u.status === true) },
                { key: "roles", label: "Cargos", render: (u) => el("div", { class: "badge-list" }, (u.roles || []).map((r) => roleBadge(r))) },
                { key: "created_at", label: "Criado em", render: (u) => formatDate(u.created_at) },
                { key: "_actions", label: "", render: (u) => renderRowActions(u, reload, name) },
            ], users));
        } catch (err) {
            clear(node).append(errorState(err.message, () => reload(name)));
        }
    }

    await reload();
}

function renderRowActions(user, reload, searchName) {
    const wrap = el("div", { class: "row-actions" });
    if (session.can("users.view")) {
        wrap.append(el("button", { class: "btn btn--ghost btn--sm", text: "Detalhes", onclick: () => location.hash = `#users/${user.id}` }));
    }
    if (session.can("users.toggle")) {
        wrap.append(el("button", {
            class: "btn btn--ghost btn--sm",
            text: user.status === true ? "Desactivar" : "Activar",
            onclick: async (e) => {
                const btn = e.currentTarget;
                btn.disabled = true;
                try {
                    const updated = await userService.toggleStatus(user.id);
                    toast.success(updated.status === true ? "Utilizador activado." : "Utilizador desactivado.");
                    reload(searchName);
                } catch (err) {
                    toast.error(err.message);
                    btn.disabled = false;
                }
            },
        }));
    }
    if (session.can("users.delete")) {
        wrap.append(el("button", {
            class: "btn btn--ghost btn--sm btn--danger-text",
            text: "Eliminar",
            onclick: async (e) => {
                const isSuper = (user.roles || []).includes(ROLE_SUPER_ADMIN);
                if (isSuper) {
                    toast.error("Utilizadores com o cargo Super Administrador não podem ser eliminados.");
                    return;
                }
                const ok = await confirmDialog({
                    title: "Eliminar utilizador",
                    message: `Eliminar definitivamente "${user.name}" (${user.email})? Esta operação não pode ser anulada.`,
                    confirmLabel: "Eliminar",
                    danger: true,
                });
                if (!ok) return;
                try {
                    await userService.remove(user.id);
                    toast.success("Utilizador eliminado com sucesso.");
                    reload(searchName);
                } catch (err) {
                    toast.error(err.message);
                }
            },
        }));
    }
    return wrap;
}

// ---------- Criação ----------
function openCreateUserModal(onDone) {
    const fields = {};
    const form = el("form", { class: "form", novalidate: "novalidate" },
        fieldRow(fields, "name", "Nome", "text", "Nome completo"),
        fieldRow(fields, "email", "Email", "email", "nome@exemplo.com"),
        fieldRow(fields, "password", "Palavra-passe", "password", "••••••••"),
        fieldRow(fields, "password_confirmation", "Confirmar palavra-passe", "password", "••••••••"),
    );
    const modal = openModal({
        title: "Novo utilizador",
        content: form,
        actions: [
            { label: "Cancelar", className: "btn--ghost" },
            {
                label: "Criar utilizador",
                className: "btn--primary",
                onClick: async (m) => {
                    const values = {
                        name: fields.name.input.value.trim(),
                        email: fields.email.input.value.trim(),
                        password: fields.password.input.value,
                        passwordConfirmation: fields.password_confirmation.input.value,
                    };
                    const errors = validateUserForm(values);
                    showFieldErrors(fields, errors);
                    if (Object.keys(errors).length) return false;
                    const btn = m.footer.querySelector(".btn--primary");
                    btn.disabled = true; btn.textContent = "A criar…";
                    try {
                        // Sem campo `role` — falha conhecida no service de atribuição.
                        const created = await userService.create({
                            name: values.name,
                            email: values.email,
                            password: values.password,
                            password_confirmation: values.passwordConfirmation,
                        });
                        toast.success(`Utilizador "${created.name}" criado (estado inicial: inactivo).`);
                        onDone();
                        return true;
                    } catch (err) {
                        if (err.validationErrors) showFieldErrors(fields, err.validationErrors);
                        else toast.error(err.message);
                        btn.disabled = false; btn.textContent = "Criar utilizador";
                        return false;
                    }
                },
            },
        ],
    });
    setTimeout(() => fields.name.input.focus(), 100);
    return modal;
}

// ---------- Detalhe ----------
export async function renderUserDetail(container, userId) {
    const page = el("div", { class: "page" },
        el("a", { class: "back-link", href: "#users", text: "← Voltar aos utilizadores" }),
        el("div", { id: "user-detail" }, loader()),
    );
    container.append(page);
    const node = page.querySelector("#user-detail");
    await load();

    async function load() {
        clear(node).append(loader());
        try {
            const [user, perms, roles] = await Promise.all([
                userService.get(userId),
                session.can("permissions.view") ? userService.permissions(userId) : null,
                session.can("roles.view") ? roleService.list() : [],
            ]);
            clear(node);
            node.append(renderUserHeader(user, load));
            node.append(renderRolesCard(user, roles, load));
            if (perms) node.append(renderPermissionsCard(perms));
        } catch (err) {
            clear(node).append(errorState(err.message, load));
        }
    }
}

function renderUserHeader(user, reload) {
    const status = user.status === true;
    return el("section", { class: "card" },
        el("div", { class: "card__header" },
            el("div", {},
                el("h1", { class: "page__title", text: user.name }),
                el("p", { class: "page__subtitle", text: user.email }),
                el("div", { class: "badge-list" },
                    statusBadge(status),
                    el("span", { class: "meta-text", text: `Criado em ${formatDate(user.created_at)}` }),
                ),
            ),
            el("div", { class: "row-actions" },
                session.can("users.update")
                    ? el("button", { class: "btn btn--ghost", text: "Editar", onclick: () => openEditUserModal(user, reload) })
                    : null,
                session.can("users.toggle")
                    ? el("button", {
                        class: "btn btn--ghost",
                        text: status ? "Desactivar" : "Activar",
                        onclick: async (e) => {
                            e.currentTarget.disabled = true;
                            try {
                                await userService.toggleStatus(user.id);
                                toast.success("Estado actualizado.");
                            } catch (err) { toast.error(err.message); }
                            reload();
                        },
                    })
                    : null,
            ),
        ),
        el("p", { class: "hint-text",
            text: "Nota: o estado activo/inactivo não bloqueia o login na autenticação actual — é apenas um marcador persistido." }),
    );
}

function renderRolesCard(user, roles, reload) {
    const userRoles = user.roles || [];
    const canAssign = session.can("roles.assign");
    const canRemove = session.can("roles.remove");
    const isSuperAdmin = userRoles.includes(ROLE_SUPER_ADMIN);
    const canPromote = session.isSuperAdmin();

    const assignSelect = el("select", { class: "input" },
        el("option", { value: "", text: "Seleccionar cargo…" }),
        roles.filter((r) => !userRoles.includes(r.name)).map((r) => el("option", { value: r.id, text: r.name })),
    );
    const assignBtn = el("button", {
        class: "btn btn--primary", type: "button", text: "Atribuir",
        onclick: async (e) => {
            const roleId = assignSelect.value;
            if (!roleId) { toast.info("Seleccione um cargo."); return; }
            e.currentTarget.disabled = true;
            try {
                await userService.assignRole(user.id, roleId);
                toast.success("Cargo atribuído.");
                reload();
            } catch (err) { toast.error(err.message); e.currentTarget.disabled = false; }
        },
    });

    const rows = userRoles.map((roleName) => {
        const role = roles.find((r) => r.name === roleName);
        const removable = canRemove
            && roleName !== ROLE_SUPER_ADMIN
            && userRoles.length > 1; // nunca remover o último cargo
        return el("div", { class: "list-row" },
            roleBadge(roleName),
            removable
                ? el("button", {
                    class: "btn btn--ghost btn--sm btn--danger-text", type: "button", text: "Remover",
                    onclick: async (e) => {
                        const ok = await confirmDialog({
                            title: "Remover cargo",
                            message: `Remover o cargo "${roleName}" de ${user.name}?`,
                            confirmLabel: "Remover",
                            danger: true,
                        });
                        if (!ok) return;
                        e.currentTarget.disabled = true;
                        try {
                            await userService.removeRole(user.id, role.id);
                            toast.success("Cargo removido.");
                            reload();
                        } catch (err) { toast.error(err.message); e.currentTarget.disabled = false; }
                    },
                })
                : el("span", { class: "meta-text", text: roleName === ROLE_SUPER_ADMIN ? "Não removível" : "Último cargo" }),
        );
    });

    return el("section", { class: "card" },
        el("div", { class: "card__header" },
            el("h2", { class: "section-title", text: "Cargos" }),
            canAssign ? el("div", { class: "inline-form" }, assignSelect, assignBtn) : null,
        ),
        userRoles.length
            ? el("div", { class: "list" }, rows)
            : el("p", { class: "meta-text", text: "Este utilizador não tem cargos atribuídos." }),
        canPromote && !userRoles.includes("Administrador")
            ? el("div", { class: "promote-box" },
                el("p", { class: "hint-text", text: "Operação restrita ao Super Administrador." }),
                el("button", {
                    class: "btn btn--danger", type: "button", text: "Promover a Administrador",
                    onclick: async (e) => {
                        const ok = await confirmDialog({
                            title: "Promover a Administrador",
                            message: `Promover ${user.name} a Administrador? Esta operação é restrita e deve ser usada com cautela.`,
                            confirmLabel: "Promover",
                            danger: true,
                        });
                        if (!ok) return;
                        e.currentTarget.disabled = true;
                        try {
                            await userService.promote(user.id);
                            toast.success("Utilizador promovido a Administrador.");
                            reload();
                        } catch (err) { toast.error(err.message); e.currentTarget.disabled = false; }
                    },
                }),
            )
            : null,
    );
}

// ---------- Permissões do utilizador ----------
function renderPermissionsCard(perms) {
    const directIds = new Set((perms.direct || []).map((p) => p.id));
    const effectiveSet = new Set(perms.effective || []);

    const card = el("section", { class: "card" },
        el("div", { class: "card__header" },
            el("h2", { class: "section-title", text: "Permissões" }),
        ),
        el("div", { class: "perms-grid" },
            permColumn("Directas", perms.direct || [], (p) => canRemovePerm(p), removeDirect),
            permColumn("Herdadas", (perms.inherited || []).map((p) => ({ ...p, sub: `via ${p.role}` })), () => null),
            permColumn("Efectivas", (perms.effective || []).map((name) => ({ name })), () => null),
        ),
    );

    function canRemovePerm(p) {
        return session.can("permissions.remove") && directIds.has(p.id) && isWebsitePermission(p.name);
    }

    function permColumn(title, items, actionFor) {
        return el("div", { class: "perm-column" },
            el("h3", { class: "perm-column__title", text: `${title} (${items.length})` }),
            items.length
                ? el("div", { class: "list" }, items.map((p) => {
                    const action = actionFor(p);
                    const inheritedAlso = title === "Directas" && (perms.inherited || []).some((i) => i.name === p.name);
                    return el("div", { class: "list-row" },
                        el("div", {},
                            el("code", { class: "perm-name", text: p.name }),
                            p.sub ? el("span", { class: "meta-text", text: ` ${p.sub}` }) : null,
                            inheritedAlso ? badge("também herdada", "info") : null,
                        ),
                        action,
                    );
                }))
                : el("p", { class: "meta-text", text: "Nenhuma." }),
        );
    }

    async function removeDirect(p, btn) {
        const ok = await confirmDialog({
            title: "Remover permissão directa",
            message: `Remover a permissão "${p.name}" de ${perms.userName || "este utilizador"}?`,
            confirmLabel: "Remover",
            danger: true,
        });
        if (!ok) return;
        btn.disabled = true;
        try {
            await userService.removePermission(currentUserId(), p.id);
            toast.success("Permissão removida.");
            location.reload(); // re-render simples e seguro
        } catch (err) { toast.error(err.message); btn.disabled = false; }
    }

    // Atribuição directa limitada a website.*
    if (session.can("permissions.assign")) {
        permissionService.list().then((all) => {
            const allowed = all.filter((p) => isWebsitePermission(p.name) && !directIds.has(p.id));
            if (!allowed.length) return;
            const select = el("select", { class: "input" },
                el("option", { value: "", text: "Seleccionar permissão website.*…" }),
                allowed.map((p) => el("option", { value: p.id, text: p.name })),
            );
            const btn = el("button", {
                class: "btn btn--primary", type: "button", text: "Atribuir directamente",
                onclick: async (e) => {
                    if (!select.value) { toast.info("Seleccione uma permissão."); return; }
                    e.currentTarget.disabled = true;
                    try {
                        await userService.assignPermission(currentUserId(), select.value);
                        toast.success("Permissão atribuída.");
                        location.reload();
                    } catch (err) { toast.error(err.message); e.currentTarget.disabled = false; }
                },
            });
            card.querySelector(".card__header").append(el("div", { class: "inline-form" }, select, btn));
        }).catch(() => { /* permissões indisponíveis — sem controlos */ });
    }

    return card;
}

function currentUserId() {
    return location.hash.split("/")[1];
}

// ---------- Edição ----------
function openEditUserModal(user, onDone) {
    const fields = {};
    const form = el("form", { class: "form", novalidate: "novalidate" },
        fieldRow(fields, "name", "Nome", "text", user.name),
        fieldRow(fields, "email", "Email", "email", user.email),
    );
    openModal({
        title: `Editar ${user.name}`,
        content: el("div", {},
            form,
            el("p", { class: "hint-text", text: "O estado não pode ser alterado por este formulário — use Activar/Desactivar." }),
        ),
        actions: [
            { label: "Cancelar", className: "btn--ghost" },
            {
                label: "Guardar",
                className: "btn--primary",
                onClick: async (m) => {
                    const values = {
                        name: fields.name.input.value.trim(),
                        email: fields.email.input.value.trim(),
                    };
                    const errors = validateUserForm(values, { isCreate: false });
                    showFieldErrors(fields, errors);
                    if (Object.keys(errors).length) return false;
                    const btn = m.footer.querySelector(".btn--primary");
                    btn.disabled = true;
                    try {
                        await userService.update(user.id, values);
                        toast.success("Utilizador actualizado.");
                        onDone();
                        return true;
                    } catch (err) {
                        if (err.validationErrors) showFieldErrors(fields, err.validationErrors);
                        else toast.error(err.message);
                        btn.disabled = false;
                        return false;
                    }
                },
            },
        ],
    });
}

// ---------- Helpers de formulário ----------
function fieldRow(fields, key, label, type, placeholder) {
    const error = el("p", { class: "field-error", text: "" });
    const input = el("input", { class: "input", type, name: key, placeholder });
    const row = el("div", { class: "form-field" },
        el("label", { class: "form-label", for: key, text: label }),
        input,
        error,
    );
    input.addEventListener("input", () => { error.textContent = ""; input.classList.remove("input--error"); });
    fields[key] = { input, error };
    return row;
}

function showFieldErrors(fields, errors) {
    for (const [key, field] of Object.entries(fields)) {
        const messages = errors[key];
        if (Array.isArray(messages) ? messages.length : messages) {
            field.error.textContent = Array.isArray(messages) ? messages.join(" ") : messages;
            field.input.classList.add("input--error");
        }
    }
}
