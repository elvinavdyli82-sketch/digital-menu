# Shija — Menu Digjitale (PHP & MySQL)

Projekt demonstrues për detyrën PHP & MySQL: menu publike, panel privat administrimi dhe CRUD për artikujt.

## Kërkesat
- Laragon (Apache + MySQL)
- PHP 8.0+ (rekomandohet PHP 8.1+)
- MySQL / MariaDB
- phpMyAdmin

## Instalimi në Laragon
1. Kopjo folderin `elvin-php` në `C:\laragon\www\`.
2. Nise Laragon dhe kliko **Start All**.
3. Hape `http://localhost/phpmyadmin`.
4. Importo skedarin `database.sql` (ai krijon databazën `elvin-php` dhe tabelat).
5. Nëse Laragon përdor kredenciale të ndryshme, kopjo `config.local.example.php` në `config.local.php` në rrënjën e projektit dhe ndrysho host, username dhe password.
6. Hape `http://localhost/elvin-php/`.
7. Për të krijuar adminin e parë, hape `http://localhost/elvin-php/admin/create-admin.php`, cakto username dhe fjalëkalim të fortë (minimum 8 karaktere).
8. **Fshije `admin/create-admin.php` pasi të krijohet admini.**
9. Hyr në `http://localhost/elvin-php/admin/login.php`.

## Funksionet
- Menu publike e lexuar nga MySQL dhe e ndarë sipas kategorive.
- Filtrim i kategorive në browser.
- Login/logout me PHP sessions.
- Shtim, listim, ndryshim dhe fshirje të artikujve.
- Shtim dhe riemërtim të kategorive.
- PDO prepared statements, password hashing, CSRF dhe escaping të output-it.

## Siguria
- Mos publiko `config.local.php`.
- Mos publiko fjalëkalime apo kredenciale të hostimit.
- Para publikimit në hosting, përdor HTTPS dhe konfiguro kredencialet sipas hostit.
- Krijo llogarinë admin me fjalëkalim unik.

## GitHub
Ngarko `index.php`, `admin/`, `assets/`, `config/`, `database.sql`, `README.md`, `config.local.example.php` dhe `.gitignore`. Mos ngarko `config.local.php`.
