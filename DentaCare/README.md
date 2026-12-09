# Здоровье рядом — многостраничная стоматологическая система

Учебный проект на PHP 8+, MySQL, HTML и CSS. Интерфейс разделён на отдельные страницы и кабинеты по ролям.

## Запуск
1. Скопируйте папку `DentaCare` в `htdocs` (XAMPP) или корень PHP-сервера.
2. Для новой установки импортируйте `database.sql`. Если база уже используется, сохраняйте её и не импортируйте схему повторно.
3. Проверьте параметры подключения в `config.php`.
4. Если база уже существовала до этой доработки, сделайте резервную копию и один раз выполните `migration_health_nearby.sql`. Для новой установки достаточно импорта обновлённого `database.sql`.
5. Откройте `http://localhost/DentaCare/`.

## Страницы
- Публичные: `index.php` (главная и вход), `doctors.php`, `services.php`, `register.php`.
- Пациент: `dashboard.php`, `patient-booking.php`, `patient-appointments.php`, `medical-card.php`, `patient-history.php`, `profile.php`.
- Врач: `dashboard.php`, `doctor-calendar.php`, `doctor-requests.php`, `doctor-patients.php`, `doctor-record.php`, `profile.php`.
- Администратор: `dashboard.php`, `admin-calendar.php`, `admin-appointments.php`, `admin-doctor-edit.php`, `admin-doctors.php`, `admin-patients.php`.

Все страницы кабинета защищены проверкой входа и роли. Действия форм по-прежнему обрабатываются через `action.php`.

## Важно
Это учебный MVP, не готовая к эксплуатации медицинская система. Для реального использования необходимы HTTPS, резервное копирование, аудит доступа, согласия пациентов, защита медицинских данных и дополнительное тестирование безопасности.
