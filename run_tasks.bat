@echo off
set PHP_BIN="C:\Users\ACER\.config\herd\bin\php84\php.exe"

echo ==========================================
echo Task 0: Valid Parentheses
echo ==========================================
%PHP_BIN% "php-tasks\Task0_Parentheses.php"
echo.

echo ==========================================
echo Task 1: Class Inheritance
echo ==========================================
%PHP_BIN% "php-tasks\Task1_Inheritance.php"
echo.

echo ==========================================
echo Task 2: Interface Implementation
echo ==========================================
%PHP_BIN% "php-tasks\Task2_Interface.php"
echo.

echo ==========================================
echo Task 3: Encapsulation
echo ==========================================
%PHP_BIN% "php-tasks\Task3_Encapsulation.php"
echo.

echo ==========================================
echo Task 4: Polymorphism
echo ==========================================
%PHP_BIN% "php-tasks\Task4_Polymorphism.php"
echo.

pause
