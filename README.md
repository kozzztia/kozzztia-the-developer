# kozzztia — портфоліо

Laravel з адмінкою. Контент редагується локально, їде в git разом із кодом, а GitHub Actions збирає з нього статичний сайт і викладає на Netlify.

```
адмінка → база SQLite → content/*.json → git push → GitHub Actions → Netlify
```

## Перший запуск

```
composer install
npm install
npm run build
php artisan migrate --seed
php artisan admin:create
```

Сайт: http://kozzztia-the-developer.test, адмінка: `/admin`. Без Laragon: `php artisan serve`.

## Де що лежить

| Що | Де |
|---|---|
| Сторінки | `resources/views/pages` |
| Блоки | `resources/views/blocks/{блок}.blade.php` + `resources/css/blocks/{блок}.css` + `resources/js/blocks/{блок}.js` |
| Дрібні компоненти | `resources/views/components` + `resources/css/components` |
| Рух анімацій | `resources/css/animations` |
| Кольори й розміри | `resources/css/base/tokens.css` |
| Контент | `content/*.json`, картинки в `public/uploads/projects` |

Нова анімація: покладіть шари `cat-1.svg`, `cat-2.svg` у `public/assets/svg/animation`, рух опишіть у `resources/css/animations/cat.css` (класи `.cat__1`, `.cat__2`), додайте файл в `app.css` і вставте `<x-animation name="cat" :layers="2" />`.

## Команди

| Команда | Навіщо |
|---|---|
| `npm run dev` | розробка з миттєвим оновленням |
| `npm run build` | зібрати стилі та скрипти |
| `php artisan test` | тести |
| `php artisan content:import` | залити `content` у базу після `git pull` |
| `php artisan site:export` | зібрати статичний сайт у `dist` |
| `php artisan telegram:connect` | підключити бота або перевірити його |
| `php artisan admin:create` | створити адміна або змінити пароль |

## Повідомлення в Telegram

1. У Telegram напишіть [@BotFather](https://t.me/BotFather): `/newbot`. Він дасть токен.
2. Напишіть своєму новому боту `/start`.
3. Впишіть токен у `.env`: `TELEGRAM_BOT_TOKEN=…`
4. `php artisan telegram:connect` покаже рядок `TELEGRAM_CHAT_ID=…`, його теж у `.env`.
5. Запустіть команду ще раз: бот напише вам.

На готовому сайті заявки приймає Netlify, а в Telegram їх пересилає `netlify/functions/submission-created.mjs`. Додайте ті самі два ключі на Netlify: Project configuration → Environment variables, і зробіть новий деплой.

## Деплой

1. На Netlify створіть порожній сайт без підключення GitHub, інакше Netlify спробує збирати Laravel сам.
2. У репозиторії GitHub: Settings → Secrets and variables → Actions.
   - Secrets: `NETLIFY_AUTH_TOKEN` і `NETLIFY_SITE_ID` (на Netlify це Project ID)
   - Variables: `SITE_URL`, наприклад `https://kozzztia.netlify.app`
3. На Netlify увімкніть Forms → Enable form detection.
4. `git push` у гілку `main`.
