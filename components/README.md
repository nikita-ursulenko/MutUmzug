# Button Component

Компонент кнопки для переиспользования по всему проекту.

## Использование

```php
<?php
require_once __DIR__ . '/components/Button.php';

// Кнопка с ссылкой и цветом primary
echo Button::render('Текст кнопки', '/kontakt/', 'primary');

// Кнопка с ссылкой и цветом accent
echo Button::render('Текст кнопки', '/kontakt/', 'accent');

// Кнопка без ссылки (button element)
echo Button::render('Текст кнопки', null, 'primary');

// Кнопка с дополнительными атрибутами
echo Button::render('Текст кнопки', '/kontakt/', 'primary', [
    'class' => 'custom-class',
    'id' => 'my-button',
    'target' => '_blank'
]);
```

## Параметры

- `$text` (string, обязательный) - Текст кнопки
- `$href` (string|null, опциональный) - URL ссылки. Если `null`, создаётся `<button>`, иначе `<a>`
- `$color` (string, опциональный, по умолчанию 'primary') - Цвет кнопки: 'primary' или 'accent'
- `$attributes` (array, опциональный) - Дополнительные HTML атрибуты

## Доступные цвета

- `'primary'` - использует `$color-primary` (синий)
- `'accent'` - использует `$color-accent` (оранжевый)


