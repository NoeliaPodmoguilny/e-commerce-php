<?php
// Activamos el almacenamiento en buffer
ob_start();
if (strlen(session_id()) < 1) 
  session_start();

if (!isset($_SESSION["nombre"])) {
  echo 'Debe ingresar al sistema correctamente para visualizar el reporte';
} else {
  if ($_SESSION['almacen'] == 1) {

    // Incluimos la clase PDF_MC_Table
    require('PDF_MC_Table.php');

    // Instanciamos la clase para generar el documento PDF
    $pdf = new PDF_MC_Table();

    // Agregamos la primera página
    $pdf->AddPage();

    // Margen superior
    $y_axis_initial = 25;

    // Título
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(40,6,'',0,0,'C');
    $pdf->Cell(100,6,'LISTA DE MATERIALES',1,0,'C');
    $pdf->Ln(10);

    // Encabezados de la tabla
    $pdf->SetFillColor(232,232,232);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(70,6,'Nombre',1,0,'C',1);
    $pdf->Cell(115,6,utf8_decode('Descripción'),1,0,'C',1);
    $pdf->Ln(10);

    // Importamos el modelo
    require_once "../modelos/Material.php";
    $material = new Material();

    // Ejecutamos la consulta
    $rspta = $material->listar();

    // Definimos el ancho de las columnas
    $pdf->SetWidths(array(70,115));

    // Recorremos los registros
    while ($reg = $rspta->fetch_object()) {
        $nombre = $reg->nombre;
        $descripcion = $reg->descripcion;

        $pdf->SetFont('Arial','',10);
        $pdf->Row(array(utf8_decode($nombre), utf8_decode($descripcion)));
    }

    // Mostramos el documento
    $pdf->Output();

  } else {
    echo 'No tiene permiso para visualizar el reporte';
  }
}
ob_end_flush();
?>
