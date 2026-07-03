## 2024-05-24 - [Destructive Action Confirmation]
**Learning:** Toggling user/patient status is a destructive action that requires confirmation to prevent accidental state changes, which can unexpectedly restrict user access.
**Action:** Added native `confirm()` dialogs on form submission for status toggles, utilizing `json_encode` for safe escaping of dynamic content within HTML attributes.
