# Casos de prueba

Ejecutar desde la carpeta principal con `php tests/run.php`. Las pruebas usan una base SQLite temporal y procesos PHP aislados; no modifican la base de datos publicada.

| Caso | Pasos | Resultado esperado |
|---|---|---|
| Inicio | Abrir `index.php`. | Se muestran la bienvenida y los totales del catálogo. |
| Catálogo | Abrir `libros.php`. | Se muestra el libro de prueba y aparecen los controles de búsqueda y categoría. |
| Autores | Abrir `autores.php`. | Se muestra la autora de prueba y el enlace a su perfil. |
| Detalle de libro | Abrir `detalle_libro.php?id=LIB001`. | Se muestran el código, título y descripción del libro. |
| Detalle de autor | Abrir `detalle_autor.php?id=1`. | Se muestran los datos de la autora y su libro relacionado. |
| Comentarios vacíos | Abrir `comentarios.php` sin mensajes. | Aparece el aviso de que todavía no hay comentarios. |
| Formulario de contacto | Abrir `contacto.php`. | Aparecen el formulario y sus campos principales. |
| Contacto inválido | Enviar el formulario con un correo mal formado. | Se rechaza el envío y no se guarda el mensaje. |
| Contacto válido | Enviar el formulario con datos válidos. | Se confirma el envío, queda guardado y aparece en comentarios. |

El resultado de la última ejecución se guarda en `tests/evidence.log`.
