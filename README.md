# Reconcile

Reconcile matches a bank line to a book line and marks it cleared.

![List of Bank Reconciliation records in Reconcile](docs/screenshots/list.svg)

![New Reconcile form in Reconcile](docs/screenshots/form.svg)

![Pocket view of Reconcile](docs/screenshots/pocket.svg)

Reconcile is the Bank Reconciliation for a person in Austin. The only working list in the admin is **Reconcile**. Records live in `reconcile_lines`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Reconcile when they need bank line written down before the day moves on. Reconcile matches a bank line to a book line and marks it cleared. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Reconcile, and add a row. Each row is one bank reconciliation entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Reconcile screens, not a shared mock. The list shows saved rows. The form shows a new reconcile entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Bank line, Book line, Amount, Cleared.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Bank line | `bank_line` | string | free value |
| Book line | `book_line` | string | free value |
| Amount | `amount` | decimal | free value |
| Cleared | `cleared` | bool | free value |

- **Bank line** (`bank_line`) is the string a person fills when they are working in Reconcile. On the Reconcile screen it is not optional decoration. Example: Bank line 1.
- **Book line** (`book_line`) is the string a person fills when they are working in Reconcile. On the Reconcile screen it is not optional decoration. Example: Book line 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Reconcile. On the Reconcile screen it is not optional decoration. Example: 18.50.
- **Cleared** (`cleared`) is the bool a person fills when they are working in Reconcile. On the Reconcile screen it is not optional decoration. Example: yes.

## A worked week

| Bank line | Book line | Amount | Cleared |
| --- | --- | --- | --- |
| Bank line 1 | Book line 1 | 18.50 | yes |
| Bank line 2 | Book line 2 | 36.50 | no |
| Bank line 3 | Book line 3 | 54.50 | yes |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many reconcile rows exist.
3. Open **Reconcile**.
4. Create a row. Start with **Bank line**.
5. Fill Book line, Amount, Cleared.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Reconcile does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on bank reconciliation.

## Road ahead

- Export the `reconcile_lines` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Book line** falls due.
- Let two people share one Reconcile login without overwriting each other's last edit.
- Add a quiet weekly email that lists open reconcile rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

