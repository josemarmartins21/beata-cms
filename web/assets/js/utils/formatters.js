export function formatDate(iso) {
    if (!iso) return "—";
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return "—";
    return d.toLocaleDateString("pt-PT", { day: "2-digit", month: "2-digit", year: "numeric" });
}

/** Divide "website.view" em { resource: "website", operation: "view" }. */
export function splitPermissionName(name) {
    const idx = name.indexOf(".");
    if (idx === -1) return { resource: name, operation: "" };
    return { resource: name.slice(0, idx), operation: name.slice(idx + 1) };
}

export const RESOURCE_LABELS = {
    website: "Website",
    pages: "Pages",
    sections: "Sections",
    "social-links": "Social Links",
    "business-hours": "Business Hours",
    users: "Users",
    roles: "Roles",
    permissions: "Permissions",
};

export function resourceLabel(resource) {
    return RESOURCE_LABELS[resource] || resource;
}
