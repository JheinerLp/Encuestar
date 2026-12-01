<?php
/**
 * Módulo de Autenticación - Login de Usuarios
 * Requerimiento 1: Validación de perfiles: administrador, ventanilla, encuestador, calidad, enrutador
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';

if (isAuthenticated()) {
    redirect('index.php');
}

$error = null;
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Por favor ingrese su usuario institucional y contraseña.';
    } else {
        $user = authenticateUser($username, $password);
        if ($user) {
            loginSession($user);
            setFlash('success', 'Bienvenido al sistema SIRCE, ' . htmlspecialchars($user['nombre_completo']) . ' (' . htmlspecialchars(strtoupper($user['rol'])) . ').');
            redirect('index.php');
        } else {
            $error = 'Credenciales no válidas o usuario inactivo. Verifique su usuario y contraseña institucional.';
        }
    }
}

$pageTitle = 'Ingreso al Sistema';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center my-4">
    <div class="col-md-9 col-lg-7 col-xl-6">

        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-white p-3 rounded-circle shadow-sm mb-2" style="width: 70px; height: 70px;">
                <i class="bi bi-shield-lock text-primary fs-1"></i>
            </div>
            <h3 class="fw-bold text-navy mb-1" style="color: #0e2a47;">Acceso al Sistema SIRCE</h3>
            <p class="text-muted small">Alcaldía de Santiago de Cali &bull; Control y Levantamiento de Encuestas</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div><?= e($error) ?></div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <form method="POST" action="login.php" autocomplete="off">
                    <div class="mb-3">
                        <label for="username" class="form-label">Usuario Institucional</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="username" name="username" value="<?= e($username) ?>" placeholder="Ej: admin, ventanilla1, enrutador1" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña de acceso" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" style="background-color: #0e2a47; border-color: #0e2a47;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar al Sistema
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
