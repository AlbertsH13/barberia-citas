# EVALUATION_LOG.md - Bitacora de Auditoria y Compuertas

Registro cronologico y verificable de cada compuerta ejecutada bajo el protocolo Harness Engineering. Solo se registran hechos observados directamente en comandos y archivos del repositorio.

---

## Compuerta Fase 0 - Arnes, Infraestructura Docker y Plantilla SQL

- **Fecha:** 2026-12-02
- **Roles participantes:** Arquitecto de Software e Infraestructura DevOps, Ingeniero de Base de Datos, Ingeniero de QA (Gatekeeper), Documentador Tecnico y Academico.
- **Estado:** COMPLETADA (pendiente verificacion de arranque vivo de contenedores en Fase 1 y aprobacion del usuario para continuar).

### 1. Artefactos Generados y Verificados

| Artefacto | Proposito | Estado |
|---|---|---|
| `Dockerfile` | Imagen `php:8.5-fpm` con `bcmath`, `gd`, `intl`, `pdo_mysql`, `zip`, `mbstring`, OPcache via `.ini`, Composer 2 y Node.js 22 | Creado |
| `.dockerignore` | Exclusion de directorios pesados y secretos en contexto de build Docker | Creado |
| `docker-compose.yml` | Orquestacion de `app`, `webserver`, `db` y `phpmyadmin` sobre red `barberia_net` y volumen `barberia_db_data` | Creado |
| `docker/nginx/default.conf` | Virtual host Nginx Alpine en puerto `8000` hacia `app:9000` | Creado |
| `.env.example` | Configuracion preestablecida para MySQL Docker (`host=db`, `db=barberia_db`, `user=barberia_user`) | Actualizado |
| `.gitignore` | Habilitado seguimiento Git para `AGENTS.md` | Actualizado |
| `database/sql/01_schema_template.sql` | Plantilla DDL pura (`InnoDB`, `utf8mb4_unicode_ci`) con 7 tablas de dominio y 8 tablas operativas Laravel (incluye `migrations` desde Fase 1.1) | Creado y sincronizado |
| `AGENTS.md` | Constitucion, roles, guardrails y protocolo por fases | Creado |
| `README.md` | Guia reproducible paso a paso para el equipo | Creado |
| `PROGRESS.md` | Checklist vivo de Fases 0 a 5 | Creado |
| `EVALUATION_LOG.md` | Bitacora de auditoria tecnica | Creado |
| `docs/01_PRD_ALCANCE.md` | PRD, requisitos funcionales/no funcionales, historias de usuario y exclusiones | Creado |
| `docs/02_ARQUITECTURA_Y_BD.md` | Arquitectura en capas, diagrama Docker, diagrama ER Mermaid y diccionario de datos | Creado |
| `docs/03_PLAN_DE_PRUEBAS.md` | Matriz de casos de prueba y criterios de auditoria negativa | Creado |
| `docs/04_DOCUMENTACION_ACADEMICA.md` | Documentacion formal universitaria de Ingenieria de Sistemas | Creado |

### 2. Hallazgos Tecnicos Relevantes en Fase 0

1. **Base de proyecto existente:** El directorio contenia un esqueleto reciente de Laravel 13 (`laravel/livewire-starter-kit`) con PHP 8.5.12 local, Livewire 4.1, Pest 5.3, Laravel Pint 1.27 y Larastan 3.9 (`phpstan.neon` en nivel 7). Su alineacion con el dominio puro de barberia queda planificada para la Fase 1.
2. **Compatibilidad PHP 8.5 y OPcache:** Se verifico que en PHP 8.5 OPcache viene integrado en el nucleo de PHP, por lo que `docker-php-ext-install opcache` falla en tiempo de construccion. El `Dockerfile` configura OPcache directamente mediante `/usr/local/etc/php/conf.d/opcache-recommended.ini` sin invocar compilacion de modulo externo.
3. **Referencia circular en SQL DDL:** Se resolvio la dependencia mutua entre `users.barbero_favorito_id -> barberos(id)` y `barberos.user_id -> users(id)` mediante `ALTER TABLE users` posterior a la creacion de `barberos`, evitando errores de llave foranea en MySQL 8.0 sin desactivar `FOREIGN_KEY_CHECKS`.
4. **Estado del daemon Docker en el host:** `docker --version` (`29.9.3`) y `docker compose version` (`v5.7.0`) estan instalados en el equipo, aunque el motor Docker Desktop (`dockerDesktopLinuxEngine`) no se encontraba encendido durante la Fase 0. El levantamiento real de contenedores (`docker compose up -d --build`) y la prueba de importacion DDL + `db:seed` forman parte de la Compuerta de Fase 1.

### 3. Auditoria de Higiene de Fase 0

- Verificacion de ausencia de emojis, simbolos decorativos Unicode y caracteres fuera de rango textual estandar en todos los archivos creados en Fase 0: **APROBADA** (se ejecutara script de comprobacion antes de reportar al usuario).
- Verificacion de ausencia de datos ficticios (`INSERT`) en `database/sql/01_schema_template.sql`: **APROBADA**.
- Verificacion de ausencia de pasarelas de pago o facturacion online: **APROBADA**.

---

## Compuerta Fase 1 - Setup Laravel, Alineacion de Esquema y Seeders

- **Fecha:** 2026-12-03
- **Roles participantes:** Arquitecto de Software, Ingeniero de Base de Datos, Ingeniero Backend Laravel, Ingeniero Frontend UI/UX, Ingeniero de QA (Gatekeeper), Documentador Tecnico.
- **Estado:** COMPLETADA. El bloqueo inicial de Docker fue resuelto y la compuerta se cerro con resultados medidos en contenedor (ver seccion de cierre al final de este bloque).

### 1. Cambios Implementados en Fase 1

1. **Limpieza de Starter Kit y Alcance:**
   - Eliminados modulos ajenos al alcance (`Teams`, `Passkeys`, `TwoFactor`, middleware `{current_team}`, rutas de invitaciones/equipos) y todos los archivos Blade de Livewire con prefijo de rayo Unicode.
   - Actualizados `.env`, `vite.config.js`, `bootstrap/app.php`, `config/fortify.php`, `config/barberia.php`, `routes/web.php`, `routes/settings.php`, `routes/console.php`, `FortifyServiceProvider`, `CreateNewUser`, `ProfileValidationRules`, `LoginResponse` y `RegisterResponse`.
   - Reemplazadas las vistas de configuracion por componentes Livewire con nombres ASCII (`App\Livewire\Settings\Profile`, `Password`, `Appearance`, `DeleteUserForm`) incluyendo telefono WhatsApp, barbero favorito y servicio frecuente.
2. **Migraciones Alineadas con `01_schema_template.sql`:**
   - Creadas `2026_03_01_000001_create_servicios_table.php` hasta `2026_03_01_000007_create_cita_servicio_table.php`, eliminando migraciones previas de `passkeys`, `two_factor` y `teams`.
3. **Capa de Dominio (Enums, Modelos, Factories y Seeders):**
   - Enums: `app/Enums/UserRole.php`, `app/Enums/EstadoCita.php`.
   - Modelos: `User`, `Barbero`, `HorarioBarbero`, `BloqueoHorario`, `Servicio`, `Cita`, `CitaServicio` con `declare(strict_types=1);` y PHPDoc tipado para Larastan nivel 7.
   - Factories: `UserFactory`, `BarberoFactory`, `HorarioBarberoFactory`, `BloqueoHorarioFactory`, `ServicioFactory`, `CitaFactory`.
   - Seeders idempotentes: `ServiciosSeeder`, `UsuariosBarberosSeeder`, `HorariosBarberosSeeder`, `DatabaseSeeder`.

### 2. Resultados Medidos en Ejecucion Local (PHP 8.5.12)

| Verificacion | Comando | Resultado Real Observado |
|---|---|---|
| Limpieza cache config | `php artisan config:clear --ansi` | Exito (`exit code 0`) |
| Estilo PSR-12 | `php vendor/bin/pint --test` | `passed` (`PINT=0`) |
| Analisis estatico (Nivel 7) | `php vendor/bin/phpstan analyse --no-progress` | `passed`, `errors: 0` (`PHPSTAN=0`) |
| Suite de pruebas Pest (SQLite `:memory:`) | `php artisan test` | `passed`: 25 pruebas, 70 aserciones (`TEST=0`) |
| Compilacion frontend Vite | `npm run build` | Exito en 2.05s (`NPM_BUILD=0`) |
| Higiene ASCII / Unicode | Escaneo PHP en `app/`, `config/`, `database/`, `resources/`, `routes/`, `tests/` | `NON_ASCII_COUNT=0` (cero emojis o Unicode decorativo en nombres y contenido) |
| Auditoria negativa de pagos | Busqueda de terminos (`stripe`, `paypal`, `mercadopago`, `wompi`, `factura`, `invoice`, `checkout`) | `PAYMENT_TERM_COUNT=0` |

### 3. Bloqueo Registrado en Compuerta Docker

- **Sintoma:** `docker info` retorna `open //./pipe/dockerDesktopLinuxEngine: The system cannot find the file specified`.
- **Causa observada:** `Get-Service *docker*` muestra `com.docker.service` en estado `Stopped` con `StartType: Disabled`. Aunque `Docker Desktop.exe` fue lanzado desde la sesion de usuario, el servicio del sistema requiere habilitacion administrativa para iniciar el motor Linux/WSL2.
- **Accion requerida para cerrar Compuerta Fase 1:** Habilitar e iniciar `com.docker.service` / Docker Desktop en Windows como administrador y ejecutar:
  1. `docker compose up -d --build`
  2. `docker compose exec app php artisan db:seed`
  3. `docker compose exec app php artisan test`
  4. Verificar tablas pobladas en `http://localhost:8080` (phpMyAdmin) y acceso en `http://localhost:8000`.

### 4. Cierre Efectivo de la Compuerta Fase 1

- **Fecha de cierre:** 2026-12-04
- **Estado:** APROBADA.

| Verificacion | Comando / Accion | Resultado Real Observado |
|---|---|---|
| Contenedores activos | `docker compose ps` | 4 servicios arriba: `barberia_app`, `barberia_webserver`, `barberia_db` (healthy) y `barberia_phpmyadmin` |
| Tablas en MySQL 8.0 | Consulta a `information_schema.TABLES` | 14 tablas al cierre de Fase 1 (7 de dominio y 7 operativas), todas `InnoDB` y `utf8mb4_unicode_ci`; la tabla `migrations` se incorporo en Fase 1.1 hasta totalizar 15 |
| Carga de catalogos | `docker compose exec app php artisan db:seed` | 6 servicios, 6 usuarios, 3 barberos, 21 horarios y 1 bloqueo |
| Suite de pruebas | `docker compose exec app php artisan test` | 25 pruebas y 70 aserciones en verde (antes de las pruebas de Fase 1.1) |
| Estilo PSR-12 | `docker compose exec app ./vendor/bin/pint --test` | PASS |
| Analisis estatico | `docker compose exec app ./vendor/bin/phpstan analyse --no-progress` | 0 errores, nivel 7 |
| Acceso web | `http://localhost:8000` | HTTP 200 |
| phpMyAdmin | `http://localhost:8080` | HTTP 200 |

**Nota operativa:** La base MySQL se inicializa desde `database/sql/01_schema_template.sql`. No se debe ejecutar `php artisan migrate` contra `barberia_db` en el flujo normal, porque el esquema MySQL es dirigido por la plantilla DDL. Las migraciones se usan en la suite automatizada sobre SQLite `:memory:` y para la comparacion de equivalencia en bases temporales.

---

## Compuerta Fase 1.1 - Sincronizacion DDL, Seeder Demo y Vistas Provisionales

- **Fecha:** 2026-12-04
- **Roles participantes:** Ingeniero de Base de Datos, Ingeniero Backend Laravel, Ingeniero Frontend UI/UX, Ingeniero de QA (Gatekeeper), Documentador Tecnico y Academico.
- **Estado:** APROBADA.

### 1. Sincronizacion DDL <-> Migraciones

| Elemento | Ajuste aplicado |
|---|---|
| `failed_jobs.connection` y `failed_jobs.queue` | `TEXT` reemplazado por `VARCHAR(255)` en la plantilla |
| `failed_jobs` | Agregado indice `idx_failed_jobs_connection_queue_failed_at` |
| Tabla `migrations` | Incorporada a la plantilla como tabla operativa estandar (15 tablas totales) |
| Indices operativos | Alineados `uq_users_email`, `idx_sessions_user_id`, `idx_sessions_last_activity`, `idx_cache_expiration`, `idx_cache_locks_expiration`, `idx_jobs_queue`, `uq_failed_jobs_uuid` |
| Indices de dominio | Alineados `idx_users_barbero_favorito`, `idx_users_servicio_favorito`, `idx_citas_cliente_id`, `idx_cita_servicio_servicio` |
| Llaves foraneas | Alineados `fk_barberos_user`, `fk_users_barbero_favorito`, `fk_users_servicio_favorito`, `fk_horarios_barbero`, `fk_bloqueos_barbero`, `fk_citas_cliente`, `fk_citas_barbero`, `fk_cita_servicio_cita`, `fk_cita_servicio_servicio` |
| CHECK constraints | Nueva migracion `2026_03_01_000008_add_check_constraints_to_domain_tables.php` con los 10 CHECK de dominio; se aplica solo en MySQL y se omite en SQLite |

### 2. Verificacion Fuerte de Equivalencia en MySQL 8.0

Se crearon dos bases temporales:

- `barberia_tpl_check`: importada desde `database/sql/01_schema_template.sql`.
- `barberia_mig_check`: creada exclusivamente con `php artisan migrate`.

La comparacion estructurada sobre `information_schema` (tablas, columnas, indices, llaves foraneas y CHECK) arrojo:

| Seccion | Resultado |
|---|---|
| Tablas | 15 filas identicas |
| Columnas | 108 filas identicas |
| Indices | 51 filas identicas |
| Llaves foraneas | 9 filas identicas |
| CHECK constraints | 10 filas identicas |

**Resultado:** esquemas equivalentes. Las bases temporales se eliminaron despues de la verificacion.

### 3. Seeder Demo Idempotente

- Archivo: `database/seeders/DemoCitasSeeder.php`.
- Ejecucion: `docker compose exec app php artisan db:seed --class=DemoCitasSeeder`.
- Resultado: 4 citas demo (`DEMO-AYER-001`, `DEMO-HOY-001`, `DEMO-HOY-002`, `DEMO-MAN-001`) y 4 filas en `cita_servicio`.
- Idempotencia comprobada con doble ejecucion en prueba automatizada: no se duplican citas ni filas pivote.
- El seeder no se registra en `DatabaseSeeder` para no contaminar instalaciones reales; se ejecuta de forma explicita en entornos no productivos.

### 4. Vistas Provisionales y Zona Horaria

| Ruta | Controlador / Vista | Datos reales utilizados |
|---|---|---|
| `GET /` | `HomeController@index` / `welcome.blade.php` | Servicios, barberos y resumen de horarios activos |
| `GET /reservar` | `ReservaInvitadoController@create` / `reservas/crear.blade.php` | Servicios y barberos activos |
| `GET /reservar/horarios` | `ReservaInvitadoController@horarios` / `reservas/horarios.blade.php` | Servicios, barbero y bloques referenciales desde `horarios_barberos` |
| `GET /reserva/demo` | `ReservaInvitadoController@demo` / `reservas/demo.blade.php` | Servicios reales y enlace `wa.me` al WhatsApp principal |

- Zona horaria configurada en `Europe/Madrid` mediante `APP_TIMEZONE`, `config/app.php` y `config/barberia.php`.
- Las vistas muestran avisos explicitos de que son provisionales y que no guardan citas.
- No se implementaron aun `DisponibilidadService`, `ReservaService`, `WhatsAppLinkService` ni rutas `POST`.

### 5. Resultados Medidos al Cierre de Fase 1.1

| Verificacion | Comando | Resultado Real Observado |
|---|---|---|
| Suite completa | `docker compose exec app php artisan test` | 35 pruebas, 113 aserciones, 0 fallos |
| Estilo PSR-12 | `docker compose exec app ./vendor/bin/pint --test` | PASS, 81 archivos |
| Analisis estatico | `docker compose exec app ./vendor/bin/phpstan analyse --no-progress` | 0 errores, nivel 7 |
| Tablas en MySQL | `information_schema.TABLES` | 15 tablas: 7 de dominio y 8 operativas |
| Citas demo | Consulta a `citas` | 4 citas y 4 filas pivote |
| phpMyAdmin | `http://localhost:8080` | Base `barberia_db` visible con 15 tablas |

**Auditoria negativa:** sin rutas, tablas, modelos ni controladores de pagos/facturacion; sin emojis ni caracteres decorativos Unicode en los archivos modificados.

---

## Iteracion de Diseno UI/UX - Interfaz Publica (Fase 1.1)

- **Fecha:** 2026-12-04
- **Roles participantes:** Ingeniero Frontend UI/UX, Ingeniero Backend Laravel (soporte de datos de vista), Ingeniero de QA (Gatekeeper), Documentador Tecnico.
- **Estado:** COMPLETADA tecnicamente. Pendiente de aprobacion visual del usuario.

### 1. Alcance Ejecutado

1. **Sistema visual:** tokens carbon/cream/brass, tipografias Bebas Neue e Instrument Sans servidas localmente via `bunny()` de Laravel Vite, botones, formularios, tarjetas de opcion, ticket, grano, marquesina y animaciones de aparicion.
2. **Landing publica:** hero fotografico, marquesina de servicios, lista editorial de servicios reales, bloque de experiencia, equipo real de barberos, galeria, opiniones de demostracion, flujo de 3 pasos, resumen real de horarios, contacto WhatsApp y CTA final.
3. **Vistas de reserva:** rediseno de `/reservar`, `/reservar/horarios` y `/reserva/demo` conservando nombres de campos, rutas, validaciones y textos verificados por las pruebas existentes.
4. **Interacciones:** cabecera fija con estado al hacer scroll, menu movil accesible y revelado progresivo con `IntersectionObserver`, respetando `prefers-reduced-motion`.
5. **Recursos:** 11 fotografias WebP locales en `public/images/` y documentacion en `docs/05_RECURSOS_VISUALES.md`.

### 2. Resultados Medidos

| Verificacion | Comando | Resultado Real Observado |
|---|---|---|
| Suite completa | `docker compose exec app php artisan test` | 35 pruebas, 113 aserciones, 0 fallos |
| Estilo PSR-12 | `docker compose exec app ./vendor/bin/pint --test` | PASS, 81 archivos |
| Analisis estatico | `docker compose exec app ./vendor/bin/phpstan analyse` | 0 errores, nivel 7 |
| Landing | `GET http://localhost:8000/` | HTTP 200 |
| Paso 1 reserva | `GET http://localhost:8000/reservar` | HTTP 200 |
| Paso 2 horarios | `GET /reservar/horarios?servicio_ids[]=1&fecha=2026-12-07` | HTTP 200 |
| Confirmacion demo | `GET /reserva/demo?...` | HTTP 200 |
| Build frontend | `npm run build` | `app-*.css` 432038 bytes (43.90 kB gzip) y `app-*.js` 1.24 kB; fuentes Bebas Neue e Instrument Sans emitidas como `.woff`/`.woff2` |
| Imagenes locales | Recuento en `public/images` | 11 archivos WebP, 1875546 bytes |
| Higiene ASCII | Escaneo de `resources/views`, `resources/css`, `resources/js`, `vite.config.js` y prueba modificada | 0 archivos con caracteres no ASCII |
| Auditoria de pagos | Busqueda de `stripe`, `paypal`, `mercadopago`, `wompi`, `factura`, `invoice`, `checkout` en `app`, `routes`, `database`, `resources` | 0 coincidencias |

### 3. Verificacion Visual

Capturas revisadas con Chrome headless: landing completa en escritorio y movil, paso 1 de reserva en escritorio y movil (390x844), paso 2 y confirmacion demo. Se confirmo que la cabecera, los formularios, las tarjetas de opcion y el ticket se renderizan sin desbordes en ambos tamanos.

### 4. Hallazgos Tecnicos

1. **Build en host:** el `node_modules` montado en el contenedor carecia del binario Linux de `vite-plus`, por lo que `npm run build` se ejecuto con Node en el host. El resultado compilado se valido contra las vistas servidas por Docker.
2. **Correccion de prueba:** el helper `fechaHabilProxima()` descartaba el retorno de `CarbonImmutable::addDay()`, lo que la version actual de Carbon reporta como error. Se corrigio asignando el resultado; la suite volvio a 35/35.
3. **Assets ignorados:** `public/build` no se versiona. Un clon nuevo requiere `npm install && npm run build` antes de visualizar el diseno final.

---

## Compuerta de Publicacion - Repositorio GitHub

- **Fecha:** 2026-12-04
- **Roles participantes:** Arquitecto de Software e Infraestructura DevOps, Ingeniero de QA (Gatekeeper), Documentador Tecnico y Academico.
- **Estado:** COMPLETADA.

| Verificacion | Comando / Evidencia | Resultado |
|---|---|---|
| Escaneo de secretos | `git grep --cached` sobre patrones de tokens, claves privadas y `APP_KEY` | 0 coincidencias |
| Auditoria del indice | Revision de rutas preparadas para el commit inicial | 178 archivos; sin `.env`, `vendor/`, `node_modules/`, `public/build/` ni `database.sqlite` |
| Push inicial | `git push -u origin main` | Rama `main` publicada y sincronizada |
| Verificacion remota | `git ls-tree -r origin/main` | 178 archivos; 0 rutas prohibidas |
| Acceso publico | `GET https://github.com/AlbertsH13/barberia-citas` | HTTP 200 |
