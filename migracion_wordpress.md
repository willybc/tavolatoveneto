# Migracion de WordPress a Laravel

## Opinion general

El enfoque propuesto es correcto: conviene tratar este trabajo como una reconstruccion en Laravel con migracion de contenido, no como una migracion directa de WordPress.

La diferencia es importante. Una migracion directa suele copiar tambien el desorden historico de WordPress: tablas genericas, shortcodes, contenido mezclado con maquetacion, dependencias de plugins, HTML dificil de mantener y URLs generadas por decisiones viejas. En cambio, una reconstruccion permite quedarse solo con lo valioso: contenido, estructura publica, SEO, imagenes y necesidades reales de administracion.

La idea mas fuerte del plan es separar el inventario, el modelo de dominio y los importadores. Eso reduce riesgo, permite repetir el proceso si algo falla y evita construir un "WordPress dentro de Laravel".

## Fase 1: Inventario funcional

Antes de crear tablas o pantallas nuevas, hay que entender que existe hoy y que debe sobrevivir en Laravel.

### Contenidos

- Paginas existentes.
- Posts existentes.
- Categorias.
- Formularios.
- Banners.
- Imagenes destacadas.
- Galerias o bloques de imagenes.
- Secciones fijas.
- Menus de navegacion.
- Enlaces internos relevantes.
- Archivos descargables, si existen.

### SEO

- URLs actuales.
- Titulos SEO.
- Meta descriptions.
- Slugs.
- Sitemap actual.
- Canonicals, si existen.
- Redirecciones necesarias.
- Paginas con trafico organico relevante.
- Paginas indexadas que no deberian perderse.

### Administracion

- Que edita hoy el cliente.
- Que deberia poder editar en Laravel.
- Que no hace falta que edite.
- Que contenido puede quedar fijo en codigo.
- Que contenido necesita historial, ordenamiento o estados de publicacion.

### Dependencias de WordPress

- Plugins criticos.
- Shortcodes usados en contenido.
- Page builder activo, si existe.
- Widgets.
- Formularios.
- Tipos de contenido personalizados.
- Campos personalizados.
- Taxonomias personalizadas.
- Logica que dependa de plugins y que haya que reemplazar en Laravel.

### Entregable de esta fase

Un documento o planilla con:

- Lista de contenidos a migrar.
- Lista de URLs que deben conservarse o redirigirse.
- Lista de funcionalidades que se reconstruyen.
- Lista de cosas que se descartan.
- Riesgos detectados.

## Fase 2: Modelo de dominio en Laravel

Esta fase decide como se vera el proyecto en Laravel, no como se veia en WordPress.

Hay que definir:

- Entidades principales.
- Relaciones entre entidades.
- Campos editables.
- Campos derivados o automaticos.
- Estados de publicacion.
- Slugs.
- Imagenes asociadas.
- Reglas de validacion.
- Permisos de administracion.

Ejemplos de entidades posibles:

- `Page`
- `Post`
- `Category`
- `Media`
- `Redirect`
- `ContactSubmission`
- `Banner`

No todas tienen que existir. La decision depende del inventario real. Si una seccion es fija y casi nunca cambia, puede vivir en Blade o en un componente. Si el cliente la modifica seguido, conviene modelarla y administrarla.

### Criterio importante

No hay que replicar el modelo mental de WordPress. Laravel deberia tener tablas limpias, nombres claros, relaciones explicitas y validaciones propias del negocio.

## Fase 3: Importadores

Los importadores deberian ser separados, repetibles y seguros de ejecutar mas de una vez.

Importadores sugeridos:

- Importador de categorias.
- Importador de posts.
- Importador de paginas.
- Importador de imagenes.
- Importador de slugs.
- Importador de redirecciones.
- Importador de formularios o registros historicos, si aplica.

### Recomendaciones tecnicas

- Mantener una tabla o archivo de mapeo entre IDs de WordPress y IDs de Laravel.
- Registrar errores por item importado.
- Permitir reintentar una importacion parcial.
- No depender de que todo salga bien en una sola ejecucion.
- Separar descarga/copia de imagenes de la importacion del contenido.
- Limpiar shortcodes y HTML basura antes o durante la importacion.
- Validar slugs duplicados antes de publicar.

### Orden recomendado

1. Categorias y taxonomias.
2. Medios e imagenes.
3. Paginas.
4. Posts.
5. Relaciones entre contenidos.
6. Slugs.
7. Redirecciones.
8. Validaciones finales.

## Fase 4: SEO y redirecciones

Esta fase deberia estar desde el inicio, no al final. En una migracion desde WordPress, perder URLs puede afectar trafico, posicionamiento y enlaces externos.

Hay que preparar:

- Mapa de URL antigua a URL nueva.
- Redirecciones 301.
- Sitemap nuevo.
- Reglas para URLs que desaparecen.
- Validacion de titulos y meta descriptions.
- Validacion de imagenes destacadas.
- Revision de enlaces internos.
- Revision de errores 404.

### Criterio recomendado

Si una URL tenia trafico, backlinks o valor SEO, deberia conservarse o redirigirse con una 301 clara.

## Fase 5: Administracion

El panel admin propio deberia cubrir solo lo necesario.

Conviene definir por cada tipo de contenido:

- Quien lo edita.
- Que campos puede editar.
- Que campos son obligatorios.
- Si hay borrador/publicado.
- Si hay fecha de publicacion.
- Si hay orden manual.
- Si necesita imagen destacada.
- Si necesita vista previa.

Esto evita construir un panel demasiado generico y dificil de mantener.

## Arquitectura sugerida

- Laravel 13.
- Panel admin propio.
- Tablas limpias.
- Modelos y relaciones explicitas.
- Storage organizado.
- Validaciones claras.
- Logs de importacion.
- Seeders o comandos de importacion.
- Redirecciones 301.
- Deploy limpio.
- Ambiente de staging para revisar antes de publicar.

## Plan concreto inicial

### Dia 1

- Sacar backup de la base de datos de WordPress.
- Copiar `wp-content/uploads`.
- Listar plugins activos.
- Revisar estructura de URLs.
- Revisar tablas y tipos de contenido.
- Detectar shortcodes.
- Detectar page builder, si existe.

### Dia 2

- Definir modelo nuevo en Laravel.
- Decidir que se administra y que queda fijo.
- Crear migraciones.
- Crear seeders o comandos de importacion.
- Preparar mapeo de IDs entre WordPress y Laravel.
- Probar importacion de categorias, paginas y posts.

### Dia 3

- Validar imagenes.
- Validar slugs.
- Validar contenido HTML.
- Detectar basura de WordPress que haya que limpiar.
- Detectar enlaces internos rotos.
- Generar primer mapa de redirecciones.

### Dia 4 en adelante

- Maquetar vistas.
- Montar admin.
- Probar formularios.
- Revisar SEO.
- Revisar redirecciones.
- Ejecutar pruebas funcionales.
- Revisar en staging con contenido importado.

## Riesgos principales

- Shortcodes o bloques del page builder incrustados dentro del contenido.
- Imagenes referenciadas con URLs absolutas antiguas.
- Slugs duplicados.
- Contenido mezclado con estilos inline.
- Formularios que dependan de plugins.
- Redirecciones incompletas.
- Menus o widgets con enlaces manuales.
- Posts o paginas privadas que no deberian publicarse.
- Campos personalizados importantes que no se detecten en el primer inventario.

## Decision recomendada

La opcion mas escalable es reconstruir el sitio en Laravel y migrar contenido de forma controlada.

No conviene copiar WordPress tal cual. Conviene usar WordPress como fuente historica de datos, pero disenar el nuevo proyecto segun las necesidades reales del cliente y del mantenimiento futuro.

El primer paso real deberia ser el inventario funcional y tecnico. Sin eso, cualquier migracion o modelo de datos se basa en suposiciones.
