# campusfind_db

Import [schema.sql](../database/schema.sql) using [setup](SETUP.md). CREATE IF NOT EXISTS preserves existing objects and does not migrate mismatched schemas. Compare SHOW CREATE TABLE before integrating changes. Use strict SQL mode, InnoDB, utf8mb4 and UTC timestamps.

Every table has an unsigned auto-increment id, created_at and automatically maintained updated_at.

|Table|Additional fields and rules|
|---|---|
|users|full_name, unique email, password_hash, role (student by default or admin)|
|items|user_id references users, title, description, category, location, item_type (lost or found), nullable image_path, item_date, status (open by default, claimed or returned)|
|claims|item_id references items, claimant_id references users, ownership_proof, status (pending by default, approved or rejected), nullable reviewed_by references users, nullable reviewed_at|

A user can post many items and submit or review many claims. Each item can have multiple claimants. Proposed rule allows one claim per user per item including rejected claims. Referenced rows cannot be deleted. No accounts are seeded.

Member 5 should lock the item row with SELECT FOR UPDATE in a transaction for submissions and reviews. Check open status, prevent self-claims and verify pending status before deciding. Record reviewer and UTC time. Approval marks the item claimed and rejects competing pending claims in the same transaction. Rejection alone leaves it open. Allow only claimed items to become returned after confirmed handover. Roll back on error. These business rules require application code.
