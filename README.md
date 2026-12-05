# Sistema de Gestion y Reservas para Barberia

Aplicacion web responsiva (mobile-first) para la gestion de citas y reservas de una peluqueria y barberia masculina, construida con **PHP 8.5+**, **Laravel**, **MySQL 8.0**, **Nginx** y **phpMyAdmin**, completamente orquestada en Docker.

Este repositorio integra tanto el producto funcional para el cliente final como la documentacion formal academica y el arnes de calidad para trabajo colaborativo en equipo.

---

## Requisitos Previos

No es necesario instalar PHP, Composer, Node.js ni MySQL en el equipo local. Solo se requiere:

- Git
- Docker Desktop (Windows/macOS) o Docker Engine con Compose v2 (Linux)

Asegurate de tener los puertos locales `8000`, `8080` y `3306` disponibles antes de levantar los contenedores (si utilizas Laragon o XAMPP localmente, detiene su servicio MySQL para evitar conflicto en el puerto `3306`).

---

## Guia de Despliegue Rapido para el Equipo

### 1. Clonar el repositorio y configurar variables de entorno

```bash
git clone https://github.com/AlbertsH13/barberia-citas.git barberia-citas
cd barberia-citas
cp .env.example .env
```

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 2. Construir y levantar los contenedores

```bash
docker compose up -d --build
```

Al iniciar por primera vez, el servicio `db` (MySQL 8.0) ejecuta automaticamente `./database/sql/01_schema_template.sql` creando la base `barberia_db` y sus 15 tablas (7 de dominio y 8 operativas) con cotejamiento `utf8mb4_unicode_ci` y motor `InnoDB`.

**Importante:** el esquema MySQL se gobierna desde la plantilla DDL. No ejecutes `php artisan migrate` contra `barberia_db` en el flujo normal. Las migraciones se utilizan en la suite automatizada sobre SQLite `:memory:` y en la verificacion de equivalencia de esquemas.

### 3. Instalar dependencias y generar clave de aplicacion

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app npm install
docker compose exec app npm run build
```

### 4. Verificar tablas en phpMyAdmin

Abre en tu navegador:

- **phpMyAdmin:** `http://localhost:8080`
- **Servidor:** `db`
- **Base de datos:** `barberia_db`
- **Usuario:** `barberia_user`
- **Contrasena:** `secret`

Comprueba que las 15 tablas (`users`, `barberos`, `horarios_barberos`, `bloqueos_horarios`, `servicios`, `citas`, `cita_servicio` y las 8 operativas, incluida `migrations`) fueron creadas vacias a partir de la plantilla DDL.

### 5. Inyectar datos iniciales de prueba (Seeders)

```bash
docker compose exec app php artisan db:seed
```

Opcionalmente, para cargar citas de demostracion en las vistas provisionales:

```bash
docker compose exec app php artisan db:seed --class=DemoCitasSeeder
```

El seeder demo es idempotente y no se ejecuta desde `DatabaseSeeder`; debe invocarse de forma explicita en entornos no productivos.

### 6. Acceder a la aplicacion

- **Aplicacion Web:** `http://localhost:8000`
- **Landing publica:** `http://localhost:8000/`
- **Paso 1 de reserva provisional:** `http://localhost:8000/reservar`
- **Paso 2 de horarios referenciales:** `http://localhost:8000/reservar/horarios?servicio_ids[]=1&fecha=2026-12-05`
- **Confirmacion demo:** `http://localhost:8000/reserva/demo`

Las rutas de reserva son provisionales: muestran datos reales y un enlace `wa.me`, pero no guardan citas. El motor de reservas se implementara en la Fase 2.

---

## Importacion Manual en phpMyAdmin (Opcional / Reinicio Limpio)

Si deseas recrear la estructura manualmente desde phpMyAdmin:

1. Ingresa a `http://localhost:8080`.
2. Ve a la pestana **Importar** (desde la vista raiz del servidor).
3. Selecciona el archivo `database/sql/01_schema_template.sql`.
4. Ejecuta la importacion y luego corre `docker compose exec app php artisan db:seed`.

Para reiniciar desde cero el volumen de base de datos en Docker:

```bash
docker compose down -v
docker compose up -d --build
```

---

## Comandos Utiles de Desarrollo y QA

```bash
# Ejecutar pruebas automatizadas (Pest / PHPUnit)
docker compose exec app php artisan test

# Verificar estandar PSR-12 con Laravel Pint
docker compose exec app ./vendor/bin/pint --test

# Ejecutar analisis estatico con Larastan / PHPStan
docker compose exec app ./vendor/bin/phpstan analyse

# Ver logs de contenedores
docker compose logs -f app webserver db

# Abrir consola MySQL dentro del contenedor
docker compose exec db mysql -u barberia_user -psecret barberia_db

# Cargar citas de demostracion (idempotente, solo entornos no productivos)
docker compose exec app php artisan db:seed --class=DemoCitasSeeder
```

La tabla `migrations` existe para compatibilidad con Laravel. `php artisan migrate:status` ya no falla, pero mostrara las migraciones como pendientes porque el esquema MySQL se instala desde la plantilla DDL y no desde `migrate`.

---

## Interfaz Publica y Sistema Visual

La interfaz publica usa un sistema visual dark premium: fondo carbon `#0A0A0B`, crema `#F3EEE4` y acento brass `#B8934A`, con Bebas Neue para titulares e Instrument Sans para texto. Las fuentes y las 11 fotografias WebP se sirven localmente desde `public/`; no se depende de CDNs externos.

Paginas incluidas:

- Landing con servicios reales, equipo, galeria, horarios, opiniones de demostracion y contacto WhatsApp.
- Flujo de reserva en tres pasos (`/reservar`, `/reservar/horarios`, `/reserva/demo`) con la misma identidad visual.

Los assets compilados (`public/build`) no se versionan. Tras un clon nuevo ejecuta `docker compose exec app npm install && docker compose exec app npm run build`. La documentacion de recursos y licencias esta en `docs/05_RECURSOS_VISUALES.md`.

---

## Estructura del Repositorio y Documentacion

- `AGENTS.md`: Constitucion del proyecto, roles multi-agente y restricciones duras.
- `PROGRESS.md`: Checklist vivo por fases y estado de compuertas.
- `EVALUATION_LOG.md`: Bitacora tecnica de auditorias y resultados reales.
- `database/sql/01_schema_template.sql`: Plantilla DDL pura sincronizada con Laravel.
- `docker/nginx/default.conf`: Configuracion Nginx para PHP-FPM 8.5.
- `docs/01_PRD_ALCANCE.md`: Requisitos funcionales, no funcionales e historias de usuario.
- `docs/02_ARQUITECTURA_Y_BD.md`: Arquitectura en capas, diagrama Docker, diagrama ER Mermaid y diccionario de datos.
- `docs/03_PLAN_DE_PRUEBAS.md`: Matriz formal de casos de prueba y auditoria negativa.
- `docs/04_DOCUMENTACION_ACADEMICA.md`: Documento universitario formal de Ingenieria de Sistemas.
- `docs/05_RECURSOS_VISUALES.md`: Sistema de diseno, imagenes locales, tipografias y licencias.
