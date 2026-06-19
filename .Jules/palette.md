## 2024-05-18 - Safe Native Confirmation Dialogs
**Learning:** Destructive actions like toggling status require native confirmation dialogs. To safely inject dynamic PHP strings into inline JS event handlers (like `onsubmit`), combining `json_encode` with HTML escaping (`e()`) prevents XSS and broken attributes.
**Action:** Always use `e(json_encode($string))` when echoing dynamic messages inside `confirm()` or other inline JavaScript handlers.
