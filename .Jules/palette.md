
## 2026-04-26 - [Confirmation Dialogs on Destructive Actions]
**Learning:** Native `confirm()` dialogs are simple, universally accessible (screen readers understand native browser alerts perfectly), and provide immediate safety against accidental destructive actions like deactivating a user account.
**Action:** Use native browser confirmation dialogs (`onclick="return confirm('...')`) for quick, reliable UX wins on destructive or high-impact state change buttons when custom modal components are not available.
