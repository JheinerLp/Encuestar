<?php
/**
 * Suite de Pruebas de Integración - SIRCE Cali
 * Verifica cumplimiento estructural y funcional de los 9 requerimientos del proyecto.
 * Uso: php tests/test_integracion.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/cali_geodata.php';
require_once __DIR__ . '/../includes/auth.php';

$passed = 0;
$failed = 0;

function assertTrue(bool $cond, string $label): void {
    global $passed, $failed;
    if ($cond) {
        echo "[PASS] $label\n";
        $passed++;
    } else {
        echo "[FAIL] $label\n";
        $failed++;
    }
}

echo "=== PRUEBAS DE INTEGRACION SIRCE CALI ===\n";

// 1. Conexión y 8 tablas 3FN
$pdo = getDBConnection();
$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
$expectedTables = [
    'puntos_atencion', 'usuarios', 'solicitudes', 'hojas_ruta',
    'hoja_ruta_items', 'encuestas', 'revisiones_calidad', 'bitacora_eventos'
];
foreach ($expectedTables as $t) {
    assertTrue(in_array($t, $tables, true), "Tabla '$t' existe en encuesta_db");
}

// 2. Req 1: Autenticación de los 5 perfiles obligatorios
$creds = [
    ['admin', 'admin123', 'administrador'],
    ['ventanilla1', 'ventanilla123', 'ventanilla'],
    ['enrutador1', 'enrutador123', 'enrutador'],
    ['encuestador1', 'encuestador123', 'encuestador'],
    ['calidad1', 'calidad123', 'calidad'],
];
foreach ($creds as [$user, $pass, $rol]) {
    $u = authenticateUser($user, $pass);
    assertTrue($u !== null && $u['rol'] === $rol, "Login BCRYPT válido para perfil '$rol' ($user)");
}
assertTrue(authenticateUser('admin', 'clave_incorrecta') === null, 'Rechazo de contraseña incorrecta');

// 3. Req 2: División sectorial de Cali (22 comunas + 15 corregimientos)
assertTrue(count(CALI_COMUNAS_BARRIOS) === 22, 'Catálogo oficial contiene las 22 comunas de Cali');
assertTrue(count(CALI_CORREGIMIENTOS) === 15, 'Catálogo oficial contiene los 15 corregimientos rurales de Cali');
assertTrue(count(CALI_PUNTOS_ESTATICOS) === 8, 'Catálogo geográfico contiene los 8 puntos de atención estáticos');

// 4. Req 5: 8 puntos de atención estáticos (1, 6, 7, 13, 14, 20, 21 y 17 principal)
$puntos = $pdo->query('SELECT comuna, es_principal FROM puntos_atencion WHERE activo = 1')->fetchAll();
$comunasPuntos = array_map(static fn($r) => (int)$r['comuna'], $puntos);
sort($comunasPuntos);
assertTrue($comunasPuntos === [1, 6, 7, 13, 14, 17, 20, 21], 'Existen los 8 puntos estáticos en comunas 1,6,7,13,14,17,20,21');
$principal = array_filter($puntos, static fn($r) => (int)$r['es_principal'] === 1 && (int)$r['comuna'] === 17);
assertTrue(count($principal) === 1, 'Comuna 17 está configurada como Oficina Principal');

// 5. Req 6 y 7: Hojas de ruta y flujo de estados
$hrCount = (int)$pdo->query('SELECT COUNT(*) FROM hojas_ruta')->fetchColumn();
assertTrue($hrCount >= 1, 'Existe al menos una hoja de ruta registrada');
$encCount = (int)$pdo->query('SELECT COUNT(*) FROM encuestas')->fetchColumn();
assertTrue($encCount >= 1, 'Existe al menos una encuesta diligenciada en campo');
$revCount = (int)$pdo->query('SELECT COUNT(*) FROM revisiones_calidad')->fetchColumn();
assertTrue($revCount >= 1, 'Existe al menos un dictamen de calidad (Apto/No Apto)');

// 6. Documentos PDF oficiales Entrega 1 y Entrega 2
assertTrue(file_exists(__DIR__ . '/../docs/INFORME_ENTREGA_1_SIRCE_CALI.pdf'), 'Existe PDF oficial Entrega 1');
assertTrue(file_exists(__DIR__ . '/../docs/INFORME_ENTREGA_2_SIRCE_CALI.pdf'), 'Existe PDF oficial Entrega 2');

echo "-----------------------------------------\n";
echo "RESULTADO: $passed aprobadas, $failed fallidas.\n";

exit($failed > 0 ? 1 : 0);
