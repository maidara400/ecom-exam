@echo off
echo =============================================
echo    Google Card Shop - Installation Laravel
echo =============================================
echo.

REM Verifier que composer est installe
where composer >nul 2>nul
if %errorlevel% neq 0 (
    echo ERREUR: Composer n'est pas installe ou pas dans le PATH
    echo Telechargez-le sur https://getcomposer.org/Composer-Setup.exe
    pause
    exit /b 1
)

echo [1/6] Installation des dependances Laravel...
composer install --no-interaction --quiet

echo [2/6] Creation du fichier .env...
copy .env.example .env >nul

echo [3/6] Generation de la cle d'application...
php artisan key:generate

echo.
echo =============================================
echo IMPORTANT : Avant de continuer
echo =============================================
echo 1. Ouvrez XAMPP et demarrez Apache + MySQL
echo 2. Ouvrez phpMyAdmin : http://localhost/phpmyadmin
echo 3. Creez une base de donnees nommee : google_card_shop
echo    (Interclassement : utf8mb4_general_ci)
echo =============================================
echo.
pause

echo [4/6] Execution des migrations...
php artisan migrate --seed

echo [5/6] Creation du lien de stockage pour les images...
php artisan storage:link

echo [6/6] Nettoyage du cache...
php artisan config:clear
php artisan cache:clear

echo.
echo =============================================
echo  Installation terminee avec succes !
echo =============================================
echo.
echo  Comptes de test :
echo  Admin  : admin@demo.com  / password
echo  Client : client@demo.com / password
echo.
echo  Lancez le serveur avec : php artisan serve
echo  Puis allez sur        : http://127.0.0.1:8000
echo =============================================
echo.
pause
