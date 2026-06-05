## 2024-05-24 - Form Submission Confirmation Dialog
**Learning:** Users can accidentally toggle state without confirmation, leading to unintended changes. Using native `confirm` dialogs is an accessible and simple way to prevent this for important actions.
**Action:** Always add `onsubmit="return confirm('...');"` to forms performing destructive or state-toggling actions.
