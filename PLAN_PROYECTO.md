# Plan del Proyecto – Punto de Venta (ATD)

**Idea del proyecto:** Sistema de Punto de Venta para gestión de productos, ventas, caja, reportes y usuarios, basado en las funcionalidades definidas en `Notas.txt`.

---

## Objetivo

Desarrollar una aplicación web que permita:

- Gestionar productos, categorías y proveedores.
- Realizar ventas, generar tickets/facturas y manejar devoluciones.
- Controlar caja (apertura, cierre, ingresos y egresos).
- Generar reportes y un dashboard con estadísticas.
- Gestionar usuarios con roles (administrador / cajero) e historial de actividades.

---

## Módulos del sistema

| Módulo | Funcionalidades (según Notas.txt) | Tablas BD principales |
|--------|-----------------------------------|------------------------|
| **Productos** | Agregar, editar, eliminar, buscar, código de barras, inventario, categorías, precios/descuentos, alertas de stock, proveedores | `productos`, `categorias`, `proveedores` |
| **Ventas** | Ventas, registrar venta, ticket/factura, total automático, descuentos, cancelar, devoluciones | `ventas`, `ventas_detalle`, `devoluciones`, `devoluciones_detalle` |
| **Caja** | Apertura, cierre, ingresos/egresos, historial de movimientos | `sesiones_caja`, `movimientos_caja` |
| **Reportes** | Ventas diarias, por producto, ganancias, inventario, exportar PDF/Excel | Consultas sobre tablas existentes |
| **Usuarios y seguridad** | Registro de usuarios, roles (admin/cajero), historial de actividades | `usuarios`, `log_actividad` |
| **Configuración** | Impresión automática de tickets, lector de código de barras, promociones | `configuracion`, `promociones` |
| **Dashboard** | Estadísticas de ventas en tiempo (casi) real | Consultas sobre `ventas`, `productos` |

---

## Fases sugeridas de desarrollo

### Fase 1 – Base (actual)
- [x] Login y control de acceso.
- [x] Esquema de base de datos MySQL.
- [x] Estructura básica de la aplicación (config, rutas, sesión).

### Fase 2 – Catálogo
- [x] CRUD de categorías.
- [x] CRUD de proveedores.
- [x] CRUD de productos (con código de barras, stock, precios).
- [x] Búsqueda de productos y alertas de stock bajo.

### Fase 3 – Ventas y caja
- [ ] Apertura y cierre de caja.
- [ ] Registro de ventas (carrito, total, descuentos).
- [ ] Generación de ticket/factura.
- [ ] Devoluciones.
- [ ] Movimientos de caja (ingresos/egresos).

### Fase 4 – Reportes y dashboard
- [ ] Reporte de ventas diarias.
- [ ] Reporte de ventas por producto y de ganancias.
- [ ] Reporte de inventario.
- [ ] Dashboard con estadísticas.
- [ ] Exportar a PDF/Excel.

### Fase 5 – Mejoras
- [ ] Promociones.
- [ ] Impresión automática de tickets.
- [ ] Soporte para lector de código de barras.
- [ ] Historial de actividades (log) en pantalla.

---

## Estructura de carpetas del proyecto

```
atd/
├── app/
│   ├── Controllers/     # Controladores (Auth, Productos, Ventas, etc.)
│   ├── Models/          # Modelos (Usuario, Producto, Venta, etc.)
│   └── views/           # Vistas PHP por módulo
│       ├── home/        # Login, bienvenida
│       ├── dashboard/
│       ├── productos/
│       ├── ventas/
│       ├── caja/
│       └── reportes/
├── config/              # Configuración (BD, app)
├── database/            # Scripts SQL (schema, migraciones)
├── public/              # CSS, JS, imágenes
├── .htaccess            # Reescritura de URLs
├── index.php            # Front controller (entrada única)
├── Notas.txt            # Listado de funcionalidades
└── PLAN_PROYECTO.md     # Este documento
```

---

## Tecnologías

- **Backend:** PHP (sin framework, MVC manual).
- **Base de datos:** MySQL (esquema en `database/schema.sql`).
- **Frontend:** HTML, CSS (Poppins, estilos propios), Bootstrap 5, Bootstrap Icons, JavaScript.

---

## Cómo seguir

1. Ejecutar `database/schema.sql` en MySQL y configurar `config/database.php`.
2. Completar Fase 1 (login funcional con sesión y redirección).
3. Ir módulo por módulo según las fases (catálogo → ventas/caja → reportes → mejoras).
4. Ir marcando en este plan las tareas completadas.

---

*Créditos: Ing. Apolinar Tornez Díaz | Fecha de inicio: 14/03/2026*
