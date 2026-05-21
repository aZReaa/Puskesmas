## 2026-05-21 - Prevent destructive accidental clicks with confirmation dialogs
**Learning:** Destructive actions like toggling active statuses might be accidentally clicked by users.
**Action:** Always wrap destructive form buttons in native confirmation dialogs (e.g. `onsubmit="return confirm('...');"`) or similar UI patterns to prevent accidental changes.
