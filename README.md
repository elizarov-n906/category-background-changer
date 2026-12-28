# Category Background Changer

<p align="center">
  <img src="assets/banner-1544x500.png" alt="Category Background Changer — смена фона по рубрике в WordPress" width="100%" style="max-width: 100%;">
</p>

<div align="center">

## Гибкая смена фонового изображения или цвета сайта в зависимости от рубрики

**Category Background Changer** — мощный и безопасный инструмент для визуальной кастомизации WordPress. Позволяет задавать уникальные фоны или цвета для разных разделов сайта, управляя CSS-свойствами напрямую из админ-панели.

![WordPress](https://img.shields.io/badge/WordPress-7.1%2B-21759b?style=flat-square&logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777bb4?style=flat-square&logo=php)
![License](https://img.shields.io/badge/license-GPLv2-green?style=flat-square)

[Описание](#о-плагине) · [Возможности](#возможности) · [Установка](#установка) · [Скриншоты](#скриншоты) · [Похожие плагины](#похожие-плагины)

</div>

---

## О плагине

Стандартные темы WordPress редко предоставляют гибкие настройки фона для отдельных рубрик. Этот плагин решает задачу, позволяя назначать изображения или цвета как для конкретных категорий, так и глобально по умолчанию. 

Особенность плагина — строгая санитизация всех данных (включая CSS-селекторы) и интеграция со стандартной медиатекой WordPress, что делает его безопасным и удобным в использовании. Меню расположено в разделе **«Консоль»**.

---

## Возможности

*   **Два режима работы:** переключение между фоновыми изображениями и сплошными цветами.
*   **Гибкая CSS-кастомизация:** настройка `background-size`, `background-position`, `background-repeat` и `background-attachment` (включая эффект параллакса).
*   **Безопасные селекторы:** строгая валидация CSS-селекторов для предотвращения XSS-уязвимостей.
*   **Приоритетная логика:** фон рубрики автоматически перезаписывает глобальный фон по умолчанию.
*   **Интеграция с медиатекой:** удобный выбор изображений через стандартный интерфейс WordPress Media Library.
*   **Легковесность:** стили выводятся только на нужных страницах (рубрики и одиночные записи), не нагружая весь сайт.

---

## Установка

1. Скачайте ZIP-архив из раздела **Releases**.
2. Перейдите в админке: **Плагины → Добавить новый → Загрузить плагин**.
3. Выберите файл `category-background-changer.zip` и нажмите **Установить**.
4. Активируйте плагин.
5. Перейдите в **Консоль → Смена фона** для настройки.

---

## Скриншоты

<br>
<p align="center">
  <img src="assets/screenshot-1.png" alt="Административная панель плагина" width="100%" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
  <br><em>Удобная панель настроек в разделе «Консоль» с выбором режима и CSS-параметров</em>
</p>

<br>
<p align="center">
  <img src="assets/screenshot-2.jpg" alt="Пример смены фона на категории 1" width="100%" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
  <br><em>Пример отображения фонового изображения на странице тестовой рубрики</em>
</p>

<br>
<p align="center">
  <img src="assets/screenshot-3.jpg" alt="Пример смены фона на категории 2" width="100%" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
  <br><em>Второй пример кастомизации дизайна для другой категории сайта</em>
</p>

---

## Похожие плагины

Для комплексной оптимизации и контроля качества сайта обратите внимание на мои другие разработки:
*   👉 **[Content Quality Guard](https://github.com/elizarov-n906/content-quality-guard)** — контроль объема кириллицы и защита от пустых постов.
*   👉 **[Content Cleaner](https://github.com/elizarov-n906/content-cleaner)** — автоматический перенос записей в черновики по стоп-словам.
*   👉 **[Title Length Control](https://github.com/elizarov-n906/title-length-control)** — SEO-контроль и управление длиной заголовков.
*   👉 **[WPFC Cache Monitor](https://github.com/elizarov-n906/wpfc-cache-monitor)** — мониторинг состояния кеша WP Fastest Cache.

---

## Лицензия

Copyright © 2024 Elizarov_n906

Этот плагин распространяется под лицензией **GNU General Public License v2 (GPLv2)**.  
Это означает, что вы можете свободно использовать, изменять и распространять плагин при условии сохранения открытости исходного кода.

<div align="center">
  <br>
  Разработано — <a href="https://github.com/elizarov-n906">Elizarov_n906</a>
</div>
