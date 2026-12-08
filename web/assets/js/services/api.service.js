import { API_CONFIG } from "../config/api.config.js";
import { readCookie } from "../utils/dom.js";

export class ApiError extends Error {
    constructor(message, { status = 0, validationErrors = null, code = null } = {}) {
        super(message);
        this.name = "ApiError";
        this.status = status;
        this.validationErrors = validationErrors;
        this.code = code;
    }
}

export const AUTH_REQUIRED = "AUTH_REQUIRED";
export const FORBIDDEN = "FORBIDDEN";
export const NOT_FOUND = "NOT_FOUND";
export const VALIDATION_FAILED = "VALIDATION_FAILED";
export const SERVER_ERROR = "SERVER_ERROR";

async function parseBody(response) {
    try {
        return await response.json();
    } catch {
        return null; // respostas sem corpo (ex.: 204 mal configurado)
    }
}

function friendlyMessageFor(status) {
    switch (status) {
        case 401: return "A sua sessão expirou ou não está autenticado. Faça login novamente.";
        case 403: return "Não tem autorização para executar esta operação.";
        case 404: return "O recurso solicitado não foi encontrado.";
        case 500: return "Ocorreu um erro interno no servidor. Tente novamente mais tarde.";
        default: return `O pedido falhou (HTTP ${status}).`;
    }
}

function errorCodeFor(status) {
    switch (status) {
        case 401: return AUTH_REQUIRED;
        case 403: return FORBIDDEN;
        case 404: return NOT_FOUND;
        case 422: return VALIDATION_FAILED;
        case 500: return SERVER_ERROR;
        default: return null;
    }
}

/**
 * Cliente HTTP centralizado.
 * - credentials: "include" (sessão stateful Sanctum)
 * - X-XSRF-TOKEN em mutações
 * - Reconhece o envelope { success, message, data } e o formato 422 { message, errors }
 * - Trata 204 sem corpo
 */
export async function apiRequest(path, { method = "GET", body } = {}) {
    const headers = { Accept: "application/json" };
    const hasBody = body !== undefined && body !== null;
    if (hasBody) headers["Content-Type"] = "application/json";

    if (method !== "GET") {
        const xsrf = readCookie("XSRF-TOKEN");
        if (xsrf) headers["X-XSRF-TOKEN"] = decodeURIComponent(xsrf);
    }

    let response;
    try {
        response = await fetch(`${API_CONFIG.baseUrl}${API_CONFIG.apiPrefix}${path}`, {
            method,
            credentials: "include",
            headers,
            ...(hasBody ? { body: JSON.stringify(body) } : {}),
        });
    } catch {
        throw new ApiError("Não foi possível contactar o servidor. Verifique a ligação.", { code: "NETWORK" });
    }

    const payload = response.status === 204 ? null : await parseBody(response);

    if (response.ok) {
        if (payload && typeof payload === "object" && "success" in payload) {
            if (payload.success === false) {
                throw new ApiError(payload.message || "Operação recusada pelo servidor.", {
                    status: response.status,
                });
            }
            return payload.data !== undefined ? payload.data : payload;
        }
        return payload; // rotas sem envelope (ex.: /api/public/* não usadas aqui)
    }

    if (response.status === 422 && payload && payload.errors) {
        throw new ApiError(payload.message || "Dados inválidos.", {
            status: 422,
            code: VALIDATION_FAILED,
            validationErrors: payload.errors,
        });
    }

    const message =
        (payload && (payload.message || payload.error)) || friendlyMessageFor(response.status);
    throw new ApiError(message, { status: response.status, code: errorCodeFor(response.status) });
}

/** Inicializa/renova o cookie CSRF do Sanctum. */
export async function ensureCsrfCookie() {
    await fetch(`${API_CONFIG.baseUrl}/sanctum/csrf-cookie`, {
        method: "GET",
        credentials: "include",
        headers: { Accept: "application/json" },
    });
}
