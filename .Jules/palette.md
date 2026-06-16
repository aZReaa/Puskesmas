
## 2024-05-24 - Native Confirmation Dialogs for Status Toggles
**Learning:** Destructive or significant state changes (like toggling a patient's active status) without confirmation lead to accidental clicks, especially when placed inline in a data table next to common actions like "Detail" or "Ubah".
**Action:** Always wrap these inline form submissions with `onsubmit="return confirm('...');"` to add a friction point that prevents accidental data modification.
