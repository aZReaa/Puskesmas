## 2024-05-14 - Accessible Flash Messages
**Learning:** Flash messages and dynamic toasts added dynamically or upon redirect often go unnoticed by screen reader users if they don't have proper ARIA attributes.
**Action:** Always add `role="alert"` to flash message containers. Also use `aria-live="polite"` for non-critical feedback (like success messages) and `aria-live="assertive"` for critical feedback (like errors).
