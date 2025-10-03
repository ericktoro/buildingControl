<?php
include('lib/config.php');
include("lib/funciones_BD.php");
//$base6->debug=true;

     if (isset($_GET['start_date']))
     {
          $start_date = $_GET['start_date'];
     }
	 if (isset($_GET['end_date']))
     {
          $end_date = $_GET['end_date'];
     }
	 if (isset($_GET['idRecurso']))
     {
          $idRecurso = $_GET['idRecurso'];
     }
	 if (isset($_GET['idCargo']))
     {
          $idCargo = $_GET['idCargo'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $sql="SELECT 
			`remuneracion`.`empresa`.empresa_nombre,`remuneracion`.`empresa`.empresa_rut,
				   CONCAT(`remuneracion`.`empresa`.empresa_direccion, ', ',`remuneracion`.`comuna`.comuna_nombre, ', ',
				   `remuneracion`.`comuna`.comuna_ciudad) as DIR,
				   CONCAT('(', `remuneracion`.`empresa`.empresa_fonoarea, ')',`remuneracion`.`empresa`.empresa_fononumero) as FONO
			FROM
			`proyecto`
			INNER JOIN `remuneracion`.`empresa` ON (`proyecto`.empresa_codigo = `remuneracion`.`empresa`.empresa_codigo)
			INNER JOIN `remuneracion`.`comuna` ON (`remuneracion`.`empresa`.comuna_codigo = `remuneracion`.`comuna`.comuna_codigo)
			WHERE
			`proyecto`.proyecto_codigo = ".$idProyecto;
			//$emp_q= $base6->Execute($sql);	
	 $emp_d= $base6->GetRow($sql);
			
	 $sql=" SELECT 
			  concat(proyecto.proyecto_direccionobra, ', ', comuna.comuna_nombre, ', ', comuna.comuna_ciudad) AS DIROBRA,
			  proyecto.proyecto_nombre
			FROM
			  proyecto
			  INNER JOIN comuna ON (proyecto.proyecto_comunaobra = comuna.comuna_codigo)
			WHERE
			  proyecto.proyecto_codigo = ".$idProyecto;
	  $pyt_d= $base6->GetRow($sql);  
	  
	  
	  
	  /////////////////////////////////////////PDF/////////////////////////////////////////////

class PDF extends HTML2FPDF
{
//Page header
function Header()
{
    //Logo
    $this->Image('logo_pb.png',10,8,33);
    //Arial bold 15
    $this->SetFont('Arial','B',15);
    //Move to the right
    $this->Cell(80);
    //Title
    $this->Cell(30,10,'Title',1,0,'C');
    //Line break
    $this->Ln(20);
}

//Page footer
function Footer()
{
    //Position at 1.5 cm from bottom
    $this->SetY(-15);
    //Arial italic 8
    $this->SetFont('Arial','I',8);
    //Page number
    //$this->Cell(0,10,'Page '.$this->LineNo().'/{nb}',0,0,'C');
}
}

///////////////////////////////////////////////////////////////////////////////////////

$pdf = new HTML2FPDF('P','mm','Letter'); // Creamos una instancia de la clase HTML2FPDF	
//$pdf->AliasNbPages();
$pdf->SetTopMargin(20); 


 //////////////////TRAER PERIODOS ENTRE RANGOS START / END /////////////////////////////////
	 
	 $sql="SELECT 
			  `remuneracion`.`periodo`.periodo_codigo, 
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2)) as periodo
			FROM
			  `remuneracion`.`periodo`
			WHERE
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  >= '$start_date' AND
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  <= '$end_date'";
	 $resultadox= $base8->Execute($sql);
	 $cuenta_periodos=$resultadox->RecordCount();
	 $periodosX= $base8->GetArray($sql);
foreach($periodosX as $periodoX){
$total=0;
$totalAcu=0;
$pdf->AddPage('P'); // Creamos una pagina

//////////////////////////////////////////////////////////////////////////////////////
	  
	    $pdf->SetFont("Arial","B",10);
		$pdf->Cell(95,6,strtoupper($emp_d['empresa_nombre']),0,0,'L',0);
		$pdf->Cell(95,6,strtoupper($pyt_d['proyecto_nombre']),0,0,'R',0);
		$pdf->Ln();
		$pdf->SetFont("Arial","B",8);
		$pdf->Cell(70,5,"R.U.T. :".$emp_d['empresa_rut'],0,0,'L',0);
		$pdf->Ln();
		$pdf->Cell(70,5,strtoupper($emp_d['DIR']),0,0,'L',0);
		$pdf->Cell(40,5,"",0,0,'C',0);
		$pdf->Ln();
		$pdf->Cell(70,5,"FONO ".$emp_d['FONO'],0,0,'L',0);
		$pdf->SetFont("Arial","B",14);
		$pdf->Cell(40,6,'',0,0,'C',0);
		$pdf->Ln();
		
		//titulo
		$pdf->Cell(200,6,"INFORME COSTO MANO DE OBRA - PERIODO (".$periodoX['periodo_codigo'].")",0,0,'C',0);
		$pdf->Ln();
	 
	 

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
     
		 $sql=" SELECT 
				  remuneracion.altabaja.personal_nif
				FROM
				  LOGOBR.manoobra
				  INNER JOIN remuneracion.altabaja ON (LOGOBR.manoobra.personal_nif = remuneracion.altabaja.personal_nif)
				  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
				  INNER JOIN remuneracion.cargos ON (remuneracion.altabaja.cargos_codigo = remuneracion.cargos.cargos_codigo)
				WHERE
				  manoobra.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
				  remuneracion.altabaja.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";
		 if($idRecurso != ""){ $sql.=" AND remuneracion.altabaja.personal_nif = $idRecurso "; }	
		 if($idCargo != ""){ $sql.=" AND remuneracion.cargos.cargos_codigo = $idCargo "; }
		 $sql.=" GROUP BY
				  personal_nif
				 ORDER BY 
				  remuneracion.personal.personal_apaterno, 
				  remuneracion.personal.personal_amaterno, 
				  personal_nombre";
			//print $sql;
		 $resultado= $base8->Execute($sql);
		 $cuenta_registros=$resultado->RecordCount();
		 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		 $resultas= $base8->GetArray($sql);
		 $resultsTot= $base8->GetArray($sql);		 
		 
		 		foreach($resultas as $result){						
							
							 $results[$x] = array();
							// $results[$x]['nom'] = $result['nom'].' '.$pertenece;
							 $results[$x]['personal_nif'] = $result['personal_nif'];
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
							 
				}		 
		 
		 }

	  $sql="SELECT 
			  `remuneracion`.`periodo`.periodo_codigo
			FROM
			  `remuneracion`.`periodo`
			WHERE
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  = '$start_date'";
	 $periodoInicio= $base8->GetOne($sql);


	$sql="SELECT 
			  `remuneracion`.`periodo`.periodo_codigo, 
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2)) as periodo
			FROM
			  `remuneracion`.`periodo`
			WHERE
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  >= '$start_date' AND
			  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
			  <= '$end_date'";
	 $resultadox= $base8->Execute($sql);
	 $cuenta_periodos=$resultadox->RecordCount();
	 $periodos= $base8->GetArray($sql);
	 
$pdf->SetFillColor(184,224,255);	 
$pdf->SetFont("Arial","",8);
$pdf->Cell(15,4,"N",1,0,'C',1);
$pdf->Cell(20,4,"NIF",1,0,'C',1);
$pdf->Cell(80,4,"NOMBRE COMPLETO",1,0,'C',1);
$pdf->Cell(40,4,"CARGO",1,0,'C',1);
$pdf->Cell(40,4,$periodoX['periodo_codigo'],1,0,'C',1);
		
$pdf->Ln();
$pdf->Cell(155,4,"",1,0,'L',1);			       
$pdf->Cell(20,4,"C.E.",1,0,'C',1);
$pdf->Cell(20,4,"ACUMULADO",1,0,'C',1);


$pdf->Ln();
    
     $x=1;
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
	 
	 $cuentaString = strlen(nombrePersonal($result['personal_nif'],$result['obra']));		
	 $string = chunk_split(nombrePersonal($result['personal_nif'],$result['obra']),65,'~');
	 list($string1,$string2) = explode("~",$string);
	 
	 $cuentaString2 = strlen(nombreCargo($result['personal_nif'],$result['obra']));		
	 $string2 = chunk_split(nombreCargo($result['personal_nif'],$result['obra']),30,'~');
	 list($string12,$string22) = explode("~",$string2);
    $pdf->SetFont("Arial","",6);
	$pdf->Cell(15,4,$x,1,0,'C',0);
	$pdf->Cell(20,4,$result['personal_nif'],1,0,'R',0);
	$pdf->Cell(80,4,$string1,1,0,'L',0);
	$pdf->Cell(40,4,$string12,1,0,'L',0);	 

		
			$sql=" SELECT 
				  SUM(`manoobra`.manoobra_valor) haberes,
				  SUM(`manoobra`.manoobra_prov1) leyessoc,
				  SUM(`manoobra`.manoobra_prov2) provfiniq, 
				  SUM(`manoobra`.manoobra_valor) + SUM(`manoobra`.manoobra_prov1) costoempresa
				FROM
				  `manoobra`
				WHERE
				  `manoobra`.proyecto_codigo = ".$result['obra']." AND
				  `manoobra`.personal_nif = '".$result['personal_nif']."' AND
				   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) >= '".periodo_desde($periodoX['periodo_codigo'])."' AND
                   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) <= '".periodo_hasta($periodoX['periodo_codigo'])."' 				  
				GROUP BY
				  `manoobra`.proyecto_codigo,
				  `manoobra`.personal_nif";		
		$resultadosN= $base8->GetRow($sql);
		//print $sql;
		$sql="SELECT 
				  SUM(manoobra.manoobra_valor) AS haberes,
				  SUM(manoobra.manoobra_prov1) AS leyessoc,
				  SUM(manoobra.manoobra_prov2) AS provfiniq,
				  SUM(manoobra.manoobra_valor) + SUM(manoobra.manoobra_prov1) AS costoempresa
				FROM
				  manoobra
				WHERE
				  manoobra.proyecto_codigo = ".$result['obra']." AND 
				  manoobra.personal_nif = '".$result['personal_nif']."' AND

				  CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) >= '".periodo_desde($periodoInicio)."' AND
                   CONCAT(SUBSTRING(manoobra.manoobra_fecha, 1, 4),
                   '', SUBSTRING(manoobra.manoobra_fecha, 6, 2),
                   '', SUBSTRING(manoobra.manoobra_fecha, 9, 2)) <= '".periodo_hasta($periodoX['periodo_codigo'])."'
				  
				GROUP BY
				   `manoobra`.proyecto_codigo,
				   `manoobra`.personal_nif";
		$acumulado= $base8->GetRow($sql);
		
		        $pdf->Cell(20,4,'$ '.formatoNumero($resultadosN['costoempresa']),1,0,'R',0);
			   $pdf->Cell(20,4,'$ '.formatoNumero($acumulado['costoempresa']),1,0,'R',0);
             
			 $total = $total + $resultadosN['costoempresa'];
	         $totalAcu = $totalAcu + $acumulado['costoempresa'];
		
		
		
		
$pdf->Ln();


    //cambio de colores de las filas
	$x++;

     }
	 
	 $pdf->Ln();
	 $pdf->Cell(155,4,"",1,0,'L',1);			       
	 $pdf->Cell(20,4,'$ '.formatoNumero($total),1,0,'R',1);
	 $pdf->Cell(20,4,'$ '.formatoNumero($totalAcu),1,0,'R',1);
	 
	 
 }
	 
$pdf -> Output('ReporteManoObra.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.			 			  


?>
