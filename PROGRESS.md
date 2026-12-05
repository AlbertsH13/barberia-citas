# PROGRESS.md - Estado del Proyecto por Fases

Control de avance bajo el protocolo Harness Engineering. Ninguna fase puede marcarse como aprobada sin superar su compuerta de evaluacion en `EVALUATION_LOG.md`.

---

## Fase 0: Arnes, Docker y Plantilla SQL

- [x] Configuracion de entorno base (`.env.example` orientado a Docker MySQL y ajuste de `.gitignore` para versionar `AGENTS.md`).
- [x] Creacion de `Dockerfile` basado en `php:8.5-fpm` con extensiones Laravel, OPcache integrado PHP 8.5, Composer y Node.js 22.
- [x] Creacion de `docker-compose.yml` con 4 servicios (`app`, `webserver`, `db`, `phpmyadmin`) en red `barberia_net` y volumen `barberia_db_data`.
- [x] Creacion de `docker/nginx/default.conf` exponiendo puerto `8000`.
- [x] Creacion de plantilla SQL DDL pura `database/sql/01_schema_template.sql` (sin datos ficticios, motor InnoDB, cotejamiento `utf8mb4_unicode_ci`).
- [x] Creacion del arnes Markdown (`AGENTS.md`, `README.md`, `PROGRESS.md`, `EVALUATION_LOG.md`).
- [x] Creacion de documentacion en `docs/` (`01_PRD_ALCANCE.md`, `02_ARQUITECTURA_Y_BD.md`, `03_PLAN_DE_PRUEBAS.md`, `04_DOCUMENTACION_ACADEMICA.md`).
- [x] Validacion estatica de higiene (cero emojis y cero caracteres decorativos Unicode en artefactos de Fase 0).
- [x] Aprobacion del usuario para iniciar la Fase 1.

**Compuerta Fase 0:** APROBADA. Todos los archivos de infraestructura Docker, DDL SQL y arnes documental creados, coherentes entre si y libres de emojis/caracteres decorativos.

---

## Fase 1: Setup Laravel, Limpieza de Starter Kit y Seeders

- [x] Levantar y validar contenedores Docker (`docker compose up -d --build`): `barberia_app`, `barberia_webserver`, `barberia_db` (healthy) y `barberia_phpmyadmin` activos.
- [x] Alinear migraciones de Laravel con `database/sql/01_schema_template.sql` (eliminando tablas/modulos ajenos al alcance como equipos multi-sucursal, passkeys, 2FA y archivos con prefijo Unicode).
- [x] Implementar modelos Eloquent (`User`, `Barbero`, `HorarioBarbero`, `BloqueoHorario`, `Servicio`, `Cita`, `CitaServicio`), enums (`UserRole`, `EstadoCita`) y factories con `declare(strict_types=1);`.
- [x] Implementar seeders idempotentes (`ServiciosSeeder`, `UsuariosBarberosSeeder`, `HorariosBarberosSeeder`, `DatabaseSeeder`).
- [x] Verificar ejecucion de `php artisan db:seed` sobre la plantilla SQL en MySQL 8.0 dentro del contenedor: 6 servicios, 6 usuarios, 3 barberos, 21 horarios y 1 bloqueo.
- [x] Validar dentro de Docker: `pint --test` (81 archivos), `phpstan analyse` (nivel 7, 0 errores), `php artisan test` (35 pruebas, 113 aserciones) y `npm run build`.
- [x] Verificar `http://localhost:8000` y `http://localhost:8080` con respuesta HTTP 200.

**Compuerta Fase 1:** APROBADA. Infraestructura, base de datos, seeders, pruebas y accesos web verificados en ejecucion real dentro de Docker.

---

## Fase 1.1: Sincronizacion DDL, Seeder Demo y Vistas Provisionales

- [x] Sincronizar `database/sql/01_schema_template.sql` con las migraciones: `failed_jobs` con `VARCHAR(255)` e indice compuesto, nombres de indices y llaves foraneas alineados.
- [x] Incorporar la tabla operativa `migrations` a la plantilla (15 tablas totales: 7 de dominio y 8 operativas).
- [x] Crear migracion `2026_03_01_000008_add_check_constraints_to_domain_tables.php` con los 10 CHECK de dominio, aplicables solo en MySQL y tolerantes a SQLite.
- [x] Verificar equivalencia fuerte de esquemas en MySQL 8.0: base temporal desde plantilla vs base temporal desde migraciones, con 15 tablas, 108 columnas, 51 filas de indices, 9 llaves foraneas y 10 CHECK identicos.
- [x] Crear `DemoCitasSeeder` idempotente con citas de ayer, hoy y manana, usando barberos y servicios reales.
- [x] Crear landing publica y vistas provisionales de reserva (`/reservar`, `/reservar/horarios`, `/reserva/demo`) con datos reales de servicios, barberos y horarios.
- [x] Configurar zona horaria `Europe/Madrid` en `config/app.php`, `.env`, `.env.example` y `config/barberia.php`.
- [x] Agregar pruebas de paginas publicas, seeder demo e indices del esquema.
- [x] Documentar resultados medidos en `EVALUATION_LOG.md` y sincronizar `docs/`.

**Compuerta Fase 1.1:** APROBADA. Esquema sincronizado, datos demo idempotentes y vistas provisionales con datos reales; el motor de reservas permanece pendiente para la Fase 2.

---

## Iteracion de Diseno UI/UX de la Interfaz Publica (dentro de Fase 1.1)

- [x] Definir sistema visual dark premium con acento brass, tipografias Bebas Neue + Instrument Sans y tokens de color en `resources/css/app.css`.
- [x] Descargar y almacenar localmente 11 fotografias WebP en `public/images/`.
- [x] Redisenar la landing (`welcome.blade.php`) con hero fotografico, marquesina, servicios editoriales, experiencia, equipo, galeria, opiniones demo, pasos de reserva, horario real y CTA final.
- [x] Redisenar las tres vistas de reserva (`crear`, `horarios`, `demo`) manteniendo campos, rutas y textos verificados por las pruebas.
- [x] Implementar cabecera fija con estado de scroll, menu movil y animaciones de aparicion con `IntersectionObserver` en `resources/js/app.js`.
- [x] Documentar recursos visuales y licencias en `docs/05_RECURSOS_VISUALES.md`.
- [x] Verificar en Docker: 35 pruebas / 113 aserciones, Pint PASS 81 archivos, PHPStan 0 errores y cuatro rutas publicas HTTP 200.

**Compuerta de diseno:** Tecnicamente APROBADA (pruebas, estilo, analisis estatico, higiene ASCII y rutas). La aprobacion visual final corresponde al usuario antes de publicar el repositorio.

---

## Fase 2: Motor de Disponibilidad y Reserva Invitado

- [ ] Implementar `DisponibilidadService` (calculo de bloques libres considerando duracion total de servicios, jornada semanal, bloqueos puntuales y citas activas).
- [ ] Soportar asignacion automatica para la opcion "Cualquier barbero disponible".
- [ ] Implementar `ReservaService` con `DB::transaction()` y `lockForUpdate()` para garantizar cero solapamiento concurrente.
- [ ] Implementar `WhatsAppLinkService` para generar enlaces `https://wa.me/...` con mensaje prellenado.
- [ ] Completar el flujo visual mobile-first de reserva como invitado sin autenticacion y confirmacion con codigo unico (las vistas GET provisionales ya existen; falta persistencia, validacion final y enlace real).
- [ ] Escribir pruebas automatizadas de disponibilidad, asignacion automatica, concurrencia/doble reserva y flujo invitado.

**Compuerta Fase 2:** 100% de pruebas de motor de disponibilidad, bloqueo pesimista y reserva invitado en verde dentro del contenedor.

---

## Fase 3: Registro y Reserva en 2 Clics

- [ ] Adaptar registro e inicio de sesion de clientes con telefono WhatsApp, `barbero_favorito_id` y `servicio_favorito_id`.
- [ ] Implementar interfaz de reserva rapida en maximo 2 clics para clientes autenticados (Clic 1: seleccion de bloque rapido o personalizacion minima sin reingresar datos personales; Clic 2: confirmacion).
- [ ] Implementar panel de cliente: historial de citas, repetir ultima reserva en 1 clic, cancelar y reprogramar con validacion de solapamiento.
- [ ] Escribir pruebas automatizadas de autenticacion de cliente, reserva en 2 clics, repeticion y cancelacion/reprogramacion.

**Compuerta Fase 3:** Pruebas de experiencia de cliente registrado en verde sin regresiones en flujo invitado.

---

## Fase 4: Panel Administrativo y de Barberos

- [ ] Implementar middleware/politicas de autorizacion por rol (`admin`, `barbero`, `cliente`).
- [ ] Implementar CRUD de servicios (`nombre`, `descripcion`, `duracion_minutos`, `precio_referencial`, `activo`).
- [ ] Implementar gestion de barberos, horarios semanales (`horarios_barberos`) y bloqueos puntuales (`bloqueos_horarios`).
- [ ] Implementar agenda diaria y semanal con actualizacion de estados (`pendiente_confirmacion`, `confirmada`, `completada`, `cancelada`, `no_asistio`) y apertura de WhatsApp del cliente en 1 clic.
- [ ] Escribir pruebas automatizadas de autorizacion, CRUDs administrativos y transiciones de agenda.

**Compuerta Fase 4:** Panel administrativo y de barberos probado al 100% con controles de acceso verificados.

---

## Fase 5: Auditoria Final, Calidad y Exportacion SQL

- [ ] Ejecutar auditoria negativa integral: verificar ausencia total de rutas, tablas, modelos o controladores de pagos/facturacion online o modulos fuera de alcance.
- [ ] Verificar sincronizacion exacta entre migraciones Laravel y `database/sql/01_schema_template.sql` mediante prueba en contenedor limpio (avance: comparacion MySQL ya ejecutada en Fase 1.1 con equivalencia total; se repetira en la auditoria final).
- [ ] Ejecutar verificacion completa: `pint --test`, `phpstan analyse`, `php artisan test` y escaneo de higiene Unicode.
- [ ] Actualizar y cerrar `docs/02_ARQUITECTURA_Y_BD.md`, `docs/03_PLAN_DE_PRUEBAS.md`, `docs/04_DOCUMENTACION_ACADEMICA.md`, `PROGRESS.md` y `EVALUATION_LOG.md`.

**Compuerta Fase 5:** Aprobacion final de QA Gatekeeper con cero fallos y documentacion academica sincronizada al 100%.

---

## Publicacion del Repositorio (2026-12-04)

- [x] Extension de `.gitignore` para excluir `.env.*` (con excepcion de `.env.example`), `database/database.sqlite`, `.DS_Store` y `Thumbs.db`.
- [x] `README.md` actualizado con la URL real de clonado del repositorio publico.
- [x] Publicacion en `https://github.com/AlbertsH13/barberia-citas` (rama `main`).
- [x] Verificacion del arbol remoto: 178 archivos versionados, sin `.env`, `vendor/`, `node_modules/`, `public/build/` ni artefactos de `storage/`.
