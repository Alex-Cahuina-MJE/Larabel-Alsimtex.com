# 📁 ESTRUCTURA DEL PROYECTO ALSIMTEX

## 🎯 TODO EN UNA CARPETA: `laravel-alsimtex/`

```
laravel-alsimtex/
├── 🔧 Backend (Laravel - PHP)
│   ├── app/
│   │   ├── Http/Controllers/      ← Controladores API
│   │   └── Models/                 ← Modelos Eloquent
│   ├── routes/
│   │   ├── api.php                 ← Rutas API (/api/*)
│   │   └── web.php                 ← Ruta principal (/)
│   ├── database/migrations/        ← Migraciones BD
│   ├── config/                     ← Configuración Laravel
│   └── .env                        ← Configuración de entorno
│
├── 🎨 Frontend (Vue.js)
│   ├── resources/js/               ← CÓDIGO FUENTE AQUÍ
│   │   ├── components/             ← Componentes Vue
│   │   ├── views/                  ← Vistas/Páginas
│   │   ├── stores/                 ← Pinia stores (estado)
│   │   ├── router/                 ← Vue Router
│   │   ├── config/                 ← Configuración
│   │   ├── composables/            ← Funciones reutilizables
│   │   ├── assets/                 ← CSS e imágenes
│   │   ├── App.vue                 ← Componente raíz
│   │   └── main.js                 ← Punto de entrada
│   ├── index.html                  ← HTML principal
│   ├── vite.config.js              ← Configuración Vite
│   └── package.json                ← Dependencias npm
│
├── 📦 Producción
│   └── public/                     ← Frontend compilado + assets
│       ├── index.html              ← (generado por build)
│       ├── assets/                 ← JS/CSS compilados
│       ├── images/                 ← Imágenes públicas
│       └── uploads/                ← Archivos subidos
│           ├── productos/
│           └── documentos-pago/
│
└── 🚀 Scripts
    ├── dev.bat                     ← Desarrollo (Laravel + Vite)
    ├── deploy-frontend.bat         ← Compilar para producción
    ├── DEPLOY_HOSTING.md           ← Guía de despliegue
    └── MIGRACION_LARAVEL.md        ← Documentación técnica
```

---

## 💻 TRABAJAR EN DESARROLLO

### Para desarrollar (con auto-reload):

```bash
cd laravel-alsimtex
dev.bat
```

Esto inicia:
- ✅ Backend Laravel en `http://localhost:8000`
- ✅ Frontend Vue.js con Vite en `http://localhost:5173`

### Editar código:

Todo el código está en: `laravel-alsimtex/resources/js/`

- **Componentes**: `resources/js/components/`
- **Vistas**: `resources/js/views/`
- **Stores**: `resources/js/stores/`
- **Estilos**: `resources/js/assets/css/`
- **Imágenes**: `resources/js/assets/images/`

Los cambios se actualizan automáticamente con hot-reload.

---

## 🚀 DESPLEGAR A PRODUCCIÓN

### 1. Compilar frontend:

```bash
cd laravel-alsimtex
deploy-frontend.bat
```

Esto genera los archivos optimizados en `public/`

### 2. Subir al hosting:

Sube **toda la carpeta `laravel-alsimtex/`** por FTP/cPanel

### 3. Apuntar dominio:

Configura el dominio para que apunte a `laravel-alsimtex/public/`

---

## 📝 VENTAJAS DE ESTA ESTRUCTURA

✅ **Todo en un lugar**: Una sola carpeta para desarrollo y producción
✅ **Fácil de versionar**: Todo el proyecto en un solo repositorio
✅ **Fácil de desplegar**: Solo subes una carpeta
✅ **Sin problemas de CORS**: API y frontend en el mismo dominio
✅ **Estructura Laravel estándar**: Compatible con hosting PHP

---

## 🔄 FLUJO DE TRABAJO

### Desarrollo diario:

1. Edita archivos en `resources/js/`
2. Vite recarga automáticamente el navegador
3. Los cambios se ven al instante

### Antes de subir a producción:

1. Ejecuta `deploy-frontend.bat`
2. Prueba en `http://localhost:8000` (modo producción)
3. Si todo funciona, sube la carpeta al hosting

---

## 📂 DÓNDE ESTÁ CADA COSA

| Elemento | Ubicación |
|----------|-----------|
| **Código Vue.js** | `resources/js/` |
| **Backend Laravel** | `app/`, `routes/`, `database/` |
| **Configuración** | `.env`, `config/` |
| **Frontend compilado** | `public/` (después de build) |
| **Imágenes de productos** | `public/uploads/productos/` |
| **Documentación** | `*.md` en raíz |

---

## 🎯 RESUMEN

- **Desarrollo**: Trabaja en `resources/js/`, ejecuta `dev.bat`
- **Producción**: Ejecuta `deploy-frontend.bat`, sube carpeta completa
- **Todo está aquí**: Una sola carpeta `laravel-alsimtex/` para todo

¡Ahora tienes todo organizado y listo para trabajar! 🚀
