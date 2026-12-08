import { apiRequest } from "./api.service.js";

export const userService = {
    list: (name) =>
        apiRequest(name ? `/admin/users?name=${encodeURIComponent(name)}` : "/admin/users"),
    get: (id) => apiRequest(`/admin/users/${id}`),
    create: ({ name, email, password, password_confirmation }) =>
        // IMPORTANTE: não enviar `role` — falha conhecida no service de atribuição.
        // O cargo é atribuído depois via PUT /users/{user}/roles/{role}.
        apiRequest("/admin/users", {
            method: "POST",
            body: { name, email, password, password_confirmation },
        }),
    update: (id, { name, email }) =>
        apiRequest(`/admin/users/${id}`, { method: "PUT", body: { name, email } }),
    toggleStatus: (id) => apiRequest(`/admin/users/${id}/toggle`, { method: "PATCH" }),
    remove: (id) => apiRequest(`/admin/users/${id}`, { method: "DELETE" }),
    permissions: (id) => apiRequest(`/admin/users/${id}/permissions`),
    assignRole: (userId, roleId) =>
        apiRequest(`/admin/users/${userId}/roles/${roleId}`, { method: "PUT" }),
    removeRole: (userId, roleId) =>
        apiRequest(`/admin/users/${userId}/roles/${roleId}`, { method: "DELETE" }),
    promote: (userId) =>
        apiRequest(`/admin/users/${userId}/roles/administrator`, { method: "PUT" }),
    assignPermission: (userId, permissionId) =>
        apiRequest(`/admin/users/${userId}/permissions/${permissionId}`, { method: "PUT" }),
    removePermission: (userId, permissionId) =>
        apiRequest(`/admin/users/${userId}/permissions/${permissionId}`, { method: "DELETE" }),
};
