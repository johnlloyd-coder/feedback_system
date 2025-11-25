@echo off
cd /d "%~dp0"

REM
if exist "C:\Program Files\nodejs\node.exe" (
    set "NODE_PATH=C:\Program Files\nodejs\node.exe"
) else (
    set "NODE_PATH=node"
)

echo Starting Node.js server...
pushd "%~dp0"
start "" "%NODE_PATH%" "%~dp0server.js"
popd
exit
