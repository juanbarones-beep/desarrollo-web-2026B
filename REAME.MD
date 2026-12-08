Portal Web de Gestión y Servicios - Cámara de Comercio de Casanare

Aplicación web desarrollada para facilitar la orientación empresarial, el cálculo de proyecciones de ingresos por sector económico, el registro dinámico de comercios locales y la radicación de trámites mercantiles en el departamento de Casanare.

Problema que resuelve
Los emprendedores y comerciantes de municipios como Yopal, Aguazul, Tauramena, Paz de Ariporo y Villanueva requieren conocer los servicios de formalización, estimar sus ingresos según el sector productivo y radicar solicitudes mercantiles de manera ágil y centralizada, brindando además un panel privado autenticado para los asesores y administradores de la entidad.

Integrantes del grupo
* Juan Camilo Barón Bohórquez
* David Fernando Aldana Flores
* Hayder Steven Acevedo

Estructura del proyecto
```text
camara-comercio/
├── css/
│   ├── estilos.css        # Variables de identidad (#c8102e) y estilos principales
│   └── responsive.css     # Puntos de quiebre @media para dispositivos móviles
├── js/
│   └── simulador.js       # Lógica de calculadora, validaciones DOM y directorio dinámico
├── img/
│   ├── 1.png              # Imagen institucional del departamento
│   └── 12.mp4             # Video informativo
├── index.html             # Página principal, estadísticas, calculadora y registro dinámico
├── empresas.html          # Formulario de radicación de trámites mercantiles
├── contacto.html          # Información de contacto
├── registro.php           # Procesamiento POST, validación en servidor y persistencia JSON
├── login.php              # Autenticación de funcionarios y asesores
├── panel.php              # Panel privado protegido por sesión y roles
├── logout.php             # Cierre seguro de sesión
├── sesion.php             # Gestión de cookies HttpOnly/SameSite y control de acceso
├── usuarios.php           # Verificación de credenciales con password_hash / password_verify
└── README.md              # Documentación del proyecto

(Se uso la implementacion de la IA como ayuda para la creación de la pagina web)