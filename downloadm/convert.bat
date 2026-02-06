@echo off
REM Accept parameters: YouTube URL and output path
set "URL=%~1"
set "OUT=%~2"

REM Use yt-dlp.exe from current folder
cd /d "%~dp0"
yt-dlp.exe -x --audio-format mp3 -o "%OUT%" %URL%
