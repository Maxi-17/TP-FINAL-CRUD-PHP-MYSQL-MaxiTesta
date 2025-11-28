# CRUD - Sistema de Gestión de Productos PHP y MySQL

Proyecto de CRUD (Crear, Leer, Actualizar, Eliminar) desarrollado con PHP, MySQL, JavaScript y Estilos.

## Caracteristicas

- Crear productos
- Listar productos
- Editar productos
- Eliminar productos
- Interfaz responsive

## Tecnologias Usadas

- PHP
- MySQL >= 5.7
- HTML5
- CSS3
- JavaScript

## Requisitos Previos
- PHP >= 7.4 o superior
- XAMPP, WAMP o LAMP instalado
- Navegador web moderno
- En caso de ejecutar con MySQL: 
      Extensiones PHP habilitadas:
         mysqli
         pdo_mysql

## Instalacion
1. Clonar el proyect
https://github.com/Maxi-17/TP-FINAL-CRUD-PHP-MYSQL-MaxiTesta.git

2. Configurar la BD 
Crear la base de datos y la tabla ejecutando el SQL:

CREATE DATABASE crud_simple;

USE crud_simple;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    cantidad INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

3. Configurar credenciales de BD
Editar el archivo config/database.php con tus credenciales:
$host = 'localhost';
$port = '3306';
$dbname = 'crud_simple';
$username = 'root';
$password = 'tu_password'; // Cambiar por tu contraseña$

4. Habilitar extensiones PHP
Editar el archivo php.ini y descomentar (quitar el ; al inicio):
    extension=mysqli
    extension=pdo_mysql

5. Iniciar el servidor
Opcion A: Servidor integrado de PHP
Opcion B: XAMPP/WAMP


## Estructura del Proyecto
```
mi-crud-proyecto/
├── config/          # Configuracion de BD
├── controllers/     # Logica de negocio (CRUD)
├── css/            # Estilos
├── js/             # JavaScript
└── index.php       # Pagina principal
```

## Autor

Desarrollado como proyecto de aprendizaje por:
Alumno: **Maximiliano Javier Testa**
Email: **maximiliano.testa1982@gmail.com**
Para: **Tecno3F**
