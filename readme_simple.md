# App de Contactos - PHP

Aplicación web simple para gestionar contactos personales desarrollada en PHP con MySQL.

## Características

- Sistema de registro y autenticación de usuarios
- Gestión completa de contactos (CRUD)
- Validación de datos duplicados
- Seguridad con sesiones PHP
- Contraseñas encriptadas
- Interfaz simple y funcional

## Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache recomendado)
- XAMPP, WAMP o LAMP (para desarrollo local)

## Instalación

### 1. Configurar el Servidor

- Instala XAMPP o WAMP
- Inicia Apache y MySQL
- Coloca los archivos PHP en la carpeta htdocs (XAMPP) o www (WAMP)

### 2. Crear la Base de Datos

- Abre phpMyAdmin o MySQL Workbench
- Importa el archivo `contactos_app.sql`
- La base de datos se creará automáticamente

### 3. Configurar la Conexión

Verifica que los datos de conexión en `config.php` coincidan con tu configuración:

```php
$host = 'localhost';        
$dbname = 'contactos_app';  
$username = 'root';         
$password = '';             
```

## Estructura de Archivos

```
/
├── config.php          # Configuración de base de datos
├── inicio.php          # Página de login
├── registro.php        # Página de registro
├── index.php           # Página principal (lista de contactos)
├── editar.php          # Editar contactos
├── eliminar.php        # Eliminar contactos
├── contactos_app.sql   # Script de base de datos
└── README.md           # Este archivo
```

## Uso de la Aplicación

### Registro de Usuario

1. Accede a `registro.php`
2. Completa el formulario con:
   - Nombre completo
   - Email válido
   - Contraseña (mínimo 6 caracteres)
   - Confirmación de contraseña
3. Haz clic en "Registrar"

### Iniciar Sesión

1. Accede a `inicio.php`
2. Ingresa tu email y contraseña
3. Haz clic en "Iniciar Sesión"

### Gestionar Contactos

Una vez logueado puedes:

- **Agregar contactos**: Completa el formulario en la página principal
- **Ver contactos**: Lista automática en la página principal
- **Editar contactos**: Haz clic en "Editar" junto al contacto
- **Eliminar contactos**: Haz clic en "Eliminar" y confirma la acción

## Base de Datos

### Tabla usuarios
- id (INT, AUTO_INCREMENT)
- nombre (VARCHAR 100, NOT NULL)
- email (VARCHAR 100, UNIQUE, NOT NULL)
- password (VARCHAR 255, NOT NULL)
- fecha_creacion (TIMESTAMP)

### Tabla contactos
- id (INT, AUTO_INCREMENT)
- usuario_id (INT, FOREIGN KEY)
- nombre (VARCHAR 100, NOT NULL)
- telefono (VARCHAR 20, NULL)
- email (VARCHAR 100, NULL)
- fecha_creacion (TIMESTAMP)

## Validaciones Implementadas

### Usuarios
- Email único en el sistema
- Contraseña mínimo 6 caracteres
- Todos los campos obligatorios

### Contactos
- Nombre obligatorio
- Teléfono único por usuario
- Email único por usuario
- Teléfono y email opcionales

## Seguridad

- Contraseñas encriptadas con `password_hash()`
- Consultas preparadas PDO (previene inyección SQL)
- Validación de sesiones en páginas protegidas
- Escape de datos de salida con `htmlspecialchars()`
- Verificación de pertenencia de contactos por usuario

## Características Técnicas

- Codificación UTF-8 completa
- Conexión PDO con manejo de errores
- Arquitectura simple sin frameworks
- Código comentado y documentado
- Separación de responsabilidades por archivo

## URLs de la Aplicación

Después de la instalación, accede a:

- `http://localhost/tu-carpeta/inicio.php` - Login
- `http://localhost/tu-carpeta/registro.php` - Registro
- `http://localhost/tu-carpeta/index.php` - Aplicación principal

## Solución de Problemas

### Error de conexión a la base de datos
- Verifica que MySQL esté ejecutándose
- Confirma los datos de conexión en `config.php`
- Asegúrate de que la base de datos existe

### Página en blanco
- Revisa los logs de error de PHP
- Verifica que todas las extensiones PHP están habilitadas
- Confirma que los archivos tienen permisos de lectura

### Problemas de caracteres
- Verifica que la base de datos use charset utf8mb4
- Confirma que los archivos PHP estén guardados en UTF-8

## Mejoras Futuras Posibles

- Búsqueda de contactos
- Importar/exportar contactos
- Categorización de contactos
- Interfaz responsive
- API REST
- Paginación de resultados

## Versión

Versión 1.0 - Aplicación básica funcional

## Licencia

Código libre para uso educativo y personal.

## Soporte

Para dudas o problemas, revisa:
1. Los comentarios en el código
2. Los logs de error del servidor
3. La documentación de PHP y MySQL