
const API_BASE_URL = '/api';

async function request(endpoint, {
    method = 'GET',
    body = null,
    token = null
} = {}) {

    const headers = {
        Accept: 'application/json',
    };

    if (body !== null) {
        headers['Content-Type'] = 'application/json';
    }

    if (token) {
        headers.Authorization = `Bearer ${token}`;
    }

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        method,
        headers,
        body: body !== null ? JSON.stringify(body) : undefined,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        const firstValidationError = data.errors
            ? Object.values(data.errors).flat()[0]
            : null;

        throw new Error(
            firstValidationError ||
            data.message ||
            `Request failed (${response.status})`
        );
    }

    return data;
}

// Authentication APIs
export function authRequest(endpoint, options = {}) {
    return request(`/auth${endpoint}`, options);
}

// Employee and Admin APIs
export function apiRequest(endpoint, options = {}) {
    return request(endpoint, options);
}
