<?php 
include('lib/config.php');

$idProyecto=$_COOKIE['Obra'];
$var2temp = $_GET['var2temp'];
$start_date = $_GET['start_date'];
$end_date = $_GET['end_date'];

$sql="SELECT m.*, date_format(m.movimientobodega_digitacion,'%d-%m-%Y') AS movimientobodega_digitacion, 
	  t.tipomovimiento_nombre, t.tipomovimiento_es 
	  FROM movimientobodega m 
	  JOIN tipomovimiento t ON m.tipomovimiento_id = t.tipomovimiento_id 
	  WHERE m.proyecto_id = '$idProyecto' ";
if($var2temp != ''){ $sql.=" AND movimientobodega_foliodoc = '".$var2temp."' OR ordencompra_id = '".$var2temp."'"; }
if($start_date != '' && $end_date != ''){ $sql.=" AND date_format(m.movimientobodega_digitacion,'%Y-%m-%d') >= '".$start_date."' AND date_format(m.movimientobodega_digitacion,'%Y-%m-%d') <= '".$end_date."' "; }
 $sql.=" ORDER BY movimientobodega_foliodoc";
$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

class PDF extends FPDF{ 
	function Header(){
	
		$this->SetFont("Arial","B",7);
	}
	
	
	function Footer(){
		$this->SetY(-15);
		$this->SetFont('Arial','I',7);
		$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}

}

$sql="	SELECT 
		  `proyecto`.empresa_codigo,
		  `proyecto`.proyecto_nombre,
		  `proyecto`.proyecto_codigo,
		  `".$prefijo."remuneracion`.`empresa`.empresa_nombre,
		  `".$prefijo."remuneracion`.`empresa`.empresa_logo
		FROM
		  `".$prefijo."remuneracion`.`empresa`
		  INNER JOIN `proyecto` ON (`".$prefijo."remuneracion`.`empresa`.empresa_codigo = `proyecto`.empresa_codigo)
		WHERE
		  `proyecto`.proyecto_codigo = $idProyecto";
$resultx= $base6->GetRow($sql);


$pdf=new PDF();
$pdf->SetFont("Arial","B",14);	

$pdf->AddPage('P');	

   $pdf->Image(IMAGENES_DIR."logos/".$resultx['empresa_logo'],40,10,"60");
  // $pdf->Ln(5);
  
   $pdf->Cell(194,8,"INFORME MOVIMIENTOS BODEGA",0,0,'C',0);
   $pdf->Ln(12);
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(30,5,"NOMBRE EMPRESA:",1,0,'L',0);
   $pdf->Cell(67,5,$resultx['empresa_nombre'],1,0,'L',0);
   $pdf->Cell(30,5,"NOMBRE OBRA:",1,0,'L',0);
   $pdf->Cell(67,5,$resultx['proyecto_nombre'],1,0,'L',0);
   $pdf->Ln(10);
     
    foreach($results AS $resul){   
	
	$totals=0;
   
   $pdf->SetFillColor(184,224,255);
   $pdf->Cell(12,5,"N FOLIO",1,0,'C',1);
   $pdf->Cell(60,5,"DOCUMENTO",1,0,'C',1);
   $pdf->Cell(15,5,"TIPO",1,0,'C',1);
   $pdf->Cell(14,5,"FECHA",1,0,'C',1);
   $pdf->Ln(5);
	
	if($resul['tipomovimiento_es'] == 'E'){ $tipos='ENTRADA'; }
	else {$tipos='SALIDA'; }

   $pdf->SetFont("Arial","",7);	  
   
   $pdf->Cell(12,5,$resul['movimientobodega_foliodoc'],1,0,'C',0);
   $pdf->Cell(60,5,$resul['tipomovimiento_nombre'],1,0,'L',0);
   $pdf->Cell(15,5,$tipos,1,0,'L',0);
   $pdf->Cell(14,5,$resul['movimientobodega_digitacion'],1,0,'R',0);
   $pdf->Ln(5);	
   
 $sql="SELECT 
	  ".$prefijo."LOGABA.recurso.recurso_nombre,
	  ".$prefijo."LOGABA.umedida.umedida_nombre,
	  ".$prefijo."LOGABA.moneda.moneda_nombre,
	  umedida1.umedida_nombre,
	  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
	  movimientobodegadetalle.movimientobodega_id,
	  movimientobodegadetalle.movimientobodegadetalle_id,
	  movimientobodegadetalle.movimientobodegadetalle_cantidad,
	  movimientobodegadetalle.movimientobodegadetalle_punitario,
	  ".$prefijo."LOGPRE.partida.partida_nombre, 
	  ".$prefijo."LOGABA.moneda.moneda_signo
	  FROM
	  movimientobodegadetalle
	  INNER JOIN ".$prefijo."LOGABA.recurso ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
	  INNER JOIN ".$prefijo."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
	  INNER JOIN ".$prefijo."LOGABA.moneda ON (movimientobodegadetalle.moneda_id = ".$prefijo."LOGABA.moneda.moneda_id)
	  INNER JOIN ".$prefijo."LOGABA.umedida umedida1 ON (movimientobodegadetalle.umedida_id = umedida1.umedida_id)
	  LEFT JOIN ".$prefijo."LOGPRE.presupuestopartida ON (movimientobodegadetalle.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
	  LEFT JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
	  WHERE movimientobodegadetalle.movimientobodega_id = '".$resul['movimientobodega_id']."'";
$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

   $pdf->SetFillColor(184,224,255);
   $pdf->Cell(12,5,"ITEM",1,0,'C',1);
   $pdf->Cell(60,5,"MATERIAL",1,0,'C',1);
   $pdf->Cell(15,5,"UM",1,0,'C',1);
   $pdf->Cell(14,5,"CANTIDAD",1,0,'C',1);
   $pdf->Cell(17,5,"$ UNITARIO",1,0,'C',1);
   $pdf->Cell(18,5,"$ TOTAL",1,0,'C',1);
   $pdf->Cell(58,5,"PARTIDA",1,0,'C',1);


   $pdf->Ln(5);	
   $pdf->SetFont("Arial","",7);	

 //print $sql;
 foreach($results AS $result)
{$cont++;
$tot = $result['movimientobodegadetalle_punitario'] * 	$result['movimientobodegadetalle_cantidad'];
$recursoNombre = substr ($result['recurso_nombre'], 0, 38);
$partidaNombre = substr ($result['partida_nombre'], 0, 37);
	
   $pdf->Cell(12,5,$cont,1,0,'C',0);
   $pdf->Cell(60,5,$recursoNombre,1,0,'L',0);
   $pdf->Cell(15,5,$result['umedida_nombre'],1,0,'L',0);
   $pdf->Cell(14,5,number_format($result['movimientobodegadetalle_cantidad'],2,",","."),1,0,'R',0);
   $pdf->Cell(17,5,$result['moneda_signo'].number_format($result['movimientobodegadetalle_punitario'],0,",","."),1,0,'R',0);
   $pdf->Cell(18,5,$result['moneda_signo'].number_format($tot,0,",","."),1,0,'R',0);
   $pdf->Cell(58,5,$partidaNombre,1,0,'L',0);

   $pdf->Ln(5);		
   $totals = $totals + $tot;
} 		 

   $pdf->SetFont("Arial","B",7);	
   $pdf->Cell(101,5,"",0,0,'R',0);
   $pdf->Cell(35,5,"TOTAL ".$result['moneda_signo'].number_format($totals,0,",","."),1,0,'R',0);
   $pdf->Ln(5);
   
   $totalFinal = $totalFinal + $totals;
   
}
   $pdf->Ln(7);
   $pdf->SetFillColor(184,224,255);
   $pdf->Cell(101,5,'',1,0,'C',0);
   $pdf->Cell(35,5,'TOTAL FINAL $'.number_format($totalFinal,0,",","."),1,0,'R',0);
   $pdf->Cell(58,5,'',1,0,'L',0);


//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p?gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('valebodega_'.$id_get.'.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.		 */	 			  

?>