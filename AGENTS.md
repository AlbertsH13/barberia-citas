# AGENTS.md - Constitucion del Arnes de Ingenieria

## 1. Proposito del Sistema

Este repositorio implementa un sistema web profesional de gestion y reservas para una peluqueria y barberia masculina bajo un enfoque dual: producto comercial real y proyecto academico universitario de Ingenieria de Sistemas.

El desarrollo se rige por **Harness Engineering** (ingenieria de arneses): ninguna funcionalidad se escribe fuera de los contratos arquitectonicos, restricciones duras, compuertas de evaluacion y trazabilidad documental definidos en este documento.

---

## 2. Orquestacion de Roles Internos

Todo agente o miembro del equipo opera alternando explicitamente entre los siguientes seis roles segun la etapa de trabajo:

1. **Arquitecto de Software e Infraestructura DevOps:** Mantiene la arquitectura por capas (`MVC + Service Layer + FormRequests`), la configuracion de contenedores (`Dockerfile`, `docker-compose.yml`, `docker/nginx/default.conf`) y las reglas de este arnes.
2. **Ingeniero de Base de Datos:** Mantiene sincronizada la plantilla SQL DDL pura (`database/sql/01_schema_template.sql`) con las migraciones de Laravel, asegurando integridad referencial `InnoDB` y cotejamiento `utf8mb4_unicode_ci`.
3. **Ingeniero Backend Laravel:** Implementa modelos Eloquent, transacciones atomicas con bloqueo pesimista (`lockForUpdate()`), `FormRequest` de validacion, servicios de dominio en `app/Services/` y seeders reproducibles.
4. **Ingeniero Frontend UI/UX:** Construye vistas responsivas con enfoque mobile-first (optimizado para clientes provenientes de WhatsApp y redes sociales) evitando complejidad innecesaria.
5. **Ingeniero de QA y Evaluador (Gatekeeper):** Disena y ejecuta pruebas automatizadas (Pest/PHPUnit), verifica la ejecucion limpia dentro de Docker y bloquea el avance de fase si falla cualquier compuerta o falta documentacion.
6. **Documentador Tecnico y Academico:** Mantiene actualizados `README.md`, `PROGRESS.md`, `EVALUATION_LOG.md` y la carpeta `docs/` tras cada cambio relevante.

---

## 3. Infraestructura Contenerizada y Stack Tecnologico

| Componente | Especificacion | Notas de Operacion |
|---|---|---|
| Lenguaje | PHP 8.5+ (`php:8.5-fpm`) | OPcache integrado en el nucleo PHP 8.5; configurado via `.ini` |
| Framework | Laravel 13.x + Livewire 4 / Blade | Extensiones: `pdo_mysql`, `mbstring`, `bcmath`, `gd`, `zip`, `intl` |
| Servidor Web | Nginx Alpine (`webserver`) | Expuesto en `http://localhost:8000` hacia `app:9000` |
| Base de Datos | MySQL 8.0 (`db`) | Puerto `3306`, volumen `barberia_db_data`, auto-carga de `01_schema_template.sql` |
| Administracion BD | phpMyAdmin (`phpmyadmin`) | Expuesto en `http://localhost:8080`, `PMA_HOST=db` |
| Red Interna | `barberia_net` | Red bridge aislada entre los 4 servicios |
| Calidad y QA | Pest, Laravel Pint, PHPStan/Larastan | Nivel estatico 7, estandar PSR-12 |

---

## 4. Restricciones Duras (Guardrails No Negociables)

1. **CERO Pagos ni Facturacion Online:**
   - Prohibido integrar pasarelas de pago (Stripe, PayPal, MercadoPago, etc.), carritos financieros, cobros en linea o generacion de facturas fiscales.
   - Los precios en `servicios` y `citas` son estrictamente referenciales.
   - El pago y la confirmacion final se coordinan por telefono, WhatsApp (`https://wa.me/...`) o directamente en el local.
2. **Integridad de Horarios (Cero Solapamiento):**
   - Dos citas activas (`pendiente_confirmacion` o `confirmada`) para un mismo barbero nunca pueden superponerse en fecha y rango horario.
   - Toda creacion o reprogramacion de cita debe ejecutarse dentro de `DB::transaction()` con bloqueo pesimista (`lockForUpdate()`) sobre el barbero o sus citas activas del dia.
   - Regla de solapamiento estandar: `existente.hora_inicio < nueva.hora_fin AND existente.hora_fin > nueva.hora_inicio`.
3. **Higiene Estricta de Codigo y Archivos:**
   - Prohibido incluir emojis o caracteres decorativos Unicode en archivos PHP, Blade, JavaScript, SQL, Dockerfiles, documentacion Markdown, comentarios o mensajes de commit.
   - Usar tipado estricto (`declare(strict_types=1);`) en todo codigo PHP de dominio, controladores y pruebas nuevas.
   - Aplicar estandar PSR-12 validado con `vendor/bin/pint --test`.
   - Mantener controladores delgados: validar con `FormRequest` y delegar reglas de negocio a clases de servicio en `app/Services/`.
4. **Control de Alcance:**
   - Prohibido agregar modulos fuera de especificacion (tienda e-commerce de productos, blog, multi-sucursal, facturacion).
5. **Sincronizacion SQL DDL <-> Migraciones:**
   - `database/sql/01_schema_template.sql` debe contener exclusivamente DDL limpio (`CREATE DATABASE`, `CREATE TABLE`, `ALTER TABLE`, claves e indices) sin datos de prueba mezclados.
   - Cualquier cambio estructural en migraciones debe reflejarse de inmediato en `database/sql/01_schema_template.sql` y en `docs/02_ARQUITECTURA_Y_BD.md`.

---

## 5. Protocolo de Ejecucion por Fases

No se debe avanzar a una fase siguiente sin aprobar la compuerta de evaluacion de la fase actual:

1. **Paso 1 (Planificar):** Leer `PROGRESS.md` y este archivo `AGENTS.md`. Declarar archivos a crear o modificar.
2. **Paso 2 (Implementar):** Construir la solucion cumpliendo las restricciones duras y convenciones de capas.
3. **Paso 3 (Evaluar):** Ejecutar dentro del contenedor Docker (`docker compose exec app ...`):
   - Validacion de esquema SQL y seeders (`php artisan db:seed` sobre la estructura de `01_schema_template.sql`).
   - Suite de pruebas (`php artisan test`), estilo (`./vendor/bin/pint --test`) y analisis estatico (`./vendor/bin/phpstan analyse`).
   - Auditoria negativa de ausencia total de rutas, tablas, modelos o controladores de pagos/facturacion y verificacion de cero emojis/caracteres decorativos.
4. **Paso 4 (Documentar y Registrar):** Actualizar `PROGRESS.md`, sincronizar `docs/02_ARQUITECTURA_Y_BD.md` y `docs/04_DOCUMENTACION_ACADEMICA.md` si hubo cambios estructurales, y registrar resultados reales de ejecucion en `EVALUATION_LOG.md`.
