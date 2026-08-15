<?php 
//activamos almacenamiento en el buffer
ob_start();
if (strlen(session_id())<1) 
  session_start();

if (!isset($_SESSION['nombre'])) {
  echo "debe ingresar al sistema correctamente para vosualizar el reporte";
}else{

if ($_SESSION['almacen']==1) {

//incluimos a la clase PDF_MC_Table
require('PDF_MC_Table.php');

//instanciamos la clase para generar el documento pdf
$pdf=new PDF_MC_Table();

//agregamos la primera pagina al documento pdf
$pdf->AddPage();

//seteamos el inicio del margen superior en 25 pixeles
$y_axis_initial=25;

//seteamos el tipo de letra y creamos el titulo de la pagina. No se repetira como encabezado
$pdf->SetFont('Arial','B',12);

$pdf->Cell(40,6,'',0,0,'C');
$pdf->Cell(100,6,'LISTA DE VENTAS',1,0,'C');
$pdf->Ln(10);

//creamos las celdas para los titulos de cada columna y le asignamos un fondo gris y el tipo de letra
$pdf->SetFillColor(232,232,232);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(30,6,'Fecha',1,0,'C',1);
$pdf->Cell(50,6,utf8_decode('Cliente'),1,0,'C',1);
$pdf->Cell(30,6,utf8_decode('Usuario'),1,0,'C',1);
$pdf->Cell(45,6,'Tipo Comprobante',1,0,'C',1);
$pdf->Cell(35,6,utf8_decode('Total Venta'),1,0,'C',1);
$pdf->Ln(10);

//creamos las filas de los registros según la consulta mysql
require_once "../modelos/Venta.php";
$venta = new Venta();

$rspta = $venta->listar();

//implementamos las celdas de la tabla con los registros a mostrar
$pdf->SetWidths(array(30,50,30,45,35));

while ($reg= $rspta->fetch_object()) {
	$fecha=$reg->fecha;
	$cliente= $reg->cliente;
	$usuario=$reg->usuario;
	$tipo_comprobante=$reg->tipo_comprobante;
	$total_venta=$reg->total_venta;

	$pdf->SetFont('Arial','',10);
	$pdf->Row(array(utf8_decode($fecha),utf8_decode($cliente),$usuario,$tipo_comprobante,utf8_decode($total_venta)));
}

//mostramos el documento pdf
$pdf->Output();

}else{
echo "No tiene permiso para visualizar el reporte";
}

}

ob_end_flush();
  ?>