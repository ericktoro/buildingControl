<?php 
include('lib/config.php');

	 if (isset($_GET['start_date']))
     {
          $start_date = $_GET['start_date'];
     }
	 if (isset($_GET['end_date']))
     {
          $end_date = $_GET['end_date'];
     }
	 if (isset($_GET['busqueda']))
     {
          $busqueda = $_GET['busqueda'];
     }
	
     $idProyecto=$_COOKIE['Obra'];
	 
		$sql="  SELECT 
				  `proyecto`.proyecto_nombre,
				  `".$prefijo."remuneracion`.`empresa`.empresa_nombre,
				  `".$prefijo."remuneracion`.`empresa`.empresa_rut,
				  `".$prefijo."remuneracion`.`empresa`.empresa_rutnum,
				  `".$prefijo."remuneracion`.`empresa`.empresa_dv,
				  `".$prefijo."remuneracion`.`empresa`.empresa_codigo,
				  `".$prefijo."remuneracion`.`empresa`.empresa_logo
				FROM
				  `proyecto`
				  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`proyecto`.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
				WHERE
				  `proyecto`.proyecto_codigo = $idProyecto";
		$resultx= $base6->GetRow($sql);

		$sql=" SELECT 
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopagoF_id,
			  `".$prefijo."LOGOBR`.`estadopagoF`.presupuestopartida_id,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_fecha,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_valor,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_folio,
			  `".$prefijo."LOGOBR`.`estadopagoF`.subcontratodetalle_id,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_porcentaje,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_transaccion,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_estado,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_comentario,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_retencionvalor,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_descripcion,
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_cantidad,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_punitario,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_total,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_rut,
			  `".$prefijo."logistica`.`proveedor`.proveedor_dv,
			  ".$prefijo."LOGOBR.subcontratoF.subcontrato_id,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_id
			FROM
			  `".$prefijo."LOGOBR`.`subcontratodetalle`
			  INNER JOIN `".$prefijo."LOGOBR`.`estadopagoF` ON (`".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_id = `".$prefijo."LOGOBR`.`estadopagoF`.subcontratodetalle_id)
			  INNER JOIN `".$prefijo."LOGOBR`.`subcontratoF` ON (`".$prefijo."LOGOBR`.`subcontratodetalle`.subcontrato_id = `".$prefijo."LOGOBR`.`subcontratoF`.subcontrato_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGOBR`.`subcontratodetalle`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (`".$prefijo."LOGOBR`.`subcontratoF`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
			WHERE
			  `".$prefijo."LOGOBR`.`subcontratoF`.proyecto_id = $idProyecto AND
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_fecha >= '$start_date' AND 
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_fecha <= '$end_date' ";	 
			  
	 if($busqueda != ""){ $sql.=" AND (`".$prefijo."LOGOBR`.`estadopagoF`.estadopago_transaccion = '$busqueda' "; }	
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_nombre LIKE '%$busqueda%' "; }
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_rut LIKE '$busqueda%') "; }

	 $sql.="ORDER BY
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_transaccion";
	 	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);
	 $resultsTot= $base8->GetArray($sql);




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

$pdf->AddPage('L');	

   $pdf->Image(IMAGENES_DIR."logos/".$resultx['empresa_logo'],40,10,"40");
  // $pdf->Ln(5);
   $pdf->Cell(277,8,"EXAMINADOR DE ESTADOS DE PAGOS",1,0,'C',0);
   $pdf->Ln(8);
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(30,5,"NOMBRE EMPRESA:",1,0,'L',0);
   $pdf->Cell(65,5,$resultx['empresa_nombre'],1,0,'L',0);
   $pdf->Cell(30,5,"RUT EMPRESA:",1,0,'L',0);
   $pdf->Cell(57,5,$resultx['empresa_rut'],1,0,'L',0);    
   $pdf->Cell(30,5,"NOMBRE OBRA:",1,0,'L',0);
   $pdf->Cell(65,5,$resultx['proyecto_nombre'],1,0,'L',0);

   $pdf->Ln(8);	


   $pdf->SetFillColor(255,255,255);
   $pdf->Cell(12,5,"N E.P.",1,0,'C',1);
   $pdf->Cell(12,5,"N S.C.",1,0,'C',1);
   $pdf->Cell(8,5,"VPT",1,0,'C',1);
   $pdf->Cell(8,5,"VPO",1,0,'C',1);
   $pdf->Cell(8,5,"VJA",1,0,'C',1);
   $pdf->Cell(8,5,"VS",1,0,'C',1);
   $pdf->Cell(8,5,"VGC",1,0,'C',1);
   $pdf->Cell(44,5,"DESCRICPION",1,0,'C',1);
   $pdf->Cell(42,5,"PARTIDA",1,0,'C',1);
   $pdf->Cell(35,5,"PROVEEDOR",1,0,'C',1);
   $pdf->Cell(17,5,"RUT",1,0,'C',1);
   $pdf->Cell(15,5,"% A PAGO",1,0,'C',1);
   $pdf->Cell(20,5,"$ A PAGO",1,0,'C',1);
   $pdf->Cell(20,5,"$ ACUMULADO",1,0,'C',1);
   $pdf->Cell(20,5,"$ TOTAL",1,0,'C',1);
   $pdf->Ln(5);	
   $pdf->SetFont("Arial","",7);	  
   
 
 foreach($results AS $result)
{
    $sql="SELECT 
			  SUM(`estadopagoF`.estadopago_valor) AS valor
			FROM
			  `subcontratodetalle`
			  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
			  INNER JOIN `estadopagoF` ON (`subcontratodetalle`.subcontratodetalle_id = `estadopagoF`.subcontratodetalle_id)
			WHERE
			  `subcontratodetalle`.subcontratodetalle_id = ".$result['subcontratodetalle_id']." AND
  			  estadopagoF.estadopago_fecha <= '".$result['estadopago_fecha']."'";
	 $acumulado=$base8->GetOne($sql);
	 
	if($result['estadopago_estado'] == 1){ 
	    $vpt='NO';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 2){  
	 	$vpt='SI';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 3){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 4){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 5){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 6){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='SI';
		$vgg='SI';
	 }
	 
	$string = chunk_split($result['subcontratodetalle_descripcion'],26,'~');
	list($descripcion,$descripcion2) = explode("~",$string);
	
	$string = chunk_split($result['partida_nombre'],25,'~');
	list($partida_nombre,$partida_nombre2) = explode("~",$string);
	
	$string = chunk_split($result['proveedor_nombre'],21,'~');
	list($proveedor_nombre,$proveedor_nombre2) = explode("~",$string);
	
   //$pdf->SetFillColor(184,224,255);
   $pdf->SetFont("Arial","",7);
   $pdf->Cell(12,5,$result['estadopago_transaccion'],1,0,'C',0);
   $pdf->Cell(12,5,$result['subcontrato_id'],1,0,'C',0);
   $pdf->Cell(8,5,$vpt,1,0,'C',0);
   $pdf->Cell(8,5,$vpo,1,0,'C',0);
   $pdf->Cell(8,5,$vs,1,0,'C',0);
   $pdf->Cell(8,5,$vja,1,0,'C',0);
   $pdf->Cell(8,5,$vgc,1,0,'C',0);
   $pdf->Cell(44,5,$descripcion,1,0,'L',0);
   $pdf->Cell(42,5,$partida_nombre,1,0,'L',0);
   $pdf->Cell(35,5,$proveedor_nombre,1,0,'L',0);
   $pdf->Cell(17,5,number_format($result['proveedor_rut'])."-".$result['proveedor_dv'],1,0,'C',0);
   $pdf->Cell(15,5,"% ".number_format($result['estadopago_porcentaje'],2,",","."),1,0,'C',0);
   $pdf->Cell(20,5,"$ ".number_format($result['estadopago_valor'],0,",","."),1,0,'R',0);
   $pdf->Cell(20,5,"$ ".number_format($acumulado,0,",","."),1,0,'R',0);
   $pdf->Cell(20,5,"$ ".number_format($result['subcontratodetalle_total'],0,",","."),1,0,'R',0);
   $pdf->Ln();	
   $pdf->SetFont("Arial","",7);		
  
   $total = $total + $result['estadopago_valor'];
   $epcursadosT = $epcursadosT + $acumulado;
   $epcursadosTR = $epcursadosTR + $result['subcontratodetalle_total'];
   if($result['estadopago_estado'] == 6){ $total2 = $total2 + $result['estadopago_valor']; }
} 		 

   $pdf->Ln(5);
	//$pdf->SetFillColor(184,224,255);
   $pdf->SetFont("Arial","",7);
   $pdf->Cell(177,5,"",0,0,'C',0);
   $pdf->Cell(40,5,"TOTAL CURSADOS:",1,0,'L',1);
   $pdf->Cell(20,5,"$ ".number_format($total,2,",","."),1,0,'C',0);
   $pdf->Cell(20,5,"",0,0,'R',0);
   $pdf->Cell(20,5,"$ ".number_format($epcursadosTR,0,",","."),1,0,'R',0);
   $pdf->Ln();	
   $pdf->SetFont("Arial","",7);	
   
   $pdf->SetFont("Arial","",7);
   $pdf->Cell(177,5,"",0,0,'C',0);
   $pdf->Cell(40,5,"TOTAL CARGADOS:",1,0,'L',1);
   $pdf->Cell(20,5,"$ ".number_format($total2,2,",","."),1,0,'C',0);
   $pdf->Cell(20,5,"",0,0,'R',0);
   $pdf->Cell(20,5,"",0,0,'R',0);
   $pdf->Ln();	
   $pdf->SetFont("Arial","",7);		


//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p?gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('estados_de_pago.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.		 */	 			  

?>