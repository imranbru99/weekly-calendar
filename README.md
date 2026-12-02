# Weekcal

Weekcal places an event on a weekday with a time word and a home-or-out flag.

![List of Weekly Calendar records in Weekcal](docs/screenshots/list.svg)

![New Week form in Weekcal](docs/screenshots/form.svg)

![Pocket view of Weekcal](docs/screenshots/pocket.svg)

Weekcal is the Weekly Calendar for a person in Penang. The only working list in the admin is **Week**. Records live in `week_events`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Weekcal when they need day written down before the day moves on. Weekcal places an event on a weekday with a time word and a home-or-out flag. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Week, and add a row. Each row is one weekly calendar entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Weekcal screens, not a shared mock. The list shows saved rows. The form shows a new week entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Day, Title, Time, Out of home.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Day | `weekday` | select | mon, tue, wed, thu, fri, sat, sun |
| Title | `title` | string | free value |
| Time | `time_word` | string | free value |
| Out of home | `out` | bool | free value |

- **Day** (`weekday`) is the select a person fills when they are working in Weekcal. On the Week screen it is not optional decoration. Example: mon.
- **Title** (`title`) is the string a person fills when they are working in Weekcal. On the Week screen it is not optional decoration. Example: Title 1.
- **Time** (`time_word`) is the string a person fills when they are working in Weekcal. On the Week screen it is not optional decoration. Example: Time 1.
- **Out of home** (`out`) is the bool a person fills when they are working in Weekcal. On the Week screen it is not optional decoration. Example: yes.

## A worked week

| Day | Title | Time | Out of home |
| --- | --- | --- | --- |
| mon | Title 1 | Time 1 | yes |
| tue | Title 2 | Time 2 | no |
| wed | Title 3 | Time 3 | yes |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many week rows exist.
3. Open **Week**.
4. Create a row. Start with **Day**.
5. Fill Title, Time, Out of home.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Weekcal does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on weekly calendar.

## Road ahead

- Export the `week_events` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Title** falls due.
- Let two people share one Weekcal login without overwriting each other's last edit.
- Add a quiet weekly email that lists open week rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

