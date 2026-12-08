import { apiRequest } from "./api.service.js";

export const roleService = {
    list: () => apiRequest("/admin/roles"),
    get: (id) => apiRequest(`/admin/roles/${id}`),
    assignPermission: (roleId, permissionId) =>
        apiRequest(`/admin/roles/${roleId}/permissions/${permissionId}`, { method: "PUT" }),
    removePermission: (roleId, permissionId) =>
        apiRequest(`/admin/roles/${roleId}/permissions/${permissionId}`, { method: "DELETE" }),
};
