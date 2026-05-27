
## 2024-05-27 - Safe Injection of Strings in Inline Event Handlers
**Learning:** Using `json_encode` in combination with PHP's `e()` (HTML escaping) ensures that dynamic strings inserted into inline JavaScript event handlers (like `onsubmit="return confirm(...)";`) do not break the HTML attribute if they contain unescaped quotes.
**Action:** Always use `json_encode` within `e()` when passing dynamic text to inline JavaScript in HTML attributes within PHP templates.
