<?php
require_once '../config/session_check.php';
require_once '../config/db.php';

requireLogin();

$db  = getDB();
$uid = $_SESSION['usuario_id'];
$id  = (int)($_GET['id'] ?? 0);

// Solo puede ver sus propios tiquetes
$stmt = $db->prepare("
    SELECT t.*, r.origen, r.destino, r.codigo AS codigo_ruta, r.horario,
           u.nombre, u.apellidos, u.pasaporte, u.nacionalidad
    FROM tiquetes t
    JOIN rutas r ON t.ruta_id = r.id
    JOIN usuarios u ON t.usuario_id = u.id
    WHERE t.id = ? AND t.usuario_id = ?
");
$stmt->bind_param('ii', $id, $uid);
$stmt->execute();
$t = $stmt->get_result()->fetch_assoc();

if (!$t) {
    die('Tiquete no encontrado.');
}

$fpdfPath = '../vendor/fpdf/fpdf.php';
$useFPDF  = file_exists($fpdfPath);

if ($useFPDF) {
    require_once $fpdfPath;
}

if ($useFPDF) {
    // Generar con FPDF
    class PDF extends FPDF {
        function Header() {
            $this->SetFillColor(230, 51, 18);
            $this->Rect(0, 0, 210, 35, 'F');
            $this->SetTextColor(255, 255, 255);
            $this->SetFont('Arial', 'B', 22);
            $this->SetXY(0, 8);
            $this->Cell(210, 10, 'BusTrails Centroamerica', 0, 1, 'C');
            $this->SetFont('Arial', '', 11);
            $this->Cell(210, 8, 'Comprobante Electronico de Pasaje', 0, 1, 'C');
            $this->SetTextColor(0, 0, 0);
            $this->Ln(10);
        }
        function Footer() {
            $this->SetY(-20);
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(120,120,120);
            $this->Cell(0, 10, 'BusTrails CA | info@bustrails.com | Alajuela, Costa Rica', 0, 0, 'C');
        }
    }

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true, 20);

    // Código del tiquete (caja destacada)
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->SetFillColor(255, 245, 243);
    $pdf->SetDrawColor(230, 51, 18);
    $pdf->SetTextColor(230, 51, 18);
    $pdf->Rect(15, $pdf->GetY(), 180, 18, 'DF');
    $pdf->SetXY(15, $pdf->GetY() + 4);
    $pdf->Cell(180, 10, 'Codigo del Tiquete: ' . $t['codigo_tiquete'], 0, 1, 'C');
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(5);

    // Sección: Información del pasaje
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetFillColor(245, 166, 35);
    $pdf->Cell(180, 9, '  Detalles del Pasaje', 0, 1, 'L', true);
    $pdf->Ln(3);

    $datos = [
        ['Ruta', $t['codigo_ruta'] . ' — ' . $t['origen'] . ' > ' . $t['destino']],
        ['Fecha de Viaje', date('d/m/Y', strtotime($t['fecha_viaje']))],
        ['Hora de Salida', date('g:i A', strtotime($t['horario']))],
        ['Monto Pagado', '$' . number_format($t['monto'], 2) . ' USD'],
    ];

    $pdf->SetFont('Arial', '', 11);
    foreach ($datos as [$label, $val]) {
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(60, 9, $label . ':', 0);
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(120, 9, $val, 0, 1);
    }

    $pdf->Ln(5);

    // Sección: Datos del pasajero
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetFillColor(245, 166, 35);
    $pdf->Cell(180, 9, '  Datos del Pasajero', 0, 1, 'L', true);
    $pdf->Ln(3);

    $pasajero = [
        ['Nombre Completo', $t['nombre'] . ' ' . $t['apellidos']],
        ['Pasaporte', $t['pasaporte']],
        ['Nacionalidad', $t['nacionalidad']],
    ];

    $pdf->SetFont('Arial', '', 11);
    foreach ($pasajero as [$label, $val]) {
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(60, 9, $label . ':', 0);
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(120, 9, $val, 0, 1);
    }

    $pdf->Ln(8);

    // Nota importante
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->SetTextColor(120, 120, 120);
    $pdf->MultiCell(180, 6, 'IMPORTANTE: Presente este comprobante junto con su pasaporte original al abordar el autobus. El codigo del tiquete es unico e intransferible.', 1, 'C');

    // Fecha de emision
    $pdf->Ln(3);
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(0, 8, 'Emitido el: ' . date('d/m/Y H:i:s'), 0, 1, 'R');

    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="tiquete-' . $t['codigo_tiquete'] . '.pdf"');
    $pdf->Output('I', 'tiquete-' . $t['codigo_tiquete'] . '.pdf');

} else {
    // ── Fallback: HTML imprimible como PDF ─────────────────
    // El usuario puede usar Ctrl+P / imprimir como PDF desde el navegador
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tiquete <?= htmlspecialchars($t['codigo_tiquete']) ?></title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: Arial, sans-serif; background:#f4f4f4; display:flex; justify-content:center; padding:2rem; }
  .ticket { width:600px; background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.15); }
  .header { background:#E63312; color:white; padding:1.5rem; text-align:center; }
  .header h1 { font-size:1.6rem; font-weight:800; }
  .header p  { opacity:.85; margin-top:.3rem; }
  .code-box { background:#fff5f3; border:2px solid #E63312; margin:1.5rem; border-radius:8px; padding:1rem; text-align:center; }
  .code-box p { color:#999; font-size:.85rem; margin-bottom:.4rem; }
  .code { font-family: monospace; font-size:1.8rem; font-weight:800; color:#E63312; letter-spacing:2px; }
  .section { margin:0 1.5rem 1.2rem; }
  .section h3 { background:#F5A623; color:white; padding:.5rem .8rem; border-radius:6px; font-size:.95rem; margin-bottom:.8rem; }
  .row { display:flex; gap:.5rem; padding:.35rem 0; border-bottom:1px solid #f0f0f0; font-size:.93rem; }
  .row label { font-weight:700; width:160px; flex-shrink:0; color:#333; }
  .row span  { color:#555; }
  .footer { background:#1A1A2E; color:rgba(255,255,255,.6); text-align:center; padding:1rem; font-size:.82rem; margin-top:1rem; }
  .note { background:#f9f9f9; border-radius:8px; padding:1rem; margin:0 1.5rem 1.5rem; font-size:.83rem; color:#777; text-align:center; border:1px dashed #ddd; }
  .print-btn { display:block; width:calc(100% - 3rem); margin:0 1.5rem 1rem; padding:.7rem; background:#E63312; color:white; border:none; border-radius:8px; font-size:1rem; font-weight:700; cursor:pointer; }
  @media print { .print-btn { display:none; } body { background:white; padding:0; } .ticket { box-shadow:none; border-radius:0; width:100%; } }
</style>
</head>
<body>
<div class="ticket">
  <div class="header">
    <h1>BusTrails Centroamérica</h1>
    <p>Comprobante Electrónico de Pasaje</p>
  </div>

  <div class="code-box">
    <p>Código del Tiquete</p>
    <div class="code"><?= htmlspecialchars($t['codigo_tiquete']) ?></div>
  </div>

  <div class="section">
    <h3>Detalles del Pasaje</h3>
    <div class="row"><label>Ruta:</label><span><?= htmlspecialchars($t['codigo_ruta']) ?> — <?= htmlspecialchars($t['origen']) ?> → <?= htmlspecialchars($t['destino']) ?></span></div>
    <div class="row"><label>Fecha de Viaje:</label><span><?= date('d/m/Y', strtotime($t['fecha_viaje'])) ?></span></div>
    <div class="row"><label>Hora de Salida:</label><span><?= date('g:i A', strtotime($t['horario'])) ?></span></div>
    <div class="row"><label>Monto Pagado:</label><span style="font-weight:700;color:#E63312;">$<?= number_format($t['monto'], 2) ?> USD</span></div>
  </div>

  <div class="section">
    <h3>Datos del Pasajero</h3>
    <div class="row"><label>Nombre:</label><span><?= htmlspecialchars($t['nombre'] . ' ' . $t['apellidos']) ?></span></div>
    <div class="row"><label>Pasaporte:</label><span><?= htmlspecialchars($t['pasaporte']) ?></span></div>
    <div class="row"><label>Nacionalidad:</label><span><?= htmlspecialchars($t['nacionalidad']) ?></span></div>
  </div>

  <div class="note">
    Presentá este comprobante junto con tu pasaporte original al abordar el autobús.<br>
    El código del tiquete es único e intransferible.<br>
    Emitido: <?= date('d/m/Y H:i:s') ?>
  </div>

  <button class="print-btn" onclick="window.print()">Imprimir / Guardar como PDF</button>
  <div class="footer">BusTrails CA | info@bustrails.com | Alajuela, Costa Rica</div>
</div>
</body>
</html>
<?php
}
