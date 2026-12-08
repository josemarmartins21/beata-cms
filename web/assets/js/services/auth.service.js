import { apiRequest, ensureCsrfCookie } from "./api.service.js";
import { API_CONFIG } from "../config/api.config.js";

export const authService = {
    async login(email, password) {
        await ensureCsrfCookie();
        const response = await fetch(`${API_CONFIG.baseUrl}/login`, {
            method: "POST",
            credentials: "include",
            headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
                "X-XSRF-TOKEN": decodeURIComponent(readCookieSafe()),
            },
            body: JSON.stringify({ email, password }),
        });
        if (response.status === 204) return true;
        let payload = null;
        try { payload = await response.json(); } catch { /* 204 ou corpo vazio */ }
        const error = new Error(
            (payload && (payload.message || payload.error)) ||
                (response.status === 422 ? "Credenciais inválidas." : `Falha no login (HTTP ${response.status}).`)
        );
        error.status = response.status;
        if (payload && payload.errors) error.validationErrors = payload.errors;
        throw error;
    },

    async logout() {
        const response = await fetch(`${API_CONFIG.baseUrl}/logout`, {
            method: "POST",
            credentials: "include",
            headers: {
                Accept: "application/json",
                "X-XSRF-TOKEN": decodeURIComponent(readCookieSafe()),
            },
        });
        return response.ok || response.status === 204;
    },
};

function readCookieSafe() {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
    return match ? match[1] : "";
}
