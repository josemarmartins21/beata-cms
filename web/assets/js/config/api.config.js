/** API Laravel com autenticação stateful Sanctum. */
const configuredBaseUrl = globalThis.BEATA_API_BASE_URL || "http://localhost:8000";

export const API_CONFIG = {
    baseUrl: configuredBaseUrl.replace(/\/+$/, ""),
    apiPrefix: "/api",
};

export const APP_ROUTES = {
    login: "#login",
    dashboard: "#overview",
};
