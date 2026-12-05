# 03. Plan de Pruebas y Matriz de Casos de Prueba

## 1. Estrategia de Aseguramiento de Calidad (QA)

El proyecto aplica validacion continua por compuertas bajo el rol de **Ingeniero de QA y Evaluador (Gatekeeper)**. Todas las pruebas automatizadas deben ejecutarse dentro del entorno contenerizado mediante:

```bash
docker compose exec app php artisan test
```

Complementado por controles de calidad de codigo y analisis estatico:

```bash
docker compose exec app ./vendor/bin/pint --test
docker compose exec app ./vendor/bin/phpstan analyse
```

### Niveles de Prueba

1. **Pruebas Unitarias y de Dominio:** Validan `DisponibilidadService`, `ReservaService` y `WhatsAppLinkService` de forma determinista con duraciones variables, jornadas semanales, bloqueos horarios y asignacion automatica.
2. **Pruebas de Integracion / Feature (Pest / PHPUnit):** Validan rutas HTTP/Livewire, validaciones `FormRequest`, autorizacion por roles, concurrencia con `lockForUpdate()`, flujo invitado, flujo 2 clics y panel administrativo.
3. **Pruebas de Infraestructura Docker y SQL:** Verifican arranque limpio desde `database/sql/01_schema_template.sql` en MySQL 8.0, visibilidad en phpMyAdmin e insercion correcta mediante `php artisan db:seed`.
4. **Auditoria Negativa y de Higiene:** Comprueban la ausencia total de modulos de pago/facturacion online, ausencia de modulos fuera de alcance y ausencia de emojis o simbolos decorativos Unicode.

---

## 2. Matriz de Casos de Prueba

| ID | Modulo / Flujo | Precondiciones | Datos de Entrada | Pasos de Ejecucion | Resultado Esperado |
|---|---|---|---|---|---|
| **CP-01** | Inicializacion Docker y DDL SQL | Contenedores `app`, `webserver`, `db`, `phpmyadmin` levantados con volumen nuevo | `01_schema_template.sql` montado en `/docker-entrypoint-initdb.d/` | 1. Ejecutar `docker compose up -d --build`. 2. Inspeccionar tablas en `db` y phpMyAdmin (`:8080`). 3. Ejecutar `docker compose exec app php artisan db:seed`. | Base `barberia_db` creada con 7 tablas de dominio y 8 operativas vacias (15 en total); `db:seed` inserta barberos, horarios, servicios y clientes sin errores. |
| **CP-02** | Calculo de disponibilidad por duracion de servicios | Barbero activo con horario lunes 09:00-18:00 y una cita existente 10:00-10:30 | Servicio A (30 min) + Servicio B (30 min) = 60 min; Fecha lunes | 1. Consultar bloques libres para ese barbero y ambos servicios (total 60 min). | El bloque 09:00-10:00 aparece disponible; el bloque 09:30-10:30 NO aparece por traslape con 10:00-10:30; el bloque 10:30-11:30 aparece disponible. |
| **CP-03** | Restriccion por jornada semanal y bloqueos puntuales | Barbero sin jornada los domingos; bloqueo puntual el martes de 13:00 a 14:00 (almuerzo) | Consulta de bloques para domingo y para martes 12:30-14:30 | 1. Solicitar disponibilidad del domingo. 2. Solicitar disponibilidad del martes. | Domingo retorna coleccion vacia; martes excluye cualquier bloque cuyo rango se cruce con 13:00-14:00. |
| **CP-04** | Asignacion automatica ("Cualquier barbero disponible") | Barbero 1 ocupado 11:00-11:30; Barbero 2 libre 11:00-11:30 | Seleccion "Cualquier barbero", servicio de 30 min, fecha valida, hora 11:00 | 1. Consultar disponibilidad general. 2. Confirmar reserva a las 11:00 sin especificar barbero. | El bloque 11:00 figura disponible; al confirmar, la cita queda asignada automaticamente a Barbero 2. |
| **CP-05** | Prevencion de doble reserva concurrente | Barbero 1 libre 15:00-15:30 | Dos peticiones equivalentes para Barbero 1, misma fecha y hora 15:00 | 1. Ejecutar primera reserva (exito). 2. Intentar segunda reserva en el mismo rango (y simular colision parcial 15:15-15:45). | La primera cita se persiste; la segunda es rechazada con error de validacion controlado sin crear duplicado ni solapamiento. |
| **CP-06** | Reserva como invitado y enlace WhatsApp | Usuario NO autenticado; servicio activo (30 min, precio 15.00); barbero activo libre | Nombre: "Carlos Perez", Telefono: "04121234567", Fecha/hora valida | 1. Seleccionar servicio y barbero. 2. Elegir bloque horario. 3. Enviar formulario invitado. | Se crea cita en estado `pendiente_confirmacion`, `es_reserva_invitado = true`, `cliente_id = null`, `codigo_reserva` unico y enlace valido `https://wa.me/...` con datos codificados. |
| **CP-07** | Registro de cliente con preferencias | Visitante en pagina de registro | Nombre, email, password, telefono WhatsApp, `barbero_favorito_id`, `servicio_favorito_id` | 1. Enviar formulario de registro. 2. Consultar usuario creado en BD. | Usuario creado con `rol = cliente` y sus preferencias de barbero y servicio guardadas. |
| **CP-08** | Reserva rapida en maximo 2 clics | Cliente autenticado con `barbero_favorito_id` y `servicio_favorito_id` configurados | Sesion activa del cliente; bloque horario disponible | 1. Acceder al panel de reserva rapida (datos personales y favoritos ya precargados). 2. Clic 1: elegir bloque sugerido. 3. Clic 2: confirmar cita. | La cita se crea asociada a `cliente_id`, `es_reserva_invitado = false`, sin llenar nombre ni telefono manualmente. |
| **CP-09** | Historial, repetir en 1 clic, cancelar y reprogramar | Cliente autenticado con al menos 1 cita previa completada y 1 cita futura pendiente | Accion repetir, reprogramar a nuevo bloque libre y cancelar | 1. Pulsar "Repetir ultima reserva" eligiendo proximo bloque sugerido. 2. Reprogramar cita activa a otro horario libre. 3. Cancelar cita activa. | Repeticion crea nueva cita con los mismos servicios/barbero; reprogramacion valida disponibilidad sin solape; cancelacion cambia estado a `cancelada` liberando el bloque. |
| **CP-10** | Seguridad de acceso por rol | Usuarios con rol `cliente`, `barbero` y `admin` | Peticiones a rutas `/admin/*` y gestion de citas ajenas | 1. Intentar entrar a CRUD de servicios como `cliente`. 2. Intentar modificar cita de otro barbero como `barbero`. 3. Operar como `admin`. | `cliente` recibe HTTP 403; `barbero` solo modifica sus propias citas/bloqueos; `admin` accede a todas las operaciones. |
| **CP-11** | Panel administrativo: CRUD y cambio de estado con WhatsApp | Usuario `admin` o `barbero` autenticado | Nuevo servicio, nuevo bloqueo, transicion de cita a `confirmada` / `completada` | 1. Crear servicio y bloqueo puntual. 2. Cambiar estado de cita en agenda diaria/semanal. 3. Verificar enlace `wa.me` hacia `cliente_telefono`. | Cambios reflejados de inmediato en el motor de disponibilidad; estados actualizados y enlace `wa.me` valido presente. |
| **CP-12** | Auditoria negativa y control de alcance | Codigo fuente completo de la aplicacion | Rutas, migraciones, modelos, controladores, vistas | 1. Inspeccionar rutas y archivos buscando terminos prohibidos (`stripe`, `paypal`, `mercadopago`, `checkout`, `factura`, `invoice`, `payment`). 2. Escanear emojis/simbolos Unicode decorativos. | Cero coincidencias de pasarelas de pago o facturacion online; cero emojis o caracteres decorativos Unicode. |
| **CP-13** | Vistas publicas provisionales | Base poblada con `DatabaseSeeder`; servicios y barberos activos | Rutas `GET /`, `/reservar`, `/reservar/horarios` y `/reserva/demo` | 1. Solicitar cada ruta. 2. Verificar que muestran datos reales de servicios/barberos. 3. Confirmar que no se persiste ninguna cita. | Las cuatro vistas responden HTTP 200, muestran datos reales y mantienen avisos de vista provisional sin escrituras en `citas`. |

---

## 3. Estado de Ejecucion

Actualizado al 2026-12-04:

| Caso | Estado | Evidencia |
|---|---|---|
| CP-01 | EJECUTADO / APROBADO | 15 tablas en MySQL 8.0, `db:seed` con 6 servicios, 6 usuarios, 3 barberos, 21 horarios y 1 bloqueo; phpMyAdmin HTTP 200 |
| CP-02 a CP-06 | PENDIENTE | Corresponden al motor de disponibilidad y reserva de la Fase 2 |
| CP-07 a CP-11 | PENDIENTE | Corresponden a las Fases 3 y 4 |
| CP-12 | APROBADO PARCIAL | Sin pagos/facturacion ni modulos fuera de alcance en los archivos modificados; se repetira en la auditoria final |
| CP-13 | EJECUTADO / APROBADO | `tests/Feature/PublicPagesTest.php` con 6 pruebas en verde (incluye tolerancia a fechas invalidas en la confirmacion demo) |

---

## 4. Criterios de Aceptacion Global de QA

Para aprobar la entrega final en Fase 5:

1. `php artisan test` debe reportar **0 pruebas fallidas** y **0 pruebas omitidas** en los casos criticos del negocio.
2. `./vendor/bin/pint --test` y `./vendor/bin/phpstan analyse` deben finalizar con codigo de salida `0`.
3. La importacion desde cero de `database/sql/01_schema_template.sql` seguida de `php artisan db:seed` debe ejecutarse limpiamente en MySQL 8.0.
4. La auditoria negativa (`CP-12`) debe resultar limpia al 100%.
