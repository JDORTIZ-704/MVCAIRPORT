Sistema de Aerolínea (MVC en PHP)

Introducción
- Este proyecto implementa un sistema de aerolínea con roles Admin y Cliente.
- Permite gestionar aeropuertos, aviones y vuelos (Admin), buscar vuelos y crear/cancelar reservas (Cliente/Admin), y exportar reservas a Excel.

Tecnologías usadas
- Backend: PHP 7/8 sobre Apache (XAMPP), MySQL vía PDO (archivo de conexión: modelos/conexion.php).
- Arquitectura: MVC ligero.
  - Controladores: carpeta "controladores/"
  - Modelos: carpeta "modelos/"
  - Vistas (módulos): carpeta "vistas/modulos/"
  - Enrutado: .htaccess → index.php?ruta=...
- Frontend: plantilla de administración basada en Bootstrap 4 + jQuery.
  - Plugins principales utilizados: SweetAlert para mensajes, (opcional) DataTables.

Módulos principales
- Admin: Aeropuertos, Aviones, Vuelos, Reservas (con botón para cancelar todas las reservas de un vuelo), Reportes (resumen y exportación a Excel).
- Cliente: Buscar vuelos (lista por defecto todos los programados y con cupos) y Mis reservas.

Instalación rápida
1) Base de datos:
   - Importa "database/seeds.sql" en MySQL (crea tablas y datos de ejemplo).
   - Ajusta credenciales en "modelos/conexion.php" si no usas root/localhost.
2) Acceso:
   - Puedes registrarte desde la pantalla de login (rol cliente por defecto).
   - Para crear un admin, usa el método de "hash.php" (ver más abajo) e inserta el usuario con rol 'admin'.
3) Rutas:
   - Admin: aeropuertos, aviones, vuelos, reservas, reportes, salir.
   - Cliente: buscar, reservas (mis reservas), salir.

Seguridad y decisiones
- Autenticación: contraseñas con password_hash/password_verify (y compatibilidad con crypt heredado para facilitar pruebas).
- Integridad: claves foráneas con ON DELETE RESTRICT para vuelos→aeropuertos/aviones y reservas→vuelos (requiere cancelar reservas antes de eliminar vuelos). Usuarios→reservas y reservas→pasajeros con ON DELETE CASCADE.
- Transacciones: cancelación de reservas repone cupos de forma atómica.

Uso de hash.php para crear el usuario Admin
- Propósito: generar el hash de la contraseña para insertar un admin en la tabla "usuarios".
- Pasos:
  1) Crea un archivo "hash.php" en la raíz del proyecto con:
     <?php echo password_hash('Admin123*', PASSWORD_BCRYPT); ?>
  2) Abre en el navegador: http://localhost/backendmvc/hash.php y copia el hash mostrado.
  3) Inserta el admin en MySQL (reemplaza <HASH> por el valor copiado):
     INSERT INTO usuarios (nombre,email,password,rol,estado)
     VALUES ('Admin','admin@example.com','<HASH>','admin',1);
