## 2024-06-27 - Safe Confirmation Dialogs
**Learning:** Destructive actions need confirmation, but injecting dynamic PHP strings into inline JS handlers (like `onsubmit`) can break HTML attributes if quotes aren't escaped properly.
**Action:** Always combine `json_encode` with HTML escaping (e.g., `<?= e(json_encode($var)) ?>`) and do NOT wrap the PHP tag in single quotes within the attribute (e.g., `onsubmit="return confirm(<?= e(json_encode($message)) ?>);"`).
