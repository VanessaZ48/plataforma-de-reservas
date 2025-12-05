# 🗓️ Plataforma de Reservas - Barbería/Spa/Peluquería

Un sistema profesional y moderno de gestión de reservas para negocios locales como barberías, spas y peluquerías.

**Desarrollado con:** Laravel 10 | Bootstrap 5 | MySQL | Chart.js

---

## ✨ Características

### Para Clientes
- ✅ Registro e inicio de sesión seguro
- ✅ Crear, ver y cancelar reservas
- ✅ Ver horarios disponibles en tiempo real
- ✅ Historial de reservas completadas
- ✅ Dashboard personalizado con estadísticas

### Para Administradores
- ✅ Dashboard con estadísticas generales
- ✅ Crear, editar y eliminar servicios
- ✅ Gestión completa de reservas
- ✅ Cambiar estado de reservas (pendiente, confirmada, completada, cancelada)
- ✅ Gráficos de reservas mensuales
- ✅ Identificación de servicios más solicitados

### Generales
- ✅ Diseño responsivo (Mobile-first)
- ✅ Interfaz moderna con Bootstrap 5
- ✅ Validaciones en cliente y servidor
- ✅ Sistema de roles (usuario/admin)
- ✅ Middleware de autenticación y autorización
- ✅ Código limpio y documentado

---

## 📋 Requisitos Previos

Antes de instalar, asegúrate de tener:

- **PHP** >= 8.1
- **Composer** (https://getcomposer.org/)
- **MySQL** >= 5.7 o compatible
- **Node.js** y npm (opcional, para compilar assets)
- **Git** (para versionamiento)

---

## 🚀 Instalación

### Paso 1: Clonar o Descargar el Proyecto

```bash
# Si usas Git:
git clone https://github.com/tuusuario/plataforma-reservas.git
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

## ▶️ Ejecutar la Aplicación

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

## 🔐 Datos de Prueba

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

---

## 📁 Estructura del Proyecto

```
plataforma-reservas/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Controladores (lógica de la app)
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ServiceController.php
│   │   │   └── ReservationController.php
│   │   └── Middleware/         # Middlewares de autenticación
│   │       ├── AdminOnly.php
│   │       └── RedirectIfAuthenticated.php
│   └── Models/                 # Modelos (interacción BD)
│       ├── User.php
│       ├── Service.php
│       ├── Reservation.php
│       └── Schedule.php
├── database/
│   ├── migrations/             # Migraciones (estructura BD)
│   ├── seeders/                # Seeders (datos iniciales)
│   └── factories/              # Factories (datos de prueba)
├── resources/
│   └── views/                  # Vistas Blade
│       ├── layouts/
│       ├── auth/               # Login/Registro
│       ├── dashboard/          # Dashboards
│       ├── admin/              # Vistas admin
│       └── user/               # Vistas usuario
├── routes/
│   ├── web.php                 # Rutas de la aplicación
│   └── api.php                 # Rutas API (si aplica)
├── public/
│   ├── css/
│   │   └── style.css          # Estilos personalizados
│   └── js/
│       └── main.js            # JavaScript personalizado
├── config/
│   ├── app.php                # Configuración general
│   ├── database.php           # Configuración BD
│   └── ...
├── .env.example               # Ejemplo de variables de entorno
└── composer.json              # Dependencias de PHP
```

---

## 🗄️ Base de Datos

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

---

## 🔧 Configuración Avanzada

### Cambiar Zona Horaria

Edita `config/app.php`:

```php
'timezone' => 'America/Mexico_City', // Cambia según tu región
```

Zonas horarias comunes:
- `America/Mexico_City` - México
- `America/Argentina/Buenos_Aires` - Argentina
- `America/Bogota` - Colombia
- `America/Lima` - Perú
- `Europe/Madrid` - España

### Cambiar Idioma

Edita `config/app.php`:

```php
'locale' => 'es', // Español
'fallback_locale' => 'es',
'faker_locale' => 'es_ES',
```

### Configurar Correo Electrónico

Edita `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=tuusuario
MAIL_PASSWORD=tucontraseña
MAIL_ENCRYPTION=tls
```

---

## 📝 Comandos Útiles

```bash
# Ver estado de la aplicación
php artisan tinker

# Crear un nuevo controlador
php artisan make:controller NombreController

# Crear un nuevo modelo
php artisan make:model NombreModel

# Crear una nueva migración
php artisan make:migration create_table_name

# Revertir última migración
php artisan migrate:rollback

# Resetear y re-ejecutar migraciones
php artisan migrate:fresh
php artisan migrate:fresh --seed

# Limpiar cachés
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Ver rutas registradas
php artisan route:list

# Abrir consola interactiva
php artisan tinker
```

---

## 🐛 Solución de Problemas

### Error: "SQLSTATE[HY000] [2002]"
**Problema:** No se puede conectar a la base de datos.

**Solución:**
1. Verifica que MySQL está corriendo
2. Verifica credenciales en `.env`
3. Asegúrate de que la BD existe: `CREATE DATABASE reservas_db;`

### Error: "Class 'App\Models\User' not found"
**Problema:** Los modelos no se cargan correctamente.

**Solución:**
```bash
composer dump-autoload
```

### Error: "No application encryption key has been specified"
**Problema:** Falta la clave de encriptación.

**Solución:**
```bash
php artisan key:generate
```

### Error: "Target class controller does not exist"
**Problema:** Controlador no encontrado.

**Solución:**
```bash
composer dump-autoload
php artisan route:clear
php artisan cache:clear
```

### Página en blanco o 500 error
**Solución:**
1. Verifica `storage/logs/laravel.log`
2. Activa debug en `.env`: `APP_DEBUG=true`
3. Ejecuta: `php artisan config:clear`

---

## 🚢 Desplegar a Producción

### Preparativos

1. **Cambiar a entorno producción** en `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

2. **Generar clave** (si no existe):
```bash
php artisan key:generate
```

3. **Compilar assets**:
```bash
npm run build
```

4. **Caché de configuración**:
```bash
php artisan config:cache
php artisan route:cache
```

5. **Permisos de carpeta storage**:
```bash
chmod -R 775 storage bootstrap/cache
```

### Plataformas Recomendadas

- **Heroku** - PaaS gratuito
- **DigitalOcean** - VPS económico
- **Vercel** - Hosting estático
- **AWS** - Escalabilidad
- **Railway** - Modern PaaS

---

## 📚 Documentación Oficial

- [Laravel](https://laravel.com/docs)
- [Bootstrap 5](https://getbootstrap.com/docs/5.0/)
- [Chart.js](https://www.chartjs.org/)
- [MySQL](https://dev.mysql.com/doc/)

---

## 🤝 Contribuciones

¡Las contribuciones son bienvenidas! Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

---

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver archivo `LICENSE` para más detalles.

---

## 👨‍💻 Desarrollado por

**Junior Developer** 
Plataforma de Reservas v1.0
Año: 2024

---

## 📞 Soporte

¿Tienes problemas? Opciones disponibles:

- 📧 Email: soporte@reservas.local
- 🐛 Issues en GitHub
- 💬 Contacto directo

---

## 🎯 Roadmap Futuro

- [ ] Notificaciones por email/SMS
- [ ] Integración con pasarela de pago
- [ ] Sistema de evaluaciones/reseñas
- [ ] Recordatorios de reservas
- [ ] Descuentos y códigos promocionales
- [ ] Exportar reportes en PDF
- [ ] App móvil (React Native)
- [ ] Integración con Google Calendar
- [ ] Sistema de empleados/especialistas
- [ ] Disponibilidad por empleado

---

**¡Gracias por usar Plataforma de Reservas! 🎉**
