# Recursos Visuales y Sistema de Diseno

Documentacion de los recursos graficos, tipografias y decisiones visuales de la interfaz publica de Barberia Clasica. Todos los archivos de texto del proyecto se mantienen en ASCII estricto; los unicos archivos binarios son las imagenes y las fuentes compiladas.

---

## 1. Sistema Visual

| Elemento | Valor | Uso |
|---|---|---|
| Carbon | `#0A0A0B` | Fondos oscuros, cabecera, secciones editoriales |
| Cream | `#F3EEE4` | Fondo claro principal |
| Cream soft | `#F7F3EA` | Secciones alternas y tarjetas |
| Brass | `#B8934A` | Acento, botones primarios, detalles |
| Display | Bebas Neue | Titulares, numeracion, marquesina |
| Texto | Instrument Sans | Parrafos, formularios, navegacion |

Las tipografias se cargan localmente mediante el plugin de fuentes de Laravel Vite (`bunny()` en `vite.config.js`), por lo que no se realizan peticiones a servidores externos en tiempo de ejecucion.

## 2. Fotografias Locales

Todas las imagenes residen en `public/images/` en formato WebP y se sirven desde el propio dominio.

| Archivo | Uso |
|---|---|
| `hero-barberia.webp` | Fondo del hero de la landing |
| `experiencia-afeitado.webp` | Seccion "La experiencia" |
| `equipo-1.webp`, `equipo-2.webp`, `equipo-3.webp` | Tarjetas del equipo de barberos |
| `galeria-1.webp` a `galeria-5.webp` | Mosaico de galeria |
| `cta-barberia.webp` | Fondo del bloque de llamada final |

Total: 11 imagenes, aproximadamente 1.88 MB.

### Licencias y Creditos

- Las fotografias son imagenes de stock de uso libre descargadas durante la fase de diseno y convertidas a WebP. Las URL exactas de origen no se conservaron en el repositorio.
- Antes de una publicacion comercial se recomienda verificar la licencia de cada imagen o sustituirlas por fotografia propia del local.
- Las tipografias Bebas Neue e Instrument Sans se distribuyen bajo SIL Open Font License.

## 3. Comportamiento e Interacciones

- Cabecera fija: transparente sobre el hero de la landing y solida en las paginas de reserva y al hacer scroll.
- Menu movil desplegable con cierre por enlace, boton o tecla Escape.
- Animaciones de aparicion con `IntersectionObserver`; se desactivan con `prefers-reduced-motion`.
- Marquesina de servicios y mosaico de galeria con transiciones CSS.
- Formularios de reserva con tarjetas de opcion seleccionables y estados de foco visibles.

## 4. Reconstruccion de Assets

`public/build` esta ignorado por Git. Tras un clon nuevo:

```bash
docker compose exec app npm install
docker compose exec app npm run build
```

El resultado incluye `app-*.css`, `app-*.js`, `fonts-*.css` y las fuentes `.woff`/`.woff2` con hash de contenido.
