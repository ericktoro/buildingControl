<?php 
include('lib/config.php');

$idRecurso=$_GET['idRecurso'];
$idProyecto=$_COOKIE['Obra'];
session_start();
 $sql ="SELECT 
			  movimientobodegadetalle.movimientobodegadetalle_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  ".$prefijo."LOGABA.umedida.umedida_nombre,
			  date_format(movimientobodega.movimientobodega_fecha,'%d-%m-%Y') AS movimientobodega_fecha,
			  movimientobodega.movimientobodega_foliodoc,
			  movimientobodega.ordencompra_id,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  movimientobodega.movimientobodega_id,
			  `tipomovimiento`.tipomovimiento_es,
			  movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor  as pu,
			  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
			  `tipomovimiento`.tipomovimiento_nombre,
			  date_format(movimientobodega.movimientobodega_digitacion,'%d-%m-%Y') as digitacion,
			  movimientobodegadetalle.movimientobodegadetalle_cantidad 
			FROM
			  ".$prefijo."LOGABA.recurso
			  INNER JOIN movimientobodegadetalle ON (".$prefijo."LOGABA.recurso.recurso_id = movimientobodegadetalle.recurso_id)
			  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
			  LEFT OUTER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (movimientobodegadetalle.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  LEFT OUTER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN `tipomovimiento` ON (movimientobodega.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
              AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)			
			  
			WHERE
			  movimientobodega.proyecto_id = $idProyecto AND 
			  movimientobodegadetalle.recurso_id = $idRecurso
			GROUP BY movimientobodegadetalle.movimientobodegadetalle_id
			ORDER BY
			 
  DATE(movimientobodega.movimientobodega_fecha),
  DATE(movimientobodega.movimientobodega_digitacion),
  `tipomovimiento`.tipomovimiento_es";
	//print $sql;
	$results= $base8->GetArray($sql);
	
	foreach ($results as $result){
		$_SESSION['informe']['empresa_codigo'] = $result['empresa_codigo'];
		$_SESSION['informe']['empresa_nombre'] = $result['empresa_nombre'];
		$_SESSION['informe']['proyecto_nombre'] = $result['proyecto_nombre'];
		$_SESSION['informe']['recurso_nombre'] = $result['recurso_nombre'];
	}

	$_SESSION['informe']['cabezera'] = "TARJETA DE EXISTENCIA";
class PDF extends FPDF{ 
	
	function Header(){	
		
	//	 $this->Image("../".IMAGENES_DIR."logos/".$_SESSION['informe']['logo'],30,10,"30");
		 $this->SetFont("Arial","B",10);
		 $this->Cell(275,8,$_SESSION['informe']['cabezera'],1,0,'C',0);
		 $this->Ln(8);
		 $this->SetFont("Arial","B",8);
		 $this->Cell(40,5,"NOMBRE EMPRESA:",1,0,'L',0);
		 $this->Cell(205,5,$_SESSION['informe']['empresa_nombre'],1,0,'L',0);
		 $this->Cell(15,5,"PAGINA:",1,0,'L',0);
		 $this->Cell(15,5,$this->PageNo(). ' de {nb}',1,0,'L',0);
		 $this->Ln(5);
		    
		 $this->Cell(40,5,"NOMBRE OBRA:",1,0,'L',0);
		 $this->Cell(235,5,$_SESSION['informe']['proyecto_nombre'],1,0,'L',0);
		 $this->Ln(5);   
		
		 $this->Cell(40,5,"FECHA INFORME:",1,0,'L',0);
		 $this->Cell(60,5,date('d-m-Y H:i:s'),1,0,'L',0);
		 $this->Cell(40,5,"MATERIAL:",1,0,'L',0);
		 $this->Cell(135,5,$_SESSION['informe']['recurso_nombre'],1,0,'L',0);
		 
		 $this->Ln(7);	
		 $this->SetFont("Arial","B",7);
	     $this->SetFillColor(255,255,255);
	     $this->Cell(35,5,"",1,0,'C',1);
	     $this->Cell(54,5,"FISICO",1,0,'C',1);
	     $this->Cell(54,5,"VALORIZADO",1,0,'C',1);
	     $this->Cell(133,5,"",1,0,'C',1);
	   
	     $this->Ln(5);	
	     $this->SetFillColor(255,255,255);
	     $this->Cell(10,5,"FOLIO",1,0,'C',1);
	     $this->Cell(25,5,"FECHA EMISION",1,0,'C',1);
	     $this->Cell(18,5,"CANTIDAD E.",1,0,'C',1);
	     $this->Cell(18,5,"CANTIDAD S.",1,0,'C',1);
	     $this->Cell(18,5,"SALDO",1,0,'C',1);
	     $this->Cell(18,5,"VALOR E.",1,0,'C',1);
	     $this->Cell(18,5,"VALOR S.",1,0,'C',1);
	     $this->Cell(18,5,"$ TOTAL",1,0,'C',1);
	     $this->Cell(18,5,"PRECIO UNIT.",1,0,'C',1);
	     $this->Cell(20,5,"UM",1,0,'C',1);
	     $this->Cell(15,5,"OC",1,0,'C',1);
	     $this->Cell(30,5,"TIPO MOVIMIENTO",1,0,'C',1);
	     $this->Cell(50,5,"PARTIDA",1,0,'C',1);
	     $this->Ln(5);	
	}
	/*
	
	function Footer(){
		$this->SetY(-15);
	    $this->Cell(0,10,$this->PageNo(),0,0,'C');
	}
*/
}

$pdf=new PDF();
$pdf->AliasNbPages();	

$pdf->AddPage('L');	

   $array = array();
$array2 = array();
foreach ($results as $result2){	
		
		if($result2['tipomovimiento_es']== 'E'){ 
				$entradax=$result2['movimientobodegadetalle_cantidadbase']; $salidax=0; 
				$saldox = $saldox + $entradax;
				$entradaValorx = $result2['movimientobodegadetalle_cantidadbase'] / $result2['pu'];
				
				$salidaValorx = 0;
				$saldoValorx = $saldoValorx + $entradaValorx;				
				
		}
		else{ 
				$entradax=0; $salidax=$result2['movimientobodegadetalle_cantidadbase']; 
				$saldox = $saldox - $salidax;
				$salidaValorx = $result2['movimientobodegadetalle_cantidadbase'] / $result2['pu'];
				$entradaValorx = 0;
				$saldoValorx = $saldoValorx - $salidaValorx;
		}

		$array[$result2['movimientobodegadetalle_id']]=$saldox;
		$array2[$result2['movimientobodegadetalle_id']]=$saldoValorx;
}
   
  foreach ($results as $result){	
		
		//print_r($array);
		if($result['tipomovimiento_es']== 'E'){ 
				$salida=0; 
                $salidaValor = 0;
				$entrada=$result['movimientobodegadetalle_cantidadbase']; 
				$valor = $result['pu'];
				$entradaValor = $entrada * $valor;
				
				$cantidadTemp = $result['movimientobodegadetalle_cantidadbase'] / $result['movimientobodegadetalle_cantidad'];
                //$valor = $result['movimientobodegadetalle_punitario'] / $cantidadTemp;

		}
		else{ 
				$entrada=0; 
				$entradaValor = 0;
				$salida=$result['movimientobodegadetalle_cantidadbase']; 
				$valor = $result['pu'];
				$salidaValor = $salida * $valor;


		}
		
   	   $pdf->SetFont("Arial","B",7);
	   $pdf->SetFillColor(255,255,255);
	   $pdf->Cell(10,5,$result['movimientobodega_foliodoc'],1,0,'C',1);
	   $pdf->Cell(25,5,$result['movimientobodega_fecha'],1,0,'C',1);
	   $pdf->Cell(18,5,formatoNumero2($entrada,2),1,0,'R',1);
	   $pdf->Cell(18,5,formatoNumero2($salida,2),1,0,'R',1);
	   $pdf->Cell(18,5,formatoNumero2($array[$result['movimientobodegadetalle_id']],2),1,0,'R',1);
	   $pdf->Cell(18,5,formatoNumero2($entradaValor,0),1,0,'R',1);
	   $pdf->Cell(18,5,formatoNumero2($salidaValor,0),1,0,'R',1);
	   $pdf->Cell(18,5,formatoNumero2($array2[$result['movimientobodegadetalle_id']],0),1,0,'R',1);
	   $pdf->Cell(18,5,formatoNumero2($valor,0),1,0,'R',1);
	   $pdf->Cell(20,5,$result['umedida_nombre'],1,0,'L',1);
	   $pdf->Cell(15,5,$result['ordencompra_id'],1,0,'R',1);
	   $pdf->Cell(30,5,substr ($result['tipomovimiento_nombre'], 0, 17),1,0,'L',1);
	   $pdf->Cell(50,5,substr ($result['partida_nombre'], 0, 32),1,0,'L',1);
	   $pdf->Ln(5);	
   }
   
//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p�gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
	   $pdf -> Output('examinadorMovMaterial'.$idRecurso.'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.		 */	 			  

?>