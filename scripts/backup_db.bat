@echo off
set MYSQL=D:\laragon\bin\mysql\mysql-8.0.30-winx64\bin
set OUT=D:\dashboard_bkk2\backup
if not exist "%OUT%" mkdir "%OUT%"
"%MYSQL%\mysqldump.exe" -u root --databases dashboard_smk_kaltim2 --routines --events --single-transaction --result-file="%OUT%\backup-sebelum-clear.sql"
if errorlevel 1 (
  echo BACKUP GAGAL
  exit /b 1
)
echo BACKUP OK
dir "%OUT%\backup-sebelum-clear.sql" | find "backup-sebelum-clear.sql"
