# MUT Umzüge & Transport

Веб-сайт для компании MUT Umzüge & Transport - профессиональные услуги переезда в Германии.

## 🚀 Технологии

- **PHP** - серверная часть
- **HTML/CSS/SCSS** - стилизация
- **JavaScript** - интерактивность
- **Custom Router** - маршрутизация для встроенного PHP сервера

## 📁 Структура проекта

```
MutUmzug/
├── assets/              # Статические ресурсы
│   ├── css/            # Стили (SCSS и скомпилированные CSS)
│   ├── js/             # JavaScript файлы
│   └── images/         # Изображения
├── components/          # PHP компоненты
│   ├── UmzugTestimonialsSection.php
│   ├── ContactForm.php
│   ├── ProcessSteps.php
│   └── ...
├── config/              # Конфигурационные файлы
├── config-admin/        # Админ-панель для управления конфигами
├── Layout/              # Шаблоны (header, footer, head)
├── page/                # Страницы сайта
│   ├── lagerhaus/       # Страницы услуг переезда
│   ├── kontakt/         # Страница контактов
│   ├── ueber-uns/       # О нас
│   └── ...
├── index.php            # Главная страница
└── router.php           # Роутер для встроенного PHP сервера
```

## 🛠️ Установка и запуск

### Требования

- PHP 7.4 или выше
- Веб-сервер (Apache/Nginx) или встроенный PHP сервер

### Локальная разработка

1. Клонируйте репозиторий:
```bash
git clone https://github.com/nikita-ursulenko/MutUmzug.git
cd MutUmzug
```

2. Запустите встроенный PHP сервер:
```bash
php -S localhost:8000 router.php
```

3. Откройте в браузере:
```
http://localhost:8000
```

## 📄 Основные страницы

- **Главная** - `/`
- **О нас** - `/ueber-uns`
- **Контакты** - `/kontakt`
- **Услуги переезда** - `/lagerhaus/umzug`
- **Европа переезд** - `/lagerhaus/europa-umzug`
- **Международный переезд** - `/lagerhaus/internationaler-umzug`
- **Национальный переезд** - `/lagerhaus/nationaler-umzug-wiesbaden`
- **Зарубежный переезд** - `/lagerhaus/ueberseeumzug-wiesbaden`
- **Региональный переезд** - `/lagerhaus/regionaler-und-uberregionaler-umzug`
- **Частный переезд** - `/lagerhaus/privatumzug`
- **Фирменный переезд** - `/lagerhaus/firmenumzug`
- **Переезд для пожилых** - `/lagerhaus/seniorenumzug`
- **Кухонный переезд** - `/lagerhaus/kuechenumzug`
- **Склад** - `/lagerhaus/lagerhaus`
- **Локации** - `/location`

## 🔧 Компоненты

Проект использует модульную архитектуру с переиспользуемыми PHP компонентами:

- `UmzugTestimonialsSection` - секция с отзывами клиентов
- `ContactForm` - форма обратной связи
- `ProcessSteps` - шаги процесса работы
- `TestimonialsSection` - отзывы клиентов
- `ServiceHeroSection` - hero секция для страниц услуг
- И другие...

## 🔐 Админ-панель

Админ-панель доступна по адресу: `/config-admin/`

**Данные для входа (по умолчанию):**
- Логин: `mutumzug`
- Пароль: `mutumzug1`

⚠️ **Важно:** Обязательно измените логин и пароль в продакшене!

## 📝 Особенности

- ✅ Адаптивный дизайн
- ✅ SEO-оптимизация
- ✅ Модульная архитектура компонентов
- ✅ Карусель отзывов с динамической пагинацией
- ✅ Формы обратной связи
- ✅ Админ-панель для управления конфигурацией
- ✅ Защита от CSRF атак
- ✅ Логирование действий

## 🎨 Стилизация

Стили написаны на SCSS и компилируются в CSS. Основной файл стилей находится в `assets/css/styles.scss`.

## 📦 Зависимости

Проект не требует внешних зависимостей (Composer/npm), все использует нативный PHP и JavaScript.

## 👤 Автор

**Nikita Ursulenko**

Код написан автором. Дизайн предоставлен компанией SykorsMedia, которая разрабатывала сайты для MUT Umzüge & Transport.

## 📄 Лицензия

Код распространяется "как есть" (as is). Дизайн принадлежит компании SykorsMedia.
