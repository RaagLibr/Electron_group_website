@echo off
title Electron Group Website Server
cd /d "%~dp0"

where php >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo Starting Electron Group with PHP built-in server...
    start http://localhost:8000/index.php
    php -S localhost:8000
    goto :eof
)

set ELECTRON_RUN_AS_NODE=1
set CODE_EXE=%LOCALAPPDATA%\Programs\Microsoft VS Code\Code.exe

if exist "%CODE_EXE%" (
    echo Starting Electron Group website server...
    start http://localhost:8000/index.php
    "%CODE_EXE%" server.js
    goto :eof
)

where node >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo Starting Electron Group website server with Node.js...
    start http://localhost:8000/index.php
    node server.js
    goto :eof
)

echo No PHP or Node.js runtime was detected.
echo Please install PHP (php -S localhost:8000) or Node.js to run this website.
pause
