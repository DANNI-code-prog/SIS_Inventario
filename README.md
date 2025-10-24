# Sistema de Inventario para Clínica Veterinaria

Sistema de gestión de inventario diseñado específicamente para clínicas veterinarias, permitiendo el control de medicamentos, alimentos, insumos médicos y artículos de estética animal.

## Características

- Gestión completa de productos (CRUD)
- Control de stock con alertas
- Registro de movimientos (entradas/salidas)
- Reportes personalizados
- Sistema de usuarios con roles
- Interfaz responsive

## Requisitos

- XAMPP (PHP 7.4 o superior)
- MySQL 5.7 o superior
- Navegador web moderno

## Instalación

1. Clonar o descargar este repositorio en la carpeta `htdocs` de XAMPP:
   ```bash
   C:\xampp\htdocs\SIS_Inventario
   ```

2. Crear la base de datos:
   - Abrir phpMyAdmin (http://localhost/phpmyadmin)
   - Crear una nueva base de datos llamada `veterinaria_db`
   - Importar el archivo `database/veterinaria_db.sql`

3. Configurar la conexión a la base de datos:
   - Abrir `config/conexion.php`
   - Modificar las credenciales si es necesario (por defecto: usuario='root', password='')

4. Acceder al sistema:
   - Abrir en el navegador: http://localhost/SIS_Inventario
   - Credenciales por defecto:
     - Administrador: usuario='admin', password='admin123'
     - Asistente: usuario='asistente', password='asistente123'

## Estructura del Proyecto

```
SIS_Inventario/
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
├── config/
├── controllers/
├── database/
├── includes/
├── models/
└── views/
```

## Seguridad

- Passwords hasheados con bcrypt
- Protección contra SQL injection usando PDO
- Validación de formularios en cliente y servidor
- Control de sesiones

## Desarrollo

Para modificar o extender el sistema:

1. Los estilos se encuentran en `assets/css/style.css`
2. La lógica JavaScript está modularizada en `assets/js/modules/`
3. Los controladores manejan la lógica de negocio en `controllers/`
4. Los modelos gestionan el acceso a datos en `models/`

## Soporte

Para reportar problemas o sugerir mejoras, por favor crear un issue en el repositorio.