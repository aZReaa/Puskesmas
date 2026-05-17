
## 2024-05-17 - Safe Escaping in Inline JS Handlers
**Learning:** When injecting dynamic PHP strings into inline JavaScript handlers (like `onsubmit="return confirm('...')"`), using `json_encode` within HTML escaping (`e()`) securely handles quotes and prevents breaking the HTML attribute or introducing XSS.
**Action:** Always combine `e(json_encode($var))` when injecting PHP strings into JavaScript within HTML attributes.
