export function validateUserForm({ name, email, password, passwordConfirmation }, { isCreate = true } = {}) {
    const errors = {};
    if (isCreate || name !== undefined) {
        if (!name || !name.trim()) errors.name = "O nome é obrigatório.";
        else if (name.length > 255) errors.name = "O nome não pode exceder 255 caracteres.";
    }
    if (isCreate || email !== undefined) {
        if (!email || !email.trim()) errors.email = "O email é obrigatório.";
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.email = "O email não é válido.";
        else if (email.length > 255) errors.email = "O email não pode exceder 255 caracteres.";
    }
    if (isCreate) {
        if (!password) errors.password = "A palavra-passe é obrigatória.";
        if (!passwordConfirmation) errors.password_confirmation = "A confirmação é obrigatória.";
        else if (password && passwordConfirmation !== password)
            errors.password_confirmation = "As palavras-passe não coincidem.";
    }
    return errors;
}

export function isWebsitePermission(name) {
    return typeof name === "string" && name.startsWith("website.");
}

export const ROLE_SUPER_ADMIN = "Super Administrador";
export const ROLE_ADMIN = "Administrador";
