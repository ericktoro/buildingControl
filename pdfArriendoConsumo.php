<?php 
include('lib/config.php');

$id_get=$_GET['id_get'];

$sql="SELECT 
		  ".$prefijo."remuneracion.empresa.empresa_nombre,
		  `".$prefijo."remuneracion`.`empresa`.empresa_logo,
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		  ".$prefijo."remuneracion.empresa.empresa_codigo,
		  arriendo.arriendo_fdigitacion,
		  arriendo.arriendo_id,
		  arriendo.arriendo_nombre,
		  arriendo.arriendo_gdespacho,
		  arriendo.ordencompra_id,
		  arriendoperiodo.arriendoperiodo_nombre,
		  arriendo.arriendo_fdesde,
		  arriendo.arriendo_fhasta,
		  arriendo.arriendo_estado,
		  arriendo.detalleordencompra_id,
		  arriendo.arriendo_valordia,
		  arriendo.usuario_id,
		  ".$prefijo."LOGABA.recurso.recurso_id,
		  ".$prefijo."LOGABA.recurso.recurso_nombre,
		  ".$prefijo."LOGABA.umedida.umedida_corto,
		  ".$prefijo."LOGABA.umedida.umedida_nombre,
		  ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_precio - ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_descuento AS precio,
		  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
		  `arriendocontrol`.arriendocontrol_id,
		  `arriendocontrol`.arriendocontrol_estado,
		  date_format(`arriendocontrol`.arriendocontrol_fdesde,'%d-%m-%Y') AS arriendocontrol_fdesde,
		  date_format(`arriendocontrol`.arriendocontrol_fhasta,'%d-%m-%Y') AS arriendocontrol_fhasta,
          date_format(`arriendocontrol`.arriendocontrol_fdigitacion,'%d-%m-%Y %H:%m:%i') AS arriendocontrol_fdigitacion,
		  `arriendocontrol`.usuario_id as usuario, 
		  DATEDIFF(`arriendocontrol`.arriendocontrol_fhasta,`arriendocontrol`.arriendocontrol_fdesde) + 1 as dias
		FROM
		  ".$prefijo."GESPRO.proyecto
		  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
		  INNER JOIN arriendo ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = arriendo.proyecto_id)
		  INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
		  INNER JOIN ".$prefijo."LOGABA.detalleordencompra ON (arriendo.detalleordencompra_id = ".$prefijo."LOGABA.detalleordencompra.detalleordencompra_id)
		  INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (".$prefijo."LOGABA.detalleordencompra.detallecotizacion_id = ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
		  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGABA.detallecotizacion.material_id = ".$prefijo."LOGABA.recurso.recurso_id)
		  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.detallecotizacion.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
		  INNER JOIN `arriendocontrol` ON (arriendo.arriendo_id = `arriendocontrol`.arriendo_id)
		  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`arriendocontrol`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
		  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
		WHERE
		  `arriendocontrol`.arriendocontrol_id = '$id_get' ";
$resultx= $base8->GetRow($sql);

$sql="select arriendocontrolvisacion_usuario from arriendocontrolvisacion where arriendocontrol_id = '$id_get' AND arriendocontrolvisacion_estado = 1";
$consultaJB= $base8->GetRow($sql);

$sql="select arriendocontrolvisacion_usuario from arriendocontrolvisacion where arriendocontrol_id = '$id_get' AND arriendocontrolvisacion_estado = 2";
$consultaAO= $base8->GetRow($sql);

if($resultx['arriendocontrol_estado'] == 1){
	$firmaJB=IMAGENES_DIR."firmas/".$consultaJB['arriendocontrolvisacion_usuario'].".jpg";
}else if($resultx['arriendocontrol_estado'] == 2){
	$firmaJB=IMAGENES_DIR."firmas/".$consultaJB['arriendocontrolvisacion_usuario'].'.jpg';
	$firmaAO=IMAGENES_DIR."firmas/".$consultaAO['arriendocontrolvisacion_usuario'].".jpg";
}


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


$pdf=new PDF();
$pdf->SetFont("Arial","B",14);	

$pdf->AddPage('P');	
   if($firmaJB !="" & file_exists($firmaJB)){$pdf->Image($firmaJB,143,207,"30","25");}
   if($firmaAO != "" & file_exists($firmaAO)){$pdf->Image($firmaAO,33,207,"30","25");}
   $pdf->Image(IMAGENES_DIR."logos/".$resultx['empresa_logo'],40,10,"60");
  // $pdf->Ln(5);
   $pdf->Cell(194,8,"COMPROBANTE DE EGRESO DE ARRIENDO",1,0,'C',0);
   $pdf->Ln(8);
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(30,5,"NOMBRE EMPRESA:",1,0,'L',0);
   $pdf->Cell(95,5,$resultx['empresa_nombre'],1,0,'L',0);
   $pdf->Cell(69,5,"","LRT",0,'C',0);
   $pdf->Ln(5);
    
   $pdf->Cell(30,5,"NOMBRE OBRA:",1,0,'L',0);
   $pdf->Cell(95,5,$resultx['proyecto_nombre'],1,0,'L',0);
   $pdf->SetFont("Arial","B",15);	
   $pdf->Cell(69,5,"FOLIO ".$resultx['arriendocontrol_id'],"LR",0,'C',0);

   $pdf->Ln(5);
   
  
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(194,5,"","LR",0,'R',0);
   $pdf->Ln(5);	

   $pdf->Cell(30,5,"TIPO:",1,0,'L',0);
   $pdf->Cell(75,5,"CONSUMO DE ARRIENDO",1,0,'L',0);
   $pdf->Cell(40,5,'',1,0,'L',0);
   $pdf->Cell(20,5,"DIGITACION:",1,0,'L',0);
   $pdf->Cell(29,5,$resultx['arriendocontrol_fdigitacion'],1,0,'L',0);
   $pdf->Ln(5);
    
   $pdf->Cell(30,5,"ARRIENDO:",1,0,'L',0);
   $pdf->Cell(115,5,$resultx['arriendo_nombre'],1,0,'L',0);
   $pdf->Cell(20,5,"POR:",1,0,'L',0);
   $pdf->Cell(29,5,$resultx['usuario'],1,0,'L',0);
   $pdf->Ln(5);

   
   $pdf->Cell(45,5,"FOLIO DE INGRESO ASOCIADO: ",1,0,'L',0);
   $pdf->Cell(60,5,$resultx['arriendo_id'],1,0,'L',0);
   $pdf->Cell(20,5,"OC:",1,0,'L',0);
   $pdf->Cell(20,5,"",1,0,'L',0);
   $pdf->Cell(20,5,"GD:",1,0,'L',0);
   $pdf->Cell(29,5,"",1,0,'L',0);
   $pdf->Ln(5);
   
   $pdf->Cell(30,5,"PARTIDA:",1,0,'L',0);
   $pdf->Cell(75,5,$resultx['partida_nombre'],1,0,'L',0);
   $pdf->Cell(20,5,"DESDE:",1,0,'L',0);
   $pdf->Cell(20,5,$resultx['arriendocontrol_fdesde'],1,0,'L',0);
   $pdf->Cell(20,5,"HASTA:",1,0,'L',0);
   $pdf->Cell(29,5,$resultx['arriendocontrol_fhasta'],1,0,'L',0);
   $pdf->Ln(5);
   
   $pdf->Cell(30,5,"PERIODO:",1,0,'L',0);
   $pdf->Cell(75,5,$resultx['arriendoperiodo_nombre'],1,0,'L',0);
   $pdf->Ln(5);
   
   $pdf->Ln(8);	


   //$pdf->SetFillColor(184,224,255);
   $pdf->Cell(20,5,"CODIGO",1,0,'C',0);
   $pdf->Cell(74,5,"ARRIENDO",1,0,'C',0);
   $pdf->Cell(20,5,"UM",1,0,'C',0);
   $pdf->Cell(20,5,"VALOR O.C",1,0,'C',0);
   $pdf->Cell(20,5,"VALOR DIA",1,0,'C',0);
   $pdf->Cell(20,5,"C. DIAS",1,0,'C',0);
   $pdf->Cell(20,5,"TOTAL",1,0,'C',0);
   $pdf->Ln(5);	
 $pdf->SetFont("Arial","",7);	  
 
// foreach($results AS $result)
//{
   $cont++;
   
   $total	= $resultx['dias'] * $resultx['arriendo_valordia'];
	
   $pdf->Cell(20,5,$cont,1,0,'C',0);
   $pdf->Cell(74,5,$resultx['recurso_nombre'],1,0,'L',0);
   $pdf->Cell(20,5,$resultx['umedida_nombre'],1,0,'C',0);
   $pdf->Cell(20,5,"$".number_format($resultx['precio'],0,",","."),1,0,'R',0);
   $pdf->Cell(20,5,"$".number_format($resultx['arriendo_valordia'],0,",","."),1,0,'R',0);
   $pdf->Cell(20,5,$resultx['dias'],1,0,'C',0);
   $pdf->Cell(20,5,"$".number_format($total,0,",","."),1,0,'R',0);

   $pdf->Ln(5);		
   $totals = $totals + $tot;
//} 		 

   $pdf->SetFont("Arial","B",7);	

   $pdf->Ln(120);
     $pdf->Ln(5);	
	$pdf->Cell(5,5,"",0,0,'R',0);
	$pdf->Cell(63,5,"VB PROFESIONAL DE OBRA","T",0,'C',0);
   $pdf->Cell(48,5,"",0,0,'R',0);
   $pdf->Cell(63,5,"VB RESPONSABLE BODEGA","T",0,'C',0);

//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p�gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('arriendo_'.$id_get.'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.		 */	 			  

?>