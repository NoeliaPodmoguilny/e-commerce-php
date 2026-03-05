<?php
// Activamos el almacenamiento en el buffer
ob_start();
if (strlen(session_id()) < 1) session_start();

if (!isset($_SESSION["nombre"])) {
    echo 'Debe ingresar al sistema correctamente para visualizar el reporte';
    exit;
}

// permiso
if (!isset($_SESSION['compras']) || $_SESSION['compras'] != 1) {
    echo 'No tiene permiso para visualizar el reporte';
    exit;
}

// validamos id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo 'Falta el parámetro id o no es válido';
    exit;
}
$id = (int) $_GET['id'];

// Includes con rutas absolutas relativas al archivo actual
require_once __DIR__ . '/Ingreso.php';            // clase PDF_Invoice (tu template)
require_once __DIR__ . '/../modelos/Ingreso.php'; // modelo de datos
require_once __DIR__ . '/Letras.php';             // clase EnLetras (si está en same folder)

// Datos de la empresa 
$logo = __DIR__ . "/logou.png"; 
$ext_logo = "png";
$empresa = "Tienda USHIO";
$documento = "27302558772";
$direccion = "San Martín 500";
$telefono = "3644887744";
$email = "tienda@ushio.com.ar";

// Obtenemos datos de la cabecera
$ingreso = new Ingreso();
$rsptav = $ingreso->ingresocabecera($id);
if (!$rsptav) {
    echo 'Error al obtener la cabecera del ingreso';
    exit;
}
$regv = $rsptav->fetch_object();
if (!$regv) {
    echo 'No se encontró la cabecera del ingreso solicitado';
    exit;
}

// Instanciamos PDF
$pdf = new PDF_Invoice('P', 'mm', 'A4');
$pdf->AddPage();

// Datos empresa
$pdf->addSociete(
    utf8_decode($empresa),
    $documento . "\n" .
    utf8_decode("Dirección: ") . utf8_decode($direccion) . "\n" .
    utf8_decode("Teléfono: ") . $telefono . "\n" .
    "Email : " . $email,
    $logo,
    $ext_logo
);

// Cabecera factura
$pdf->fact_dev(utf8_decode($regv->tipo_comprobante), "$regv->serie_comprobante-$regv->num_comprobante");
$pdf->temporaire("");
$pdf->addDate($regv->fecha);

// Datos cliente/proveedor
$pdf->addClientAdresse(
    utf8_decode($regv->proveedor),
    "Domicilio: " . utf8_decode($regv->direccion),
    $regv->tipo_documento . ": " . $regv->num_documento,
    "Email: " . $regv->email,
    "Telefono: " . $regv->telefono
);

// Columnas
$cols = array(
    "CODIGO" => 23,
    "DESCRIPCION" => 78,
    "CANTIDAD" => 22,
    "P.C." => 25,
    "P.V." => 20,
    "SUBTOTAL" => 22
);
$pdf->addCols($cols);

$colsFormat = array(
    "CODIGO" => "L",
    "DESCRIPCION" => "L",
    "CANTIDAD" => "C",
    "P.C." => "R",
    "P.V." => "R",
    "SUBTOTAL" => "C"
);
$pdf->addLineFormat($colsFormat);

// Y start
$y = 89;

// Detalles
$rsptad = $ingreso->ingresodetalle($id);
if (!$rsptad) {
    echo 'Error al obtener los detalles del ingreso';
    exit;
}
$hayDetalle = false;
while ($regd = $rsptad->fetch_object()) {
    $hayDetalle = true;
    $line = array(
        "CODIGO" => (string)$regd->codigo,
        "DESCRIPCION" => utf8_decode((string)$regd->articulo),
        "CANTIDAD" => (string)$regd->cantidad,
        "P.C." => (string)$regd->precio_compra,
        "P.V." => (string)$regd->precio_venta,
        "SUBTOTAL" => (string)$regd->subtotal
    );
    $size = $pdf->addLine($y, $line);
    $y += $size + 2;
}
if (!$hayDetalle) {
    // opcional: mostrar mensaje en el PDF en vez de abortar
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetXY(10, $y);
    $pdf->Cell(0, 5, utf8_decode('No hay ítems para este comprobante'));
}

// Convertir total a número seguro antes de enviarlo a Letras
// many veces ValorEnLetras espera entero (pesos) - adaptá según tu implementación
$total_compra = 0.0;
if (isset($regv->total_compra)) {
    // forzamos float y evitamos comas
    $total_compra = (float) str_replace(',', '.', $regv->total_compra);
}

// Convertimos el total en letras usando numeric cast
$V = new EnLetras();
$con_letra = strtoupper($V->ValorEnLetras($total_compra, 'PESOS'));
$pdf->addCadreTVAs("---" . $con_letra);

// Impuestos y totales (mostramos con formato)
$impuesto = isset($regv->impuesto) ? $regv->impuesto : 0;
$pdf->addTVAs($impuesto, $total_compra, "$ ");
$pdf->addCadreEurosFrancs("IGV " . $impuesto . " %");

// Output
$pdf->Output('Reporte de Venta', 'I');

ob_end_flush();
?>
