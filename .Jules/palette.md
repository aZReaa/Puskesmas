## 2024-05-15 - Prevent Accidental State Changes with Confirmation Dialogs
**Learning:** Destructive actions or significant state changes (like deactivating a user) should always have a confirmation step to prevent accidental clicks. This is a critical UX safeguard. Using native JS `onclick="return confirm('...');"` is a simple, lightweight way to add this without complex dependencies or custom UI components.
**Action:** Always evaluate if an action button changes significant state, and if so, wrap it in a confirmation dialogue.
