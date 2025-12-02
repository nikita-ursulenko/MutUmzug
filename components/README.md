# Components

Компоненты для переиспользования по всему проекту.

## Button Component

Компонент кнопки для переиспользования по всему проекту.

### Использование

```php
<?php
require_once __DIR__ . '/components/Button.php';

// Кнопка с ссылкой и цветом primary
echo Button::render('Текст кнопки', '/kontakt/', 'primary');

// Кнопка с ссылкой и цветом accent
echo Button::render('Текст кнопки', '/kontakt/', 'accent');

// Кнопка с ссылкой и цветом cyan
echo Button::render('Текст кнопки', '/kontakt/', 'cyan');

// Кнопка без ссылки (button element)
echo Button::render('Текст кнопки', null, 'primary');

// Кнопка с дополнительными атрибутами
echo Button::render('Текст кнопки', '/kontakt/', 'primary', [
    'class' => 'custom-class',
    'id' => 'my-button',
    'target' => '_blank'
]);
```

### Параметры

- `$text` (string, обязательный) - Текст кнопки
- `$href` (string|null, опциональный) - URL ссылки. Если `null`, создаётся `<button>`, иначе `<a>`
- `$color` (string, опциональный, по умолчанию 'primary') - Цвет кнопки: 'primary', 'accent', 'secondary' или 'cyan'
- `$attributes` (array, опциональный) - Дополнительные HTML атрибуты

### Доступные цвета

- `'primary'` - использует `$color-primary` (синий)
- `'accent'` - использует `$color-accent` (оранжевый)
- `'secondary'` - использует `$color-secondary` (голубой)
- `'cyan'` - использует `$color-cyan` (#6ec1e4, светло-голубой)

---

## Image Component

Компонент для удобного использования изображений с автоматической подстановкой alt-текстов из конфигурации.

### Особенности

- ✅ Автоматическая подстановка alt-текстов из конфигурации
- ✅ Управление alt-текстами из одного файла (`config/images.php`)
- ✅ Автоматическое определение текущей страницы
- ✅ Возможность переопределения alt для конкретного изображения
- ✅ Поддержка дополнительных HTML атрибутов

### Использование

```php
<?php
// Компонент загружается автоматически через head.php
// Просто используйте его в шаблоне

// Использование с автоматическим alt из конфигурации
echo Image::render('/assets/images/main/main-about.jpg');

// Переопределение alt для конкретного изображения
echo Image::render('/assets/images/main/main-about.jpg', 'Особое описание');

// С дополнительными атрибутами
echo Image::render('/assets/images/logo.svg', null, [
    'class' => 'my-logo',
    'width' => '200',
    'height' => '100',
    'loading' => 'lazy'
]);

// Переопределение alt + дополнительные атрибуты
echo Image::render('/assets/images/photo.jpg', 'Описание', [
    'class' => 'gallery-image',
    'data-id' => '123'
]);
```

### Параметры

- `$src` (string, обязательный) - Путь к изображению
- `$alt` (string|null, опциональный) - Alt текст. Если `null`, берется из конфигурации для текущей страницы
- `$attributes` (array, опциональный) - Дополнительные HTML атрибуты (class, id, width, height и т.д.)

### Настройка конфигурации

Alt-тексты настраиваются в файле `config/images.php`. Подробнее см. документацию в этом файле.

### Как это работает

1. При загрузке `head.php` автоматически определяется текущая страница (по URL)
2. Загружается конфигурация изображений для этой страницы из `config/images.php`
3. Компонент `Image` автоматически использует alt-тексты из конфигурации
4. При необходимости можно переопределить alt для конкретного изображения

### Пример структуры конфигурации

```php
// config/images.php
return [
    '/' => [
        '/assets/images/logo.svg' => 'Логотип компании',
        '/assets/images/hero.jpg' => 'Главный баннер',
    ],
    '/kontakt/' => [
        '/assets/images/contact.jpg' => 'Контактная информация',
    ],
    '*' => [
        '/assets/images/logo.svg' => 'Логотип компании', // Общие изображения
    ],
];
```
