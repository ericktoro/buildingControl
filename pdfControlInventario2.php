<?php 
include('lib/config.php');

$fechaHasta="2009-09-09";
$idProyecto=1040;

$sql="SELECT 
	  GESPRO.proyecto.proyecto_nombre,
	  GESPRO.proyecto.proyecto_nombrecorto,
	  GESPRO.proyecto.proyecto_sigla,
	  GESPRO.proyecto.proyecto_codigo, 
	  remuneracion.empresa.empresa_nombre,
	  remuneracion.empresa.empresa_codigo
FROM
	  GESPRO.proyecto
	  INNER JOIN remuneracion.empresa ON (GESPRO.proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
WHERE
  GESPRO.proyecto.proyecto_codigocopre=$idProyecto";
	$results=$base8->GetArray($sql);
	foreach ($results as $result){
	$proyecto_nombre=$result[proyecto_nombre];
	$empresa_nombre=$result[empresa_nombre];
	$empresa_codigo=$result[empresa_codigo];
	}

$sql="SELECT 
  `LOGABA`.`recurso`.recurso_id,
  `LOGABA`.`recurso`.recurso_nombre,
  `LOGABA`.`umedida`.umedida_corto,
  SALDO_FISICO($idProyecto,`LOGABA`.`recurso`.recurso_id,'$fechaHasta') AS fisico,
  SALDO_MONETARIO($idProyecto,`LOGABA`.`recurso`.recurso_id,'$fechaHasta') AS valorizado, 
  
  (SELECT 
  DATE_FORMAT(`movimientobodega`.movimientobodega_fecha,'%d-%m-%Y')
FROM
  `movimientobodega`
  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
WHERE
  `movimientobodega`.proyecto_id = $idProyecto AND 
  `movimientobodegadetalle`.recurso_id =  `LOGABA`.`recurso`.recurso_id
ORDER BY
  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1) AS FECHAULTIMOMOV,
   
  (SELECT
  `tipomovimiento`.tipomovimiento_id
FROM
  `movimientobodega`
  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
WHERE
  `movimientobodega`.proyecto_id = $idProyecto AND 
  `movimientobodegadetalle`.recurso_id =  `LOGABA`.`recurso`.recurso_id
ORDER BY
  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1) AS TIPO
FROM
  `LOGABA`.`recurso`
  INNER JOIN `LOGABA`.`recursoumedida` ON (`LOGABA`.`recurso`.recurso_id = `LOGABA`.`recursoumedida`.recurso_id)
  INNER JOIN `LOGABA`.`umedida` ON (`LOGABA`.`recursoumedida`.umedida_id = `LOGABA`.`umedida`.umedida_id)
WHERE
  `LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P' AND
  SALDO_FISICO($idProyecto,`LOGABA`.`recurso`.recurso_id,'$fechaHasta')>0";
	$results=$base8->GetArray($sql);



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
$pdf->AliasNbPages();
$pdf->SetFont("Arial","B",14);	

$pdf->AddPage('P');	

   $pdf->Cell(145,8,"CONTROL DE INVENTARIO",'LBT',0,'C',0);
   $pdf->SetFont("Arial","B",6);
   $pdf->Cell(29,8,"FOLIO N".utf8_decode('º')." ".$resultx['proyecto_obraid'],"BT",0,'R',0);
   $pdf->Cell(20,8,"","BTR",0,'R',0);
   $pdf->Ln(10);
   $pdf->Cell(40,5,"NOMBRE EMPRESA",1,0,'L',0);
   $pdf->Cell(90,5,$empresa_nombre,1,0,'L',0);
   $pdf->Cell(49,5,"",0,0,'C',0);
   $pdf->Ln(5);
    
   $pdf->Cell(40,5,"OBRA",1,0,'L',0);
   $pdf->Cell(90,5,$proyecto_nombre,1,0,'L',0);
   $pdf->Ln(5);
   
   $pdf->Cell(40,5,"CONTROL DE STOCK AL",1,0,'L',0);
   $pdf->Cell(90,5,substr($fechaHasta,"8","2")."-".substr($fechaHasta,"5","2")."-".substr($fechaHasta,"0","4"),1,0,'L',0);	
   $pdf->Ln(7);

 	
   $pdf->SetFont("Arial","B",8);
   $pdf->Cell(194,5,"INVENTARIO F".utf8_decode('Í')."SICO","1",0,'L',0);
   $pdf->Ln(5);
   
   $pdf->SetFont("Arial","B",6);
   $pdf->Cell(40,5,"REALIZADO POR",1,0,'L',0);
   $pdf->Cell(90,5,"",1,0,'L',0);	
   $pdf->Ln(5);
   
   $pdf->Cell(40,5,"FECHA",1,0,'L',0);
   $pdf->Cell(90,5,"",1,0,'L',0);	
   $pdf->Ln(5);
   
   $pdf->Cell(40,5,"RESPONSABLE BODEGA",1,0,'L',0);
   $pdf->Cell(90,5,"",1,0,'L',0);	
   $pdf->Ln(7);
   
    $pdf->SetFont("Arial","B",7);
   $pdf->Cell(154,5,"ARTICULO","LBT",0,'C',0);
   $pdf->Cell(40,5,"N ".utf8_decode('º')." DE PAGINA".$pdf->PageNo().'/{nb}',"RTB",0,'R',0);
   $pdf->Ln(7);
    
  
 $pdf->SetFont("Arial","B",6);	  
 $pdf->SetFillColor(184,224,255);
 $pdf->Cell(120,5,"INFORMACI".utf8_decode('Ó')."N SISTEMA LOG".utf8_decode('Í')."STICA","LBT",0,'C',1);
 $pdf->Cell(74,5,"INVENTARIO","1",0,'C',1);
 $pdf->Ln(5);
 $pdf->SetFont("Arial","B",5);
 $pdf->Cell(10,3,"","LRT",0,'C',1);
 $pdf->Cell(43,3,"DETALLE ","LRT",0,'C',1);
 $pdf->Cell(10,3,"","LRT",0,'C',1);
 $pdf->Cell(17,3,"TOTAL ESTOCK","LRT",0,'C',1);
 $pdf->Cell(16,3,"VALORIZACION","LRT",0,'C',1);
 $pdf->Cell(16,3,"FECHA ULTIMO","LRT",0,'C',1);
 $pdf->Cell(8,3,"","LRT",0,'C',1);
 $pdf->Cell(16,3,"CANTIDAD EN","LRT",0,'C',1);
 $pdf->Cell(16,3,"DIFERENCIA","LRT",0,'C',1);
 $pdf->Cell(16,3,"VALORIZACION","LRT",0,'C',1);
 $pdf->Cell(26,3,"OBSERVACIONES","LRT",0,'C',1);
  $pdf->Ln(3);
   $pdf->Cell(10,2,"CODIGO","LRB",0,'C',1);
 $pdf->Cell(43,2,"DEL INSUMO ","LRB",0,'C',1);
 $pdf->Cell(10,2,"PMP","LRB",0,'C',1);
 $pdf->Cell(17,2,"EN BODEGA","LRB",0,'C',1);
 $pdf->Cell(16,2,"DE ESTOCK","LRB",0,'C',1);
 $pdf->Cell(16,2,"MOVIMIENTO","LRB",0,'C',1);
 $pdf->Cell(8,2,"TIPO","LRB",0,'C',1);
 $pdf->Cell(16,2,"BODEGA","LRB",0,'C',1);
 $pdf->Cell(16,2,"","LRB",0,'C',1);
  $pdf->Cell(16,2,"","LRB",0,'C',1);
 $pdf->Cell(26,2,"","LRB",0,'C',1);
  $pdf->Ln(2);
 
foreach ($results as $result){
  $pdf->Cell(10,5,$result['recurso_id'],"1",0,'C',0);
   		$pdf->SetFont("Arial","",4);
		$pdf->Cell(43,5,$result['recurso_nombre'],"1",0,'L',0);
		$pdf->SetFont("Arial","",5);
 $pdf->Cell(10,5,number_format(($result['valorizado']/$result['fisico']),2,",","."),"1",0,'R',0);
 $pdf->Cell(17,5,number_format($result['fisico'],2,",",".")." ".$result['umedida_corto'],"1",0,'R',0);
 $pdf->Cell(16,5,number_format($result['valorizado'],2,",","."),"1",0,'R',0);
 $pdf->Cell(16,5,$result['FECHAULTIMOMOV'],"1",0,'C',0);
 $pdf->Cell(8,5,$result['TIPO'],"1",0,'C',0);
 $pdf->Cell(16,5,"","1",0,'C',0);
 $pdf->Cell(16,5,"","1",0,'C',0);
 $pdf->Cell(16,5,"","1",0,'C',0);
 $pdf->Cell(26,5,"","1",0,'C',0);
 $pdf->Ln(5);
}
    $pdf->Ln(10);
	$pdf->SetFont("Arial","",6);
	$pdf->Cell(80,5,"INVENTARIO REALIZADO POR",0,0,'R',0);
   $pdf->Cell(20,5,"",0,0,'R',0);	 
   $pdf->Cell(60,5,"RESPONSABLE BODEGA",0,0,'L',0);
$pdf -> Output('controlInventario_'.$fechaHasta.'.pdf', 'I');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.	 			  

?>