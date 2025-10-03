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
			  `subcontratoF`.subcontrato_id,
			  `subcontratoF`.subcontrato_nombre,
			  `subcontratoF`.subcontrato_fecha,
			  `subcontratoF`.subcontrato_estado,
			  `subcontratoF`.subcontrato_fechainicio,
			  `subcontratoF`.subcontrato_fechafinal,
			  `subcontratoF`.subcontrato_retencion,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_rut,
			  `".$prefijo."logistica`.`proveedor`.proveedor_dv,
			  (SELECT
				  SUM(`subcontratodetalle`.subcontratodetalle_total)
			   FROM
					`subcontratodetalle`
			   WHERE
					`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id
			   GROUP BY `subcontratodetalle`.subcontrato_id) AS monto
			FROM
			  `".$prefijo."logistica`.`proveedor`
			  INNER JOIN `subcontratoF` ON (`".$prefijo."logistica`.`proveedor`.proveedor_id = `subcontratoF`.proveedor_id) 
			WHERE
  			  subcontratoF.proyecto_id = $idProyecto AND
			  subcontratoF.subcontrato_fecha >= '$start_date' AND 
			  subcontratoF.subcontrato_fecha <= '$end_date' "; 
			  
	 if($busqueda != ""){ $sql.=" AND (`subcontratoF`.subcontrato_id = '$busqueda' "; }	
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_nombre LIKE '%$busqueda%' "; }
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_rut LIKE '$busqueda%') "; }

	 $sql.="ORDER BY
			  subcontratoF.subcontrato_id";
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
   $pdf->Cell(277,8,"EXAMINADOR DE SUBCONTRATOS",1,0,'C',0);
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
   $pdf->Cell(12,5,"N  S.C.",1,0,'C',1);
   $pdf->Cell(8,5,"VJA",1,0,'C',1);
   $pdf->Cell(8,5,"VPT",1,0,'C',1);
   $pdf->Cell(8,5,"VPO",1,0,'C',1);
   $pdf->Cell(8,5,"VS",1,0,'C',1);
   $pdf->Cell(8,5,"VGC",1,0,'C',1);
   $pdf->Cell(8,5,"VGG",1,0,'C',1);
   $pdf->Cell(52,5,"SUBCONTRATO",1,0,'C',1);
   $pdf->Cell(20,5,"COSTO",1,0,'C',1);
   $pdf->Cell(20,5,"ANEXOS",1,0,'C',1);
   $pdf->Cell(21,5,"TOTAL",1,0,'C',1);
   $pdf->Cell(25,5,"E.P. CURSADOS",1,0,'C',1);
   $pdf->Cell(25,5,"E.P. CANCELADOS",1,0,'C',1);
   $pdf->Cell(25,5,"E.P. PENDIENTES",1,0,'C',1);
   $pdf->Cell(29,5,"RETENCIONES ACUM.",1,0,'C',1);
   $pdf->Ln(5);	
   $pdf->SetFont("Arial","",7);	  
   
 
 foreach($results as $result)
{
    $sql="SELECT 
			  SUM(`estadopagoF`.estadopago_valor) AS valor,
			  SUM(`estadopagoF`.estadopago_retencionvalor) AS retencion
			FROM
			  `estadopagoF`
			  INNER JOIN subcontratodetalle ON (`estadopagoF`.subcontratodetalle_id = subcontratodetalle.subcontratodetalle_id)
			WHERE
			  subcontratodetalle.subcontrato_id = ".$result['subcontrato_id']."
			GROUP BY
			  subcontratodetalle.subcontrato_id";
	 $epcursados=$base8->GetRow($sql);
	 
	if($result['subcontrato_estado'] == 1){ 
	    $vpt='NO';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 2){  
	 	$vpt='SI';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 3){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 4){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 5){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 6){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='SI';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 7){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='SI';
		$vgg='SI';
	 }
	 
	$string = chunk_split($result['subcontrato_nombre'],34,'~');
	list($descripcion,$descripcion2) = explode("~",$string);

   //$pdf->SetFillColor(184,224,255);
   $pdf->SetFont("Arial","",7);
   $pdf->Cell(12,5,$result['subcontrato_id'],1,0,'C',0);
   $pdf->Cell(8,5,$vpt,1,0,'C',0);
   $pdf->Cell(8,5,$vpo,1,0,'C',0);
   $pdf->Cell(8,5,$vs,1,0,'C',0);
   $pdf->Cell(8,5,$vja,1,0,'C',0);
   $pdf->Cell(8,5,$vgc,1,0,'C',0);
   $pdf->Cell(8,5,$vgg,1,0,'C',0);
   $pdf->Cell(52,5,$descripcion,1,0,'L',0);
   $pdf->Cell(20,5,"$ ".number_format($result['monto'],0,",","."),1,0,'R',0);
   $pdf->Cell(20,5,"$ 0",1,0,'R',0);
   $pdf->Cell(21,5,"$ ".number_format($result['monto']),1,0,'R',0);
   $pdf->Cell(25,5,"$ ".number_format($epcursados['valor'],2,",","."),1,0,'R',0);
   $pdf->Cell(25,5,"",1,0,'R',0);
   $pdf->Cell(25,5,"",1,0,'R',0);
   $pdf->Cell(29,5,"$ ".number_format($epcursados['retencion'],0,",","."),1,0,'R',0);
   $pdf->Ln();	
   $pdf->SetFont("Arial","",7);		
  
     $total = $total + $result['monto'];
	 $epcursadosT = $epcursadosT + $epcursados['valor'];
	 $epcursadosTR = $epcursadosTR + $epcursados['retencion'];
} 		 



   $pdf->Ln(5);
	//$pdf->SetFillColor(184,224,255);
   $pdf->SetFont("Arial","",7);
   $pdf->Cell(70,5,"",0,0,'C',0);
   $pdf->Cell(40,5,"TOTALES:",1,0,'L',1);
   $pdf->Cell(22,5,"$ ".number_format($total,2,",","."),1,0,'R',0);
   $pdf->Cell(20,5,"$ 0",1,0,'R',0);
   $pdf->Cell(22,5,"$ ".number_format($total,2,",","."),1,0,'R',0);
   $pdf->Cell(25,5,"$ ".number_format($epcursadosT,2,",","."),1,0,'R',0);
   $pdf->Cell(25,5,"",0,0,'R',0);
   $pdf->Cell(25,5,"",0,0,'R',0);
   $pdf->Cell(29,5,"$ ".number_format($epcursadosTR,0,",","."),1,0,'R',0);
   $pdf->Ln();	
   $pdf->SetFont("Arial","",7);	
 		


//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p?gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('Subcontratos_'.$resultx['proyecto_nombre'].'.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.		 */	 			  

?>