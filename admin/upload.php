<?php
/**
 * upload.php — Salesiano Valparaíso
 * Recibe archivos del panel de administración y los guarda en /uploads/
 * 
 * IMPORTANTE: Cambia $TOKEN_CORRECTO por la misma contraseña del admin/index.html
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: same-origin');

// ──────────────────────────────────────────────
// CONFIGURACIÓN — edita sólo esta sección
// ──────────────────────────────────────────────
$TOKEN_CORRECTO = 'salesiano2026'; // debe coincidir con CLAVE en admin/index.html
$MAX_BYTES      = 20 * 1024 * 1024; // 20 MB máximo por archivo
// ──────────────────────────────────────────────

function responder($ok, $msg) {
    echo json_encode(['ok' => $ok, 'msg' => $msg]);
    exit;
}

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método no permitido');
}

// Verificar token
$token = $_POST['token'] ?? '';
if ($token !== $TOKEN_CORRECTO) {
    http_response_code(403);
    responder(false, 'No autorizado');
}

$tipo = $_POST['tipo'] ?? '';
if (!in_array($tipo, ['excel', 'info', 'reglamento'])) {
    responder(false, 'Tipo de archivo no válido');
}

// Verificar que llegó un archivo
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    $err = $_FILES['file']['error'] ?? -1;
    responder(false, 'Error al recibir el archivo (código ' . $err . ')');
}

$file = $_FILES['file'];

// Verificar tamaño
if ($file['size'] > $MAX_BYTES) {
    responder(false, 'El archivo supera el límite de 20 MB');
}

// Determinar destino y extensiones permitidas
$baseDir = dirname(__DIR__); // raíz del sitio (un nivel arriba de /admin/)

switch ($tipo) {
    case 'excel':
        $destino     = $baseDir . '/uploads/excel/pagos.xlsx';
        $extPermit   = ['xlsx', 'xls'];
        $mimePermit  = [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-excel',
            'application/octet-stream',
        ];
        break;
    case 'info':
        $destino    = $baseDir . '/uploads/pdfs/info-general.pdf';
        $extPermit  = ['pdf'];
        $mimePermit = ['application/pdf'];
        break;
    case 'reglamento':
        $destino    = $baseDir . '/uploads/pdfs/reglamento.pdf';
        $extPermit  = ['pdf'];
        $mimePermit = ['application/pdf'];
        break;
}

// Verificar extensión real del archivo subido
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $extPermit)) {
    responder(false, 'Extensión no permitida: .' . $ext);
}

// Verificar MIME (doble check de seguridad)
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeReal = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

// Para Excel a veces el MIME varía según el OS — sólo forzamos check en PDF
if ($tipo !== 'excel' && !in_array($mimeReal, $mimePermit)) {
    responder(false, 'El archivo no es un PDF válido');
}

// Crear carpetas si no existen
$dir = dirname($destino);
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

// Mover archivo al destino final (sobreescribe el anterior)
if (!move_uploaded_file($file['tmp_name'], $destino)) {
    responder(false, 'No se pudo guardar el archivo en el servidor. Verifica permisos de la carpeta.');
}

responder(true, 'Archivo guardado correctamente');
?>
