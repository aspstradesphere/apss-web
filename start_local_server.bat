@echo off
echo Starting local WordPress server on http://localhost:8000...
echo Close this window to stop the server.
"C:\php-8.5.0\php.exe" -c php.ini -S localhost:8000 router.php
pause
