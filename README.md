# ⚡ WATT STREAM YUZ — Corporate Single Page Application

![Project Status](https://img.shields.io/badge/Status-Release_v1.0-success)
![License](https://img.shields.io/badge/License-Proprietary-blue)

Корпоративний сайт-візитівка для енерготрейдингової компанії **ТОВ "ВАТТ СТРІМ ЮЗ"**.  
Розроблено з фокусом на **продуктивність (High Performance)**, **SEO** та **Zero-Dependency** архітектуру.

🔴 **Live Demo:** [wattstrimyuz.com.ua](https://wattstrimyuz.com.ua)

---

## 📸 Демонстрація (Preview)

### ⚡ Desktop: Hero & Animations
![Hero Animation](assets/demo/hero.gif)

### 📱 Mobile Responsiveness (Adaptive)
> Сайт повністю адаптований під мобільні пристрої (Touch-friendly, Hamburger menu).
>
> ![Mobile Demo](assets/demo/mobile.gif)

### 🛠 Services & Interactions
![Services Animation](assets/demo/services.gif)

### 🌓 Dark & Light Mode
![Theme Switch](assets/demo/theme.gif)

---

## 🛠 Технологічний Стек (Tech Stack)

Проект реалізовано на **Vanilla Web** (без використання важких фреймворків) для забезпечення миттєвого завантаження (Google PageSpeed 95+).

### Frontend
* **HTML5 Semantic:** Семантична розмітка для SEO (`<header>`, `<nav>`, `<section>`, `<footer>`).
* **CSS3 (Modern):**
    * Змінні `:root` для керування темами.
    * **Flexbox & Grid** для адаптивності.
    * **CSS-only Animations:** Ефект "Energy Grid" та малювання іконок (`stroke-dasharray`).
* **JavaScript (ES6+):**
    * `LocalStorage` для збереження вибору теми.
    * `Fetch API` для відправки форм без перезавантаження.

### Backend
* **PHP 7.4+:** Легковаговий скрипт обробки пошти.
* **Security:** Санітизація вхідних даних (`strip_tags`), захист від XSS, налаштування заголовків `Reply-To`.

---

## ⚙️ Ключові Особливості

1.  **Performance First:** Сайт важить менше 100kb (без картинок), що гарантує миттєве відкриття навіть на 3G.
2.  **Smart Theme System:** Автоматичне визначення системної теми (Dark/Light) + ручний перемикач. Логотип адаптується автоматично.
3.  **Адаптивність:** Повна підтримка мобільних пристроїв, планшетів та десктопів (320px - 4k).

---

## 🚀 Встановлення та Налаштування (Installation)

1.  Клонуйте репозиторій:
    ```bash
    git clone [https://github.com/your-username/watt-stream-yuz.git](https://github.com/your-username/watt-stream-yuz.git)
    ```
2.  Налаштуйте файл `assets/php/send-mail.php`:
    ```php
    $admin_email = "your-email@example.com"; // Вкажіть пошту адміністратора
    $server_email = "no-reply@your-domain.com"; // Вкажіть технічну пошту хостингу
    ```
3.  Завантажте вміст папки на ваш веб-сервер (Apache/Nginx).

---

### 📞 Контакти розробника

Designed & Developed by **[Sysadmin.Express](https://sysadmin.express)** *Expert DevOps & Web Development Solutions*