<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Configuración de conexión a la base de datos
$servername = "localhost";
$username = "root";          // Cambia aquí si usas otro usuario
$password = "";    // Cambia aquí con la contraseña correcta
$dbname = "clinic_control";

$message = ""; // Mensaje para mostrar en el formulario

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar formulario al enviarse
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recuperar y limpiar datos recibidos
    $firstName = trim($conn->real_escape_string($_POST['name'] ?? ''));
    $lastName = trim($conn->real_escape_string($_POST['lname'] ?? ''));
    $email = trim($conn->real_escape_string($_POST['email'] ?? ''));
    $passwordPlain = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    // Validar campos obligatorios
    if ($firstName === '' || $lastName === '' || $email === '' || $passwordPlain === '' || $role === '') {
        $message = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "El correo electrónico no es válido.";
    } else {
        // Verificar si email ya existe
        $query = "SELECT user_id FROM users WHERE email = '$email' LIMIT 1";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $message = "El correo ya está registrado.";
        } else {
            // Hashear contraseña con bcrypt
            $passwordHash = password_hash($passwordPlain, PASSWORD_BCRYPT);

            // Insertar usuario
            $sql = "INSERT INTO users (email, password_hash, role, is_active) VALUES ('$email', '$passwordHash', '$role', TRUE)";

            if ($conn->query($sql) === TRUE) {
                $userId = $conn->insert_id;

                // Crear registros adicionales según rol
                if ($role === 'patient') {
                    $conn->query("INSERT INTO patients (user_id, first_name, last_name, date_of_birth, gender, phone) VALUES ($userId, '$firstName', '$lastName', '2000-01-01', 'other', '')");
                } elseif ($role === 'doctor') {
                    $conn->query("INSERT INTO doctors (user_id, first_name, last_name, specialty, license_number, phone) VALUES ($userId, '$firstName', '$lastName', '', '', '')");
                }

                $message = "Registro exitoso. Ahora puedes <a href='login.html'>iniciar sesión</a>.";
            } else {
                $message = "Error al registrar: " . $conn->error;
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Registro | Clinic Control</title>
<link rel="stylesheet" href="css/style.css" />
</head>
<body>
<div>
    <img class="photo" src="img/CCIMG.jpeg" alt="Clinic Control logo" />
</div>
<section class="login-container">
    <div class="login-box">
        <h1>Sign up</h1>
        <?php if (!empty($message)): ?>
            <div class="alert" style="color: red; margin-bottom: 15px;">
                <?= $message ?>
            </div>
        <?php endif; ?>
        <form id="registerForm" method="POST" action="register.php">
            <input type="text" id="name" name="name" placeholder="Name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />
            <input type="text" id="lname" name="lname" placeholder="Last Name" required value="<?= htmlspecialchars($_POST['lname'] ?? '') ?>" />
            <input type="email" id="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
            <input type="password" id="password" name="password" placeholder="Password" required />
            <select id="role" name="role" required>
                <option value="" disabled <?= empty($_POST['role']) ? 'selected' : '' ?>>Role</option>
                <option value="patient" <?= (($_POST['role'] ?? '') === 'patient') ? 'selected' : '' ?>>Patient</option>
                <option value="doctor" <?= (($_POST['role'] ?? '') === 'doctor') ? 'selected' : '' ?>>Doctor</option>
                <option value="admin" <?= (($_POST['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
            </select>
            <button class="btn" type="submit">Create account</button>
        </form>
        <div class="links">
            <a href="login.html">Already have an account? Log in</a>
        </div>
    </div>
</section>
<button class="info-button" title="info" aria-label="info">?</button>
</body>
</html>
