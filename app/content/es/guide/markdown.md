# Markdown {#markdown}

Arix puede leer documentos Markdown propiedad del desarrollador desde `app/content` y convertirlos a HTML. Este directorio es opcional hasta que la aplicación lea un documento.

## Leer documentos {#reading-documents}

Usa `Markdown::html()` cuando necesites una cadena HTML de un documento. Desde una acción de controlador, pasa su ruta a la fachada Markdown:

```php
use Arix\Facades\Markdown;
use Arix\Views\Contracts\View;

public function show(): View
{
    $html = Markdown::html('docs/intro.md');

    return view('document', ['content' => $html]);
}
```

El ejemplo lee `app/content/docs/intro.md`. Las rutas son relativas, distinguen mayúsculas, terminan en `.md` y no deben contener recorrido de directorios.

Para otros usos, `Markdown::read('docs/intro.md')` devuelve el contenido Markdown, mientras que `Markdown::parse($source)` convierte una cadena Markdown a HTML. La fachada utiliza el `DocumentReader` del core para leer documentos.

Usa `Markdown::render()` cuando también necesites encabezados, por ejemplo para construir un índice:

```php
use Arix\Facades\Markdown;
use Arix\Views\Contracts\View;

public function show(): View
{
    $document = Markdown::render('docs/intro.md');

    return view('document', [
        'content' => $document->html,
        'headings' => $document->headings,
    ]);
}
```

El resultado contiene `html` y una lista ordenada `headings`. Cada encabezado tiene las propiedades `level`, `id` y `title`. Por ejemplo, en `app/views/document.arix.php` muestra los encabezados de nivel dos como enlaces al HTML renderizado:

```blade
<nav aria-label="On this page">
    @foreach ($headings as $heading)
        @if ($heading->level === 2)
            <a href="#{{ $heading->id }}">{{ $heading->title }}</a>
        @endif
    @endforeach
</nav>
<article>{!! $content !!}</article>
```

A diferencia de `html()`, `render()` añade los IDs correspondientes a los encabezados HTML. La salida sin escapar anterior solo es adecuada para contenido confiable; los IDs y títulos de encabezados usan salida escapada.

Para mantener estable un enlace cuando cambia el nombre de un encabezado, declara su ID en el documento:

```markdown
## Define a Route {#route}
```

Los encabezados sin ID explícito reciben uno generado. Escapa títulos e IDs al mostrarlos en una plantilla.

## Metadatos de artículos {#article-metadata}

Un documento puede comenzar con metadatos YAML. Por ejemplo, guarda este contenido en `app/content/blog/first-post.md`:

```markdown
---
title: Un primer artículo
excerpt: Una introducción al sitio.
publishedAt: 2026-11-04
---
# Un primer artículo

Bienvenido al sitio.
```

`Markdown::render('blog/first-post.md')` devuelve el mapa de metadatos en `$document->frontmatter` y convierte el cuerpo en `$document->html`. Valida los campos y sus tipos en tu aplicación antes de usarlos. El blog de este sitio exige título, resumen y fecha de publicación válida.

El analizador admite un subconjunto de YAML con mapas, secuencias, valores entrecomillados o simples y secuencias en línea. Si el YAML es inválido o utiliza sintaxis no admitida, `frontmatter` es `null` y el contenido original permanece en el documento renderizado. Un documento sin cabecera también devuelve `null`; un bloque vacío válido devuelve un arreglo vacío. Comprueba los campos requeridos antes de usar los metadatos.

`html()` convierte todo el contenido como Markdown y no separa los metadatos. Usa `render()` cuando necesites metadatos o identificadores de encabezados.

Para una ruta relativa conocida, `Markdown::document($path)` devuelve una
entrada de documento y `Markdown::metadata($path)` lee solo la cabecera YAML.
El método de metadatos devuelve `null` cuando no hay cabecera y `[]` cuando
está vacía. Una cabecera delimitada con YAML inválido lanza
`Arix\Markdown\InvalidFrontmatter`. Un delimitador de apertura sin su cierre
se trata como Markdown. `Markdown::exists($path)` devuelve `false` si el
archivo no existe y lanza un error si la ruta es inválida o ilegible.
`DocumentNotFound` e `InvalidFrontmatter` heredan de
`Arix\Exceptions\CoreRuntimeException`.

## Seguridad del contenido {#safety}

El analizador Markdown usa modo seguro, pero no es un sanitizador HTML de propósito general. Trata los documentos como contenido del desarrollador y asigna los valores de ruta a una lista fija de documentos permitidos en lugar de construir rutas a partir de entradas del visitante.

Al renderizar el HTML convertido, usa salida sin escapar solo para contenido cuyo origen y tratamiento sean confiables. La salida escapada normal muestra las etiquetas HTML como texto.

Las rutas de Markdown distinguen mayúsculas de minúsculas y son relativas a la raíz de contenido. La raíz y sus descendientes no pueden ser enlaces simbólicos. En rutas de colecciones, pasa a `find()` el slug recibido del visitante y define la colección en tu código PHP.

## Consultar colecciones {#collections}

`Markdown::collection('blog')` consulta bajo demanda los archivos que están
directamente en `app/content/blog/`. Añade `locale('es')` para leer
`app/content/es/blog/`. El nombre del archivo sin `.md` se convierte en el
slug. Usa nombres en minúsculas como `first-post.md`. Los listados omiten
enlaces, subdirectorios y nombres que no cumplen el formato del slug.

```php
use Arix\Facades\Markdown;

$blog = Markdown::collection('blog')->locale('es');
$page = $blog->orderByDesc('publishedAt')->paginate(12);
$article = $blog->find('deploy-arix-hostinger-github');
$html = $article?->render()->html;
```

Usa `where($key, $value)` para filtrar metadatos por igualdad estricta,
`whereContains($key, $value)` para buscar un elemento en una lista YAML o
`filter($callback)` para aplicar una regla, como excluir borradores y fechas
futuras. Las consultas son inmutables. Cada llamada encadenada devuelve una
consulta nueva. Los filtros se aplican a `get()`, `first()`, `count()`,
`paginate()` y `find()`.

Usa `orderBy()` u `orderByDesc()` para ordenar por un campo de metadatos. Los
números se ordenan por su valor y las cadenas por orden lexicográfico. Los
valores ausentes o de tipos no admitidos van al final en ambos sentidos. El
slug resuelve los empates.

La paginación empieza en 1. Cada página expone `items`, `total`, `page`,
`perPage`, `lastPage`, `hasPrevious()` y `hasNext()`. Una página posterior a la
última devuelve una lista vacía. El controlador valida el número de página
recibido y construye los enlaces de navegación.

`find()` lee directamente la cabecera del archivo que corresponde al slug.
La guía usa `fallback('en')` cuando falta una traducción. El idioma alternativo
solo se consulta si el archivo está ausente. Si un filtro descarta el archivo,
el YAML es inválido o falla la lectura, se conserva el resultado de esa
operación. Los listados usan el idioma seleccionado.

Cada entrada expone `slug`, `path`, `locale` y `frontmatter`. Usa `has($key)`
o `get($key, $default)` para acceder a los metadatos. Llama a `render()` cuando
necesites el HTML y usa `$entry->render()->headings(2)` para generar un índice
con encabezados de segundo nivel.
