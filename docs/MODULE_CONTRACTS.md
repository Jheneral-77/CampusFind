# Proposed integration contract

|Member|Branch|Planned work and reserved routes|
|---|---|---|
|1|feature/authentication|Registration, login, logout and sessions under /auth/register.php, /auth/login.php and /auth/logout.php|
|2|feature/dashboard|Replace temporary /index.php, build /dashboard/index.php, /dashboard/search.php?q=&category=&item_type= and /dashboard/item.php?id= for browsing, filtering and details|
|3|feature/lost-items|Reports, images and personal management under /lost/create.php, /lost/mine.php and /lost/edit.php?id=|
|4|feature/found-items|Reports, images and personal management under /found/create.php, /found/mine.php and /found/edit.php?id=|
|5|feature/claims-admin|Ownership requests at /claims/create.php?item_id=, admin queue at /admin/index.php and decisions and returns via /admin/review.php and /admin/return.php|

Use GET for reads and POST for changes including logout. Use positive integer ids. Review accepts claim_id and decision (approved or rejected). Return accepts item_id. Share category values across both report forms and search. Coordinate changes before modifying shared files.

Require includes/functions.php before output. Member 1 calls startSecureSession(), regenerates the session id on login and sets $_SESSION['user_id'] (int) and $_SESSION['role'] (student or admin) from the database. Clear session data and cookie on logout. Hash with password_hash using PASSWORD_DEFAULT and verify with password_verify. Never accept role from registration.

Call requireUser() for the current id and requireUser('admin') for admin pages. Recheck admin rights in the database before sensitive actions. Scope edits by user_id and item_type from the server. Send csrfToken() in a hidden csrf field and call requireCsrf() before mutations. Use requiredText(value, byteLimit), validate dates, email, lengths and enum allowlists server-side. Bind values and allowlist dynamic sort columns.

```php
$item = queryDb('SELECT title FROM items WHERE id = ?', [$id])->fetch();
if ($item) {
    echo e($item['title']);
}
```

Set $pageTitle before including header.php and close with footer.php. Use .wrap, .btn.btn-primary, .form-control, .card, .alert, .badge.lost or .badge.found and .table inside .table-responsive. Label fields and statuses in words.

## Images and evidence

Members 3 and 4 should agree on one upload helper. Require authenticated POST, CSRF and upload success. Proposed limits are 5 MiB and 12 megapixels. Check actual size, Fileinfo MIME and dimensions before decoding JPEG or PNG, re-encode without metadata, generate a random filename and store only its basename. Prevent execution, traversal and overwrite. Serve via an authorized handler with correct MIME and nosniff. Never publish identifying details used to verify ownership.

Keep ownership_proof private to the claimant and authorized reviewers. Exclude proof from public queries, logs, notifications and screenshots. Collect only necessary text, escape on display and agree retention with TTU before launch.
