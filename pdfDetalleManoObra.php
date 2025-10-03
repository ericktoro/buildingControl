<?php 
include('lib/config.php');


$idProyecto=$_COOKIE['Obra'];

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
	//print 'dddd'.$_GET["start_date"];
	 if ($_GET["start_date"])
     {
	$condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') >= '".$_GET["start_date"]."' AND";
     }
	 
	 if ($_GET["end_date"])
     {
	$condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') <= '".$_GET["end_date"]."' AND";
     }


	 if ($_GET["recurso"]){
	 $condicion.="  concat(`remuneracion`.`personal`.personal_apaterno,' ',`remuneracion`.`personal`.personal_amaterno,' ',`remuneracion`.`personal`.personal_nombre) LIKE '%".$_GET['recurso']."%' AND";
	 }
	

	 if ($_GET["partida"]){
	$condicion.=" partida.partida_nombre LIKE '%".$_GET['partida']."%' AND";
	}
	
	if ($_GET["cargo"]){
	$condicion.=" `remuneracion`.`cargos`.cargos_nombre LIKE '%".$_GET['cargo']."%' AND";
	}
	
				$sql="  SELECT 
						  LOGPRE.obraspresupuesto.presupuesto_id
						FROM
						  LOGPRE.obraspresupuesto
						WHERE
						  LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
				$idPresupuesto=$base3->GetOne($sql);
					 
				$sql="  SELECT 
						  LOGPRE.obraspresupuesto.proyecto_codigo
						FROM
						  LOGPRE.obraspresupuesto
						WHERE
						  LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
				$proyectosCodigos=$base3->GetArray($sql);
						
				$x=0;
				$results = array();
						  
				foreach($proyectosCodigos as $proyectoCodigo){
	

					  $sql="SELECT
					  concat(`remuneracion`.`personal`.personal_apaterno,' ',`remuneracion`.`personal`.personal_amaterno,' ',`remuneracion`.`personal`.personal_nombre) AS nombre,
					  `remuneracion`.`cargos`.cargos_nombre AS cargo,
					  `turno`.turno_nombre AS turno,
					  `LOGPRE`.`partida`.partida_nombre AS partida,
					  `manoobra`.manoobra_valor AS haberes,
					  `manoobra`.manoobra_prov1 AS leyes,
					  `manoobra`.manoobra_prov2 AS finiquito,
					   DATE_FORMAT( `manoobra`.manoobra_fecha,'%d-%m-%Y') AS fecha, 
					   manoobra.manoobra_id
					FROM
					  `LOGOBR`.`manoobra`
					  INNER JOIN `turno` ON (`manoobra`.turno_id = `turno`.turno_id)
					  INNER JOIN `remuneracion`.`altabaja` ON (`manoobra`.personal_nif = `remuneracion`.`altabaja`.personal_nif)
					  INNER JOIN `remuneracion`.`personal` ON (`remuneracion`.`altabaja`.personal_codigo = `remuneracion`.`personal`.personal_codigo)
					  INNER JOIN `remuneracion`.`cargos` ON (`remuneracion`.`altabaja`.cargos_codigo = `remuneracion`.`cargos`.cargos_codigo)
					  INNER JOIN `LOGPRE`.`presupuestopartida` ON (`manoobra`.presupuestopartida_id = `LOGPRE`.`presupuestopartida`.presupuestopartida_id)
					  INNER JOIN `LOGPRE`.`partida` ON (`LOGPRE`.`presupuestopartida`.partida_id = `LOGPRE`.`partida`.partida_codigo)
					WHERE $condicion 
					  `manoobra`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
					   `remuneracion`.`altabaja`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."
					
					ORDER BY nombre,`manoobra`.manoobra_fecha "; 
		//$resultado=$base8->Execute($sql);
		//print $sql;
		//break;
		$resultas=$base8->GetArray($sql);
  
       					 foreach($resultas as $result){
						
							if($proyectoCodigo['proyecto_codigo'] != $idProyecto){
							
							  $sql="SELECT 
									  `GESPRO`.`proyecto`.proyecto_nombre
									FROM
									  `GESPRO`.`proyecto`
									WHERE
									  `GESPRO`.`proyecto`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";
							  $pertenece= $base3->GetOne($sql);
							  $pertenece = " - (".$pertenece.")";
							}
							else{ $pertenece = ""; }
						
							 $results[$x] = array();
							 $results[$x]['nombre'] = $result['nombre'].' '.$pertenece;
							 $results[$x]['cargo'] = $result['cargo'];							 
							 $results[$x]['turno'] = $result['turno'];
							 $results[$x]['partida'] = $result['partida'];
							 $results[$x]['haberes'] = $result['haberes'];							 
							 $results[$x]['leyes'] = $result['leyes'];
							 $results[$x]['finiquito'] = $result['finiquito'];
							 $results[$x]['fecha'] = $result['fecha'];
							 $results[$x]['manoobra_id'] = $result['manoobra_id'];							 
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
						 
						} 
		



        }


class PDF extends FPDF{ 
	function Header(){
	global $proyecto_nombre;
	global $empresa_nombre;
	$this->SetFont("Arial","B",12);
		$this->Cell(152,6,"DETALLE MANO DE OBRA",'1',0,'C',0);
	   $this->SetFont("Arial","B",6);
	   $this->Cell(30,6,"N ".utf8_decode('º')." DE PAGINA".$this->PageNo().'/{nb}',"RTB",0,'R',0);
	   $this->Ln(8);
	   $this->Cell(30,3,"NOMBRE EMPRESA",1,0,'L',0);
	   $this->Cell(80,3,$empresa_nombre,1,0,'L',0);
	   $this->Cell(49,5,"",0,0,'C',0);
	   $this->Ln(3);
		
	   $this->Cell(30,3,"OBRA",1,0,'L',0);
	   $this->Cell(80,3,$proyecto_nombre,1,0,'L',0);
	   $this->Ln(3);
	   
	   $this->SetFont("Arial","B",6);	  
	   $this->SetFillColor(184,224,255);

	
	    if ($_GET["nombre"]){
		$this->Cell(30,3,"FILTRADO POR NOMBRE",1,0,'L',0);
	   $this->Cell(80,3,$_GET["recurso"],1,0,'L',0);
	   $this->Ln(3);
	   }


	    if ($_GET["cargo"]){
		$this->Cell(30,3,"FILTRADO POR CARGO",1,0,'L',0);
	   $this->Cell(80,3,$_GET["cargo"],1,0,'L',0);
	   $this->Ln(3);
	   }
	   	   
	    if ($_GET["partida_nombre"]){
		$this->Cell(30,3,"FILTRADO POR PARTIDA",1,0,'L',0);
	   $this->Cell(80,3,$_GET["partida"],1,0,'L',0);
	   $this->Ln(3);
	   }
	   
	    if ($_GET["start_date"]){
		$this->Cell(30,3,"FILTRADO DESDE",1,0,'L',0);
	   $this->Cell(80,3,$_GET["start_date"],1,0,'L',0);
	   $this->Ln(3);
	   }
	   
	    if ($_GET["end_date"]){
		$this->Cell(30,3,"FILTRADO HASTA",1,0,'L',0);
	   $this->Cell(80,3,$_GET["end_date"],1,0,'L',0);
	   $this->Ln(3);
	   }
	   
	

	 $this->Cell(65,5,"Nombre","1",0,'C',1);
	 $this->Cell(35,5,"Cargo","1",0,'C',1);
	 $this->Cell(10,5,"Turno","1",0,'C',1);
	 $this->Cell(50,5,"Partida","1",0,'C',1);
	 $this->Cell(12,5,"Costo","1",0,'C',1);
	 $this->Cell(12,5,"Fecha","1",0,'C',1);
	  $this->Ln(5);
	}
	
	
	function Footer(){
		$this->SetY(-15);
		$this->SetFont('Arial','I',7);
		$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}

}




$pdf=new PDF();
$pdf->AliasNbPages();


$pdf->AddPage('P');	


   
  
  $pdf->SetFont("Arial","B",4);	
  $pdf->SetFillColor(255,255,255); 
   
				
    	
	//	$resultado=$base8->Execute($sql);
	//	$results=$base8->GetArray($sql);	
		
		foreach ($results as $result){
				$cantidadRegs++;
				
		$totalx = $result['haberes'] + $result['leyes'] ;
		$sumaCosto=number_format($totalx,2,",","")+$sumaCosto;

		 $pdf->Cell(65,3,$result['nombre'],"1",0,'L',1);
		 $pdf->Cell(35,3,$result['cargo'],"1",0,'L',1);
		 $pdf->Cell(10,3,$result['turno'],"1",0,'L',1);
		 $pdf->Cell(50,3,$result['partida'],"1",0,'L',1);
		 $pdf->Cell(12,3,number_format($totalx,0,",","."),"1",0,'R',1);
		 $pdf->Cell(12,3,$result['fecha'],"1",0,'C',1);
		 $pdf->Ln(3);

				
		


}
 $pdf->SetFillColor(204,204,204);
  $pdf->Cell(160,3,"TOTAL","1",0,'R',1);
 $pdf->Cell(12,3,number_format($sumaCosto,0,",","."),"1",0,'R',1);
 $pdf->Cell(12,3,"","1",0,'R',1);
  $pdf->Ln(3);
$pdf -> Output('detalleManoObra_'.date("d-m-Y").'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.	 			  

?>