
## 2024-04-22 - Add confirmation dialog for toggle patient status
**Learning:** Preventing accidental state changes (like deactivating a patient record) with a simple confirmation dialog significantly improves UX without needing complex frontend libraries. It's a quick win for safety.
**Action:** Always look for destructive or state-changing actions in tables or lists that lack confirmation, and add a native `confirm()` dialog if applicable.
