# Kalkulator Prędkości z Ochroną Dostępu (Laravel 11)

Projekt zrealizowany na podstawie zadania `php_02_ochrona_dostepu`, przeniesiony do nowoczesnego frameworka **Laravel 11** z zachowaniem szablonu **HTML5 UP (Dimension)**.

---

## 🚀 Szybki start (uruchomienie)

### Krok 1: Instalacja zależności (jeśli folder `vendor` jeszcze nie istnieje)
W terminalu (Linux / WSL / Windows) wejdź do tego katalogu i wpisz:
```bash
composer install
```

*(Jeśli masz już wygenerowany klucz w pliku `.env`, możesz pominąć poniższe polecenie, w przeciwnym razie wpisz: `php artisan key:generate`)*.

### Krok 2: Uruchomienie aplikacji
Wpisz:
```bash
composer run dev
```
*(lub krócej: `composer dev`, ewentualnie standardowe: `php artisan serve`)*

Aplikacja wystartuje pod adresem:
👉 **http://127.0.0.1:8000**

---

## 🔑 Konta testowe:

| Login | Hasło | Rola | Uprawnienia |
|---|---|---|---|
| `admin` | `admin` | **admin** | Pełny dostęp do wszystkich jednostek, w tym węzłów (`kn`) i prędkości kosmicznej (`km/s`) |
| `user` | `user` | **user** | Dostęp do jednostek standardowych (`km/h`, `m/s`, `mph`, `ft/s`). Próba wyboru `kn` lub `km/s` kończy się blokadą |

---

## 📁 Struktura i mapowanie plików:

- **`app/Http/Middleware/CheckRole.php`** – odpowiednik dawnego `check.php`. Sprawdza `session('role')` i blokuje niezalogowanych użytkowników.
- **`app/Http/Controllers/AuthController.php`** – obsługa logowania, walidacja i wylogowanie.
- **`app/Http/Controllers/CalcController.php`** – przeliczanie jednostek prędkości + weryfikacja uprawnień roli do jednostek specjalnych.
- **`routes/web.php`** – definicje tras zabezpieczonych middlewarem `check.role`.
- **`resources/views/calc.blade.php`** – widok kalkulatora z badge'em roli.
- **`resources/views/security/login.blade.php`** – widok logowania.
- **`public/assets/` i `public/images/`** – arkusze CSS, czcionki FontAwesome, tło i skrypty szablonu Dimension.
