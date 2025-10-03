<?php 
include('lib/config.php');


$idProyecto=$_GET['idProyecto'];


 if (isset($_REQUEST['idInventario'])){
$idInventario=$_GET['idInventario'];
$sql="SELECT 
		  ".$prefijo."LOGOBR.inventario.proyecto_id,
		  ".$prefijo."LOGOBR.inventario.inventario_fecha,
		  ".$prefijo."LOGOBR.inventario.inventario_realizadopor,
		  ".$prefijo."LOGOBR.inventario.inventario_finalizadopor,
		   DATE_FORMAT( ".$prefijo."LOGOBR.inventario.inventario_aprobadofecha,'%d-%m-%Y') as fecha,
		   DATE_FORMAT( ".$prefijo."LOGOBR.inventario.inventario_aprobadofecha,'%H:%i:%s') as hora,
		  ".$prefijo."LOGOBR.inventario.inventario_estado,
		  ".$prefijo."LOGOBR.inventario.inventario_aprobadopor, 
		  ".$prefijo."LOGOBR.inventario.inventario_aprobadofecha
		FROM
		  ".$prefijo."LOGOBR.inventario
		WHERE
		  (inventario.inventario_id = '".$idInventario."')";
	$digitado=$base8->GetRow($sql);
	$fechaHasta=$digitado['inventario_fecha'];
	
$sqlSwitch=",   `inventariodetalle`.inventariodetalle_valor as valor,
  `inventariodetalle`.inventariodetalle_cuenta,
  `inventariodetalle`.inventariodetalle_saldo, 
    `inventariodetalle`.tipomovimiento_id,
	  `inventariodetalle`.inventariodetalle_obs, 
	   `inventariodetalle`.inventariodetalle_cantidad as cantidad
   FROM
  ".$prefijo."LOGOBR.movimientobodega
  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id) 
  INNER JOIN `inventariodetalle` ON (".$prefijo."LOGABA.recurso.recurso_id = `inventariodetalle`.recurso_id)
WHERE `".$prefijo."LOGOBR`.`inventariodetalle`.inventario_id = $idInventario AND ";
}else{
$sqlSwitch="
   FROM
  ".$prefijo."LOGOBR.movimientobodega
  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
WHERE ";
}


$sql="SELECT 
	  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
	  ".$prefijo."GESPRO.proyecto.proyecto_nombrecorto,
	  ".$prefijo."GESPRO.proyecto.proyecto_sigla,
	  ".$prefijo."GESPRO.proyecto.proyecto_codigo, 
	  ".$prefijo."remuneracion.empresa.empresa_nombre,
	  ".$prefijo."remuneracion.empresa.empresa_codigo
FROM
	  ".$prefijo."GESPRO.proyecto
	  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
WHERE
  ".$prefijo."GESPRO.proyecto.proyecto_codigocopre=$idProyecto";
	$results=$base8->GetArray($sql);
	foreach ($results as $result){
	$proyecto_nombre=$result[proyecto_nombre];
	$empresa_nombre=$result[empresa_nombre];
	$empresa_codigo=$result[empresa_codigo];
	}




	
 $sql="SELECT 
  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id,
  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS fisico, 
  
  SUM(if(tipomovimiento.tipomovimiento_es = 'S',(movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario) *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario)) AS monetario, 
  
  `".$prefijo."LOGABA`.`recurso`.recurso_nombre 
$sqlSwitch
  (movimientobodega.proyecto_id = '".$idProyecto."') AND 
  (movimientobodega.movimientobodega_fecha <= '$fechaHasta') 
GROUP BY
  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id";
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

$pdf->AddPage('L');	

   $pdf->Cell(145,8,"CONTROL DE INVENTARIO",'LBT',0,'C',0);
   $pdf->SetFont("Arial","B",6);
   $pdf->Cell(29,8,"FOLIO N".utf8_decode('º')." ".$idInventario,"BT",0,'R',0);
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
   $pdf->Cell(194,5,"INVENTARIO REGULARIZADO","1",0,'L',0);
   $pdf->Ln(5);
   $aprobadopor=$base8->GetOne("SELECT concat(personal_nombre,' ',personal_apaterno) FROM remuneracion.personal WHERE personal_usuariosistema=(select inventario_aprobadopor from inventario where inventario_id='".$idInventario."')");
   $pdf->SetFont("Arial","B",6);
   $pdf->Cell(40,5,"REGULARIZADO POR",1,0,'L',0);
   $pdf->Cell(90,5,$aprobadopor,1,0,'L',0);	
   $pdf->Ln(5);
   
   $pdf->Cell(40,5,"FECHA",1,0,'L',0);
   $pdf->Cell(90,5,$digitado['fecha']. "   HORA: ".$digitado['hora'],1,0,'L',0);	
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
 $pdf->Cell(126,5,"INFORMACI".utf8_decode('Ó')."N SISTEMA LOG".utf8_decode('Í')."STICA","LBT",0,'C',1);
 $pdf->Cell(141,5,"INVENTARIO","1",0,'C',1);
 $pdf->Ln(5);
 $pdf->SetFont("Arial","B",5);
 $pdf->Cell(10,3,"","LRT",0,'C',1);
 $pdf->Cell(43,3,"DETALLE ","LRT",0,'C',1);
 $pdf->Cell(10,3,"","LRT",0,'C',1);
 $pdf->Cell(19,3,"TOTAL ESTOCK","LRT",0,'C',1);
 $pdf->Cell(18,3,"VALORIZACI".utf8_decode('Ó')."N","LRT",0,'C',1);
 $pdf->Cell(18,3,"FECHA ".utf8_decode('Ú')."LTIMO","LRT",0,'C',1);
 $pdf->Cell(8,3,"","LRT",0,'C',1);
 $pdf->Cell(21,3,"CANTIDAD EN","LRT",0,'C',1);
 $pdf->Cell(21,3,"DIFERENCIA","LRT",0,'C',1);
$pdf->Cell(21,3,"REGULARIZACI".utf8_decode('Ó')."N","LRT",0,'C',1);
 $pdf->Cell(78,3,"OBSERVACIONES","LRT",0,'C',1);
  $pdf->Ln(3);
   $pdf->Cell(10,2,"C".utf8_decode('Ó')."DIGO","LRB",0,'C',1);
 $pdf->Cell(43,2,"DEL INSUMO ","LRB",0,'C',1);
 $pdf->Cell(10,2,"VALOR","LRB",0,'C',1);
 $pdf->Cell(19,2,"EN BODEGA","LRB",0,'C',1);
 $pdf->Cell(18,2,"DE ESTOCK","LRB",0,'C',1);
 $pdf->Cell(18,2,"MOVIMIENTO","LRB",0,'C',1);
 $pdf->Cell(8,2,"TIPO","LRB",0,'C',1);
 $pdf->Cell(21,2,"BODEGA","LRB",0,'C',1);
  $pdf->Cell(21,2,"SALDO","LRB",0,'C',1);
  $pdf->Cell(21,2,"","LRB",0,'C',1);
 $pdf->Cell(78,2,"","LRB",0,'C',1); 
  $pdf->Ln(2);
  $sumaValorizado=0;
 

foreach ($results as $result){
							
							/* $sql="SELECT SALDO_FISICO($idProyecto,".$result['recurso_id'].",'$fechaHasta')";
							$saldoFisico=$base8->GetOne($sql); */
							$saldoFisico	=$result['fisico'];			
							if ($saldoFisico>0){
							$sql="SELECT 
							  DATE_FORMAT(`movimientobodega`.movimientobodega_fecha,'%d-%m-%Y'), 
							   `tipomovimiento`.tipomovimiento_id
							FROM
							  `movimientobodega`
							  INNER JOIN `movimientobodegadetalle` ON 
							  (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
							  INNER JOIN `tipomovimiento` ON 
							  (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
							WHERE
							  `movimientobodega`.proyecto_id = '".$idProyecto."' AND 
							  `movimientobodegadetalle`.recurso_id = ".$result['recurso_id']."
							ORDER BY
							  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1";
							$movimiento=$base8->GetRow($sql); 
							
							/*  $sql="SELECT SALDO_MONETARIO('$idProyecto',".$result['recurso_id'].",'$fechaHasta')";
							 $saldoMonetario=$base8->GetOne($sql); */
							 $saldoMonetario=$result['monetario'];
							
							 $sumaValorizado=$sumaValorizado+($result['valor']*$result['cantidad']);
							 $pdf->Cell(10,5,$result['recurso_id'],"1",0,'C',0);
							 $pdf->SetFont("Arial","",4);
							 $pdf->Cell(43,5,$result['recurso_nombre'],"1",0,'L',0);
							 $pdf->SetFont("Arial","",5);
							 $pdf->Cell(10,5,number_format($result['valor'],0,",","."),"1",0,'R',0);
							 $pdf->Cell(19,5,number_format($saldoFisico,2,",",".")." ".$result['umedida_corto'],"1",0,'R',0);
							 $pdf->Cell(18,5,number_format($result['valor']*$result['cantidad'],0,",","."),"1",0,'R',0);
							 $pdf->Cell(18,5,$movimiento[0],"1",0,'C',0);
							 $pdf->Cell(8,5,$movimiento[1],"1",0,'C',0);
							 $pdf->Cell(21,5,number_format($result['inventariodetalle_cuenta'],2,",","."),"1",0,'R',0);
							 $pdf->Cell(21,5,number_format($result['inventariodetalle_saldo'],0,",","."),"1",0,'R',0);
							 
							 $sql="SELECT 
								  tipomovimiento_nombre
								FROM
								  ".$prefijo."LOGOBR.tipomovimiento
								WHERE
								tipomovimiento_id = '".$result['tipomovimiento_id']."'";
							$regularizacion= $base8->GetOne($sql);
							$pdf->Cell(21,5,$regularizacion,"1",0,'C',0);
							 $pdf->Cell(78,5,substr($result['inventariodetalle_obs'],'0',110),"1",0,'L',0);
							 $pdf->Ln(5);
							 }

}


 $pdf->Cell(63,5,"",0,0,'R',0);
 $pdf->Cell(19,5,"TOTAL","1",0,'R',0);
 $pdf->Cell(18,5,number_format($sumaValorizado,2,",","."),"1",0,'R',0);
 $pdf->Cell(94,5,"",0,0,'C',0); 
 $pdf->Ln(10);
 $pdf->SetFont("Arial","",6);
 $pdf->Cell(80,5,"INVENTARIO REALIZADO POR",0,0,'R',0);
 $pdf->Cell(20,5,"",0,0,'R',0);	 
 $pdf->Cell(60,5,"RESPONSABLE BODEGA",0,0,'L',0);
 $pdf -> Output('digitadoInventario_'.$fechaHasta.'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.	 			  

?>