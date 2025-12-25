@echo off
echo ========================================
echo Aogiri Security - Windows Installation
echo ========================================
echo.

echo [1/4] Installing Backend Dependencies...
cd aogiri-tree-backend
call composer install
if errorlevel 1 (
    echo ERROR: Composer install failed!
    pause
    exit /b 1
)

echo.
echo [2/4] Setting up Backend Environment...
if not exist .env (
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists
)

echo.
echo [3/4] Installing Frontend Dependencies...
cd ..\aogiri-frontend
call npm install
if errorlevel 1 (
    echo ERROR: npm install failed!
    pause
    exit /b 1
)

echo.
echo [4/4] Installation Complete!
echo.
echo ========================================
echo Next Steps:
echo ========================================
echo 1. Configure database in aogiri-tree-backend/.env
echo 2. Run: cd aogiri-tree-backend
echo 3. Run: php artisan key:generate
echo 4. Run: php artisan jwt:secret
echo 5. Run: php artisan migrate
echo 6. Run: php artisan storage:link
echo 7. Run: php artisan serve
echo.
echo In another terminal:
echo 8. Run: cd aogiri-frontend
echo 9. Run: npm start
echo.
echo See SETUP.md for detailed instructions
echo ========================================
pause
