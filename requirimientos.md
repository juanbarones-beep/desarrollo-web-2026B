# Taller en equipos - Requerimientos del Proyecto

## 1. Datos del sitio que hoy se pierden al recargar
* **Comercios registrados:** Los negocios añadidos dinámicamente desde el formulario (nombre, municipio y sector) que se guardan temporalmente en el arreglo `negocios` de JavaScript.
* **Mensajes de contacto:** Los datos enviados en el formulario "Contáctenos" (correo y nombre).
* **Contador de personas registradas:** La variable `totalRegistrados` que cuenta cuántos mensajes de contacto se han enviado en la sesión.

## 2. Requerimientos funcionales
| ID | Requerimiento |
| :--- | :--- |
| **RF-01** | El sistema debe permitir registrar un nuevo comercio, guardando su nombre, municipio y sector en la base de datos. |
| **RF-02** | El sistema debe leer y listar los comercios registrados desde la base de datos para mostrarlos en la tabla del directorio. |
| **RF-03** | El sistema debe permitir almacenar los datos del formulario de contacto (correo y nombre) en la base de datos. |
| **RF-04** | El sistema debe calcular y mostrar en tiempo real la cantidad total de mensajes de contacto almacenados. |
| **RF-05** | El sistema debe procesar y guardar la información del trámite de empresas (matrícula, renovación, etc.) enviada desde el formulario principal. |

## 3. Requerimientos no funcionales
| ID | Requerimiento | Unidad/Métrica |
| :--- | :--- | :--- |
| **RNF-01** | El tiempo de respuesta para cargar la tabla de comercios desde la base de datos no debe superar el límite establecido. | 2 segundos |
| **RNF-02** | El diseño de la interfaz debe ser responsivo y visualizarse correctamente en pantallas móviles pequeñas. | 320 píxeles (ancho mínimo) |
| **RNF-03** | La disponibilidad del sistema para el registro de nuevos trámites mercantiles debe ser alta. | 99% de uptime mensual |

## 4. Prioridad de implementación funcional
**Funcional a implementar primero:** RF-01 (Registrar un nuevo comercio).
**Justificación:** Es la operación de creación (Create) fundamental del CRUD de la Cámara de Comercio; sin datos guardados en la base de datos no se puede implementar la lectura (RF-02) ni validar que la conexión funciona.

## 5. Archivos que pasarán a ser .php
* `empresas.html` (o el destino de su formulario, que actualmente ya apunta a `registro.php`).
* `index.html` (pasará a ser `index.php` para poder cargar los comercios desde el backend, o se crearán archivos como `guardar_negocio.php` y `listar_negocios.php` para que interactúen con el JavaScript).