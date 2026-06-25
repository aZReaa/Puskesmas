## 2024-05-24 - Safe Native JS Confirmation in PHP
**Learning:** Injecting dynamic strings into inline JavaScript handlers inside HTML attributes (like `onsubmit`) can break quotes. Using `json_encode()` inside an HTML escaper `e()` safely formats the string as a JS string literal without needing manual quote wrapping.
**Action:** When adding `confirm()` wrappers in native PHP templates, use the pattern `onsubmit="return confirm(<?= e(json_encode($msg)) ?>);"`.
