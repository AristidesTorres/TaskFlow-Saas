<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="260" alt="Laravel Logo" />
</p>

# TaskFlow SaaS

TaskFlow es un demostrador de SaaS multi-tenant para equipos de producto. Ofrece workspaces compartidos, tableros Kanban con drag & drop, métricas de progreso y un detalle de tareas estilo “mini Notion”. Está construido sobre el stack Laravel + Vite y se empaqueta listo para Docker.

## Características principales

- **Workspaces multi-tenant** con roles (owner, admin, member) y control de acceso por policies.
- **Gestión de proyectos** con CRUD inline y formularios rápidos dentro del dashboard.
- **Tablero Kanban responsive** con drag & drop nativo, actualización rápida de estado/proyecto/asignado y atajos para crear tareas.
- **Detalle de tareas enriquecido** con comentarios, asignaciones, prioridad, fechas y feed de actividad.
- **Dashboard operativo** con métricas agregadas, gráfica de estados (Chart.js) y panel de onboarding accionable.
- **Seeders de demo** para poblar workspaces, miembros, proyectos y tareas en un solo comando.

## Stack tecnológico

| Capa | Herramientas |
| --- | --- |
| Backend | Laravel 11, PHP 8.3 (FPM) |
| Frontend | Blade, Tailwind CSS, Alpine.js, Vite, Chart.js |
| Base de datos | MySQL 8 |
| Infra | Docker + docker compose (Nginx, PHP-FPM, MySQL, Vite) |
| Autenticación | Laravel Breeze |

## Estructura relevante

```
taskflow-saas/
├── app/                 # Controladores, modelos, policies, observers
├── database/
│   ├── migrations       # Esquema multi-tenant
│   └── seeders          # WorkspaceDemoSeeder, TaskStatusSeeder, etc.
├── resources/
│   ├── views            # Blade para dashboard, board, tasks
│   └── js               # app.js, kanban.js, dashboard.js
├── docker/              # nginx + php Dockerfiles/configs
├── docker-compose.yml   # Orquesta servicios locales
├── package.json         # Dependencias frontend
└── routes/web.php       # Rutas agrupadas por workspace slug
```

## Puesta en marcha con Docker

1. **Clona el repositorio**
   ```bash
   git clone https://github.com/<tu-usuario>/taskflow-saas.git
   cd taskflow-saas
   ```
2. **Duplica el entorno**
   ```bash
   cp .env.example .env
   ```
   Ajusta dominios/puertos si es necesario (por defecto: `APP_URL=http://localhost:8080`).
3. **Construye y levanta servicios**
   ```bash
   docker compose up -d --build
   ```
4. **Instala dependencias PHP y genera claves**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   ```
   El seeder `WorkspaceDemoSeeder` crea un workspace completo con datos de ejemplo.
5. **Instala dependencias JS y ejecuta Vite**
   ```bash
   docker compose exec app npm install
   docker compose run --rm vite sh -c "npm install"
   docker compose up vite
   ```
   - App: `http://localhost:8080`
   - Vite HMR: `http://localhost:5173`

> **Tip:** Mantén `docker compose up vite` activo para que el tablero y el dashboard carguen assets sin latencia.

## Ejecución sin Docker (opcional)

1. Instala PHP 8.3, MySQL 8, Node 20+ y Composer.
2. Crea una BD local (`taskflow`).
3. Copia `.env.example` → `.env` y ajusta credenciales.
4. Corre `composer install`, `php artisan key:generate`, `php artisan migrate --seed`.
5. Levanta el server (`php artisan serve`) y Vite (`npm install && npm run dev`).

## Datos demo y usuarios

- Seeder crea usuario demo: `demo@taskflow.test / password` asociado al workspace generado.
- Puedes cambiarlo en `WorkspaceDemoSeeder` o deshabilitarlo removiendo el seeder del `DatabaseSeeder`.

## Pruebas

Ejecuta la suite completa dentro del contenedor `app`:

```bash
docker compose run --rm app php artisan test
```

Las pruebas usan SQLite en memoria (configurado en `phpunit.xml`).

## Checklist antes de publicar en GitHub (repos público)

1. **Sanitiza variables**: no subas `.env` ni archivos con tokens API. Confirma que `.gitignore` cubre `/.env`, `/node_modules`, `/vendor`, `/storage/app/private`, etc.
2. **Limpia comentarios sensibles**: busca credenciales, rutas internas o notas personales en controladores, seeders y vistas.
3. **Revisa logs y dumps**: elimina archivos dentro de `storage/logs`, `dump.sql`, `*.log`, capturas o scripts temporales.
4. **Actualiza fixtures/demo**: asegúrate de que los seeders no incluyan datos reales. Mantén solo información ficticia.
5. **Dependencias**: corre `composer install --no-dev` y `npm install --production` para verificar que no haya paquetes faltantes; luego vuelve al estado dev.
6. **Documenta cambios**: este README debe reflejar fielmente las funcionalidades incluidas. Añade capturas si lo deseas.
7. **Licencia y contribuciones**: confirma que la licencia (MIT) es la que quieres mostrar y que los nombres/organizaciones mencionados son públicos.

Cumpliendo estos pasos te aseguras de que el repositorio público no exponga secretos ni notas internas.

## Licencia

Distribuido bajo licencia MIT. Puedes usar TaskFlow para proyectos personales o como base para demos y pruebas técnicas.¡Issues y PRs son bienvenidos!
