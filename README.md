# Zazentime

Zazentime records one sit, the minutes, the hall, and whether you stayed until the bell without leaving the cushion.

![List in Zazentime](docs/screenshots/list.svg)

![Form in Zazentime](docs/screenshots/form.svg)

![Pocket view of Zazentime](docs/screenshots/pocket.svg)

Zazentime is a Buddhism desk for **Daily Meditation Timer**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sits** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Zazentime, that week is not a banner. You open **Sits** and write **Sit** while the date is still true. Zazentime records one sit, the minutes, the hall, and whether you stayed until the bell without leaving the cushion.

## Screens

The three pictures are this product. The list shows saved sits rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Sit | `sit_label` | string | written by the steward |
| Date | `sat_on` | date | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Hall | `hall_name` | string | written by the steward |
| Stayed to the bell | `stayed` | bool | written by the steward |
| Posture | `posture` | select | burmese, seiza, chair, walking |
| Note | `note` | text | written by the steward |

**Sit.** On the Sits form this is the string a steward fills for Zazentime. A saved example from the seeder looks like: Sit 1.

**Date.** On the Sits form this is the date a steward fills for Zazentime. A saved example from the seeder looks like: 2026-12-02.

**Minutes.** On the Sits form this is the int a steward fills for Zazentime. A saved example from the seeder looks like: 3.

**Hall.** On the Sits form this is the string a steward fills for Zazentime. A saved example from the seeder looks like: Hall 1.

**Stayed to the bell.** On the Sits form this is the bool a steward fills for Zazentime. A saved example from the seeder looks like: yes.

**Posture.** On the Sits form this is the select a steward fills for Zazentime. A saved example from the seeder looks like: burmese.

**Note.** On the Sits form this is the text a steward fills for Zazentime. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Sit | Date | Minutes | Hall | Stayed to the bell | Posture | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Sit 1 | 2026-12-02 | 3 | Hall 1 | yes | burmese | Notes for note on record 1. |
| Sit 2 | 2026-12-03 | 7 | Hall 2 | no | seiza | Notes for note on record 2. |
| Sit 3 | 2026-12-04 | 11 | Hall 3 | yes | chair | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Sits can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sits rows and circle.
3. Open **Sits**. Edit a seeded row or create one.
4. Fill Sit, Date, Minutes, Hall, Stayed to the bell, Posture, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Zazentime does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `zazen_sits` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Zazentime row without overwriting each other’s last note.
- Keep a weekly digest that lists open sits rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

