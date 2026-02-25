const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000/api/v1';

export async function fetchNews() {
  const response = await fetch(`${API_BASE}/news`);
  if (!response.ok) throw new Error('Failed to fetch news');
  return response.json();
}

export async function createNews(payload) {
  const response = await fetch(`${API_BASE}/news`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload),
  });

  if (!response.ok) {
    const message = await response.text();
    throw new Error(message || 'Failed to create news');
  }

  return response.json();
}
