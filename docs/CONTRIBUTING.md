# Collaboration after foundation approval

Each member owns the branch and paths in [module contracts](MODULE_CONTRACTS.md). Agree shared edits in a separate issue with affected owners. Member 2 owns the replacement index. Avoid formatting unrelated files.

1. Assign yourself a board issue and record acceptance criteria.
2. Run git switch main and git pull --ff-only origin main. Create your listed branch using git switch -c feature/authentication for member 1 or substitute your branch.
3. Develop independently. Lint changed PHP files with php -l, test phone and desktop, denied access, invalid input and the success path.
4. Stage only intended files with git add followed by their paths. Inspect git diff --cached for credentials and private data. Commit under your own identity with an issue reference.
5. Run git push -u origin HEAD and open a pull request to main. Link the issue and include test steps, results and sanitized screenshots.
6. Obtain peer review, resolve conflicts with affected owners, retest integrated changes and merge after approval. Each author follows [deployment](DEPLOYMENT.md) and records their own evidence.
