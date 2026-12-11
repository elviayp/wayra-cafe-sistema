# WAYRA-CAFE
### Sistema de Gestión de Cafetería

Sistema web desarrollado con Laravel y MySQL para la gestión de productos, mesas, pedidos y demás operaciones de la cafetería.

## INSTALACIÓN DEL PROYECTO

**1. Descargar el proyecto**

Abrir una terminal y ejecutar:

```bash
git clone URL_DE_TU_REPOSITORIO
```

Ingresar a la carpeta:

```bash
cd wayra-cafe
```

**2. Instalar dependencias**

```bash
composer install
npm install
```

**3. Configurar el entorno**

```bash
copy .env.example .env
php artisan key:generate
```

**4. Configurar la base de datos**

- Iniciar Apache y MySQL desde XAMPP.
- Ingresar a phpMyAdmin.
- Crear la base de datos del sistema.
- Importar el archivo SQL proporcionado.
- Configurar la conexión a MySQL en el archivo `.env`.

**5. Iniciar el sistema**

```bash
npm run build
php artisan serve
```

Abrir en el navegador:

http://127.0.0.1:8000

## CREDENCIALES DE ACCESO

**Correo electrónico:** admin@wayracafe.com

**Contraseña:** Wayra2026!

---

**Proyecto:** WAYRA-CAFE  
**Framework:** Laravel  
**Base de datos:** MySQL
