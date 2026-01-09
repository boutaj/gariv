# gariv.com — Client Website Source (PHP MVC)

This repository contains the source code for **gariv.com**, a client marketing website built with a lightweight custom PHP MVC structure.

> **Important:** This is **client / proprietary code**. Do not redistribute publicly unless you have explicit permission.

---

## Overview

The website is a multi-page, multi-language marketing site with sections such as:

- Home
- History
- About
- Products
- Team
- Product Flow
- Contact

It uses a simple MVC routing pattern, theme-based views, language packs, CSRF protection, and an AJAX-enhanced navigation system.

---

## Features

- **Lightweight MVC** routing/controllers/views
- **Clean URLs** via rewrite rules (`.htaccess`)
- **Theme-based rendering** under `public/theme/views`
- **Internationalization (i18n)** using language files + language switch route (`/language/<lang>`)
- **CSRF protection** middleware (`app/middleware/CsrfToken.php`)
- **Contact form** with a captcha image (GD) + server-side validation
- **AJAX navigation** (links/forms load content dynamically via jQuery)

---

## Tech stack

- PHP (namespaces + mysqli)
- MySQL/MariaDB (site settings)
- Apache (recommended) with `mod_rewrite`
- Frontend: Bootstrap, jQuery, SweetAlert, Lightbox

---

## Requirements

- **PHP 5.3+** (namespaces are used)
- PHP extensions:
  - `mysqli`
  - `mbstring`
  - `gd` (required for captcha generation)
- MySQL/MariaDB
- Web server with URL rewriting (Apache or Nginx)

---

## Project structure

```text
.
├── app/
│   ├── controllers/        # Page controllers (Home, Contact, etc.)
│   ├── core/               # App, Controller, View, Database, Language, Middleware
│   ├── helpers/            # e(), redirect(), isAjax(), assets(), ...
│   ├── includes/           # config.php, init.php, info.php
│   ├── languages/          # english.php, español.php, deutsch.php, ...
│   ├── libraries/          # Route, Captcha, Session
│   ├── middleware/         # CSRF token middleware
│   └── models/             # Settings model
├── public/
│   ├── index.php           # Front controller
│   └── theme/
│       ├── assets/         # css/, js/, images/, icons/
│       └── views/          # wrapper + per-page templates
├── boutaj.sql              # Database schema + seed data (settings table)
└── .htaccess               # Redirects all traffic to /public
