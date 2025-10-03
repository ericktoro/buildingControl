<?php 
include('lib/config.php');
$idProyecto=$_COOKIE['Obra'];
$id_get=$_GET['id_get'];

 $sql="SELECT 
		  *,
		  date_format(subcontrato_fechainicio, '%d-%m-%Y') AS subcontrato_fechainicio,
		  date_format(subcontrato_fechatermino, '%d-%m-%Y') AS subcontrato_fechatermino,
		  subcontrato.subcontrato_nombre,
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		  ".$prefijo."logistica.proveedor.proveedor_nombre,
		  ".$prefijo."LOGABA.ordencompra.cotizacion_id,
		  `".$prefijo."remuneracion`.`empresa`.empresa_nombre,
		  `".$prefijo."remuneracion`.`empresa`.empresa_logo,
		  subcontrato.usuario_id,
		  DATE_FORMAT(subcontrato.subcontrato_fechahoradigitacion,'%d-%m-%Y %H:%i:%s') as subcontrato_fechahoradigitacion
		FROM
		  subcontrato
		  INNER JOIN ".$prefijo."GESPRO.proyecto ON (subcontrato.proyecto_id = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
		  LEFT OUTER JOIN ".$prefijo."LOGABA.ordencompra ON (subcontrato.ordencompra_id = ".$prefijo."LOGABA.ordencompra.ordencompra_id)
		  LEFT OUTER JOIN ".$prefijo."LOGABA.cotizacion ON (".$prefijo."LOGABA.ordencompra.cotizacion_id = ".$prefijo."LOGABA.cotizacion.cotizacion_folio)
		  LEFT OUTER JOIN ".$prefijo."logistica.proveedor ON (".$prefijo."LOGABA.cotizacion.proveedor_id = ".$prefijo."logistica.proveedor.proveedor_id)
		  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (".$prefijo."GESPRO.proyecto.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
		WHERE
		  proyecto_id = '$idProyecto' AND 
		  subcontrato_estado = 1 AND 
		  subcontrato_id = $id_get
		ORDER BY
		  subcontrato_nombre";
 $results= $base8->GetRow($sql);			
 
class PDF extends FPDF
{ 
	function Header()
	{
	
		$this->SetFont("Arial","B",7);
	}
	function Footer(){
		$this->SetY(-15);
		$this->SetFont('Arial','I',7);
		$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}
}

$pdf=new PDF();
$pdf->SetFont("Arial","B",14);	

$pdf->AddPage('P');	

   $pdf->Image(IMAGENES_DIR."logos/".$results['empresa_logo'],40,10,"60");

   $pdf->Cell(194,8,"COMPROBANTE DE REGULARIZACION",1,0,'C',0);
   $pdf->Ln(8);
   $pdf->SetFont("Arial","B",7);
   //$pdf->Cell(35,5,"NOMBRE PROVEEDOR:",1,0,'L',0);
   //$pdf->Cell(115,5,$results['proveedor.proveedor_nombre'],1,0,'L',0);
  
   $pdf->Ln(5);
    
   
   $pdf->SetFont("Arial","B",7);	
   $pdf->Cell(30,5,"NOMBRE OBRA:",1,0,'L',0);
   $pdf->Cell(115,5,$results['proyecto_nombre'],1,0,'L',0);
   
   $pdf->SetFont("Arial","B",12);
   $pdf->Cell(44,15,"FOLIO ".$results['subcontrato_id'],0,0,'C',0);  

  
   
  
   $pdf->SetFont("Arial","B",7);
   //$pdf->Cell(194,5,"","LR",0,'R',0);
   $pdf->Ln(5);	

   $pdf->Cell(30,5,"EMPRESA:",1,0,'L',0);
   $pdf->Cell(115,5,$results['empresa_nombre'],1,0,'L',0);
   
   //$pdf->Cell(25,5,"FECHA",1,0,'L',0);
   //$pdf->Cell(24,5,date('d-m-Y'),1,0,'L',0);
   $pdf->Ln(5);
   $pdf->Cell(30,5,"FECHA DIGITACION:",1,0,'L',0);
   $pdf->Cell(115,5,$results['subcontrato_fechahoradigitacion'],1,0,'L',0); 
    $pdf->Ln(5);
   $pdf->Cell(30,5,"DIGITADO POR:",1,0,'L',0);
   $pdf->Cell(115,5,$results['usuario_id'],1,0,'L',0);
   $pdf->Ln(5);

   
   $pdf->Cell(30,5,"DOCUMENTO:",1,0,'L',0);
   $pdf->Cell(75,5,"FACTURA",1,0,'L',0);
   $pdf->Cell(20,5,"OC:",1,0,'L',0);
   $pdf->Cell(20,5,$results['ordencompra_id'],1,0,'L',0);
   $pdf->Cell(20,5,"NF:",1,0,'L',0);
   $pdf->Cell(29,5,$results['subcontrato_nfactura'],1,0,'L',0);
   $pdf->Ln(5);
   
   
   $pdf->Cell(30,5,"DESDE:",1,0,'L',0);
   $pdf->Cell(75,5,$results['subcontrato_fechainicio'],1,0,'L',0);
   $pdf->Cell(40,5,"HASTA:",1,0,'L',0);
   $pdf->Cell(49,5,$results['subcontrato_fechatermino'],1,0,'L',0);
   $pdf->Ln(5);
   $pdf->Ln(8);	

	
	
	$sql="SELECT 
  	DATE_FORMAT(estadopago.estadopago_fecha,'%d-%m-%Y') as estadopago_fecha,
  	".$prefijo."LOGPRE.partida.partida_nombre,
  	estadopago.estadopago_valor,
  	estadopago.estadopago_folio
	FROM
	  subcontratopartida
	  INNER JOIN estadopago ON (subcontratopartida.subcontratopartida_id = estadopago.subcontratopartida_id)
	  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (subcontratopartida.presupuestopartida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
	  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
	WHERE
  `subcontratopartida`.subcontrato_id = ".$results['subcontrato_id']."
	GROUP BY
  	estadopago.estadopago_fecha

	";
	$resultados = $base8->GetArray($sql);	
	
	$pdf->SetFillColor(184,224,255);
	
    $pdf->Cell(30,5,"CODIGO",1,0,'C',0);
	$pdf->Cell(30,5,"FECHA E.P",1,0,'C',0);
    $pdf->Cell(104,5,"PARTIDA",1,0,'C',0);
	
    $pdf->Cell(30,5,"VALOR E.P",1,0,'C',0);
	
	  
		  

	foreach($resultados as $fila)
	{
           
		   //$total = $fila['subcontrato_montomaterial'] + $fila['subcontrato_montomanoobra'];
		   $cont++;	
		   $pdf->Ln(5);	
		   $pdf->SetFont("Arial","",7);
		   $pdf->Cell(30,5,$cont,1,0,'C',0);
		   $pdf->Cell(30,5,$fila['estadopago_fecha'],1,0,'C',0);
		   $pdf->Cell(104,5,$fila['partida_nombre'],1,0,'L',0);
		   $pdf->Cell(30,5,"$".number_format($fila['estadopago_valor'],0,",","."),1,0,'C',0);
		
		    $totals = $totals + $fila['estadopago_valor'];
	
	}
	 $pdf->Ln(5);	
	 $pdf->Cell(134,5,"",0,0,'R',0);
	 $pdf->Cell(30,5,"TOTAL",1,0,'L',0);
	 $pdf->Cell(30,5,"$".number_format($totals,0,",","."),1,0,'C',0);
     $pdf->Ln(5);		
   


   $pdf->Ln(120);
   $pdf->Ln(5);	
  
   $pdf->Image(IMAGENES_DIR."linea_bodeguero.jpg",130,250,40);
   if($resultx['arriendo_visabod'] == 1){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$resultx['proyecto_codigo'].'-0.jpg',130,225,40);
   }
   else
   {
   $pdf->Cell(48,5,"",0,0,'R',0);
   }
 
   $pdf->Image(IMAGENES_DIR."linea_profesional.jpg",40,250,40);
   if($resultx['arriendo_visaprof'] == 1){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$resultx['proyecto_codigo'].'-1.jpg',40,225,40);
   }
   else
   {
   
   }
   
   
   
   
   
   //$pdf->Cell(48,5,"",0,0,'R',0);
   //$pdf->Cell(63,5,"VB RESPONSABLE BODEGA","T",0,'C',0);

//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p�gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('regularizacion_'.$id_get.'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.		 */	 			  







?>