## 2024-05-20 - Add confirmation dialog to destructive actions
**Learning:** Always wrap destructive or significant state-changing form actions (e.g., toggling an active status, deletions) in a native confirmation dialog to prevent accidental changes by the user.
**Action:** Ensure all forms that change critical entity state include an `onsubmit="return confirm('...');"` attribute.
