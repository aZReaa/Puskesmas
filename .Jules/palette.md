
## 2024-05-28 - Prevent Accidental Destructive Actions
**Learning:** Toggling statuses directly from a data table without confirmation can lead to accidental changes that disrupt user workflow.
**Action:** Always wrap destructive form actions (e.g., toggling an active status) in a native confirmation dialog (`onsubmit="return confirm(...);"`) and use `json_encode` combined with HTML escaping for dynamic strings to prevent breaking HTML attributes.
