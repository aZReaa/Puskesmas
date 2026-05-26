## 2026-05-26 - Add Confirmation Dialog for Destructive Actions
**Learning:** Actions that modify important state, like toggling user access (active/inactive status) without confirmation, can lead to accidental modifications by users.
**Action:** Wrap destructive form actions (like toggling status) in a native confirmation dialog (e.g., `onsubmit="return confirm(...)"`) to prevent accidental clicks.
