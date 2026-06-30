## 2024-06-30 - Safe Dynamic Strings in Inline JS Handlers
**Learning:** When injecting dynamic PHP strings into inline JS handlers (like `onsubmit="return confirm(...)";`), the risk of XSS or broken HTML syntax is high, especially with quotes in names.
**Action:** Always combine `json_encode()` with HTML escaping (`e()`) and do NOT wrap the PHP output in single/double quotes within the HTML attribute itself (e.g., `onsubmit="return confirm(<?= e(json_encode($message)) ?>);"`).
