# Followtap

Followtap is a person you must contact, when, and the reason you are writing.

![List of Follow Up Reminder records in Followtap](docs/screenshots/list.svg)

![New Follow-ups form in Followtap](docs/screenshots/form.svg)

![Pocket view of Followtap](docs/screenshots/pocket.svg)

Followtap is the Follow Up Reminder for a person in Edinburgh. The only working list in the admin is **Follow-ups**. Records live in `follow_ups`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Followtap when they need person written down before the day moves on. Followtap is a person you must contact, when, and the reason you are writing. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Follow-ups, and add a row. Each row is one follow up reminder entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Followtap screens, not a shared mock. The list shows saved rows. The form shows a new follow-ups entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, When, Reason, Done.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| When | `when_at` | datetime | free value |
| Reason | `reason` | string | free value |
| Done | `done` | bool | free value |

- **Person** (`person`) is the string a person fills when they are working in Followtap. On the Follow-ups screen it is not optional decoration. Example: Person 1.
- **When** (`when_at`) is the datetime a person fills when they are working in Followtap. On the Follow-ups screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Reason** (`reason`) is the string a person fills when they are working in Followtap. On the Follow-ups screen it is not optional decoration. Example: Reason 1.
- **Done** (`done`) is the bool a person fills when they are working in Followtap. On the Follow-ups screen it is not optional decoration. Example: yes.

## Sample entries

| Person | When | Reason | Done |
| --- | --- | --- | --- |
| Person 1 | 2026-12-02 07:30 | Reason 1 | yes |
| Person 2 | 2026-12-03 08:30 | Reason 2 | no |
| Person 3 | 2026-12-04 09:30 | Reason 3 | yes |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many follow-ups rows exist.
3. Open **Follow-ups**.
4. Create a row. Start with **Person**.
5. Fill When, Reason, Done.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Followtap does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on follow up reminder.

## Later

- Export the `follow_ups` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **When** falls due.
- Let two people share one Followtap login without overwriting each other's last edit.
- Add a quiet weekly email that lists open follow-ups rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

