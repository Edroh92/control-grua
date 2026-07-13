# Control Grúa

**edroh :)**

## Descripción del proyecto

Control Grúa es un sistema web desarrollado para registrar y controlar información relacionada con las grúas de la planta, considerando checklists diarios, reportes de fallas, mantenciones, usuarios y reportes generales.

El sistema permite trabajar con dos perfiles principales:

- Operador
- Supervisor

Cada perfil tiene acceso solo a los módulos que le corresponden.

---

## Objetivo del sistema

El objetivo del sistema es mejorar el control de los equipos rodantes, dejando registro digital de:

- Checklists diarios.
- Horómetro actual de cada grúa.
- Fallas o eventos de seguridad.
- Mantenciones preventivas o correctivas.
- Usuarios del sistema.
- Historial de registros para revisión del supervisor.

---

## Tecnologías utilizadas

El sistema fue desarrollado con las siguientes tecnologías:

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- phpMyAdmin
- Visual Studio Code

---

## Estructura del proyecto

```text
control-grua
├── assets
│   ├── css
│   │   └── estilos.css
│   └── js
│       └── validaciones.js
├── config
│   └── db.php
├── database
│   └── control_grua.sql
├── includes
│   └── auth.php
├── operador
│   ├── checklist.php
│   └── falla.php
├── supervisor
│   ├── gruas.php
│   ├── mantenciones.php
│   ├── reportes.php
│   └── usuarios.php
├── dashboard.php
├── index.php
├── login.php
├── logout.php
└── README.md