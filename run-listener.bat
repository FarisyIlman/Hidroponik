@echo off
echo Starting MQTT Listener for Hydroponic System...
echo Press Ctrl+C to stop
cd /d "C:\laragon\www\hidroponik"
php mqtt-listener.php
pause