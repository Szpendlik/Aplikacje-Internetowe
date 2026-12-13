# Kalkulator Prędkości z Ochroną Dostępu i Bazą Danych (Laravel 11)

Projekt zrealizowany na podstawie zadania `php_02_ochrona_dostepu`, przeniesiony do frameworka **Laravel 11** z zachowaniem szablonu **HTML5 UP (Dimension)** oraz zapisem użytkowników i ich działań w bazie **SQLite**.

---

## 🚀 Szybki start (uruchomienie)

### Krok 1: Instalacja zależności (jeśli folder `vendor` jeszcze nie istnieje)
W terminalu (Linux / WSL / Windows) wejdź do tego katalogu i wpisz:
```bash
composer install
```

### Krok 2: Uruchomienie aplikacji (z automatyczną migracją i seedowaniem bazy)
Wpisz:
```bash
composer run dev
```
*(lub krócej: `composer dev`, ewentualnie ręcznie `php artisan migrate --seed && php artisan serve`)*

Komenda `composer run dev` sama utworzy plik `database/database.sqlite` (jeśli go brakuje), wykona migracje tabel (`users`, `calculations`), doda konta `admin` i `user` oraz uruchomi serwer pod adresem:
👉 **http://127.0.0.1:8000**

---

## 🔑 Konta w bazie danych (`users`):

| Login | Hasło | Rola | Uprawnienia |
|---|---|---|---|
| `admin` | `admin` | **admin** | Pełny dostęp do wszystkich jednostek (`kn`, `km/s`), podgląd statystyk osób i historii działań wszystkich użytkowników |
| `user` | `user` | **user** | Dostęp do jednostek standardowych (`km/h`, `m/s`, `mph`, `ft/s`), zapis i podgląd własnej historii działań |

---

## 🗄️ Baza danych i najważniejsze pliki:

- **`database/migrations/0001_01_01_000000_create_users_table.php`** – tabela `users` przechowująca osoby (`login`, `name`, `role`, zahashowane `password`) oraz tabela `sessions`.
- **`database/migrations/2026_12_08_000001_create_calculations_table.php`** – tabela `calculations` powiązana kluczem obcym `user_id` z tabelą `users`, przechowująca każde działanie użytkownika.
- **`database/seeders/DatabaseSeeder.php`** – seeder tworzący konta `admin` i `user`.
- **`app/Models/User.php`** i **`app/Models/Calculation.php`** – modele Eloquent z relacją `hasMany` / `belongsTo`.
- **`app/Http/Middleware/CheckRole.php`** – odpowiednik dawnego `check.php` oparty na `Auth::check()`.
- **`app/Http/Controllers/AuthController.php`** – logowanie przez `Auth::attempt()` z weryfikacją hasła w bazie i wylogowanie.
- **`app/Http/Controllers/CalcController.php`** – przeliczanie jednostek prędkości, ochrona jednostek specjalnych, zapis wyniku do `calculations` oraz usuwanie wpisów.
- **`routes/web.php`** – trasy chronione middlewarem `check.role`.
- **`resources/views/calc.blade.php`** – widok kalkulatora + zakładka **Historia działań** z podglądem bazy danych.
- **`resources/views/security/login.blade.php`** – widok logowania.
