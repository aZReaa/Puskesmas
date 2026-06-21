## 2026-06-21 - Prevent Accidental Actions
**Learning:** Destructive or status-changing operations often lack proper safeguards, leading to accidental changes.
**Action:** Always wrap state-altering form buttons in an 'onsubmit="return confirm(...)"' to enforce user intent.
