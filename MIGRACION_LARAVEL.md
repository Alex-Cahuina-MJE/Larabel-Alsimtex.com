# Configuración de Migración a Laravel

## ✅ Backend Laravel - COMPLETADO

**Ubicación**: `c:\xampp\htdocs\Web_Alsimtex\laravel-alsimtex`  
**Servidor**: http://127.0.0.1:8000

### Lo que se ha implementado:

1. **Base de datos**: PostgreSQL configurado (usa tablas existentes)
2. **Modelos Eloquent**: Usuario, Producto, Pedido, PedidoItem
3. **Controladores**:
   - **AuthController**: register, login, getProfile, logout
   - **ProductoController**: CRUD completo + filtros + categorías/subcategorías/tamaños
   - **PedidoController**: CRUD completo + gestión de estado + pedidos por usuario

4. **Autenticación**: Laravel Sanctum (tokens API)
5. **Rutas API** (`/api/`):
   ```
   POST   /api/register
   POST   /api/login
   GET    /api/profile (auth)
   POST   /api/logout (auth)
   
   GET    /api/productos
   POST   /api/productos (auth)
   GET    /api/productos/{id}
   PUT    /api/productos/{id} (auth)
   DELETE /api/productos/{id} (auth)
   PATCH  /api/productos/{id}/toggle-estado (auth)
   GET    /api/productos/categorias/list
   GET    /api/productos/subcategorias/list
   GET    /api/productos/tamanos/list
   
   GET    /api/pedidos (auth)
   POST   /api/pedidos (auth)
   GET    /api/pedidos/{id} (auth)
   PUT    /api/pedidos/{id} (auth)
   DELETE /api/pedidos/{id} (auth)
   PATCH  /api/pedidos/{id}/estado (auth)
   GET    /api/pedidos/usuario/{usuario_id} (auth)
   
   GET    /api/health
   ```

6. **CORS**: Configurado para permitir peticiones desde el frontend

---

## 📝 Próximos Pasos

### 1. Configurar Almacenamiento de Archivos
```bash
php artisan storage:link
```
Crear carpetas para uploads:
- `public/uploads/productos`
- `public/uploads/documentos-pago`

### 2. Actualizar Frontend Vue.js

**Archivo a modificar**: `frontend/src/config/api.config.js` (o similar)

Cambiar la URL base de la API:
```javascript
// ANTES (Node.js)
const API_BASE_URL = 'http://localhost:5000/api'

// DESPUÉS (Laravel)
const API_BASE_URL = 'http://localhost:8000/api'
```

**Cambios en autenticación**:
- Laravel Sanctum usa Bearer tokens
- Formato del header: `Authorization: Bearer {token}`

### 3. Iniciar Servidores

**Backend Laravel**:
```bash
cd c:\xampp\htdocs\Web_Alsimtex\laravel-alsimtex
C:\xampp\php\php.exe artisan serve
```

**Frontend Vue.js**:
```bash
cd c:\xampp\htdocs\Web_Alsimtex\frontend
npm run dev
```

---

## 🔧 Comandos Útiles de Laravel

```bash
# Ver rutas
php artisan route:list

# Limpiar cache
php artisan config:clear
php artisan cache:clear

# Crear nueva migración
php artisan make:migration nombre_migracion

# Crear controlador
php artisan make:controller NombreController

# Crear modelo
php artisan make:model NombreModelo
```

---

## 🗄️ Información de Base de Datos

- **Motor**: PostgreSQL (NO SQL Server)
- **Host**: localhost
- **Puerto**: 5432
- **Base de datos**: BDalsimtex
- **Usuario**: postgres
- **Password**: 1234

**IMPORTANTE:** Si ves advertencias de "sqlsrv" o "pdo_sqlsrv" al iniciar, ignóralas. Son extensiones de SQL Server que XAMPP tiene configuradas pero NO usas. Tu aplicación usa PostgreSQL y funciona perfectamente.

---

## ⚙️ Configuración Importante

### .env Laravel
```env
APP_NAME=Alsimtex
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=BDalsimtex
DB_USERNAME=postgres
DB_PASSWORD=1234
```

---

## 🚀 Para Producción (Hosting PHP)

1. Subir carpeta `laravel-alsimtex` al servidor
2. Apuntar el dominio a la carpeta `public/`
3. Configurar `.env` con credenciales de producción
4. Ejecutar:
   ```bash
   composer install --no-dev
   php artisan config:cache
   php artisan route:cache
   ```
5. Dar permisos a las carpetas:
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

---

## 📦 Estructura del Proyecto

```
laravel-alsimtex/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── ProductoController.php
│   │       └── PedidoController.php
│   └── Models/
│       ├── Usuario.php
│       ├── Producto.php
│       ├── Pedido.php
│       └── PedidoItem.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── api.php
│   └── web.php
├── public/
│   └── index.php (entry point)
├── .env
└── composer.json
```
