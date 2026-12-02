# Rollbox

Rollbox groups photos by a roll name, a year, and whether they are off the camera.

![List of Photo Organizer records in Rollbox](docs/screenshots/list.svg)

![New Photos form in Rollbox](docs/screenshots/form.svg)

![Pocket view of Rollbox](docs/screenshots/pocket.svg)

Rollbox is the Photo Organizer for a person in Porto. The only working list in the admin is **Photos**. Records live in `photo_rolls`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Rollbox when they need roll written down before the day moves on. Rollbox groups photos by a roll name, a year, and whether they are off the camera. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Photos, and add a row. Each row is one photo organizer entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Rollbox screens, not a shared mock. The list shows saved rows. The form shows a new photos entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Roll, Year, Count, Off the camera.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Roll | `roll` | string | free value |
| Year | `year` | int | free value |
| Count | `count` | int | free value |
| Off the camera | `off_camera` | bool | free value |

- **Roll** (`roll`) is the string a person fills when they are working in Rollbox. On the Photos screen it is not optional decoration. Example: Roll 1.
- **Year** (`year`) is the int a person fills when they are working in Rollbox. On the Photos screen it is not optional decoration. Example: 3.
- **Count** (`count`) is the int a person fills when they are working in Rollbox. On the Photos screen it is not optional decoration. Example: 3.
- **Off the camera** (`off_camera`) is the bool a person fills when they are working in Rollbox. On the Photos screen it is not optional decoration. Example: yes.

## A worked week

| Roll | Year | Count | Off the camera |
| --- | --- | --- | --- |
| Roll 1 | 3 | 3 | yes |
| Roll 2 | 7 | 7 | no |
| Roll 3 | 11 | 11 | yes |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many photos rows exist.
3. Open **Photos**.
4. Create a row. Start with **Roll**.
5. Fill Year, Count, Off the camera.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Rollbox does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on photo organizer.

## Road ahead

- Export the `photo_rolls` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Year** falls due.
- Let two people share one Rollbox login without overwriting each other's last edit.
- Add a quiet weekly email that lists open photos rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

