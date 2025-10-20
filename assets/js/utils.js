// assets/js/utils.js
// Small utility helpers used across modules.

// escapeHtml: basic HTML escaping to prevent injection when inserting text into the DOM
export function escapeHtml(s) { if (!s) return ''; return String(s).replace(/[&<>\"]/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ch])); }

// debounce: returns a debounced version of a function (useful for input handlers)
export function debounce(fn, wait = 250) { let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), wait); }; }
