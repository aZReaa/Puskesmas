## 2024-06-10 - Add confirmation dialogs for destructive actions
**Learning:** Destructive actions like toggling a patient's active status should not happen immediately upon click, as it leads to accidental state changes.
**Action:** Always wrap destructive form actions in a native confirmation dialog using `onsubmit="return confirm('...');"`.
