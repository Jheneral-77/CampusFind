# Local setup

Run from PowerShell on this machine. On another PC adjust the executable paths. Use PHP 8+ with pdo_mysql and MySQL 8 with InnoDB. Start the intended local MySQL service first.

```powershell
Set-Location "$HOME\Documents\GitHub\CampusFind"
$php = 'C:\xampp\php\php.exe'
$mysql = 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe'
& $php -m | Select-String pdo_mysql
if (!(Test-Path config/database.php)) { Copy-Item config/database.example.php config/database.php }
& $mysql --no-defaults --host=127.0.0.1 --port=3306 --user=root --password --execute="source database/schema.sql"
notepad.exe config/database.php
& $php -S 127.0.0.1:8000 -t public
```

Confirm the target port and replace root with your schema installer account if needed. Enter its password at the prompt. Use a separate account limited to SELECT, INSERT, UPDATE and DELETE on campusfind_db in the local PHP config. Save and close the editor. Open http://127.0.0.1:8000/ and stop with Ctrl+C. The status page also works without the database. Bootstrap loads from jsDelivr.

In a second PowerShell window at the repository root check connectivity after configuration.

```powershell
C:\xampp\php\php.exe -r "require 'includes/functions.php'; echo db()->query('SELECT DATABASE()')->fetchColumn();"
git check-ignore config/database.php storage/uploads/example.jpg
```

Expect campusfind_db and both ignored paths. For connection failures check service, port, account grants and PHP extensions.
