## 2026-06-23 - Add Confirmation to Destructive Data Actions
**Learning:** Destructive actions like deactivating a patient's status must have an explicit confirmation step to prevent accidental state changes, which improves the overall resilience of the UI and reduces user errors.
**Action:** Always wrap state-toggling form actions in a native 'confirm' dialog or equivalent modal.
