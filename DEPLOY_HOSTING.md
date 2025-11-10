# 🚀 DESPLEGAR APLICACIÓN EN HOSTING

## 📦 Archivos a Subir

**SOLO necesitas subir la carpeta `laravel-alsimtex/` completa a tu hosting.**

Esta carpeta contiene:
- ✅ Backend Laravel (API)
- ✅ Frontend Vue.js (ya compilado e integrado)
- ✅ Todo listo para producción

---

## 📋 PASOS PARA SUBIR A HOSTING

### 1️⃣ Antes de subir - Actualizar Frontend

Si hiciste cambios en el frontend (`frontend/src/`), ejecuta:

```bash
cd laravel-alsimtex
deploy-frontend.bat
```

Esto compilará el frontend y lo copiará automáticamente a `laravel-alsimtex/public/`

---

### 2️⃣ Subir archivos

Sube **toda la carpeta `laravel-alsimtex/`** a tu servidor via FTP/cPanel:

```
tu-servidor/
├── laravel-alsimtex/          ← Sube esta carpeta completa
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── public/                ← Aquí está el frontend integrado
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env
│   └── ...
```

---

### 3️⃣ Configurar el dominio

En tu hosting, **apunta el dominio a la carpeta `public/`**:

```
Dominio: tudominio.com
Carpeta raíz: /laravel-alsimtex/public
```

**Ejemplo en cPanel:**
- Ve a "Dominios" → "Administrar"
- Cambia la raíz del documento a: `/home/usuario/laravel-alsimtex/public`

---

### 4️⃣ Configurar .env en el servidor

Edita el archivo `laravel-alsimtex/.env` en el servidor:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com

# Base de datos del hosting
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=nombre_bd_hosting
DB_USERNAME=usuario_hosting
DB_PASSWORD=password_hosting
```

---

### 5️⃣ Instalar dependencias en el servidor

Conéctate por SSH al servidor y ejecuta:

```bash
cd laravel-alsimtex
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
```

---

### 6️⃣ Permisos

Asigna permisos correctos:

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## ✅ LISTO

Tu aplicación ya está funcionando en:
- 🌐 **Frontend**: https://tudominio.com
- 🔌 **API**: https://tudominio.com/api/

---

## 📝 Notas Importantes

### ✨ Ventajas de esta configuración:

1. **Un solo servidor**: Backend y frontend juntos
2. **Sin CORS**: No hay problemas de origen cruzado
3. **Fácil de subir**: Solo una carpeta
4. **Lista para producción**: Frontend ya optimizado

### 🔄 Para actualizar el frontend:

1. Haz cambios en `frontend/src/`
2. Ejecuta `laravel-alsimtex/deploy-frontend.bat`
3. Sube solo la carpeta `laravel-alsimtex/public/` actualizada

### 🗄️ Base de datos:

- Tu base de datos PostgreSQL actual seguirá funcionando
- Solo actualiza las credenciales en `.env` del servidor

---

## 🆘 Problemas Comunes

### ❌ Error 500 - Internal Server Error
**Solución:**
```bash
chmod -R 755 storage bootstrap/cache
php artisan config:clear
```

### ❌ No carga el frontend
**Verifica:**
- El dominio apunta a `/public/` ✅
- El archivo `public/index.html` existe ✅
- El archivo `routes/web.php` tiene la configuración correcta ✅

### ❌ Error de base de datos
**Verifica:**
- Las credenciales en `.env` son correctas
- La base de datos PostgreSQL está activa en el hosting
- El puerto es el correcto (usualmente 5432)

---

## 📞 Estructura Final

Cuando tu aplicación esté en producción:

```
https://tudominio.com/          → Frontend Vue.js
https://tudominio.com/api/      → Backend Laravel API
```

Todo desde **un solo dominio** y **una sola carpeta**: `laravel-alsimtex/`
