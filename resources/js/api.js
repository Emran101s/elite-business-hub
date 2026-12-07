/** Same-origin JSON request with the CSRF token. Validation errors come back as { field: message }. */
export async function api(method, url, body) {
    let response;

    try {
        response = await fetch(url, {
            method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
            body: body === undefined ? undefined : JSON.stringify(body),
        });
    } catch {
        throw { message: 'The server cannot be reached. Your change was not saved.', fields: {} };
    }

    // Session ended or the token expired: reload to the sign-in page.
    if (response.status === 401 || response.status === 419) {
        window.location.reload();
    }

    const payload = await response.json().catch(() => ({}));

    if (!response.ok) {
        const fields = Object.fromEntries(Object.entries(payload.errors ?? {}).map(([key, messages]) => [key, messages[0]]));
        const message = response.status === 403 ? 'Your role does not allow this.' : payload.message || 'The request failed.';

        throw { message: Object.values(fields)[0] ?? message, fields };
    }

    return payload;
}
