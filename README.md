# Findnote

Findnote stores a note with the exact words you expect to search for later.

![List of Searchable Notes records in Findnote](docs/screenshots/list.svg)

![New Search form in Findnote](docs/screenshots/form.svg)

![Pocket view of Findnote](docs/screenshots/pocket.svg)

Findnote is the Searchable Notes for a person in Austin. The only working list in the admin is **Search**. Records live in `search_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Findnote when they need title written down before the day moves on. Findnote stores a note with the exact words you expect to search for later. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Search, and add a row. Each row is one searchable notes entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Findnote screens, not a shared mock. The list shows saved rows. The form shows a new search entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Title, Search words, Body, Easy to find.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `title` | string | free value |
| Search words | `search_words` | string | free value |
| Body | `body` | text | free value |
| Easy to find | `found_ok` | bool | free value |

- **Title** (`title`) is the string a person fills when they are working in Findnote. On the Search screen it is not optional decoration. Example: Title 1.
- **Search words** (`search_words`) is the string a person fills when they are working in Findnote. On the Search screen it is not optional decoration. Example: Search words 1.
- **Body** (`body`) is the text a person fills when they are working in Findnote. On the Search screen it is not optional decoration. Example: Notes for body on record 1..
- **Easy to find** (`found_ok`) is the bool a person fills when they are working in Findnote. On the Search screen it is not optional decoration. Example: yes.

## Three saved records

| Title | Search words | Body | Easy to find |
| --- | --- | --- | --- |
| Title 1 | Search words 1 | Notes for body on record 1. | yes |
| Title 2 | Search words 2 | Notes for body on record 2. | no |
| Title 3 | Search words 3 | Notes for body on record 3. | yes |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many search rows exist.
3. Open **Search**.
4. Create a row. Start with **Title**.
5. Fill Search words, Body, Easy to find.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Findnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on searchable notes.

## What ships next

- Export the `search_notes` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Search words** falls due.
- Let two people share one Findnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open search rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

