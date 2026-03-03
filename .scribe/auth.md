# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_AUTH_KEY}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

توکن را از مسیرِ <code>POST /auth/login</code> دریافت کنید و آن را به‌صورتِ <code>Authorization: Bearer &lt;access_token&gt;</code> بفرستید.
