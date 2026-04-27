# Inventario funcional de WordPress

Este documento sirve para relevar el WordPress actual antes de definir el modelo de dominio en Laravel.

El objetivo no es copiar WordPress tal cual, sino entender que contenido, URLs, funcionalidades y dependencias deben sobrevivir en el nuevo proyecto.

## Estado

- Fecha de inicio: pendiente.
- Sitio WordPress origen: pendiente.
- Responsable del relevamiento: pendiente.
- Backup de base de datos disponible: pendiente.
- Carpeta `wp-content/uploads` disponible: pendiente.
- Acceso al panel WordPress: pendiente.
- Acceso a hosting/FTP/SSH: pendiente.

## Criterio de decision

Cada elemento relevado debe terminar con una decision:

- Migrar.
- Reconstruir.
- Redirigir.
- Dejar fijo en codigo.
- Descartar.
- Revisar con cliente.

## 1. Datos generales del sitio

Completar:

- Dominio actual:
- URL del admin:
- Idioma principal:
- Idiomas adicionales:
- Tema activo:
- Tema hijo activo:
- Version de WordPress:
- Version de PHP del hosting:
- Constructor visual usado:
- Tiene ecommerce:
- Tiene blog:
- Tiene formularios:
- Tiene usuarios/clientes registrados:
- Tiene contenido privado:

Notas:

- Pendiente.

## 2. Backups necesarios

Antes de tocar datos o escribir importadores, guardar:

- Dump completo de la base de datos.
- Carpeta completa `wp-content/uploads`.
- Carpeta del tema activo.
- Carpeta del tema hijo, si existe.
- Lista de plugins activos.
- Export XML de WordPress, si se puede generar.

Ubicacion de backups:

- Base de datos:
- Uploads:
- Tema:
- Plugins:
- Export XML:

## 3. Plugins activos

Listar todos los plugins activos y decidir si afectan la migracion.

| Plugin | Uso actual | Critico | Reemplazo en Laravel | Decision |
| --- | --- | --- | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Revisar especialmente:

- SEO.
- Formularios.
- Page builders.
- Custom post types.
- Custom fields.
- Galerias.
- Sliders/banners.
- Cache.
- Seguridad.
- Redirecciones.
- Sitemap.
- Ecommerce.
- Multidioma.

## 4. Tipos de contenido

Identificar todos los tipos de contenido existentes.

| Tipo WordPress | Cantidad | Publicos | Privados | Borradores | Decision Laravel |
| --- | ---: | ---: | ---: | ---: | --- |
| Paginas | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |
| Posts | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |
| Custom post types | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Notas:

- Pendiente.

## 5. Paginas

Listar paginas relevantes.

| Titulo | URL actual | Plantilla | Editable | Migrar | Nueva URL | Notas |
| --- | --- | --- | --- | --- | --- | --- |
| Home | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Revisar:

- Home.
- Quienes somos.
- Contacto.
- Productos/servicios.
- Landing pages.
- Politicas legales.
- Paginas ocultas pero indexadas.
- Paginas usadas en menus.

## 6. Posts

Relevar el blog o novedades.

| Campo | Valor |
| --- | --- |
| Cantidad total de posts | Pendiente |
| Cantidad publicados | Pendiente |
| Cantidad borradores | Pendiente |
| Fecha del primer post | Pendiente |
| Fecha del ultimo post | Pendiente |
| Usa imagen destacada | Pendiente |
| Usa extracto | Pendiente |
| Usa autor visible | Pendiente |
| Usa categorias | Pendiente |
| Usa etiquetas | Pendiente |

Decision:

- Migrar todos:
- Migrar solo publicados:
- Migrar borradores:
- Mantener fechas originales:
- Mantener autores:

## 7. Categorias, etiquetas y taxonomias

| Tipo | Nombre | Slug | Cantidad de contenidos | Migrar | Nueva entidad Laravel |
| --- | --- | --- | ---: | --- | --- |
| Categoria | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Revisar:

- Categorias vacias.
- Etiquetas sin uso.
- Taxonomias creadas por plugins.
- Slugs duplicados o confusos.

## 8. Medios e imagenes

| Campo | Valor |
| --- | --- |
| Cantidad aproximada de archivos | Pendiente |
| Peso total de `uploads` | Pendiente |
| Usa imagenes destacadas | Pendiente |
| Usa galerias | Pendiente |
| Usa PDFs o descargables | Pendiente |
| Hay imagenes externas | Pendiente |

Revisar:

- Imagenes referenciadas con URL absoluta.
- Imagenes no usadas.
- Imagenes faltantes.
- Nombres de archivo con caracteres raros.
- PDFs o documentos enlazados desde paginas.
- Necesidad de optimizacion.

Decision de storage:

- Carpeta destino en Laravel:
- Convencion de nombres:
- Mantener rutas antiguas:
- Redirigir rutas antiguas de imagenes:

## 9. Formularios

| Formulario | Plugin actual | Campos | Destino actual | Requiere guardar en DB | Requiere email | Decision |
| --- | --- | --- | --- | --- | --- | --- |
| Contacto | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Revisar:

- Validaciones.
- Mensajes de exito/error.
- Emails de destino.
- Campos obligatorios.
- Archivos adjuntos.
- Anti-spam.
- Consentimiento legal.
- Historial de envios.

## 10. Menus, widgets y secciones fijas

### Menus

| Menu | Ubicacion | Items | Migrar | Notas |
| --- | --- | --- | --- | --- |
| Principal | Pendiente | Pendiente | Pendiente | Pendiente |

### Widgets

| Widget | Ubicacion | Contenido | Migrar | Notas |
| --- | --- | --- | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

### Secciones fijas

| Seccion | Donde aparece | Editable hoy | Editable en Laravel | Decision |
| --- | --- | --- | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

## 11. SEO

### Metadata

| URL | Titulo SEO | Meta description | Canonical | Indexable | Decision |
| --- | --- | --- | --- | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

### Sitemap

- URL del sitemap actual:
- Plugin que lo genera:
- Cantidad de URLs:
- URLs importantes detectadas:

### Busqueda organica

Si hay acceso a Search Console o Analytics, relevar:

- Paginas con mas trafico organico.
- Consultas principales.
- Paginas con backlinks.
- Errores 404 actuales.
- URLs indexadas que no aparecen en menus.

## 12. URLs y redirecciones

Cada URL publica actual debe tener una decision.

| URL actual | Nueva URL | Estado | Motivo | Tipo de accion |
| --- | --- | --- | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Tipos de accion:

- Mantener igual.
- Redireccion 301.
- Redireccion a categoria/pagina padre.
- Responder 410 si se elimina definitivamente.
- Revisar.

Prioridad alta:

- Home.
- Paginas del menu principal.
- Posts con trafico.
- Categorias indexadas.
- Formularios.
- URLs con backlinks.

## 13. Shortcodes y contenido sucio

Buscar shortcodes y marcas del page builder dentro del contenido.

| Patron encontrado | Cantidad | Origen probable | Impacto | Decision |
| --- | ---: | --- | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Revisar:

- Shortcodes visibles.
- Bloques de Gutenberg.
- HTML con estilos inline.
- Clases del tema anterior.
- Scripts embebidos.
- Iframes.
- Formularios incrustados.
- Galerias generadas por plugins.

## 14. Campos personalizados

| Post type | Campo/meta key | Uso | Cantidad | Migrar | Campo Laravel |
| --- | --- | --- | ---: | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Revisar:

- Campos creados por ACF.
- Campos del tema.
- Campos del page builder.
- Campos SEO.
- Campos de imagen destacada.
- Campos de orden o destacado.

## 15. Administracion futura

Definir que deberia poder editar el cliente en Laravel.

| Area | Editable hoy | Debe editarse en Laravel | Campos | Roles | Notas |
| --- | --- | --- | --- | --- | --- |
| Paginas | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |
| Posts | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |
| Categorias | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |
| Banners | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |
| Formularios | Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Criterio:

- Si el cliente lo cambia seguido, va al panel.
- Si casi nunca cambia y es estructural, puede quedar en codigo.
- Si depende de diseno, conviene mantenerlo en vistas/componentes.

## 16. Riesgos detectados

| Riesgo | Impacto | Probabilidad | Responsable | Decision |
| --- | --- | --- | --- | --- |
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente |

Riesgos comunes:

- Page builder con contenido dificil de limpiar.
- Shortcodes incrustados.
- Imagenes faltantes.
- URLs antiguas muy posicionadas.
- Formularios dependientes de plugins.
- Campos personalizados no documentados.
- Menus con enlaces manuales.
- Contenido privado publicado por error.
- Archivos pesados o desordenados.

## 17. Preguntas para el cliente

- Que secciones modifica normalmente?
- Que secciones nunca toca?
- Quiere mantener blog/novedades?
- Hay paginas que se puedan eliminar?
- Hay contenido viejo que no conviene migrar?
- Quien recibe los formularios?
- Necesita historial de envios?
- Necesita usuarios con roles?
- Hay promociones, banners o textos que cambian seguido?
- Hay URLs que si o si deben conservarse?

## 18. Resultado esperado de la fase

Al cerrar esta fase deberiamos tener:

- Lista de contenidos a migrar.
- Lista de funcionalidades a reconstruir.
- Lista de funcionalidades a descartar.
- Lista de plugins criticos.
- Lista de shortcodes o contenido sucio.
- Mapa inicial de URLs y redirecciones.
- Decision preliminar de entidades Laravel.
- Riesgos claros antes de crear migraciones.

## Proximo paso

Completar primero estos datos minimos:

1. Backup de base de datos.
2. Copia de `wp-content/uploads`.
3. Lista de plugins activos.
4. URL actual del sitio.
5. Estructura de URLs.
6. Cantidad de paginas, posts, categorias y medios.

Con eso ya se puede pasar a una primera propuesta de modelo de dominio en Laravel.
