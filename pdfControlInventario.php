<?php 
include('lib/config.php');

$fechaHasta=$_GET['fecha'];
$idProyecto=$_GET['idProyecto'];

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


$sql=" SELECT 
		  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id,
		  ".$prefijo."LOGABA.recurso.recurso_nombre,
		  MAX(".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id) AS tipomovimiento_id,
		  MAX(DATE_FORMAT(".$prefijo."LOGOBR.movimientobodega.movimientobodega_fecha, '%d-%m-%Y')) AS movimientobodega_fecha,
		  ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor AS preciounitario,
		  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS stock,
		  ".$prefijo."LOGABA.umedida.umedida_corto,
		  
		  (".$prefijo."LOGABA.recursoumedida.recursoumedida_factor * ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * (SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)))) AS precio
		FROM
		  ".$prefijo."LOGOBR.movimientobodegadetalle
		  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodega.movimientobodega_id)
		  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
		  INNER JOIN tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
		  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
		  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
		  AND (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
		WHERE
		  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto AND 
		  `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_fecha <= '".$fechaHasta."'
		GROUP BY `".$prefijo."LOGABA`.`recurso`.recurso_id
		ORDER BY `".$prefijo."LOGABA`.`recurso`.recurso_nombre";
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
   
    $pdf->SetFont("Arial","B",6);
   $pdf->Cell(154,5,"ARTICULO","LBT",0,'C',0);
   $pdf->Cell(40,5,"N ".utf8_decode('º')." DE PAGINA".$pdf->PageNo().'/{nb}',"RTB",0,'R',0);
   $pdf->Ln(7);
    
  
 $pdf->SetFont("Arial","B",6);	  
 $pdf->SetFillColor(184,224,255);
 $pdf->Cell(126,5,"INFORMACI".utf8_decode('Ó')."N SISTEMA LOG".utf8_decode('Í')."STICA","LBT",0,'C',1);
 $pdf->Cell(68,5,"INVENTARIO","1",0,'C',1);
 $pdf->Ln(5);
 $pdf->SetFont("Arial","B",5);
 $pdf->Cell(10,3,"","LRT",0,'C',1);
 $pdf->Cell(38,3,"DETALLE ","LRT",0,'C',1);
 $pdf->Cell(10,3,"","LRT",0,'C',1);
 $pdf->Cell(19,3,"TOTAL STOCK","LRT",0,'C',1);
 
 $pdf->Cell(5,3,"","LRT",0,'C',1);
 
 $pdf->Cell(18,3,"VALORIZACI".utf8_decode('Ó')."N","LRT",0,'C',1);
 $pdf->Cell(18,3,"FECHA ".utf8_decode('Ú')."LTIMO","LRT",0,'C',1);
 $pdf->Cell(8,3,"","LRT",0,'C',1);
 $pdf->Cell(21,3,"CANTIDAD EN","LRT",0,'C',1);
 $pdf->Cell(21,3,"UBICACI".utf8_decode('Ó')."N","LRT",0,'C',1);
 $pdf->Cell(26,3,"OBSERVACIONES","LRT",0,'C',1);
 $pdf->Ln(3);
 $pdf->Cell(10,2,"C".utf8_decode('Ó')."DIGO","LRB",0,'C',1);
 $pdf->Cell(38,2,"DEL INSUMO ","LRB",0,'C',1);
 $pdf->Cell(10,2,"VALOR $","LRB",0,'C',1);
 $pdf->Cell(19,2,"EN BODEGA","LRB",0,'C',1);
 
 $pdf->Cell(5,2,"U.M","LRB",0,'C',1);
 
 $pdf->Cell(18,2,"DE STOCK","LRB",0,'C',1);
 $pdf->Cell(18,2,"MOVIMIENTO","LRB",0,'C',1);
 $pdf->Cell(8,2,"TIPO","LRB",0,'C',1);
 $pdf->Cell(21,2,"BODEGA","LRB",0,'C',1);
 $pdf->Cell(21,2,"","LRB",0,'C',1);
 $pdf->Cell(26,2,"","LRB",0,'C',1);
 $pdf->Ln(2);
  $sumaValorizado=0;
 

foreach ($results as $result){
							
							
							$sumaValorizado=$sumaValorizado+$result['precio'];						 
							 
							 $pdf->Cell(10,5,$result['recurso_id'],"1",0,'C',0);
							 $pdf->SetFont("Arial","",4);
							 $pdf->Cell(38,5,$result['recurso_nombre'],"1",0,'L',0);
							 $pdf->SetFont("Arial","",5);
							 $pdf->Cell(10,5,number_format($result['preciounitario'],0,",","."),"1",0,'R',0);
							 $pdf->Cell(19,5,number_format($result['stock'],2,",","."),"1",0,'R',0);
							 
							 $pdf->Cell(5,5,$result['umedida_corto'],"1",0,'C',0);
							 
							 $pdf->Cell(18,5,number_format($result['precio'],2,",","."),"1",0,'R',0);
							 $pdf->Cell(18,5,$result['movimientobodega_fecha'],"1",0,'C',0);
							 $pdf->Cell(8,5,$result['tipomovimiento_id'],"1",0,'C',0);
							 $pdf->Cell(21,5,"","1",0,'C',0);
							 $pdf->Cell(21,5,"","1",0,'C',0);
							 $pdf->Cell(26,5,"","1",0,'C',0);
							 $pdf->Ln(5);
				

}


 $pdf->Cell(58,5,"",0,0,'R',0);
 $pdf->Cell(19,5,"TOTAL","1",0,'R',0);
 $pdf->Cell(5,5,"","1",0,'R',0);
 $pdf->Cell(18,5,number_format($sumaValorizado,2,",","."),"1",0,'R',0);
 $pdf->Cell(94,5,"",0,0,'C',0); 
 $pdf->Ln(10);
 $pdf->SetFont("Arial","",6);
 $pdf->Cell(80,5,"INVENTARIO REALIZADO POR",0,0,'R',0);
 $pdf->Cell(20,5,"",0,0,'R',0);	 
 $pdf->Cell(60,5,"RESPONSABLE BODEGA",0,0,'L',0);
 $pdf -> Output('controlInventario_'.$fechaHasta.'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.	 			  

?>