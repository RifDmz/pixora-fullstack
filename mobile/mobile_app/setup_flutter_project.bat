@echo off
where flutter >nul 2>nul
if errorlevel 1 (
  echo Flutter belum tersedia di PATH.
  exit /b 1
)
flutter create .
if errorlevel 1 exit /b 1
flutter pub get
if errorlevel 1 exit /b 1
echo Project Flutter siap.
