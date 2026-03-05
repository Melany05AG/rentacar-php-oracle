# 🚗 RentaCar — Sistema de Reservas de Vehículos

Sistema web completo para la gestión de una empresa de alquiler de vehículos, desarrollado con PHP y Oracle Database.

## 📋 Descripción

Plataforma con dos roles diferenciados:

**Cliente:**
- Registro e inicio de sesión
- Catálogo de vehículos disponibles con precios e imágenes
- Creación y seguimiento de reservas
- Historial de reservas

**Administrador:**
- Gestión completa de vehículos (CRUD) con subida de imágenes
- Revisión y aprobación/rechazo de reservas pendientes
- Gestión de clientes
- Reportes del sistema

## 🛠️ Tecnologías

- **Backend:** PHP 8, Oracle Database XE (OCI8)
- **Frontend:** Bootstrap 5, HTML5, CSS3
- **Base de datos:** Oracle con procedimientos almacenados

## ⚙️ Requisitos

- PHP 8.x con extensión OCI8
- Oracle Database XE
- Servidor web Apache (XAMPP recomendado)

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/rentacar-php-oracle.git
cd rentacar-php-oracle
```

### 2. Configurar la conexión a la base de datos

Copiá el archivo de ejemplo y editá tus credenciales:

```bash

Luego abrí `php/db.php` y reemplazá con tus datos:

```php
$conn = oci_connect('TU_USUARIO', 'TU_PASSWORD', 'localhost/XE');
```

> ⚠️ **Nunca subas `db.php` con credenciales reales a GitHub.**

### 3. Crear el esquema en Oracle

Ejecutá el siguiente SQL en tu instancia de Oracle XE:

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

-- Tabla de clientes
CREATE TABLE CLIENTE (
    ID_CLIENTE  NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    NOMBRE      VARCHAR2(100) NOT NULL,
    CORREO      VARCHAR2(150) NOT NULL UNIQUE,
    TELEFONO    VARCHAR2(20),
    PASSWORD    VARCHAR2(255) NOT NULL
);

-- Tabla de reservas
CREATE TABLE RESERVA (
    ID_RESERVA    NUMBER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    ID_CLIENTE    NUMBER        NOT NULL REFERENCES CLIENTE(ID_CLIENTE),
    ID_VEHICULO   NUMBER        NOT NULL REFERENCES VEHICULO(ID_VEHICULO),
    FECHA_INICIO  DATE          NOT NULL,
    FECHA_FIN     DATE          NOT NULL,
    ESTADO        VARCHAR2(20)  DEFAULT 'PENDIENTE'
);
```

### 4. Iniciar el servidor

```bash
# Con XAMPP: iniciar Apache y asegurarse de que Oracle XE está corriendo
# Luego abrir en el navegador:
# http://localhost/rentacar-php-oracle
```

## 📁 Estructura del proyecto

```
RentaCar/
├── index.php                    # Página principal / catálogo público
├── login.php                    # Inicio de sesión
├── registro.php                 # Registro de nuevos clientes
├── admin.php                    # Panel del administrador
├── cliente.php                  # Panel del cliente
├── css/
│   └── style.css                # Estilos globales
├── img_portada/                 # Imágenes de la página principal
└── php/
    ├── db.example.php           # ✅ Plantilla de conexión (subir esto)
    ├── db.php                   # ❌ Credenciales reales (NO subir)
    ├── vehiculos.php            # CRUD de vehículos
    ├── clientes.php             # Gestión de clientes
    ├── reservas.php             # Gestión de reservas (cliente)
    ├── reservasPendientes.php   # Aprobación de reservas (admin)
    ├── historialReservas.php    # Historial completo
    ├── reportes.php             # Reportes del sistema
    ├── login.php                # Lógica de autenticación
    ├── logout.php               # Cierre de sesión
    ├── procesarReserva.php      # Procesamiento de reservas
    ├── procesarEstado.php       # Cambio de estado de reservas
    ├── editarVehiculo.php       # Edición de vehículos
    ├── editarCliente.php        # Edición de clientes
    ├── actualizarVehiculo.php   # Actualización de vehículos
    ├── actualizarCliente.php    # Actualización de clientes
    ├── eliminarCliente.php      # Eliminación de clientes
    ├── registroAdministrador.php
    ├── registroCliente.php
    └── img_vehiculos/           # Imágenes de los vehículos
```

## 👥 Autora
- Melany Arias Guadamuz

## 📄 Licencia

Este proyecto fue desarrollado con fines académicos.
