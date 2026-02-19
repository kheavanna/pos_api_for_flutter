@echo off
title Wintech POS Auto-Launcher
echo ---------------------------------------
echo   Wintech POS System Starting...
echo ---------------------------------------

:: ១. ចូលទៅកាន់ Drive D និង Folder គម្រោង
d:
cd "D:\POS_Wintech\wamp64\www\POS"

:: ២. បើក WAMP (ប្រសិនបើវាមិនទាន់ដំណើរការ)
start "" "C:\wamp64\wampmanager.exe"

:: ៣. បើក Browser ទៅកាន់ទំព័រ Login ផ្ទាល់តែម្ដង
echo Opening http://localhost/POS/login
start http://localhost/POS/login

exit