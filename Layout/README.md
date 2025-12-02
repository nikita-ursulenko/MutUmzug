# Layout Templates

Этот каталог содержит шаблоны макета сайта.

## Структура

- **`head.php`** - Секция `<head>` с поддержкой переопределения мета-тегов
- **`header.php`** - Шапка сайта (header)
- **`footer.php`** - Подвал сайта (footer)

## Использование

### Базовая структура страницы:

```php
<?php
// 1. Подключаем компоненты
require_once __DIR__ . '/components/Button.php';

// 2. (Опционально) Переопределяем мета-теги
$page_title = 'Заголовок страницы';
$page_description = 'Описание страницы';
$page_keywords = 'ключевые, слова';

// 3. Подключаем head и header
require_once __DIR__ . '/Layout/head.php';
require_once __DIR__ . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Ваш контент -->
</main>

<?php
// 4. Подключаем footer
require_once __DIR__ . '/Layout/footer.php';
?>
```

## Переменные для переопределения мета-тегов

Все переменные **опциональны**. Если они не заданы, используются значения по умолчанию.

### Основные переменные:

- **`$page_title`** - Заголовок страницы (title)

  - По умолчанию: `'Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge'`

- **`$page_description`** - Описание страницы (meta description)

  - По умолчанию: `'MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen...'`

- **`$page_keywords`** - Ключевые слова (meta keywords, опционально)

  - По умолчанию: `'Umzug, Umzugsunternehmen, Wiesbaden...'`

- **`$page_lang`** - Язык страницы
  - По умолчанию: `'de'`

### Open Graph переменные (для социальных сетей):

- **`$page_og_title`** - OG title (по умолчанию = `$page_title`)
- **`$page_og_description`** - OG description (по умолчанию = `$page_description`)
- **`$page_og_image`** - OG image URL (по умолчанию: `/assets/images/logo-v2.svg`)

### Дополнительные:

- **`$additional_head`** - Дополнительный HTML код для `<head>` (например, canonical link, дополнительные стили)

## Примеры

### Пример 1: Простая страница с переопределением title

```php
<?php
require_once __DIR__ . '/components/Button.php';

$page_title = 'Kontakt – MUT Umzüge';

require_once __DIR__ . '/Layout/head.php';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
    <h1>Kontakt</h1>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
```

### Пример 2: Полное переопределение мета-тегов

```php
<?php
require_once __DIR__ . '/components/Button.php';

$page_title = 'Umzug Frankfurt – Professioneller Umzugsservice';
$page_description = 'Umzugsunternehmen Frankfurt. Professionelle Umzüge und Möbeltransport in Frankfurt und Umgebung.';
$page_keywords = 'Umzug Frankfurt, Umzugsunternehmen Frankfurt, Möbeltransport Frankfurt';
$page_og_image = '/assets/images/umzug-frankfurt.jpg';

require_once __DIR__ . '/Layout/head.php';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
    <!-- Контент -->
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
```

### Пример 3: С дополнительным контентом в head

```php
<?php
require_once __DIR__ . '/components/Button.php';

$page_title = 'Страница с дополнительными мета-тегами';
$additional_head = '
    <link rel="canonical" href="https://example.com/page/">
    <meta name="robots" content="noindex, nofollow">
';

require_once __DIR__ . '/Layout/head.php';
require_once __DIR__ . '/Layout/header.php';
?>
```

## Примечания

- Все переменные должны быть заданы **до** подключения `head.php`
- Значения автоматически экранируются для безопасности (XSS защита)
- Используйте значения по умолчанию, если мета-теги не требуют изменения
