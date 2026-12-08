import { apiRequest } from "./api.service.js";

export const permissionService = {
    list: () => apiRequest("/admin/permissions"),
};
