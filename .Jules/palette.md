## 2024-05-18 - Add confirmation dialog to patient status toggle
**Learning:** Destructive actions without confirmation are prone to accidental clicks, especially in tables where actions are clustered.
**Action:** Always wrap destructive form actions (e.g., toggling an active status, deletions) in a native confirmation dialog (`onsubmit="return confirm('...');"`) to prevent accidental changes by the user.
