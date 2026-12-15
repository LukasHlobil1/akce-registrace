# Akce a registrace účastníků

Katalog akcí v Laravelu 13. Návštěvník si prohlíží budoucí akce a registruje se na ně, správce akce spravuje.

## Spuštění

Potřebujete PHP 8.3+, Composer a rozšíření `pdo_sqlite`. Node.js není potřeba.

```bash
composer setup       # závislosti, .env, klíč, databáze a ukázková data
php artisan serve    # http://localhost:8000
```

## Testy

```bash
php artisan test
```

Testy běží na SQLite v paměti, takže nemění data aplikace. Stejnou kontrolu spouští po každém pushi GitHub Actions.

## Stránky

| Adresa | Obsah |
|---|---|
| `/events` | veřejný seznam publikovaných budoucích akcí, filtr podle měsíce a místa |
| `/events/{id}` | detail akce a registrační formulář |
| `/admin/events` | správa všech akcí včetně nepublikovaných |
| `/admin/events/{id}` | detail pro správce a seznam registrovaných |

Správa není chráněná přihlášením, zadání ho nevyžaduje. Před ostrým nasazením by bylo nutné ho doplnit.

## Datový model

- **Event:** `title`, `location`, `starts_at`, `capacity`, `published`
- **Registration:** `event_id`, `name`, `email`, `registered_at`, unikátní dvojice `event_id` + `email`

## Pravidla

- Název, místo a začátek jsou povinné, kapacita je nejméně 1.
- Při úpravě nelze kapacitu snížit pod počet registrovaných.
- E-mail musí být platný a na jednu akci se registruje jen jednou. Na velikosti písmen nezáleží.
- Po naplnění kapacity nebo po začátku akce je registrace uzavřená.
- Nepublikovaná akce není v seznamu a její veřejný detail vrací 404.

## Kde co je

- `app/Services/RegistrationService.php`: registrace a kontrola kapacity v transakci
- `app/Http/Requests`: validace formulářů a filtru
- `resources/views/components/event-card.blade.php`: responzivní karta akce
- `tests/Feature`: testy správy akcí, veřejného seznamu a registrací
