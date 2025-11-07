<?php
// Iniciar la sesión al principio de todo.
session_start();
// Validar que la petición sea de tipo POST
 if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
     header('Location: ../public/index.php');
     exit();
}
// Validar que los campos no estén vacíos
if (empty($_POST['usu']) || empty($_POST['pass'])) {
    header('Location: ../public/index.php?error=empty_fields');
    exit();
}

try {
    $conexion = new Conexion();
    $loginNombre = $_POST["usu"];
    $loginPassword = $_POST["pass"];

    // 1. Seleccionar solo los campos necesarios de la tabla correcta ('usuarios')
    $sql = "SELECT id_usuario, usuario, contrasena, rol_id FROM usuarios WHERE usuario = :loginNombre LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":loginNombre", $loginNombre, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    // 2. Verificar si el usuario existe y la contraseña es correcta
    if ($user && password_verify($loginPassword, $user['contrasena'])) {
        // 3. Regenerar el ID de sesión para prevenir ataques de "session fixation"
        session_regenerate_id(true);

        // 4. Guardar solo la información ESENCIAL y NO SENSIBLE en la sesión
        $_SESSION['user_id'] = $user['id_usuario'];
        $_SESSION['username'] = $user['usuario'];
        $_SESSION['role_id'] = $user['rol_id'];

        header("Location: ../app/index.php");
        exit();
    }

    header('Location: ../public/index.php?error=invalid_credentials');
    exit();

} catch (PDOException $e) {
    header('Location: ../public/index.php?error=db_error');
    exit();
}