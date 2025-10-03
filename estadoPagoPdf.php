<?php
include('lib/config.php');
//$base2->debug=true;

$estadopago_id=$_GET['estadopago_id'];
$idSubContrato=$_GET['idSubContrato'];

$sql="  SELECT 
		  subcontratoF.subcontrato_id,
		  subcontratoF.subcontrato_nombre,
		  subcontratoF.subcontrato_fecha,
		  subcontratoF.subcontrato_estado,
		  subcontratoF.usuario_id,
		  subcontratoF.subcontrato_folioobra,
		  ".$prefijo."logistica.proveedor.proveedor_nombre,
		  ".$prefijo."logistica.proveedor.proveedor_rut,
		  ".$prefijo."logistica.proveedor.proveedor_dv,
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		  ".$prefijo."GESPRO.proyecto.proyecto_codigo,
		  ".$prefijo."remuneracion.empresa.empresa_nombre,
		  ".$prefijo."remuneracion.empresa.empresa_codigo,
		  ".$prefijo."remuneracion.empresa.empresa_rut,
		  ".$prefijo."remuneracion.empresa.empresa_rutnum,
		  ".$prefijo."remuneracion.empresa.empresa_dv,
		  ".$prefijo."remuneracion.empresa.empresa_direccion,
		  ".$prefijo."remuneracion.empresa.empresa_replegnombre,
		  ".$prefijo."remuneracion.empresa.empresa_replegrut,
		  ".$prefijo."remuneracion.empresa.empresa_logo,
		  subcontratoF.subcontratotipo_id,
		  date_format(subcontratoF.subcontrato_fecha, '%d') AS dia,
		  date_format(subcontratoF.subcontrato_fecha, '%m') AS mes,
		  date_format(subcontratoF.subcontrato_fecha, '%Y') AS ano,
		  ".$prefijo."logistica.proveedor.proveedor_replegal,
		  ".$prefijo."logistica.proveedor.proveedor_direccion,
		  c.comuna_nombre AS comuna,
		  c.comuna_ciudad AS ciudad,
		  e.empresa_nombre AS inmobiliaria,
		  date_format(".$prefijo."GESPRO.proyecto.proyecto_inicioobra, '%d') AS diaI,
		  date_format(".$prefijo."GESPRO.proyecto.proyecto_inicioobra, '%m') AS mesI,
		  date_format(".$prefijo."GESPRO.proyecto.proyecto_inicioobra, '%Y') AS anoI,
		  date_format(".$prefijo."GESPRO.proyecto.proyecto_terminoobra, '%d') AS diaT,
		  date_format(".$prefijo."GESPRO.proyecto.proyecto_terminoobra, '%m') AS mesT,
		  date_format(".$prefijo."GESPRO.proyecto.proyecto_terminoobra, '%Y') AS anoT
		FROM
		  ".$prefijo."logistica.proveedor
		  INNER JOIN subcontratoF ON (".$prefijo."logistica.proveedor.proveedor_id = subcontratoF.proveedor_id)
		  INNER JOIN ".$prefijo."GESPRO.proyecto ON (subcontratoF.proyecto_id = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
		  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
		  LEFT JOIN ".$prefijo."GESPRO.comuna c ON (".$prefijo."logistica.proveedor.comuna_codigo = c.comuna_codigo)
		  LEFT JOIN ".$prefijo."remuneracion.empresa e ON (".$prefijo."GESPRO.proyecto.proyecto_inmobiliaria = e.empresa_codigo)
		WHERE
		  subcontratoF.subcontrato_id = $idSubContrato";
$subcontrato= $base8->GetRow($sql);

$sql="SELECT
		  DATE_FORMAT(estadopagoF.estadopago_fecha,'%d-%m-%Y') as estadopago_fecha,
		  estadopagoF.estadopago_estado
		FROM
		  estadopagoF
		WHERE
		  estadopagoF.estadopago_transaccion = $estadopago_id
		GROUP BY
		  estadopagoF.estadopago_transaccion";
$estadoPago= $base8->GetRow($sql);

$sql="	SELECT 
		  `subcontratodetalle`.subcontratodetalle_descripcion,
		  `subcontratodetalle`.subcontratodetalle_cantidad,
		  `subcontratodetalle`.subcontratodetalle_punitario,
		  `subcontratodetalle`.subcontratodetalle_total,
		  `subcontratodetalle`.subcontratodetalle_id,
		  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
		  `".$prefijo."LOGABA`.`umedida`.umedida_nombre,
		  `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id
		FROM
		  `".$prefijo."LOGPRE`.`presupuestopartida`
		  INNER JOIN `subcontratodetalle` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = `subcontratodetalle`.presupuestopartida_id)
		  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
		  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`subcontratodetalle`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
		WHERE
		  `subcontratodetalle`.subcontrato_id = $idSubContrato 
		ORDER BY 
		   `subcontratodetalle`.subcontratodetalle_descripcion";
$resultado= $base8->Execute($sql); 
$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

$sql="  SELECT 
		  `subcontratoF`.subcontrato_retencion
		FROM
		  `subcontratodetalle`
		  INNER JOIN estadopagoF ON (`subcontratodetalle`.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
		  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
		WHERE
		  estadopagoF.estadopago_transaccion = $estadopago_id
		GROUP BY
		  estadopagoF.estadopago_transaccion";
$retencion= $base8->GetOne($sql); 


/////////////////////////////////////////PDF/////////////////////////////////////////////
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

///////////////////////////////////////////////////////////////////////////////////////

$pdf = new PDF('P','mm','Letter'); // Creamos una instancia de la clase HTML2FPDF	

$pdf->AliasNbPages();

$pdf->SetTopMargin(20); 
$pdf->SetFont("Arial","B",10);
$pdf->AddPage('L'); // Creamos una pagina
if ($subcontrato['subcontrato_estado'] < 6){
			$ruta=IMAGENES_DIR."novalida.jpg";
			$pdf->Image($ruta,30,50);
			
			}

$pdf->SetY(-260);

$pdf->Image(IMAGENES_DIR."logos/".$subcontrato['empresa_logo'],40,10,"40");
$pdf->SetFont("Arial","B",10);
$pdf->Cell(255,6,"COMPROBANTE DE ESTADO DE PAGO",1,0,'C',0);
$pdf->Ln();
$pdf->SetFont("Arial","B",8);
$pdf->Cell(50,5,"NOMBRE EMPRESA:",1,0,'L',0);
$pdf->Cell(156,5,$subcontrato['empresa_nombre'],1,0,'L',0);
$pdf->Cell(49,5,"","LRT",0,'C',0);
$pdf->Ln(5);
    
$pdf->Cell(50,5,"NOMBRE OBRA:",1,0,'L',0);
$pdf->Cell(156,5,$subcontrato['proyecto_nombre'],1,0,'L',0);
$pdf->SetFont("Arial","B",15);	
$pdf->Cell(49,5,"FOLIO ".$estadopago_id,"LR",0,'C',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(50,5,"FECHA:",1,0,'L',0);
$pdf->Cell(156,5,$estadoPago['estadopago_fecha'],1,0,'L',0);
$pdf->Cell(49,5,"","LRB",0,'C',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(50,5,"N SUBCONTRATO ASOCIADO:",1,0,'L',0);
$pdf->Cell(156,5,$idSubContrato,1,0,'L',0);
$pdf->Cell(24,5,"N  E.P:",1,0,'L',0);
$pdf->Cell(25,5,'',1,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(50,5,"PROVEEDOR:",1,0,'L',0);
$pdf->Cell(156,5,$subcontrato['proveedor_nombre'],1,0,'L',0);
$pdf->Cell(24,5,"RUT:",1,0,'L',0);
$pdf->Cell(25,5,formatoNumero($subcontrato['proveedor_rut']).'-'.$subcontrato['proveedor_dv'],1,0,'L',0);
$pdf->Ln(10);


$pdf->SetFont("Arial","B",6);
$pdf->SetFillColor(255,255,255);
$pdf->Cell(180,5,"",0,0,'C',0);
$pdf->Cell(25,5,"NUEVO AVANCE",1,0,'C',1);
$pdf->Cell(25,5,"ACUMULADO",1,0,'C',1);
$pdf->Cell(25,5,"A PAGO",1,0,'C',1);
$pdf->Ln();
$pdf->Cell(8,5,"ITEM",1,0,'C',1);
$pdf->Cell(55,5,"DESCRIPCION",1,0,'C',1);
$pdf->Cell(54,5,"PARTIDA",1,0,'C',1);
$pdf->Cell(11,5,"U.M.",1,0,'C',1);
$pdf->Cell(15,5,"CANTIDAD",1,0,'C',1);
$pdf->Cell(18,5,"P.U. $",1,0,'C',1);
$pdf->Cell(19,5,"TOTAL $",1,0,'C',1);
$pdf->Cell(7,5,"%",1,0,'C',1);
$pdf->Cell(18,5,"$",1,0,'C',1);
$pdf->Cell(7,5,"%",1,0,'C',1);
$pdf->Cell(18,5,"$",1,0,'C',1);
$pdf->Cell(7,5,"%",1,0,'C',1);
$pdf->Cell(18,5,"$",1,0,'C',1);
$pdf->Ln();


$x=1;
$y=1;
foreach($results as $result) 
     {	
	 
	 $sql=" SELECT 
			  SUM(`estadopagoF`.estadopago_valor) valor,
			  SUM(`estadopagoF`.estadopago_porcentaje) porcentaje,
			  SUM(`estadopagoF`.estadopago_retencionvalor) retencion
			FROM
			  `estadopagoF`
			WHERE
			  `estadopagoF`.subcontratodetalle_id = ".$result['subcontratodetalle_id']." AND 
			   `estadopagoF`.estadopago_transaccion < $estadopago_id
			GROUP BY `estadopagoF`.subcontratodetalle_id";
	 $actual= $base8->GetRow($sql);
	 
	 $porcenta=$actual['porcentaje'];
	 $valr=$actual['valor'];
	 $retencionActual=$actual['retencion'];
	 if($porcenta == ''){ $porcenta = 0; }
	 if($valr == ''){ $valr = 0; }
	 if($retencionActual == ''){ $retencionActual = 0; }
	 
	  $sql=" SELECT 
			  SUM(`estadopagoF`.estadopago_valor) valor,
			  SUM(`estadopagoF`.estadopago_porcentaje) porcentaje
			FROM
			  `estadopagoF`
			WHERE
			  `estadopagoF`.subcontratodetalle_id = ".$result['subcontratodetalle_id']." AND 
			   `estadopagoF`.estadopago_transaccion <= $estadopago_id
			GROUP BY `estadopagoF`.subcontratodetalle_id";
	 $nuevo= $base8->GetRow($sql);
	 
	 //$cuentaString = strlen($result2['recurso_nombre']);
	 $string = chunk_split($result['subcontratodetalle_descripcion'],39,'~');
	 list($descripcion,$descripcion2) = explode("~",$string);
	 
	 $string = chunk_split($result['partida_nombre'],35,'~');
	 list($partida,$partida2) = explode("~",$string);
	 
	 $porcentaN = $nuevo['porcentaje'] - $porcenta;
	 $valrN = $nuevo['valor'] - $valr;
	 
	$pdf->Cell(8,5,$x,1,0,'C',0);
	$pdf->Cell(55,5,$descripcion,1,0,'L',0);
	$pdf->Cell(54,5,$partida,1,0,'L',0);
	$pdf->Cell(11,5,$result['umedida_nombre'],1,0,'C',0);
	$pdf->Cell(15,5,formatoNumero($result['subcontratodetalle_cantidad']),1,0,'R',0);
	$pdf->Cell(18,5,formatoNumero($result['subcontratodetalle_punitario']),1,0,'R',0);
	$pdf->Cell(19,5,formatoNumero($result['subcontratodetalle_total']),1,0,'R',0);
	$pdf->Cell(7,5,formatoNumero2($nuevo['porcentaje'],1),1,0,'R',0);
	$pdf->Cell(18,5,formatoNumero($nuevo['valor']),1,0,'R',0);
	$pdf->Cell(7,5,formatoNumero2($porcenta,1),1,0,'R',0);
	$pdf->Cell(18,5,formatoNumero($valr),1,0,'R',0);
	$pdf->Cell(7,5,formatoNumero2($porcentaN,1),1,0,'R',0);
	$pdf->Cell(18,5,formatoNumero($valrN),1,0,'R',0);

	$pdf->Ln();
	 
	 $x++;	
	 $y++;
	$total = $total + $result['subcontratodetalle_total'];
	$porcentajeActual = $porcentajeActual + $porcenta;
	$valorActual = $valorActual + $valr;
	
	$retencionActualT = $retencionActualT + $retencionActual;
	
	
	$porcentajeNuevo = $porcentajeNuevo + $porcentaN;
	$valorNuevo = $valorNuevo + $valrN;

	$porcentajeFinal = $porcentajeFinal + $nuevo['porcentaje'];
	$valorFinal = $valorFinal + $nuevo['valor'];
	
	 if($y > 15){ $pdf->AddPage('L'); $y=0; }
	 
	} 

   

	$x--;	 
	$porcentajeActual = ($valorActual * 100) / $total;
	$porcentajeNuevo = ($valorNuevo * 100) / $total;
	$porcentajeFinal = $porcentajeFinal / $x;
	
	$retencionTotal = ($total * $retencion) / 100;
	
	$retencionPago = ($valorNuevo * $retencion) / 100;
	$totalAPagar = $valorNuevo - $retencionPago;
	
	$pdf->Cell(128,5,"",0,0,'R',0);
	$pdf->Cell(33,5,"SUBTOTALES",1,0,'L',1);
	$pdf->Cell(19,5,formatoNumero($total),1,0,'R',1);
	$pdf->Cell(7,5,formatoNumero2($porcentajeFinal,1),1,0,'R',1);
	$pdf->Cell(18,5,formatoNumero($valorFinal),1,0,'R',1);
	$pdf->Cell(7,5,formatoNumero2($porcentajeActual,1),1,0,'R',1);
	$pdf->Cell(18,5,formatoNumero($valorActual),1,0,'R',1);
	$pdf->Cell(7,5,formatoNumero2($porcentajeNuevo,1),1,0,'R',1);
	$pdf->Cell(18,5,formatoNumero($valorNuevo),1,0,'R',1);

	$pdf->Ln(5);
	
	$pdf->Cell(128,5,"",0,0,'R',0);
	$pdf->Cell(33,5,"RETENCIONES ".$retencion." %",1,0,'L',1);
	$pdf->Cell(19,5,formatoNumero($retencionTotal),1,0,'R',1);
	$pdf->Cell(32,5,'',1,0,'R',1);
	$pdf->Cell(18,5,formatoNumero($retencionActualT),1,0,'R',1);
	$pdf->Cell(7,5,'',1,0,'R',1);
	$pdf->Cell(18,5,formatoNumero($retencionPago),1,0,'R',1);
	
	$pdf->Ln(10);
	
	$pdf->Cell(128,5,"",0,0,'R',0);
	$pdf->Cell(109,5,"TOTAL A PAGAR",1,0,'L',1);
	$pdf->Cell(18,5,formatoNumero($totalAPagar),1,0,'R',1);

   $pdf->Ln();

   $pdf->Image(IMAGENES_DIR."linea_profesional.jpg",65,190,30);
   $pdf->Image(IMAGENES_DIR."linea_administrativo.jpg",105,190,30);
   $pdf->Image(IMAGENES_DIR."linea_subgerente.jpg",145,190,30);   
   $pdf->Image(IMAGENES_DIR."linea_gerente_const.jpg",185,190,30);   
   
   
   
   if($estadoPago['estadopago_estado'] == 3){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-3.jpg',60,165,40);
   }
   
   if($estadoPago['estadopago_estado'] == 4){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-3.jpg',60,165,40);
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-5.jpg',100,165,40);
   }
   
   if($estadoPago['estadopago_estado'] == 5){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-3.jpg',60,165,40);
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-5.jpg',100,165,40);
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-4.jpg',140,165,40);
   }
   
   if($estadoPago['estadopago_estado'] == 6){
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-3.jpg',60,165,40);
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-5.jpg',100,165,40);
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-4.jpg',145,165,40);
   $pdf->Image(IMAGENES_DIR.'firmas/'.$subcontrato['proyecto_codigo'].'-6.jpg',175,165,40);
   }
   
   else
   {
  // $pdf->Cell(48,5,"",0,0,'R',0);
   }


$pdf -> Output('estado_de_pago_'.$estadopago_id.'.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.			 			  


?>
