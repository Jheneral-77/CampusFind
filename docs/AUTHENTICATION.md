# Member 1 • CampusFind authentication

Registration, sign-in, sign-out and account access use the foundation users table and PDO helpers. No migration or seeded administrator is required.

## Run locally

Follow [SETUP](SETUP.md) to import the schema into the authorized development instance and configure the ignored config/database.php. Use PHP 8 with pdo_mysql, mbstring and Argon2id support. Allow PHP to create and write storage/auth-limits outside public. Only public/ should be web-accessible.

```powershell
Set-Location "$HOME\Documents\GitHub\CampusFind"
$env:CAMPUSFIND_IDLE_SECONDS = '1800'
& 'C:\xampp\php\php.exe' -S localhost:8000 -t public
```

Visit /auth/register.php or /auth/login.php. Stop with Ctrl+C. Production requires HTTPS and a session storage lifetime at least as long as the desired idle window. Bootstrap 5 loads from jsDelivr. Local styles and form submission work independently.

## Workflow

- Registration trims names, lowercases trimmed email addresses and validates both. No domain restriction applies. The unique email constraint handles concurrent duplicates. Only student is inserted, regardless of submitted role.
- Use 15–256 Unicode characters including at least one non-space. Spaces are preserved. NUL and invalid UTF-8 are rejected. The minimum suits single-factor login. The upper bound limits work without truncation. Prefer a unique passphrase or password manager. New hashes use password_hash with Argon2id to support long input. See [NIST password guidance](https://pages.nist.gov/800-63-4/sp800-63b.html) and [OWASP password storage](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html).
- Registration redirects to sign-in. Login verifies password_hash with password_verify. Only trusted database roles determine routing. Provision admins separately through an authorized process.
- Successful login rotates the session ID and replaces session contents with integer user_id, role and active_at (Unix seconds). csrf is generated on demand. Cookies use HttpOnly, SameSite=Lax and Secure except local HTTP development. Shared startup enforces idle expiry on the next request. Logout requires POST with CSRF and destroys the server session and cookie.

## Integration

Before any output from a page one directory below public, choose one guard.

```php
require_once __DIR__ . '/../../includes/auth.php';
$user = requireLogin(); // either role
// Use requireAdmin() or requireStudent() instead for restricted pages.
echo e($user['full_name']);
```

currentUser() returns id, full_name and role or null. isLoggedIn() returns a boolean. Guards recheck the database and reject stale roles. Guests redirect to login and a wrong role receives 403. Apply checks to every protected endpoint, including POST handlers. Keep queries scoped to the authenticated owner where required. Call requireCsrf() on mutations.

```html
<form method="post" action="/auth/logout.php">
  <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
  <button type="submit">Sign out</button>
</form>
```

Member 2 protects /dashboard/index.php with requireStudent(). Member 5 protects /admin/index.php with requireAdmin(). Each route automatically replaces /auth/account.php when its PHP file exists. Once both are integrated remove the fallback conditional in dashboard() and retire account.php. Never accept a redirect URL from the form.

## Verification

Use a disposable MySQL schema on a separate test instance and a separate config. Use synthetic data only.

1. Submit blank fields, malformed email, mismatched confirmation and a short password. Check field errors, escaped values and empty password inputs.
2. Register with a long passphrase and an extra role=admin field. Check the stored student role and verify the Argon2id hash with password_verify. Retry with case-changed email and expect a duplicate warning.
3. Check generic failure for wrong passwords and unknown addresses. Six attempts with the same email and IP inside ten minutes should return HTTP 429 on the sixth. Use a fresh address for other tests.
4. Compare session IDs privately across login. Confirm account persistence, escaped identity and student denial on a test requireAdmin() route. Promote a separate test fixture in the isolated database and verify admin access.
5. Reject invalid tokens and GET logout. Sign out with a valid form, then revisit the account URL. Repeat with CAMPUSFIND_IDLE_SECONDS set to 8 before server startup and wait nine seconds after login.
6. Inspect both forms at 360, 390, 768, 1366 and 1920 CSS pixels. Check keyboard focus, visibility toggles, password feedback and horizontal scrolling.

## Operational limits

The single-host limiter uses locked private log files and REMOTE_ADDR. It reserves up to 40 attempts per IP and five per IP/email pair over ten minutes. Success resets the pair. Shared campus networks may need tuning. Expired entries are filtered on access. Periodically remove stale files during maintenance. Multi-server deployment needs shared rate limiting and session storage. Registration discloses duplicate addresses and does not verify mailbox ownership. No breached-password screening, recovery or MFA is included. Keep PHP display_errors off in production and monitor private server logs.
