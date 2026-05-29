## 2024-05-24 - [Destructive Action Confirmation]
**Learning:** Destructive actions like toggling active status should always have a native confirmation dialog to prevent accidental clicks. This is especially true for list views where buttons are close together.
**Action:** Add `onsubmit="return confirm('...');"` to forms with destructive actions.
