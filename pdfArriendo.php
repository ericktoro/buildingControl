<?php 
include('lib/config.php');

$id_get=$_GET['id_get'];

		$sql="SELECT 
			  `".$prefijo."remuneracion`.`empresa`.empresa_nombre,
			  `".$prefijo."remuneracion`.`empresa`.empresa_logo,
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
			  `".$prefijo."remuneracion`.`empresa`.empresa_codigo,
			   date_format(`arriendo`.arriendo_fdigitacion,'%d-%m-%Y %H:%m:%i') AS arriendo_fdigitacion,
			  `arriendo`.arriendo_id,
			  `arriendo`.arriendo_nombre,
			  `arriendo`.arriendo_gdespacho,
			  `arriendo`.ordencompra_id,
			  `arriendoperiodo`.arriendoperiodo_nombre,
			   date_format(`arriendo`.arriendo_fdesde,'%d-%m-%Y') AS arriendo_fdesde,
			   date_format(`arriendo`.arriendo_fhasta,'%d-%m-%Y') AS arriendo_fhasta,
			  `arriendo`.arriendo_estado,
			  `arriendo`.detalleordencompra_id,
			  `arriendo`.arriendo_valordia,
			  `arriendo`.usuario_id,
			  `".$prefijo."LOGABA`.`recurso`.recurso_id,
			  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto,
  			  `".$prefijo."LOGABA`.`umedida`.umedida_nombre,
			  `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_precio - `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_descuento AS precio, 
			   DATEDIFF(`arriendo`.arriendo_fhasta,`arriendo`.arriendo_fdesde) + 1 as dias,
			   arriendo.arriendo_visabod,
  			   arriendo.arriendo_visaprof,
			   ".$prefijo."GESPRO.proyecto.proyecto_codigo,
			   `".$prefijo."LOGABA`.`cotizacion`.moneda_id
			FROM
			  ".$prefijo."GESPRO.proyecto
			  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
			  INNER JOIN arriendo ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = arriendo.proyecto_id)
			  INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
			  INNER JOIN ".$prefijo."LOGABA.detalleordencompra ON (arriendo.detalleordencompra_id = ".$prefijo."LOGABA.detalleordencompra.detalleordencompra_id)
			  INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (".$prefijo."LOGABA.detalleordencompra.detallecotizacion_id = ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGABA.detallecotizacion.material_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.detallecotizacion.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN `".$prefijo."LOGABA`.`cotizacion` ON (".$prefijo."LOGABA.detallecotizacion.cotizacion_id = `".$prefijo."LOGABA`.`cotizacion`.cotizacion_id)
			WHERE
			  `arriendo`.arriendo_id = '$id_get' ";
		$resultx= $base8->GetRow($sql);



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

  if($resultx['moneda_id'] == 1){ $precio = $resultx['precio']; } //PESO
  if($resultx['moneda_id'] == 2){ $sql="SELECT 
										  `".$prefijo."lambda`.`uf`.ufvalor
										FROM
										  `".$prefijo."lambda`.`uf`
										WHERE
										  `".$prefijo."lambda`.`uf`.uffecha = '".$resultx['arriendo_fdesde']."'"; 
								  $uf= $base8->GetOne($sql);
								  if($uf == 0 || $uf == ''){ $uf="21000"; }
								  
								  $precio = $resultx['precio'] * $uf;
								  
								} //U.F.
  if($resultx['moneda_id'] == 3){ $sql="SELECT 
										  `".$prefijo."lambda`.`dolar`.dolar_valor
										FROM
										  `".$prefijo."lambda`.`dolar`
										WHERE
										  `".$prefijo."lambda`.`dolar`.dolar_fecha = '".$resultx['arriendo_fdesde']."'"; 
								  $dolar= $base8->GetOne($sql);
								  if($dolar == 0 || $dolar == ''){ $uf="500"; }		  
								  $precio = $resultx['precio'] * $dolar;	 
										 
								} //DOLAR
  

$pdf=new PDF();
$pdf->SetFont("Arial","B",14);	

$pdf->AddPage('P');	

   $pdf->Image(IMAGENES_DIR."logos/".$resultx['empresa_logo'],40,10,"60");
  // $pdf->Ln(5);
   $pdf->Cell(194,8,"COMPROBANTE DE INGRESO DE ARRIENDO",1,0,'C',0);
   $pdf->Ln(8);
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(30,5,"NOMBRE EMPRESA:",1,0,'L',0);
   $pdf->Cell(115,5,$resultx['empresa_nombre'],1,0,'L',0);
   $pdf->Cell(49,5,"","LRT",0,'C',0);
   $pdf->Ln(5);
    
   $pdf->Cell(30,5,"NOMBRE OBRA:",1,0,'L',0);
   $pdf->Cell(115,5,$resultx['proyecto_nombre'],1,0,'L',0);
   $pdf->SetFont("Arial","B",15);	
   $pdf->Cell(49,5,"FOLIO ".$resultx['arriendo_id'],"LR",0,'C',0);

   $pdf->Ln(5);
   
  
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(194,5,"","LR",0,'R',0);
   $pdf->Ln(5);	

   $pdf->Cell(30,5,"TIPO:",1,0,'L',0);
   $pdf->Cell(75,5,"INGRESO DE ARRIENDO",1,0,'L',0);
   $pdf->Cell(40,5,'',1,0,'L',0);
   $pdf->Cell(20,5,"DIGITACION:",1,0,'L',0);
   $pdf->Cell(29,5,$resultx['arriendo_fdigitacion'],1,0,'L',0);
   $pdf->Ln(5);
    
   $pdf->Cell(30,5,"ARRIENDO:",1,0,'L',0);
   $pdf->Cell(115,5,$resultx['arriendo_nombre'],1,0,'L',0);
   $pdf->Cell(20,5,"POR:",1,0,'L',0);
   $pdf->Cell(29,5,$resultx['usuario_id'],1,0,'L',0);
   $pdf->Ln(5);

   
   $pdf->Cell(30,5,"DOCUMENTO:",1,0,'L',0);
   $pdf->Cell(75,5,"GUIA DE DESPACHO",1,0,'L',0);
   $pdf->Cell(20,5,"OC:",1,0,'L',0);
   $pdf->Cell(20,5,$resultx['ordencompra_id'],1,0,'L',0);
   $pdf->Cell(20,5,"GD:",1,0,'L',0);
   $pdf->Cell(29,5,$resultx['arriendo_gdespacho'],1,0,'L',0);
   $pdf->Ln(5);
   
   $pdf->Cell(30,5,"PARTIDA:",1,0,'L',0);
   $pdf->Cell(75,5,"",1,0,'L',0);
   $pdf->Cell(20,5,"DESDE:",1,0,'L',0);
   $pdf->Cell(20,5,$resultx['arriendo_fdesde'],1,0,'L',0);
   $pdf->Cell(20,5,"HASTA:",1,0,'L',0);
   $pdf->Cell(29,5,$resultx['arriendo_fhasta'],1,0,'L',0);
   $pdf->Ln(5);
   
   $pdf->Cell(30,5,"PERIODO:",1,0,'L',0);
   $pdf->Cell(75,5,$resultx['arriendoperiodo_nombre'],1,0,'L',0);
   $pdf->Ln(5);
   
   $pdf->Ln(8);	


 //  $pdf->SetFillColor(120,255,100);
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
   $pdf->Cell(20,5,"$".number_format($total,0,",","."),1,0,'R',0);
   $pdf->Cell(20,5,"$".number_format($resultx['arriendo_valordia'],0,",","."),1,0,'R',0);
   $pdf->Cell(20,5,$resultx['dias'],1,0,'C',0);
   $pdf->Cell(20,5,"$".number_format($total,0,",","."),1,0,'R',0);

   $pdf->Ln(5);		
   $totals = $totals + $tot;
//} 		 


   $pdf->Ln(120);
   $pdf->Ln(5);	
   //$pdf->Cell(5,5,"",0,0,'R',0);
   //$pdf->Cell(63,5,"VB PROFESIONAL DE OBRA","T",0,'C',0);
   
   $pdf->Image(IMAGENES_DIR."linea_bodeguero.jpg",130,250,40);
   if($resultx['arriendo_visabod'] == 1){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$resultx['proyecto_codigo'].'-0.jpg',130,225,40);
   }
   else
   {
   $pdf->Cell(48,5,"",0,0,'R',0);
   }
   //$pdf->Cell(63,5,"VB PROFESIONAL DE OBRA","T",0,'C',0);
   $pdf->Image(IMAGENES_DIR."linea_profesional.jpg",40,250,40);
   if($resultx['arriendo_visaprof'] == 1){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$resultx['proyecto_codigo'].'-1.jpg',40,225,40);
   }
   else
   {
   //$pdf->Cell(48,5,"",0,0,'R',0);
   }
   
   
   
   
   
   //$pdf->Cell(48,5,"",0,0,'R',0);
   //$pdf->Cell(63,5,"VB RESPONSABLE BODEGA","T",0,'C',0);

//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p�gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('arriendo_'.$id_get.'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.		 */	 			  

?>