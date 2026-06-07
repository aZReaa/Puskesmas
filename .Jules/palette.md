## 2024-06-07 - Safe dynamic strings in JS event handlers
**Learning:** In this PHP application, injecting dynamic strings into inline JavaScript event handlers (like `onsubmit="return confirm(...)"`) can break HTML attributes if unescaped double quotes are present.
**Action:** Always combine `json_encode` with HTML escaping `e()` (e.g., `<?= e(json_encode($var)) ?>`) to ensure the string is safely serialized and rendered within HTML attributes.
