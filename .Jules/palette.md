## 2024-10-25 - Confirmation Dialog for State Toggles
**Learning:** Destructive actions or significant state changes (like toggling an active status) can easily be clicked by mistake, causing user frustration and data confusion.
**Action:** Always wrap state-toggling form actions in a native `confirm` dialog, safely escaping dynamic patient names using `json_encode`.
