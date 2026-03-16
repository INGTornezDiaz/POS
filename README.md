# Punto de Venta (ATD)

Sistema de Punto de Venta para gestión de productos, ventas, caja, reportes y usuarios.

## Requisitos

- PHP 7.4+ (con PDO MySQL)
- MySQL 5.7+ / MariaDB 10.2+
- Apache con mod_rewrite (o servidor equivalente)

## Instalación

1. **Clonar o copiar** el proyecto en la carpeta deseada (ej. `htdocs/atd`).

2. **Crear la base de datos** en MySQL y ejecutar el esquema:
   ```bash
   mysql -u root -p -e "CREATE DATABASE atd_punto_venta DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p atd_punto_venta < database/schema.sql
   ```

3. **Configurar la conexión** en `config/database.php` (host, usuario, contraseña, nombre de BD).

4. **Configurar la ruta base** en `config/app.php` si el proyecto no está en `/atd` (cambiar `base_url`).

5. **Acceder** a la aplicación: `http://localhost/atd/` (o la URL que corresponda).

## Acceso por defecto

Tras ejecutar `database/schema.sql`:

- **Usuario:** `admin`
- **Contraseña:** `password`  
  *(Cambiar en producción; el hash en la BD es para esta contraseña.)*

## Estructura del proyecto

```
atd/
├── app/
│   ├── Controllers/   # HomeController, AuthController, etc.
│   ├── Models/        # User, Producto, Venta, etc.
│   └── views/         # Vistas por módulo (home, dashboard, …)
├── config/            # database.php, app.php, bootstrap.php
├── database/          # schema.sql
├── public/            # CSS, JS, imágenes
├── index.php          # Front controller
├── Notas.txt          # Listado de funcionalidades
└── PLAN_PROYECTO.md   # Plan e idea del proyecto
```

## Plan del proyecto

La idea del sistema y las fases de desarrollo están descritas en **PLAN_PROYECTO.md** (módulos, funcionalidades según Notas.txt y orden de implementación).

## Créditos

**Ing. Apolinar Tornez Díaz**  
Fecha de inicio: 14/03/2026  
Versión: 1.1
