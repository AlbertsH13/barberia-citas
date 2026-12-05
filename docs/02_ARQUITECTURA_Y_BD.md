# 02. Arquitectura del Sistema y Modelo de Base de Datos

## 1. Arquitectura Modular de la Aplicacion

El sistema sigue una arquitectura en capas sobre **Laravel 13** y **PHP 8.5+**, disenada para mantener controladores delgados y desacoplar la logica de negocio de la capa HTTP y de presentacion:

1. **Capa de Presentacion (Mobile-First UI):**
   - Vistas Blade + componentes reactivos Livewire / Tailwind CSS orientados a dispositivos moviles.
   - Flujo publico de reserva invitado, flujo autenticado de 2 clics, historial de cliente y panel administrativo/barbero.
2. **Capa HTTP y Validacion:**
   - Rutas organizadas por contexto (publico, cliente autenticado, panel admin/barbero).
   - `FormRequest` dedicados para validar entradas y normalizar formatos antes de invocar servicios.
   - Politicas de autorizacion (`Policies`) y middleware de roles (`admin`, `barbero`, `cliente`).
   - Controladores delgados sin consultas SQL complejas ni logica de negocio embebida.
3. **Capa de Servicios de Dominio (`app/Services/`):**
   - `DisponibilidadService`: Calcula bloques horarios libres por barbero o bajo la modalidad "Cualquier barbero disponible".
   - `ReservaService`: Ejecuta validacion de solapamiento y persistencia de `citas` + `cita_servicio` dentro de `DB::transaction()` con `lockForUpdate()`.
   - `WhatsAppLinkService`: Construye URLs `https://wa.me/...` codificadas en UTF-8 con resumen de reserva o contacto rapido al cliente.
4. **Capa de Persistencia:**
   - Modelos Eloquent tipados (`User`, `Barbero`, `HorarioBarbero`, `BloqueoHorario`, `Servicio`, `Cita`) sobre **MySQL 8.0** (`InnoDB`, `utf8mb4_unicode_ci`).

---

## 2. Arquitectura Contenerizada (Docker)

Todos los servicios se ejecutan aislados dentro de la red puente `barberia_net`:

```mermaid
flowchart LR
    U["Navegador Cliente o Equipo"] -->|HTTP :8000| W["webserver (Nginx Alpine)"]
    U -->|HTTP :8080| P["phpmyadmin (Puerto 8080)"]
    W -->|FastCGI app:9000| A["app (PHP 8.5-FPM + Laravel)"]
    A -->|PDO MySQL db:3306| D["db (MySQL 8.0 InnoDB)"]
    P -->|MySQL Client db:3306| D
    D --- V["Volumen barberia_db_data"]
    S["01_schema_template.sql"] -->|InitDB primer arranque| D
```

### Detalle de Servicios

| Servicio | Imagen / Build | Puerto Host | Funcion Principal |
|---|---|---|---|
| `app` | `Dockerfile` (`php:8.5-fpm`) | Interno `9000` | Ejecuta Laravel, Composer, PHP-FPM 8.5, extensiones y pruebas |
| `webserver` | `nginx:alpine` | `8000` -> `80` | Sirve archivos estaticos y delega PHP a `app:9000` |
| `db` | `mysql:8.0` | `3306` -> `3306` | Base de datos `barberia_db` con auto-carga DDL inicial |
| `phpmyadmin` | `phpmyadmin/phpmyadmin:latest` | `8080` -> `80` | Administracion visual de esquema, indices y registros |

---

## 3. Diagrama Entidad-Relacion (Mermaid)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string telefono
        enum rol
        bigint barbero_favorito_id FK
        bigint servicio_favorito_id FK
        timestamp email_verified_at
        string password
        string remember_token
        timestamps created_updated
    }

    BARBEROS {
        bigint id PK
        bigint user_id FK
        string nombre_artistico
        string especialidad
        string telefono_whatsapp
        boolean activo
        timestamps created_updated
    }

    HORARIOS_BARBEROS {
        bigint id PK
        bigint barbero_id FK
        tinyint dia_semana
        time hora_inicio
        time hora_fin
        boolean activo
        timestamps created_updated
    }

    BLOQUEOS_HORARIOS {
        bigint id PK
        bigint barbero_id FK
        datetime fecha_inicio
        datetime fecha_fin
        string motivo
        timestamps created_updated
    }

    SERVICIOS {
        bigint id PK
        string nombre
        text descripcion
        smallint duracion_minutos
        decimal precio_referencial
        boolean activo
        timestamps created_updated
    }

    CITAS {
        bigint id PK
        string codigo_reserva UK
        bigint cliente_id FK
        bigint barbero_id FK
        string cliente_nombre
        string cliente_telefono
        date fecha
        time hora_inicio
        time hora_fin
        smallint duracion_total_minutos
        decimal total_referencial
        enum estado
        boolean es_reserva_invitado
        text notas
        timestamps created_updated
    }

    CITA_SERVICIO {
        bigint id PK
        bigint cita_id FK
        bigint servicio_id FK
        decimal precio_referencial_momento
        smallint duracion_minutos_momento
        timestamps created_updated
    }

    USERS ||--o| BARBEROS : "posee perfil opcional"
    BARBEROS ||--o{ USERS : "preferido por clientes"
    SERVICIOS ||--o{ USERS : "servicio favorito"
    BARBEROS ||--o{ HORARIOS_BARBEROS : "define jornada semanal"
    BARBEROS ||--o{ BLOQUEOS_HORARIOS : "registra bloqueos"
    BARBEROS ||--o{ CITAS : "atiende"
    USERS ||--o{ CITAS : "solicita si registrado"
    CITAS ||--|{ CITA_SERVICIO : "contiene"
    SERVICIOS ||--o{ CITA_SERVICIO : "referenciado en"
```

---

## 4. Diccionario de Datos

Todas las tablas utilizan motor `InnoDB` y cotejamiento `utf8mb4_unicode_ci`, definidas en `database/sql/01_schema_template.sql`.

### 4.1 Tabla `servicios`

Almacena el catalogo de servicios de la barberia. Los precios son meramente informativos.

| Columna | Tipo SQL | Nulo | Restriccion / Indice | Descripcion |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `PK`, `AUTO_INCREMENT` | Identificador unico |
| `nombre` | `VARCHAR(120)` | NO | `INDEX idx_servicios_nombre` | Nombre del servicio |
| `descripcion` | `TEXT` | SI | - | Detalle del servicio |
| `duracion_minutos` | `SMALLINT UNSIGNED` | NO | `CHECK (> 0)` | Duracion estimada en minutos |
| `precio_referencial` | `DECIMAL(10,2)` | NO | `DEFAULT 0.00`, `CHECK (>= 0)` | Precio informativo en local |
| `activo` | `TINYINT(1)` | NO | `DEFAULT 1`, `INDEX` | Disponibilidad en catalogo |
| `created_at`, `updated_at` | `TIMESTAMP` | SI | - | Marcas de tiempo |

### 4.2 Tabla `users`

Usuarios autenticables (`admin`, `barbero`, `cliente`) y preferencias para reserva rapida.

| Columna | Tipo SQL | Nulo | Restriccion / Indice | Descripcion |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `PK`, `AUTO_INCREMENT` | Identificador unico |
| `name` | `VARCHAR(255)` | NO | - | Nombre completo |
| `email` | `VARCHAR(255)` | NO | `UNIQUE uq_users_email` | Correo electronico |
| `telefono` | `VARCHAR(30)` | SI | `INDEX idx_users_telefono` | Telefono / WhatsApp |
| `rol` | `ENUM('admin','barbero','cliente')` | NO | `DEFAULT 'cliente'`, `INDEX` | Rol de acceso |
| `barbero_favorito_id` | `BIGINT UNSIGNED` | SI | `FK -> barberos(id) SET NULL` | Barbero habitual |
| `servicio_favorito_id` | `BIGINT UNSIGNED` | SI | `FK -> servicios(id) SET NULL` | Servicio habitual |
| `email_verified_at` | `TIMESTAMP` | SI | - | Fecha verificacion correo |
| `password` | `VARCHAR(255)` | NO | - | Hash bcrypt/argon2 |
| `remember_token` | `VARCHAR(100)` | SI | - | Token sesion persistente |
| `created_at`, `updated_at` | `TIMESTAMP` | SI | - | Marcas de tiempo |

### 4.3 Tabla `barberos`

Perfiles operativos de barberos visibles para agendamiento.

| Columna | Tipo SQL | Nulo | Restriccion / Indice | Descripcion |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `PK`, `AUTO_INCREMENT` | Identificador unico |
| `user_id` | `BIGINT UNSIGNED` | SI | `UNIQUE`, `FK -> users(id) SET NULL` | Cuenta asociada opcional |
| `nombre_artistico` | `VARCHAR(120)` | NO | - | Nombre mostrado al cliente |
| `especialidad` | `VARCHAR(150)` | SI | - | Especialidad (degradados, barba, etc.) |
| `telefono_whatsapp` | `VARCHAR(30)` | NO | - | Numero WhatsApp de contacto |
| `activo` | `TINYINT(1)` | NO | `DEFAULT 1`, `INDEX` | Estado operativo |
| `created_at`, `updated_at` | `TIMESTAMP` | SI | - | Marcas de tiempo |

### 4.4 Tabla `horarios_barberos`

Jornada semanal regular por barbero. `dia_semana` sigue convencion `0` = domingo a `6` = sabado.

| Columna | Tipo SQL | Nulo | Restriccion / Indice | Descripcion |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `PK`, `AUTO_INCREMENT` | Identificador unico |
| `barbero_id` | `BIGINT UNSIGNED` | NO | `FK -> barberos(id) CASCADE` | Barbero propietario |
| `dia_semana` | `TINYINT UNSIGNED` | NO | `UNIQUE (barbero_id, dia_semana)`, `CHECK (0..6)` | Dia de la semana |
| `hora_inicio` | `TIME` | NO | - | Hora de apertura de jornada |
| `hora_fin` | `TIME` | NO | `CHECK (hora_fin > hora_inicio)` | Hora de cierre de jornada |
| `activo` | `TINYINT(1)` | NO | `DEFAULT 1`, `INDEX` | Indica si labora ese dia |
| `created_at`, `updated_at` | `TIMESTAMP` | SI | - | Marcas de tiempo |

### 4.5 Tabla `bloqueos_horarios`

Excepciones puntuales que inhabilitan intervalos dentro de una jornada (almuerzos, citas medicas, dias libres).

| Columna | Tipo SQL | Nulo | Restriccion / Indice | Descripcion |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `PK`, `AUTO_INCREMENT` | Identificador unico |
| `barbero_id` | `BIGINT UNSIGNED` | NO | `FK -> barberos(id) CASCADE` | Barbero afectado |
| `fecha_inicio` | `DATETIME` | NO | `INDEX (barbero_id, fecha_inicio, fecha_fin)` | Inicio del bloqueo |
| `fecha_fin` | `DATETIME` | NO | `CHECK (fecha_fin > fecha_inicio)` | Fin del bloqueo |
| `motivo` | `VARCHAR(255)` | SI | - | Razon operativa |
| `created_at`, `updated_at` | `TIMESTAMP` | SI | - | Marcas de tiempo |

### 4.6 Tabla `citas`

Registro maestro de reservas (invitados y clientes autenticados).

| Columna | Tipo SQL | Nulo | Restriccion / Indice | Descripcion |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `PK`, `AUTO_INCREMENT` | Identificador unico |
| `codigo_reserva` | `VARCHAR(24)` | NO | `UNIQUE uq_citas_codigo_reserva` | Codigo legible de reserva |
| `cliente_id` | `BIGINT UNSIGNED` | SI | `FK -> users(id) SET NULL`, `INDEX` | Usuario registrado (nulo si invitado) |
| `barbero_id` | `BIGINT UNSIGNED` | NO | `FK -> barberos(id) RESTRICT` | Barbero asignado |
| `cliente_nombre` | `VARCHAR(150)` | NO | - | Nombre capturado en reserva |
| `cliente_telefono` | `VARCHAR(30)` | NO | `INDEX idx_citas_cliente_telefono` | Telefono WhatsApp |
| `fecha` | `DATE` | NO | `INDEX (barbero_id, fecha, estado)` | Fecha de atencion |
| `hora_inicio` | `TIME` | NO | `INDEX (fecha, hora_inicio, hora_fin)` | Hora de inicio |
| `hora_fin` | `TIME` | NO | `CHECK (hora_fin > hora_inicio)` | Hora de finalizacion |
| `duracion_total_minutos` | `SMALLINT UNSIGNED` | NO | `CHECK (> 0)` | Suma de minutos de servicios |
| `total_referencial` | `DECIMAL(10,2)` | NO | `DEFAULT 0.00`, `CHECK (>= 0)` | Suma referencial de servicios |
| `estado` | `ENUM(...)` | NO | `DEFAULT 'pendiente_confirmacion'` | `pendiente_confirmacion`, `confirmada`, `completada`, `cancelada`, `no_asistio` |
| `es_reserva_invitado` | `TINYINT(1)` | NO | `DEFAULT 1` | Marca de reserva sin cuenta |
| `notas` | `TEXT` | SI | - | Observaciones opcionales |
| `created_at`, `updated_at` | `TIMESTAMP` | SI | - | Marcas de tiempo |

### 4.7 Tabla `cita_servicio`

Tabla pivote que preserva el historial exacto de duracion y precio referencial vigente al momento de crear la cita.

| Columna | Tipo SQL | Nulo | Restriccion / Indice | Descripcion |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `PK`, `AUTO_INCREMENT` | Identificador unico |
| `cita_id` | `BIGINT UNSIGNED` | NO | `FK -> citas(id) CASCADE` | Cita asociada |
| `servicio_id` | `BIGINT UNSIGNED` | NO | `FK -> servicios(id) RESTRICT`, `INDEX` | Servicio contratado |
| `precio_referencial_momento` | `DECIMAL(10,2)` | NO | `CHECK (>= 0)` | Precio referencial historico |
| `duracion_minutos_momento` | `SMALLINT UNSIGNED` | NO | `CHECK (> 0)` | Duracion historica en minutos |
| `created_at`, `updated_at` | `TIMESTAMP` | SI | - | Marcas de tiempo |

*(Adicionalmente, `01_schema_template.sql` incluye en su Seccion 2 las 8 tablas operativas estandar de Laravel: `migrations`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` y `failed_jobs` para asegurar ejecucion inmediata de sesiones, cache y colas en base de datos. El esquema completo suma 15 tablas: 7 de dominio y 8 operativas).*

---

## 5. Estrategia Transaccional contra Solapamiento de Citas

Para impedir condiciones de carrera (*race conditions*) cuando dos clientes intentan reservar simultaneamente el mismo bloque:

1. Todo registro o reprogramacion entra a `DB::transaction()`.
2. Se ejecuta un bloqueo pesimista sobre el registro del barbero (`Barbero::whereKey($barberoId)->lockForUpdate()->firstOrFail()`) y las citas activas del barbero para esa fecha (`Cita::where('barbero_id', $barberoId)->whereDate('fecha', $fecha)->whereIn('estado', ['pendiente_confirmacion', 'confirmada'])->lockForUpdate()->get()`).
3. En la modalidad "Cualquier barbero disponible", el algoritmo bloquea en orden determinista por `barbero_id` ascendente para evitar *deadlocks* entre transacciones concurrentes.
4. Se verifica jornada activa, ausencia de bloqueos puntuales en `bloqueos_horarios` y ausencia de colision bajo la condicion matematica:

$$
\text{hora\_inicio}_{\text{existente}} < \text{hora\_fin}_{\text{nueva}} \quad \land \quad \text{hora\_fin}_{\text{existente}} > \text{hora\_inicio}_{\text{nueva}}
$$

5. Si existe colision, se lanza una excepcion de dominio controlada y se revierte la transaccion; de lo contrario, se inserta la cita y sus registros en `cita_servicio`.

---

## 6. Sincronizacion DDL, Migraciones y Operacion

### 6.1 Fuente de Verdad del Esquema

- **MySQL 8.0:** la fuente de verdad es `database/sql/01_schema_template.sql`, auto-cargado por el servicio `db` en el primer arranque del volumen. La base `barberia_db` contiene 15 tablas: 7 de dominio y 8 operativas.
- **SQLite `:memory:`:** las pruebas automatizadas usan las migraciones de `database/migrations/` mediante `RefreshDatabase`.
- **Tabla `migrations`:** se incorporo a la plantilla para compatibilidad con el ecosistema Laravel. Su presencia evita el error `Migration table not found` en `php artisan migrate:status`, pero no cambia el flujo de instalacion MySQL.
- **Regla operativa:** no ejecutar `php artisan migrate` contra `barberia_db` en el flujo normal. La estructura MySQL se crea desde la plantilla DDL y se puebla con `php artisan db:seed`.

### 6.2 Equivalencia Verificada entre Plantilla y Migraciones

Se compararon dos bases temporales en MySQL 8.0: una importada desde la plantilla DDL y otra creada exclusivamente con `php artisan migrate`. La comparacion estructurada sobre `information_schema` confirmo:

| Elemento | Filas identicas |
|---|---|
| Tablas | 15 |
| Columnas | 108 |
| Indices | 51 |
| Llaves foraneas | 9 |
| CHECK constraints | 10 |

Las diferencias historicas de `failed_jobs` (`TEXT` vs `VARCHAR(255)`) y los nombres de indices/llaves foraneas quedaron resueltas. Los 10 CHECK de dominio se aplican mediante la migracion `2026_03_01_000008_add_check_constraints_to_domain_tables.php`, que solo actua en MySQL y se omite en SQLite.

### 6.3 Zona Horaria

- La aplicacion opera con `Europe/Madrid` como zona horaria de negocio.
- Variables y configuracion: `APP_TIMEZONE=Europe/Madrid`, `config/app.php` (`env('APP_TIMEZONE', 'UTC')`) y `config/barberia.php` (`zona_horaria`).
- Las fechas y horas mostradas en las vistas publicas y los calculos de "hoy" usan esa zona horaria.

### 6.4 Seeder Demo de Citas

- Archivo: `database/seeders/DemoCitasSeeder.php`.
- Comando: `docker compose exec app php artisan db:seed --class=DemoCitasSeeder`.
- Genera 4 citas de ejemplo (ayer, hoy y manana) con estados `completada`, `confirmada` y `pendiente_confirmacion`, usando barberos y servicios reales.
- Es idempotente: usa `updateOrCreate` por `codigo_reserva` y `sync` del pivote `cita_servicio`.
- No se ejecuta desde `DatabaseSeeder`; debe invocarse de forma explicita y solo en entornos no productivos.

### 6.5 Vistas Publicas Provisionales

| Ruta | Vista | Alcance actual |
|---|---|---|
| `GET /` | `welcome.blade.php` | Landing con servicios, barberos y resumen de horarios activos |
| `GET /reservar` | `reservas/crear.blade.php` | Seleccion de servicios, barbero y fecha |
| `GET /reservar/horarios` | `reservas/horarios.blade.php` | Bloques referenciales desde `horarios_barberos` y formulario de contacto |
| `GET /reserva/demo` | `reservas/demo.blade.php` | Confirmacion de ejemplo con enlace `wa.me` |

Estas vistas usan datos reales de la base, pero no persisten reservas. El motor de disponibilidad, la validacion de solapamientos y el registro definitivo de citas corresponden a la Fase 2.
