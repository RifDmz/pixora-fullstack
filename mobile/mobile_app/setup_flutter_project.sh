#!/usr/bin/env sh
set -eu
command -v flutter >/dev/null 2>&1 || { echo "Flutter belum tersedia di PATH."; exit 1; }
flutter create .
flutter pub get
echo "Project Flutter siap."
