# Proposed Scrum plan

All estimates and assignments are provisional. No activity is recorded as completed.

|ID|As a user, I want…|Acceptance criteria|Priority|Points|
|---|---|---|---|---|
|CF1|As a developer I want repeatable setup so I can start independently|Fresh import and rerun succeed, status renders, secrets ignored|Must|3|
|CF2|As a student I want an account so my reports stay mine|Unique registration, hashed passwords, valid login, logout revokes access|Must|5|
|CF3|As a student I want to browse so I can identify matches|Homepage and dashboard link to details, filters narrow results, empty state appears|Must|5|
|CF4|As an owner I want to report a loss so others can help|Valid lost report appears, unsafe images fail, only author edits|Must|5|
|CF5|As a finder I want to record an item so it can be recovered|Found report appears with optional safe photo, personal list excludes others|Must|5|
|CF6|As a claimant I want to prove ownership privately|Duplicate blocked, proof hidden from unrelated users|Must|3|
|CF7|As an admin I want to review claims and track handover|Students denied, one approval per item, rejection recorded, return confirmed|Must|5|
|CF8|As a mobile user I want reliable access across devices|Keyboard navigation works and tables scroll within their container|Should|2|
|CF9|As a maintainer I want a verified release so students can use it|HTTPS and private paths checked, five individual deployment records|Must|5|

## Sprint goals

1. Foundation and authentication, CF1–2. Demonstrate fresh setup and authenticated access.
2. Core feature development, CF3–7. Demonstrate report through handover with synthetic data.
3. Integration, testing and deployment, CF8–9. Retest all stories together, resolve defects and verify releases.

Use GitHub Projects columns Product Backlog → To Do → In Progress → In Review → Testing → Done. Track owner, priority, sprint, points and PR. Move failed tests back to In Progress. Done requires acceptance checks, review, merged code and relevant documentation or release evidence.

## Reusable meeting templates

- Planning — date ___ participants ___ goal ___ capacity ___ selected IDs and owners ___ risks ___
- Daily standup — date ___ member ___ yesterday ___ today ___ blockers and help ___
- Review — date ___ attendees ___ demo links ___ criteria met ___ feedback ___ carryover ___
- Retrospective — date ___ keep ___ stop ___ start ___ action owner ___ follow-up date ___
