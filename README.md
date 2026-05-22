# DAW – Backend y Frontend Web

## Descripción23

Este repositorio corresponde exclusivamente al desarrollo del perfil DAW (Desarrollo de Aplicaciones Web) dentro del proyecto interdisciplinar.

El equipo DAW es responsable de:

- Desarrollo del Backend (API REST)
- Implementación de la lógica de negocio
- Gestión y diseño de la base de datos
- Desarrollo de la Landing Page pública
- Desarrollo del Panel de Administración
- Implementación de autenticación y sistema de roles

---

# Arquitectura del Sistema (DAW)

El sistema desarrollado por DAW está compuesto por:

- Backend API REST
- Frontend Web
- Base de Datos
- Sistema de autenticación segura

La comunicación entre cliente y servidor se realiza mediante HTTPS.

---

# Tecnologías Utilizadas

## Backend
- Laravel (Framework PHP)

## Frontend Web
- Blade (Laravel)

## Base de Datos
- MySQL 

---

# Base de Datos

## Responsabilidades del equipo DAW

- Diseño del modelo Entidad-Relación
- Creación de migraciones
- Definición de modelos
- Configuración de relaciones entre entidades
- Validación de datos
- Conexión Backend – Base de Datos

---

# Autenticación y Autorización

Sistema implementado mediante:

- Laravel Sanctum o JWT

## Funcionalidades

- Registro de usuarios
- Inicio de sesión
- Cierre de sesión
- Obtención de perfil autenticado
- Sistema de roles:
  - Admin
  - Usuario

## Endpoints de autenticación

- POST /api/register
- POST /api/login
- GET /api/user
- POST /api/logout

---

# API REST

## Estructura base

- /api
	- /auth
	- /users
	- /resources
 
## CRUD general

- GET /api/resource
- GET /api/resource/{id}
- POST /api/resource
- PUT /api/resource/{id}
- DELETE /api/resource/{id}

Todos los endpoints protegidos requieren autenticación mediante token.

---

# Frontend Web

## Landing Page

Incluye:

- Presentación del producto
- Características principales
- Información de contacto
- Acceso a login

## Panel de Administración

Permite:

- Gestión de usuarios
- Gestión de contenido o productos
- Visualización de información relevante

---


# Seguridad Implementada

- Validación de datos en el backend
- Middleware de autenticación
- Control de roles y permisos
- Conexión mediante HTTPS
- Protección frente a accesos no autorizados

---

# Flujo de Trabajo

- Uso de Git para control de versiones
- Ramas protegidas
- Pull Requests obligatorias
- Separación por funcionalidades
- Integración con CI/CD

---

# Planificación DAW

## Fase 1 – Interfaz
- Diseño e implementación de la landing page
- Estructura inicial de la API

## Fase 2 – Núcleo del Sistema
- Implementación del sistema de login
- Conexión con base de datos
- Desarrollo de CRUD funcional
- Implementación de sistema de roles

---

# Objetivos Técnicos

- API REST funcional
- Sistema seguro de autenticación
- Backend escalable
- Web pública operativa
- Panel de administración funcional

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## Install new instance of Laravel

This tutorial was made on Laravel 9. It includes the module SAIL with all the tools needed to work (php, compose, npm, etc). To execute in your computer follow this rules:

- Donwload the current version of the project

- Install SAIL
````
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v ./:/var/www/html \
    -w /var/www/html \
    laravelsail/php81-composer:latest \
    composer install --ignore-platform-reqs
````

- Run sail
````
./vendor/bin/sail up -d
````

- Install all the assets and components
````
./vendor/bin/sail composer install
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
````

- Open your site on [https://localhost](https://localhost) 


## Migration

The first time you run this project you need to migrate and seed all the database

````
 ./vendor/bin/sail php artisan migrate:fresh --seed 
````

## Integración REACT

## USERS TEST

| role  |    email       | password |
|-------|----------------|----------|
| admin | admin@test.com | password |
| user  | user@test.com  | passowrd |
