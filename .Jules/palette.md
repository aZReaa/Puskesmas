## 2024-05-24 - [Add confirmation dialog to state-changing forms]
**Learning:** Users can accidentally click on buttons that toggle active/inactive states for patients in lists, which requires a confirmation step to prevent unintended service disruption.
**Action:** Added a native JS `confirm()` dialog with dynamic messaging on the form `onsubmit` event to verify user intent before submitting the form.
