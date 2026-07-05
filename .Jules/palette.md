## 2026-07-05 - Add Confirmation Dialog for Destructive Actions
**Learning:** Destructive actions like toggling active status lack friction and can be triggered accidentally, causing unintended changes to critical patient records.
**Action:** Always wrap destructive form submissions with a native `confirm()` dialog. Pass dynamic PHP messages through `json_encode` and `e()` inside double-quoted HTML attributes.
