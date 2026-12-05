# 01. Documento de Requisitos del Producto (PRD) y Alcance

## 1. Resumen Ejecutivo

El presente documento define los requisitos funcionales, requisitos no funcionales, historias de usuario y limites de alcance del **Sistema Web de Gestion y Reservas para Barberia**.

El sistema cumple un doble proposito:

1. **Producto comercial real:** Permitir a los clientes de una peluqueria y barberia masculina agendar citas de forma agil desde dispositivos moviles (habitualmente tras recibir un enlace por WhatsApp o redes sociales), reduciendo friccion y eliminando conflictos de horarios.
2. **Proyecto academico universitario (Ingenieria de Sistemas):** Proveer una base de codigo modular, auditable, portable mediante Docker, con plantilla SQL DDL verificable y pruebas automatizadas de concurrencia y negocio.

---

## 2. Perfiles de Usuario (Actores)

| Actor | Descripcion | Acceso Requerido |
|---|---|---|
| **Cliente Invitado** | Persona que agenda una cita sin crear cuenta ni iniciar sesion. | Publico (sin autenticacion) |
| **Cliente Registrado** | Usuario con rol `cliente` que guarda telefono WhatsApp, barbero habitual y servicio frecuente para reservar en 2 clics. | Cuenta autenticada (`rol = cliente`) |
| **Barbero** | Profesional de la barberia con perfil en `barberos` que consulta su agenda y actualiza el estado de sus citas. | Cuenta autenticada (`rol = barbero`) |
| **Administrador** | Responsable operativo de la barberia que administra servicios, barberos, jornadas, bloqueos y agenda global. | Cuenta autenticada (`rol = admin`) |

---

## 3. Requisitos Funcionales (RF)

| Codigo | Nombre | Descripcion Detallada | Prioridad |
|---|---|---|---|
| **RF-01** | Catalogo de Servicios | Mostrar los servicios activos con nombre, descripcion, duracion en minutos y precio referencial informativo. | Alta |
| **RF-02** | Seleccion de Barbero o Asignacion Automatica | Permitir al cliente elegir un barbero especifico activo o seleccionar la opcion "Cualquier barbero disponible" para asignacion automatica segun disponibilidad real. | Alta |
| **RF-03** | Motor de Disponibilidad Real | Calcular dinamicamente los bloques horarios disponibles en una fecha dada sumando la duracion de todos los servicios elegidos, validando la jornada semanal (`horarios_barberos`), restando bloqueos puntuales (`bloqueos_horarios`) y evitando traslapes con citas activas (`pendiente_confirmacion`, `confirmada`). | Critica |
| **RF-04** | Reserva como Invitado | Permitir completar una reserva sin cuenta proporcionando solo nombre completo, telefono/WhatsApp y notas opcionales, generando un `codigo_reserva` unico en estado `pendiente_confirmacion`. | Critica |
| **RF-05** | Enlace Directo a WhatsApp (`wa.me`) | Generar automaticamente tras confirmar la cita un boton/enlace `https://wa.me/...` con mensaje prellenado (codigo de reserva, servicios, barbero asignado, fecha y hora) para coordinar confirmacion y pago por WhatsApp o en el local. | Alta |
| **RF-06** | Registro y Preferencias de Cliente | Permitir registrar clientes guardando su telefono WhatsApp, `barbero_favorito_id` y `servicio_favorito_id`, ademas de poder actualizar dichas preferencias desde su perfil. | Alta |
| **RF-07** | Reserva Rapida en 2 Clics | Al iniciar sesion como cliente con preferencias configuradas, presentar bloques disponibles inmediatos autocompletados (Clic 1: seleccionar horario sugerido; Clic 2: confirmar cita) sin volver a llenar formularios de datos personales. | Critica |
| **RF-08** | Panel e Historial del Cliente | Permitir al cliente autenticado consultar sus citas pasadas y futuras, repetir su ultima reserva en 1 clic y cancelar o reprogramar citas activas con antelacion. | Alta |
| **RF-09** | Prevencion de Doble Reserva | Garantizar mediante transaccion de base de datos (`DB::transaction`) y bloqueo pesimista (`lockForUpdate()`) que dos solicitudes concurrentes nunca reserven al mismo barbero en rangos horarios superpuestos. | Critica |
| **RF-10** | CRUD Administrativo de Servicios y Barberos | Permitir al administrador crear, editar, activar y desactivar servicios, asi como gestionar perfiles de barberos (`nombre_artistico`, `especialidad`, `telefono_whatsapp`, `activo`). | Alta |
| **RF-11** | Gestion de Jornadas y Bloqueos | Permitir al administrador (y al barbero sobre su propia agenda) configurar horarios semanales (`dia_semana` 0 a 6) y registrar bloqueos puntuales (`fecha_inicio`, `fecha_fin`, `motivo`). | Alta |
| **RF-12** | Agenda Operativa y Cambio de Estados | Mostrar vista diaria y semanal de citas para administrador y barbero, permitiendo cambiar estados (`pendiente_confirmacion`, `confirmada`, `completada`, `cancelada`, `no_asistio`) y abrir el chat de WhatsApp del cliente en 1 clic. | Alta |

---

## 4. Requisitos No Funcionales (RNF)

| Codigo | Categoria | Requisito |
|---|---|---|
| **RNF-01** | Usabilidad Mobile-First | La interfaz publica de reserva debe operar comodamente en pantallas desde 360px de ancho, con botones tactiles amplios y minimo numero de pasos. |
| **RNF-02** | Portabilidad Docker | Todo el entorno (PHP 8.5-FPM, Nginx, MySQL 8.0, phpMyAdmin) debe levantarse con `docker compose up -d --build` sin dependencias locales de PHP o MySQL. |
| **RNF-03** | Integridad de Datos | Motor MySQL 8.0 `InnoDB` con cotejamiento `utf8mb4_unicode_ci`, llaves foraneas explicitas y restricciones `CHECK` para rangos horarios. |
| **RNF-04** | Concurrencia | Bloqueo pesimista a nivel de fila (`SELECT ... FOR UPDATE`) dentro de transacciones atomicas en toda creacion o reprogramacion de citas. |
| **RNF-05** | Calidad de Codigo | PHP 8.5+ con `declare(strict_types=1);`, estandar PSR-12 verificado con Laravel Pint, analisis estatico Larastan nivel 7, controladores delgados, `FormRequest` y capa `app/Services/`. |
| **RNF-06** | Higiene Textual | Prohibido el uso de emojis o caracteres decorativos Unicode en codigo fuente, SQL, Dockerfiles, vistas, comentarios y documentacion. |
| **RNF-07** | Trazabilidad y Pruebas | Cobertura automatizada con Pest/PHPUnit sobre calculo de disponibilidad, concurrencia, flujo invitado, flujo 2 clics, panel admin y auditoria negativa. |

---

## 5. Historias de Usuario

### HU-01: Reserva rapida sin registro desde enlace de WhatsApp
- **Como** cliente invitado que llega desde redes sociales o WhatsApp,
- **Quiero** elegir uno o varios servicios, seleccionar un barbero o cualquiera disponible, escoger hora y escribir solo mi nombre y telefono,
- **Para** obtener un codigo de reserva inmediato y enviar mi confirmacion por WhatsApp sin crear contrasena.
- **Criterios de aceptacion:**
  - El flujo no solicita registro ni login.
  - La duracion total y el total referencial se calculan sumando los servicios seleccionados.
  - Al confirmar se crea la cita con `es_reserva_invitado = true` y estado `pendiente_confirmacion`.
  - Se muestra el enlace `https://wa.me/...` con los datos exactos de la cita.

### HU-02: Asignacion automatica con "Cualquier barbero disponible"
- **Como** cliente sin preferencia por un barbero especifico,
- **Quiero** ver los horarios donde al menos un barbero activo tiene espacio continuo suficiente,
- **Para** asegurar mi turno sin revisar la agenda de cada barbero por separado.
- **Criterios de aceptacion:**
  - Si dos barberos estan libres a las 10:00 y uno esta ocupado, el bloque 10:00 sigue visible.
  - Al confirmar bajo "Cualquier barbero disponible", el sistema asigna un barbero realmente disponible dentro de la transaccion atomica.

### HU-03: Reserva en maximo 2 clics para cliente habitual
- **Como** cliente registrado con barbero y servicio favorito guardados,
- **Quiero** ver horarios disponibles preconfigurados nada mas entrar a mi panel,
- **Para** agendar mi corte habitual en maximo 2 clics.
- **Criterios de aceptacion:**
  - No se muestran campos de nombre ni telefono para rellenar manualmente.
  - Clic 1 selecciona el bloque horario sugerido (o ajusta rapidamente).
  - Clic 2 confirma la reserva y genera el comprobante con acceso a WhatsApp.

### HU-04: Repetir ultima cita, cancelar o reprogramar
- **Como** cliente registrado,
- **Quiero** consultar mi historial de citas, repetir la ultima con un clic o cancelar/reprogramar una cita proxima,
- **Para** gestionar mis visitas de forma autonoma.
- **Criterios de aceptacion:**
  - Solo el cliente propietario puede cancelar o reprogramar sus propias citas activas.
  - La reprogramacion valida disponibilidad real con bloqueo pesimista antes de liberar o mover el horario.

### HU-05: Proteccion contra doble reserva simultanea
- **Como** administrador de la barberia,
- **Quiero** que dos personas que intenten tomar el ultimo cupo del mismo barbero al mismo tiempo nunca queden empalmadas,
- **Para** evitar conflictos de atencion en el local.
- **Criterios de aceptacion:**
  - El primer proceso en adquirir el bloqueo transaccional registra la cita.
  - El segundo proceso recibe una validacion controlada indicando que el horario ya fue ocupado.

### HU-06: Administracion de servicios, jornadas y bloqueos
- **Como** administrador,
- **Quiero** administrar los servicios, precios referenciales, horarios semanales de cada barbero y bloqueos puntuales,
- **Para** mantener la disponibilidad real sincronizada con la operacion diaria del local.
- **Criterios de aceptacion:**
  - Un dia marcado como inactivo o sin horario en `horarios_barberos` no ofrece bloques libres.
  - Un bloqueo en `bloqueos_horarios` invalida inmediatamente los bloques que se solapen con el intervalo bloqueado.

### HU-07: Gestion de agenda diaria/semanal y contacto por WhatsApp
- **Como** barbero o administrador,
- **Quiero** ver las citas del dia y de la semana, cambiar su estado y abrir el WhatsApp del cliente con un clic,
- **Para** confirmar asistencias, marcar citas completadas o registrar inasistencias rapidamente.
- **Criterios de aceptacion:**
  - Un barbero solo puede gestionar su propia agenda; el administrador gestiona todas.
  - Cada fila de cita incluye un enlace directo `wa.me` hacia `cliente_telefono`.

---

## 6. Exclusiones Explicitas (Fuera de Alcance)

De forma estricta y no negociable, este proyecto **NO** incluye:

1. **Pasarelas de pago online:** Prohibida cualquier integracion con Stripe, PayPal, MercadoPago, Wompi, transferencias automatizadas o tarjetas.
2. **Facturacion fiscal ni contabilidad:** No se emiten facturas electronicas, recibos tributarios ni cierres de caja financieros. Los precios mostrados son unicamente referenciales.
3. **Comercio electronico (e-commerce):** No existe carrito de compras de productos fisicos (ceras, maquinas, shampoos) ni gestion de inventario.
4. **Modulos no solicitados:** No se incluyen blogs, foros, gestion multi-sucursal ni programas complejos de puntos.
