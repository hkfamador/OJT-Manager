// Use this for every API call. It adds the CSRF token automatically.
//   import { api } from '/static/js/shared/api.js';
//   const result = await api('/api/daily-logs', { method: 'POST', body: { activities: '...' } });
// Insert returned text with element.textContent, never innerHTML (XSS protection).
export async function api(url, { method = 'GET', body } = {}) {
  const headers = {
    Accept: 'application/json',
    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
  };
  const options = { method, headers, credentials: 'same-origin' };

  if (body instanceof FormData) {
    options.body = body; // file uploads; in PHP use POST for these
  } else if (body !== undefined) {
    headers['Content-Type'] = 'application/json'; // PHP: read with php://input
    options.body = JSON.stringify(body);
  }

  const response = await fetch(url, options);
  const result = await response.json();
  if (!response.ok || !result.success) {
    throw new Error(result.message || 'Request failed.');
  }
  return result;
}
