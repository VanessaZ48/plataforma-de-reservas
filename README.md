# Plataforma de Reservas - Barbería/Spa/Peluquería

Un sistema para gestionar reservas de negocios como barberías, spas y peluquerías.

**Desarrollado con:** Laravel 10 | Bootstrap 5 | MySQL | Chart.js

---

##  Características

### Para Clientes
- Registro e inicio de sesión seguro
- Crear, ver y cancelar reservas
- Ver horarios disponibles en tiempo real
- Historial de reservas completadas
- Dashboard personalizado con estadísticas

### Para Administradores
- Dashboard con estadísticas generales
- Crear, editar y eliminar servicios
- Gestión completa de reservas
- Cambiar estado de reservas (pendiente, confirmada, completada, cancelada)
- Gráficos de reservas mensuales
- Identificación de servicios más solicitados



## Instalación

### Paso 1: Clonar o Descargar el Proyecto

```bash
# Si usas Git:
git clone https://github.com/VanessaZ48/plataforma-de-reservas

cd plataforma-reservas

# O descarga el archivo ZIP y extrae en:
# C:\xampp\htdocs\plataforma-reservas
```

### Paso 2: Instalar Dependencias

```bash
# Instalar dependencias de PHP
composer install

# (Opcional) Instalar dependencias de JavaScript
npm install
npm run build
```

### Paso 3: Configurar el Archivo .env

```bash
# Copiar el archivo de ejemplo
cp .env.example .env

# O en Windows:
copy .env.example .env
```

Edita el archivo `.env` y configura:

```env
APP_NAME="Plataforma de Reservas"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/plataforma-reservas

# Base de Datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reservas_db
DB_USERNAME=root
DB_PASSWORD=
```

### Paso 4: Generar Clave de Aplicación

```bash
php artisan key:generate
```

### Paso 5: Crear la Base de Datos

```bash
# Opción 1: Usando phpMyAdmin
# 1. Abre http://localhost/phpmyadmin
# 2. Haz clic en "Nuevo" en la izquierda
# 3. Crea una base de datos llamada "reservas_db"

# Opción 2: Usando línea de comandos MySQL
mysql -u root -p
CREATE DATABASE reservas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Paso 6: Ejecutar Migraciones

```bash
# Crear las tablas en la base de datos
php artisan migrate

# (Opcional) Poblar la BD con datos de prueba
php artisan db:seed
```

---

## Ejecutar la Aplicación

### Opción 1: Servidor de Desarrollo de Laravel (Recomendado)

```bash
# Iniciar el servidor en http://localhost:8000
php artisan serve

# El servidor se ejecutará en http://127.0.0.1:8000
```

### Opción 2: Usar XAMPP

1. Coloca la carpeta del proyecto en `C:\xampp\htdocs\`
2. Inicia Apache desde el Panel de Control de XAMPP
3. Accede a `http://localhost/plataforma-reservas/public`

### Opción 3: Usar WAMP/LAMP

Similar a XAMPP, coloca en `www` o `htdocs` según tu instalación.

---

## Datos de Prueba

Después de ejecutar `php artisan db:seed`, puedes acceder con:

### Administrador
```
Email: admin@reservas.local
Contraseña: password123
```

### Usuarios de Prueba
Se crean 10 usuarios automáticamente con:
```
Contraseña: password123
```

Puedes cambiar estos datos editando `database/seeders/DatabaseSeeder.php`



## Base de Datos

### Tablas Principales

#### `users`
Almacena información de usuarios y administradores.

```sql
- id: ID único
- name: Nombre completo
- email: Correo electrónico único
- phone: Teléfono
- password: Contraseña encriptada
- role: 'user' o 'admin'
```

#### `services`
Servicios que ofrece el negocio.

```sql
- id: ID único
- name: Nombre del servicio
- description: Descripción
- price: Precio
- duration_minutes: Duración en minutos
- is_active: Disponible (true/false)
```

#### `reservations`
Reservas realizadas por clientes.

```sql
- id: ID único
- user_id: Cliente
- service_id: Servicio
- reservation_date: Fecha
- start_time: Hora inicio
- end_time: Hora fin
- price: Precio registrado
- status: 'pending', 'confirmed', 'completed', 'cancelled'
- notes: Notas adicionales
```

#### `schedules`
Horarios de atención del negocio.

```sql
- id: ID único
- day_of_week: 0-6 (Domingo a Sábado)
- start_time: Hora apertura
- end_time: Hora cierre
- is_available: Abierto (true/false)
```

