# 🚗 RentaCar — Sistema de Reservas de Vehículos

Sistema web completo para la gestión de una empresa de alquiler de vehículos, desarrollado con **PHP 8** y **Oracle Database XE**, con arquitectura orientada a procedimientos almacenados.

> 📌 Proyecto académico desarrollado para demostrar integración backend PHP–Oracle, manejo de sesiones por roles y consultas SQL avanzadas.

---

## ✨ Funcionalidades

### 👤 Rol Cliente
- Registro e inicio de sesión con sesión autenticada
- Catálogo de vehículos disponibles con imágenes y precios
- Creación de reservas con selección de fechas
- Seguimiento del estado de reservas (Pendiente / Aprobada / Rechazada)
- Historial completo de reservas

### 🔧 Rol Administrador
- CRUD completo de vehículos con carga de imágenes
- Revisión y aprobación/rechazo de reservas pendientes
- Gestión de clientes (edición y eliminación)
- Reportes: vehículos más rentados, clientes frecuentes y reservas activas

---

## 🛠 Tecnologías utilizadas

| Capa | Tecnología |
|---|---|
| Backend | PHP 8 + OCI8 |
| Base de datos | Oracle Database XE |
| Lógica de negocio | Procedimientos almacenados Oracle |
| Frontend | Bootstrap 5, HTML5, CSS3 |
| Servidor | Apache (XAMPP) |

---

## 📂 Estructura del proyecto

```
RentaCar/
├── index.php                    # Catálogo público de vehículos
├── login.php                    # Inicio de sesión
├── registro.php                 # Registro de nuevos clientes
├── admin.php                    # Panel del administrador
├── cliente.php                  # Panel del cliente
├── css/
│   └── style.css                # Estilos globales
├── img_portada/                 # Imágenes de portada
└── php/
    ├── db.example.php           # Plantilla de conexión (sin credenciales)
    ├── vehiculos.php            # CRUD de vehículos
    ├── clientes.php             # Gestión de clientes
    ├── reservas.php             # Reservas del cliente
    ├── reservasPendientes.php   # Aprobación de reservas (admin)
    ├── historialReservas.php    # Historial del cliente
    ├── reportes.php             # Reportes del sistema
    ├── procesarReserva.php      # Lógica de creación de reservas
    ├── procesarEstado.php       # Cambio de estado de reservas
    ├── editarVehiculo.php       # Formulario edición vehículo
    ├── editarCliente.php        # Formulario edición cliente
    ├── actualizarVehiculo.php   # Actualización en DB
    ├── actualizarCliente.php    # Actualización en DB
    ├── eliminarCliente.php      # Eliminación de cliente
    ├── login.php                # Autenticación
    ├── logout.php               # Cierre de sesión
    ├── registroAdministrador.php
    ├── registroCliente.php
    └── img_vehiculos/           # Imágenes de vehículos
```

---

## ⚙️ Instalación y configuración

### Requisitos previos
- PHP 8.x con extensión **OCI8** habilitada
- Oracle Database XE
- Apache (se recomienda XAMPP)

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/rentacar-php-oracle.git
cd rentacar-php-oracle
```

### 2. Configurar la conexión a la base de datos

Copiar el archivo de ejemplo y agregar las credenciales:

```bash
cp php/db.example.php php/db.php
```

Editar `php/db.php`:

```php
$conn = oci_connect('TU_USUARIO', 'TU_PASSWORD', 'localhost/XE');
```

### 3. Crear el esquema en Oracle

Ejecutar en Oracle SQL Developer o SQL*Plus:

```sql
-- Tabla de vehículos
CREATE TABLE VEHICULO (
    ID_VEHICULO   NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    MARCA         VARCHAR2(50)  NOT NULL,
    MODELO        VARCHAR2(50)  NOT NULL,
    ANIO          NUMBER(4)     NOT NULL,
    PRECIO_DIA    NUMBER(10,2)  NOT NULL,
    DISPONIBLE    CHAR(1)       DEFAULT 'S',
    IMAGEN        VARCHAR2(200)
);

-- Tabla de clientes / usuarios
CREATE TABLE USUARIO (
    ID_USUARIO      NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    NOMBRE_COMPLETO VARCHAR2(100) NOT NULL,
    CORREO          VARCHAR2(150) NOT NULL UNIQUE,
    TELEFONO        VARCHAR2(20),
    PASSWORD        VARCHAR2(255) NOT NULL,
    ROL             VARCHAR2(20)  DEFAULT 'cliente'
);

-- Tabla de reservas
CREATE TABLE RESERVA (
    ID_RESERVA    NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    ID_USUARIO    NUMBER        NOT NULL REFERENCES USUARIO(ID_USUARIO),
    ID_VEHICULO   NUMBER        NOT NULL REFERENCES VEHICULO(ID_VEHICULO),
    FECHA_RESERVA DATE          DEFAULT SYSDATE,
    FECHA_INICIO  DATE          NOT NULL,
    FECHA_FIN     DATE          NOT NULL,
    ID_ESTADO     NUMBER        DEFAULT 2
);

-- Tabla de estados
CREATE TABLE ESTADO_RESERVA (
    ID_ESTADO   NUMBER PRIMARY KEY,
    DESCRIPCION VARCHAR2(50)
);
INSERT INTO ESTADO_RESERVA VALUES (1, 'Aprobada');
INSERT INTO ESTADO_RESERVA VALUES (2, 'Pendiente');
INSERT INTO ESTADO_RESERVA VALUES (3, 'Rechazada');

-- Tabla de tipos de vehículo
CREATE TABLE TIPO_VEHICULO (
    ID_TIPO     NUMBER PRIMARY KEY,
    DESCRIPCION VARCHAR2(50)
);
```

### 4. Iniciar el servidor

1. Iniciar **Apache** y verificar que **Oracle XE** esté corriendo
2. Colocar el proyecto en la carpeta `htdocs` de XAMPP
3. Abrir en el navegador: `http://localhost/rentacar-php-oracle`

---

## 🖥 Capturas de pantalla

> *(Podés agregar aquí screenshots del catálogo, panel admin y formulario de reservas)*

---

## 🔍 Aspectos técnicos destacados

- **Procedimientos almacenados Oracle** para inserción y eliminación de registros (`AGREGAR_VEHICULO`, `ELIMINAR_VEHICULO`, `AGREGAR_RESERVA`)
- **Control de acceso por roles** mediante sesiones PHP (`cliente` / `administrador`)
- **Consultas SQL avanzadas** con `JOIN` múltiples, `GROUP BY`, `ORDER BY`, `FETCH FIRST N ROWS`
- **Subida de imágenes** desde el panel admin con manejo de archivos PHP
- **Arquitectura separada** entre lógica de negocio (`/php`) y vistas principales

---

## 👩‍💻 Autora

**Melany Arias Guadamuz**

---

## 📄 Licencia

Proyecto desarrollado con fines académicos.
