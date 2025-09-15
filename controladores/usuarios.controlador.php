<?php
// Controlador de Usuarios: login, registro y logout.
// Maneja autenticación con password_hash/password_verify y compatibilidad con crypt.
class ControladorUsuarios
{
    public static function ctrLogin()
    {
        // Procesa el formulario de login si viene por POST
        if (isset($_POST["email"])) {
            $email = trim($_POST["email"]);
            $password = (string)($_POST["password"] ?? "");
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo '<div class="alert alert-danger mt-2">Email inválido</div>';
                return;
            }
            $tabla = "usuarios";
            $item = "email"; $valor = $email;
            $user = ModeloUsuarios::mdlMostrarUsuario($tabla, $item, $valor);
            if ($user && (password_verify($password, $user["password"]) || hash_equals($user["password"], crypt($password, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$')))) {
                if ((int)$user["estado"] === 1) {
                    $_SESSION["login"] = "ok";
                    $_SESSION["uid"] = $user["id"];
                    $_SESSION["nombre"] = $user["nombre"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["rol"] = $user["rol"];
                    echo '<script>window.location = "inicio";</script>';
                } else {
                    echo '<div class="alert alert-warning mt-2">Usuario inactivo</div>';
                }
            } else {
                echo '<div class="alert alert-danger mt-2">Credenciales incorrectas</div>';
            }
        }
    }

    public static function ctrRegistrar()
    {
        // Registra un usuario con rol cliente y contraseña hasheada
        if (isset($_POST["reg_nombre"])) {
            $nombre = trim($_POST["reg_nombre"]);
            $email = trim($_POST["reg_email"]);
            $password = (string)($_POST["reg_password"] ?? "");
            if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
                echo '<div class="alert alert-danger mt-2">Datos inválidos</div>';
                return;
            }
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $datos = [
                "nombre" => $nombre,
                "email" => $email,
                "password" => $hash,
                "rol" => "cliente",
                "estado" => 1,
            ];
            $resp = ModeloUsuarios::mdlCrearUsuario("usuarios", $datos);
            if ($resp === "ok") {
                echo '<div class="alert alert-success mt-2">Registro exitoso. Inicia sesión.</div>';
            } else {
                echo '<div class="alert alert-danger mt-2">No se pudo registrar</div>';
            }
        }
    }

    public static function ctrLogout()
    {
        // Cierra sesión y redirige a inicio
        session_destroy();
        echo '<script>window.location = "inicio";</script>';
    }
}
