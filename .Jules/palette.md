## 2024-05-18 - Missing native confirmation for destructive state-toggling forms
**Learning:** Native form submissions that destructive state (like toggling an active status to inactive or deleting) lacking a confirmation dialog can lead to accidental changes by users that are hard to undo without extra clicks.
**Action:** Always wrap destructive form actions in native confirmation dialogs (e.g. `onsubmit="return confirm('...');"`) when there is no JS framework or modal available to intercept submissions, using json_encode with HTML escaping to prevent quote breaking.
