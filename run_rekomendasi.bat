@echo off
CALL venv\Scripts\activate.bat
python rekomendasi.py %1 %2
deactivate