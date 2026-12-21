# Proposed release checklist

Target under consideration is ifnotus.space Advanced with a .online domain. Availability and capabilities remain unverified.

1. Confirm PHP 8+, PDO MySQL, Fileinfo, image processing, upload limits, strict MySQL 8 with InnoDB and utf8mb4, backups, TLS, private storage and custom document root support with the provider. Resolve gaps before release.
2. Use an approved staging location. Back up files and database and record rollback steps. Point only the document root at public/. If fixed, place only its contents there and preserve sibling paths for includes, config and storage. Stop if private files cannot be isolated.
3. Provision the assigned database. If the host prefixes names, omit CREATE DATABASE and USE in a deployment copy and import the table statements into the verified empty target. Review migrations for existing data. Configure private database.php with provider host, port, database and least-privilege account.
4. Restrict config to the PHP account, for example 600 on Unix. Start with 644 files and 755 directories where appropriate. Grant PHP write access only to private uploads as needed, disable execution there and avoid world write. Disable display_errors and keep logs private.
5. Configure approved DNS and certificate, redirect HTTP to HTTPS and verify Secure, HttpOnly and SameSite cookies. Check Bootstrap CDN access, database connectivity, responsive pages and 403 or 404 for config, storage and schema URLs. Test unauthorized requests. Restore the approved backup if checks fail.

## Individual evidence

Each author independently deploys their reviewed revision to an agreed isolated preview or coordinated release slot. Record name, index number, branch, commit SHA, PR, date, URL, deployment log excerpt, test result and sanitized screenshot in their issue. Use synthetic data and redact credentials, cookies and proof.

1. Authentication owner demonstrates login and logout.
2. Dashboard owner demonstrates search through item details.
3. Lost owner demonstrates image validation and personal report editing.
4. Found owner demonstrates reporting and restricted edits.
5. Claims owner demonstrates admin decisions, student denial and return tracking.
