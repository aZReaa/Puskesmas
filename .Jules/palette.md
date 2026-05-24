## 2026-05-24 - Add Confirmation Dialog for Destructive Actions
**Learning:** Native browser confirmations are an accessible, lightweight way to prevent accidental destructive state changes (like toggling an active status), which is critical for preventing unintended user errors.
**Action:** Always wrap destructive form actions in a native confirmation dialog (`onsubmit="return confirm('...');"`) or equivalent.
