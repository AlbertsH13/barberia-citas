# 04. Documentacion Formal Academica - Ingenieria de Sistemas

## 1. Ficha Tecnica del Proyecto

- **Titulo del Proyecto:** Sistema Web de Gestion y Reservas de Citas para Peluqueria y Barberia Masculina bajo Arquitectura Contenerizada e Ingenieria de Arneses
- **Area Academica:** Ingenieria de Sistemas / Ingenieria de Software y Bases de Datos
- **Tecnologias Principales:** PHP 8.5+, Laravel 13, MySQL 8.0 (InnoDB), Nginx Alpine, phpMyAdmin, Docker y Docker Compose
- **Metodologia de Ingenieria:** Harness Engineering (Ingenieria de Arneses) con desarrollo iterativo por compuertas de calidad
- **Estado Documental:** Fases 0, 1 y 1.1 completadas (Arquitectura, Infraestructura Docker, Plantilla DDL SQL, Esquema Sincronizado, Seeders, Vistas Publicas Provisionales y Especificacion Formal)

---

## 2. Introduccion

En el sector de servicios personales, particularmente en peluquerias y barberias masculinas, la gestion manual de turnos mediante mensajes informales o agendas fisicas genera friccion operativa, tiempos muertos, olvidos de confirmacion y conflictos de doble reserva. Al mismo tiempo, la mayoria de clientes accede a estos negocios desde dispositivos moviles mediante enlaces compartidos en WhatsApp o redes sociales, por lo que exigir registros extensos o pagos anticipados en linea suele reducir drasticamente la tasa de conversion de reservas.

Este proyecto aborda la problematica combinando el rigor de la ingenieria de software academica con las necesidades reales de un producto comercial: ofrece un flujo inmediato para invitados sin cuenta, una experiencia optimizada en dos clics para clientes recurrentes, proteccion transaccional contra condiciones de carrera en la base de datos y un panel administrativo para barberos y administradores, todo empaquetado en contenedores Docker reproducibles.

---

## 3. Planteamiento del Problema

La operacion cotidiana de una barberia enfrenta cuatro problemas tecnicos y de negocio principales:

1. **Solapamiento de horarios (Condiciones de carrera):** Cuando multiples clientes o recepcionistas intentan asignar el mismo barbero en horarios cercanos, la ausencia de validacion atomica y bloqueo en base de datos produce empalmes de citas.
2. **Friccion en el agendamiento movil:** Obligar al usuario ocasional a crear cuenta, verificar correo o ingresar datos bancarios antes de reservar provoca abandono del proceso.
3. **Desperdicio de tiempo en clientes frecuentes:** Los clientes habituales suelen solicitar siempre el mismo barbero y el mismo servicio; repetir la seleccion completa en cada visita resulta innecesario.
4. **Falta de portabilidad en equipos de desarrollo:** En entornos universitarios y comerciales colaborativos, las diferencias entre versiones locales de PHP, extensiones o motores MySQL retrasan la puesta en marcha y generan fallos de entorno.

---

## 4. Objetivos

### 4.1 Objetivo General

Disenar, contenerizar, implementar y validar un sistema web profesional para la gestion de agenda y reservas de citas de una barberia masculina, garantizando integridad transaccional de horarios, experiencia movil de baja friccion y portabilidad total mediante Docker.

### 4.2 Objetivos Especificos

1. Estandarizar el entorno de ejecucion en contenedores Docker (`PHP 8.5-FPM`, `Nginx Alpine`, `MySQL 8.0` y `phpMyAdmin`) con auto-inicializacion de esquema mediante plantilla DDL SQL pura.
2. Modelar una base de datos relacional normalizada en `MySQL 8.0` (`InnoDB`, `utf8mb4_unicode_ci`) que soporte reservas de invitados, preferencias de clientes registrados, jornadas semanales, bloqueos puntuales y detalle historico de servicios por cita.
3. Desarrollar un motor de calculo de disponibilidad real que considere duracion acumulada de servicios, horarios activos, bloqueos y asignacion automatica para la opcion "Cualquier barbero disponible".
4. Garantizar cero solapamiento de turnos mediante transacciones atomicas (`DB::transaction`) y bloqueo pesimista (`lockForUpdate()`).
5. Implementar flujos diferenciados: reserva sin registro con enlace directo de confirmacion a WhatsApp (`wa.me`) y reserva en maximo dos clics para clientes autenticados.
6. Proveer un panel administrativo y de barberos para la gestion de servicios, horarios, bloqueos y estados de citas, respaldado por pruebas automatizadas y compuertas de evaluacion.

---

## 5. Alcance y Limitaciones

### 5.1 Alcance

- Catalogo informativo de servicios (duracion en minutos y precio referencial).
- Gestion de barberos, jornadas semanales (`0` domingo a `6` sabado) y bloqueos puntuales.
- Flujo publico mobile-first de reserva como invitado con generacion de codigo de reserva y enlace `https://wa.me/...`.
- Registro/autenticacion de clientes con preferencias (`barbero_favorito_id`, `servicio_favorito_id`), reserva en 2 clics, historial, repeticion en 1 clic, cancelacion y reprogramacion.
- Panel de administracion y vista de agenda para barberos.
- Contenerizacion completa y pruebas automatizadas en Pest/PHPUnit.

### 5.2 Limitaciones y Exclusiones Explicitas

- **Sin pagos ni facturacion en linea:** El sistema no procesa cobros con tarjeta, transferencias automatizadas ni emite comprobantes fiscales; los precios son meramente referenciales y el pago se acuerda directamente por telefono, WhatsApp o en el establecimiento.
- **Sin comercio electronico ni multi-sucursal:** El alcance se circunscribe a una unica sede de barberia y a la gestion de citas de servicios.

---

## 6. Metodologia de Desarrollo

El equipo adopta el enfoque de **Harness Engineering (Ingenieria de Arneses)** combinado con desarrollo iterativo incremental por compuertas de calidad:

1. **Separacion explicita de roles:** Arquitectura/DevOps, Base de Datos, Backend Laravel, Frontend UI/UX, QA Gatekeeper y Documentacion Tecnica/Academica.
2. **Contrato previo al codigo (`AGENTS.md` y `docs/`):** Toda regla de negocio, restriccion dura y definicion de esquema queda especificada antes de implementar codigo de aplicacion.
3. **Ciclo de 4 pasos por fase:** Planificar -> Implementar -> Evaluar en contenedor -> Documentar y Registrar evidencias en `EVALUATION_LOG.md`.
4. **Compuertas bloqueantes:** No se inicia una nueva fase hasta que las pruebas automatizadas, el linter PSR-12 (`Pint`), el analisis estatico (`PHPStan/Larastan`) y las auditorias negativas superen la compuerta actual.

---

## 7. Arquitectura Contenerizada y Stack Tecnologico

El sistema implementa una arquitectura en cuatro capas logicas ejecutada sobre cuatro servicios Docker interconectados en la red `barberia_net`:

- **Presentacion:** Blade + Livewire + Tailwind CSS (diseno mobile-first).
- **Aplicacion HTTP:** Controladores delgados, `FormRequest` de validacion y politicas de acceso por rol (`admin`, `barbero`, `cliente`).
- **Servicios de Dominio:** Clases dedicadas en `app/Services/` (`DisponibilidadService`, `ReservaService`, `WhatsAppLinkService`).
- **Persistencia:** Modelos Eloquent y MySQL 8.0 (`InnoDB`), complementado con `phpMyAdmin` en el puerto `8080` para inspeccion academica y operativa.

La eleccion de **PHP 8.5+** aprovecha mejoras modernas de tipado, rendimiento y OPcache integrado en el nucleo del interprete, ejecutado detras de **Nginx Alpine** mediante FastCGI.

---

## 8. Modelo de Datos y Estrategia de Concurrencia

El modelo relacional se define de forma declarativa en `database/sql/01_schema_template.sql` y se replica en las migraciones de Laravel. Sus siete entidades centrales son:

1. `servicios`: Catalogo base con duracion y precio referencial.
2. `users`: Cuentas de sistema (`admin`, `barbero`, `cliente`) con llaves foraneas opcionales de preferencia (`barbero_favorito_id`, `servicio_favorito_id`).
3. `barberos`: Perfiles de atencion vinculados opcionalmente a una cuenta `users`.
4. `horarios_barberos`: Disponibilidad semanal regular con indice unico compuesto `(barbero_id, dia_semana)`.
5. `bloqueos_horarios`: Intervalos puntuales no laborables por barbero.
6. `citas`: Reservas realizadas por invitados (`cliente_id = NULL`, `es_reserva_invitado = 1`) o usuarios registrados, con estado controlado por `ENUM` y codigo unico.
7. `cita_servicio`: Tabla asociativa que congela precio referencial y duracion vigentes al instante de la reserva.

Para evitar traslapes concurrentes de turnos, toda operacion de escritura sobre `citas` abre una transaccion atomica (`DB::transaction`) y adquiere bloqueo pesimista (`lockForUpdate()`) sobre el barbero seleccionado y sus citas activas de la fecha antes de evaluar interseccion de intervalos. La arquitectura completa y el diagrama ER detallado se consultan en `docs/02_ARQUITECTURA_Y_BD.md`.

---

## 9. Plan de Pruebas y Aseguramiento de la Calidad

La validacion tecnica combina:

- **Pruebas unitarias y funcionales automatizadas:** Cobertura sobre calculo de bloques disponibles, asignacion automatica de barbero, rechazo de doble reserva concurrente, flujo invitado con enlace WhatsApp, flujo autenticado en 2 clics y control de acceso por rol.
- **Pruebas de reproducibilidad:** Verificacion de carga DDL automatica en MySQL 8.0 e inyeccion de datos con `php artisan db:seed`.
- **Auditoria estatica y negativa:** Validacion de estilo PSR-12 (`Pint`), nivel 7 de `Larastan`, ausencia de emojis/caracteres decorativos y ausencia absoluta de rutas o controladores de pago/facturacion.

El detalle completo de casos de prueba y criterios de aceptacion figura en `docs/03_PLAN_DE_PRUEBAS.md`.

---

## 10. Estado de Avance y Conclusiones Preliminares

A la conclusion de las **Fases 1 y 1.1**, el repositorio cuenta con la infraestructura Docker operativa (`app`, `webserver`, `db` y `phpmyadmin`), una base MySQL 8.0 con 15 tablas sincronizadas (7 de dominio y 8 operativas), seeders idempotentes, un seeder demo de citas, la zona horaria `Europe/Madrid` y una suite de 35 pruebas automatizadas con 113 aserciones. La plantilla DDL y las migraciones fueron comparadas en bases temporales de MySQL con equivalencia total en tablas, columnas, indices, llaves foraneas y CHECK constraints.

Tambien se encuentran disponibles las vistas publicas provisionales de landing, seleccion de servicios, horarios referenciales y confirmacion demo, construidas con datos reales de servicios, barberos y horarios. Estas vistas no persisten reservas: el motor de disponibilidad, la proteccion transaccional contra solapamientos y el flujo completo de reserva invitado se implementaran en la Fase 2. Los resultados medidos de cada compuerta se registran en `EVALUATION_LOG.md` y el avance detallado en `PROGRESS.md`.
