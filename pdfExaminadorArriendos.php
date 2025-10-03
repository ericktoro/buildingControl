<?php 
include('lib/config.php');

$idProyecto=$_COOKIE['Obra'];

$fechaActual=date('Y-m-d');

		 $sql="SELECT 
			  *,
			  date_format(arriendo_fdesde, '%d-%m-%Y') AS arriendo_fdesde,
			  date_format(arriendo_fhasta, '%d-%m-%Y') AS arriendo_fhasta,
			  arriendoperiodo.arriendoperiodo_nombre,
			  DATEDIFF(arriendo_fhasta, arriendo_fdesde) + 1 AS dias,
			  `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_precio,
			  DATEDIFF(arriendo_fhasta,'$fechaActual') + 1 AS diasRest, 
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto
			FROM
			  arriendo
			  INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
			  INNER JOIN `".$prefijo."LOGABA`.`detalleordencompra` ON (arriendo.detalleordencompra_id = `".$prefijo."LOGABA`.`detalleordencompra`.detalleordencompra_id)
			  INNER JOIN `".$prefijo."LOGABA`.`detallecotizacion` ON (`".$prefijo."LOGABA`.`detalleordencompra`.detallecotizacion_id = `LOGABA`.`detallecotizacion`.detallecotizacion_id)
			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (".$prefijo."LOGABA.detallecotizacion.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			WHERE proyecto_id = '$idProyecto' 
              ";  			 
	 if (isset($_GET['start_date']) && isset($_GET['end_date']) ){ $sql.=" AND arriendo_fdesde >= '".$_GET['start_date']."' AND arriendo_fdesde <= '".$_GET['end_date']."' "; }		 
	 if ($_GET['arriendo_id'] != ""){ $sql.=" AND arriendo_id = '".$_GET['arriendo_id']."' "; }
	 if ($_GET['estado'] == 0){ $sql.=""; }		
	 if ($_GET['estado'] == 1){ $sql.=" AND arriendo_estado = 1 "; }	 
	 if ($_GET['estado'] == 2){ $sql.=" AND arriendo_estado = 2 "; }
     $sql.="ORDER BY arriendo_nombre";

    $resultado= $base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);

   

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

	$sql= " SELECT 
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
			  `".$prefijo."remuneracion`.`empresa`.empresa_nombre,
			  `".$prefijo."remuneracion`.`empresa`.empresa_codigo,
			  `".$prefijo."remuneracion`.`empresa`.empresa_logo
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`".$prefijo."GESPRO`.`proyecto`.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
			WHERE
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
	$proyecto= $base8->GetRow($sql);


$pdf=new PDF();
$pdf->SetFont("Arial","B",14);	

$pdf->AddPage('L');	

   $pdf->Image(IMAGENES_DIR."logos/".$proyecto['empresa_logo'],40,10,"60");
  // $pdf->Ln(5);
   $pdf->Cell(275,8,"INFORME DE ARRIENDOS",1,0,'C',0);
   $pdf->Ln(8);
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(40,5,"NOMBRE EMPRESA:",1,0,'L',0);
   $pdf->Cell(98,5,$proyecto['empresa_nombre'],1,0,'L',0);
   $pdf->Cell(40,5,"NOMBRE OBRA:",1,0,'L',0);
   $pdf->Cell(97,5,$proyecto['proyecto_nombre'],1,0,'L',0);
   $pdf->Ln(5);  
   
   $pdf->Ln(8);	    
 
 foreach($results AS $result)
{
   $totalConsumoFinal=0;
   $totalDias=0;
   $total = $result['dias'] * $result['arriendo_valordia'];
   if($result['arriendo_estado'] == 1) { $estado = 'Activo'; }
   else { $estado='Terminado'; }		
   
   $pdf->SetFillColor(184,224,255);
   $pdf->Cell(20,5,"CODIGO",1,0,'C',1);
   $pdf->Cell(74,5,"ARRIENDO",1,0,'C',1);
   $pdf->Cell(15,5,"UM",1,0,'C',1);
   $pdf->Cell(15,5,"O.C",1,0,'C',1);
   $pdf->Cell(20,5,"VALOR O.C",1,0,'C',1);
   $pdf->Cell(20,5,"VALOR DIA",1,0,'C',1);
   $pdf->Cell(30,5,"FECHA DESDE / HASTA",1,0,'C',1);
   $pdf->Cell(20,5,"PERIODO",1,0,'C',1);
   $pdf->Cell(20,5,"C. DIAS",1,0,'C',1);
   $pdf->Cell(20,5,"TOTAL",1,0,'C',1);
   $pdf->Cell(20,5,"ESTADO",1,0,'C',1);
   $pdf->Ln(5);	
   $pdf->SetFont("Arial","",7);	 
	

   $pdf->Cell(20,5,$result['arriendo_id'],1,0,'C',0);
   $pdf->Cell(74,5,$result['arriendo_nombre'],1,0,'L',0);
   $pdf->Cell(15,5,$result['umedida_corto'],1,0,'C',0);
   $pdf->Cell(15,5,$result['ordencompra_id'],1,0,'C',0);
   $pdf->Cell(20,5,"$ ".formatoNumero($result['detallecotizacion_precio']),1,0,'C',0);
   $pdf->Cell(20,5,"$ ".formatoNumero($result['arriendo_valordia']),1,0,'C',0);
   $pdf->Cell(30,5,$result['arriendo_fdesde']." / ".$result['arriendo_fhasta'],1,0,'C',0);
   $pdf->Cell(20,5,$result['arriendoperiodo_nombre'],1,0,'C',0);
   $pdf->Cell(20,5,$result['dias'],1,0,'C',0);
   $pdf->Cell(20,5,"$ ".formatoNumero($total),1,0,'C',0);
   $pdf->Cell(20,5,$estado." ( ".$result['diasRest']." ) ",1,0,'C',0);
   $pdf->Ln(5);	
   $pdf->SetFont("Arial","",7);	  
   
   $pdf->SetFillColor(184,224,184);
   $pdf->Cell(20,5,"CONSUMOS",1,0,'L',1);
   $pdf->Cell(254,5,"",1,0,'L',0);
   $pdf->Ln(5);	
   
   $pdf->SetFillColor(184,224,184);
   $pdf->Cell(20,5,"FOLIO",1,0,'C',1);
   $pdf->Cell(59,5,"FECHA DESDE",1,0,'C',1);
   $pdf->Cell(60,5,"FECHA HASTA",1,0,'C',1);
   $pdf->Cell(75,5,"PARTIDA",1,0,'C',1);
   $pdf->Cell(20,5,"VALOR DIA",1,0,'C',1);
   $pdf->Cell(20,5,"DIAS",1,0,'C',1);
   $pdf->Cell(20,5,"TOTAL",1,0,'C',1);
   $pdf->Ln(5);	
   $pdf->SetFont("Arial","",7);	


    		$sql= " SELECT 
			          `arriendocontrol`.arriendocontrol_id,
					  date_format(`arriendocontrol`.arriendocontrol_fdesde, '%d-%m-%Y') AS arriendocontrol_fdesde,
					  date_format(`arriendocontrol`.arriendocontrol_fhasta, '%d-%m-%Y') AS arriendocontrol_fhasta,
					  `arriendo`.arriendo_valordia,
					  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
					  DATEDIFF(`arriendocontrol`.arriendocontrol_fhasta, `arriendocontrol`.arriendocontrol_fdesde) + 1 AS dias,
					  DATEDIFF(`arriendocontrol`.arriendocontrol_fhasta, `arriendocontrol`.arriendocontrol_fdesde) AS diasReal
					FROM
					  `arriendocontrol`
					  INNER JOIN `arriendo` ON (`arriendocontrol`.arriendo_id = `arriendo`.arriendo_id)
					  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`arriendocontrol`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
					  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
					WHERE
					  `arriendocontrol`.arriendo_id = ".$result['arriendo_id'];
            $resultados= $base8->GetArray($sql);
			
			foreach ($resultados as $resultx){
			
			$totalConsumo = $resultx['arriendo_valordia'] * $resultx['dias'];
			
			   $pdf->Cell(20,5,$result['arriendo_id'].".".$resultx['arriendocontrol_id'],1,0,'C',0);
			   $pdf->Cell(59,5,$resultx['arriendocontrol_fdesde'],1,0,'C',0);
			   $pdf->Cell(60,5,$resultx['arriendocontrol_fhasta'],1,0,'C',0);
			   $pdf->Cell(75,5,$resultx['partida_nombre'],1,0,'L',0);
			   $pdf->Cell(20,5,"$ ".formatoNumero($resultx['arriendo_valordia']),1,0,'R',0);
			   $pdf->Cell(20,5,$resultx['dias'],1,0,'C',0);
			   $pdf->Cell(20,5,"$ ".formatoNumero($totalConsumo),1,0,'R',0);
			   $pdf->Ln(5);	
			   $pdf->SetFont("Arial","",7);	
			   
			    $totalConsumoFinal = $totalConsumoFinal + $totalConsumo;
				$totalDias = $totalDias + $resultx['dias'];
			
			
			}
			
			if($totalConsumoFinal <> $total){ $pdf->SetFillColor(255,185,185); }
			else{ $pdf->SetFillColor(184,224,184); }
			
			   $pdf->Cell(234,5,"",1,0,'C',0);
			   $pdf->Cell(20,5,$totalDias,1,0,'C',0);
			   $pdf->Cell(20,5,"$ ".formatoNumero($totalConsumoFinal),1,0,'R',1);
			   $pdf->Ln(5);	
			   $pdf->SetFont("Arial","",7);	

} 		 


//$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
//$pdf -> AddPage(); // Creamos una p?gina
//$pdf -> WriteHTML($html);//Volcamos el HTML contenido en la variable $html para crear el contenido del PDF
$pdf -> Output('informe_arriendos'.date('d-m-Y').'.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.		 */	 			  

?>