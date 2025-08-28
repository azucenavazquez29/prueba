# CRUD PHP nativo con MariaDB (BD Sakila)

Este proyecto es un CRUD básico para la tabla `actor` de la base de datos **sakila**.

## 🚀 Instalación

1. Instalar Apache + PHP + MariaDB.
2. Importar la base de datos sakila:
   ```bash
   mysql -u root -p < sakila.sql
   ```
3. Copiar la carpeta `sakila-crud-php` al directorio raíz de tu servidor (`/var/www/html/` en Linux).
4. Editar `config.php` y colocar tus credenciales de MariaDB.
5. Abrir en el navegador: `http://localhost/sakila-crud-php/`

## 📂 Archivos principales

- `index.php` → listado de actores
- `create.php` → agregar actor
- `update.php` → editar actor
- `delete.php` → eliminar actor

Con estilos básicos en `assets/css/style.css`.

## 📝 Licencia

Libre uso para fines educativos.
