
## 2026-06-04 - Native Confirmation Dialog Safety
**Learning:** When injecting dynamic strings into inline JavaScript event handlers (like `onsubmit`) within HTML attributes in PHP, combining `json_encode` with HTML escaping (e.g., `<?= e(json_encode($var)) ?>`) prevents breaking the HTML attribute with unescaped quotes.
**Action:** Always wrap destructive form actions in confirmation dialogs and use `json_encode` for any dynamic string values within the inline script.
