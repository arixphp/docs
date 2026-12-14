# Introducción {#introduction}

ArixPHP es un framework PHP para crear sitios web que funcionan en alojamiento tradicional.

Crea sitios centrados en el contenido con PHP, HTML, CSS y JavaScript. Arix genera HTML en el servidor y proporciona rutas, vistas, componentes, soporte para Markdown y catálogos de traducción. Añade interactividad frontend donde la necesites.

La CLI de Arix crea, sirve, prueba y mantiene proyectos en tu computadora. La aplicación incluye el código del framework que necesita en ejecución, por lo que no debes instalar Composer ni Node ni compilar el frontend en el servidor de despliegue. El servidor sigue necesitando un entorno PHP y una configuración web compatibles; consulta [despliegue](deployment).

## Cuándo usar Arix {#when-to-use}

Arix es una buena opción para sitios empresariales, portafolios, blogs y documentación que necesitan páginas rápidas de desarrollar, diseños reutilizables y despliegue en hosting PHP tradicional. Puedes combinar contenido en Markdown, traducciones y lógica PHP para adaptar el sitio a cada proyecto.

## Qué no incluye Arix {#what-arix-does-not-include}

Arix no incorpora bases de datos, colas, eventos ni gestión de usuarios, y no está pensado para crear paneles de administración. Aunque admite otros métodos HTTP, como POST, su uso no es el enfoque recomendado; por lo general, las rutas deben usar GET.

## Cómo elegir una herramienta {#choosing-a-tool}

Piensa en cómo se publicará y mantendrá el sitio, y en las funciones que necesitará después de su entrega:

- **Arix** encaja cuando quieres desarrollar con PHP, reutilizar componentes y conservar la posibilidad de ejecutar lógica en el servidor. La CLI te ayuda a crear, probar y mantener el proyecto desde tu computadora.
- **Un generador de sitios estáticos** puede ser suficiente cuando prefieres generar el HTML antes de publicarlo y no necesitas ejecutar PHP al recibir visitas. Los archivos generados también pueden subirse directamente al hosting.
- **Un CMS con panel editorial** facilita que el cliente o un equipo de contenidos cree y actualice páginas sin intervenir en el código.
- **Un framework de aplicaciones** ofrece una base más adecuada para productos que requieren cuentas, bases de datos o procesos de negocio complejos.

Por ejemplo, una agencia puede usar Arix para entregar un sitio empresarial bilingüe con páginas de servicios y un blog. Si el cliente necesita gestionar las publicaciones desde un panel, un CMS puede ajustarse mejor a su forma de trabajar.

## Primeros pasos {#getting-started}

Comienza con la [instalación](installation) y después sigue [tu primera aplicación](first-application) para crear y probar una página.
