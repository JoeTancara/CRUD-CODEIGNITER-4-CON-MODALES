# CRUD con CodeIgniter 4 y Modales

Este es un sistema CRUD (Create, Read, Update, Delete) desarrollado con CodeIgniter 4, utilizando modales de Bootstrap para una mejor experiencia de usuario.

## Características

- CRUD completo de estudiantes
- Interfaz responsive con Bootstrap
- Modales para crear, editar y eliminar registros
- Validación de formularios
- Mensajes de feedback para el usuario

## Requisitos Previos

- PHP 8.1 o superior
- MySQL 5.7 o superior
- Composer
- Apache/Nginx
- Extensiones PHP requeridas:
  - intl
  - mbstring
  - mysqlnd
  - json

## Instalación

1. Clonar el repositorio:
```bash
git clone https://github.com/JoeTancara/CRUD-CODEIGNITER-4-CON-MODALES.git
```

2. Instalar dependencias:
```bash
composer install
```

3. Configurar el archivo de entorno:
   - Copiar `env` a `.env`
   - Configurar los datos de conexión a la base de datos

4. Crear la base de datos y ejecutar las migraciones:
```bash
php spark migrate
```

## Estructura del Proyecto

- `app/Controllers/Estudiantes.php`: Controlador principal del CRUD
- `app/Models/EstudianteModel.php`: Modelo para la gestión de estudiantes
- `app/Views/estudiantes/`: Vistas del sistema
- `public/css/styles.css`: Estilos personalizados

## Uso

1. Iniciar el servidor de desarrollo:
```bash
php spark serve
```

2. Acceder a la aplicación en:
```
http://localhost:8080/estudiantes
```

## Funcionalidades

- Listado de estudiantes
- Crear nuevo estudiante
- Editar información de estudiante
- Eliminar estudiante
- Validación de formularios
- Mensajes de éxito/error

## Solución de Problemas Comunes

### Error de extensión intl

Si encuentras un error relacionado con la extensión intl, asegúrate de:

1. Abrir tu archivo php.ini
2. Descomentar o agregar la línea:
```
extension=intl
```
3. Reiniciar tu servidor web

## Comandos Útiles

### Migraciones
```bash
# Crear nueva migración
php spark make:migration NombreTabla

# Ejecutar migraciones
php spark migrate

# Revertir última migración
php spark migrate:rollback
```

## Tecnologías Utilizadas

- CodeIgniter 4
- Bootstrap 5
- MySQL
- jQuery
- SweetAlert2 (para alertas personalizadas)

## Contribuir

Si deseas contribuir al proyecto:

1. Haz un Fork
2. Crea una rama para tu función: `git checkout -b nueva-funcion`
3. Commit a tus cambios: `git commit -am 'Agrega nueva función'`
4. Push a la rama: `git push origin nueva-funcion`
5. Envía un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para más detalles.
