# Google Cloud Setup Guide (Step-by-Step)

Follow these exact steps to enable Google Login for **ANY user** (HR, friends, etc.).

## Phase 1: Create Project
1.  Go to [Google Cloud Console](https://console.cloud.google.com/).
2.  Click the dropdown next to the Google Cloud logo (top left) -> **New Project**.
3.  Name it "Todo App" and click **CREATE**.
4.  Wait for the notification and click **SELECT PROJECT**.

## Phase 2: Configure Consent Screen (Crucial for "Public" access)
1.  On the left sidebar, click **APIs & Services** -> **OAuth consent screen**.
2.  **User Type**: Select **External**. (This allows any Google account).
3.  Click **CREATE**.
4.  **App Information**:
    *   **App name**: Todo App
    *   **User support email**: Select your email.
    *   **Developer contact information**: Enter your email again.
5.  Click **SAVE AND CONTINUE** (skip Scopes, skip Test Users for now).
6.  **Summary Page**: scroll to bottom and click **BACK TO DASHBOARD**.
7.  **IMPORTANT**: Under "Publishing status", click the **PUBLISH APP** button.
    *   Confirm by clicking **CONFIRM**.
    *   This makes your login live for everyone!

## Phase 3: Create Credentials (Keys)
1.  Click **Credentials** on the left sidebar.
2.  Click **+ CREATE CREDENTIALS** (top) -> **OAuth client ID**.
3.  **Application type**: Select **Web application**.
4.  **Name**: Todo Web Client (or leave default).
5.  **Authorized redirect URIs**:
    *   Click **+ ADD URI**.
    *   Paste: `http://127.0.0.1:8000/api/auth/google/callback`
6.  Click **CREATE**.

## Phase 4: Copy Keys to Project
1.  A popup will show "OAuth client created".
2.  Copy **Your Client ID**.
3.  Copy **Your Client Secret**.
4.  Open your project folders -> `todo-app` -> `.env`.
5.  Paste them at the bottom:

```env
GOOGLE_CLIENT_ID=your_copied_client_id
GOOGLE_CLIENT_SECRET=your_copied_client_secret
GOOGLE_REDIRECT_URL=http://127.0.0.1:8000/api/auth/google/callback
```

6.  Save the file.
7.  **Restart Backend**: Press `Ctrl+C` in your backend terminal and run `sh run_backend.sh`.

You are done! 🎉
