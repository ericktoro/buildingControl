<?
include ("lib/config.php");
//require('../sueldos/incluidos/fpdf.php');
//$base4->debug=true;

$idProyecto = $_COOKIE['Obra'];

//$idProyecto = 1040;

$periodoantes=$_GET['copreqperiodo_id2'];

$sql="SELECT DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%d-%m-%Y') AS fecdmy,
DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%Y-%m-%d') AS fecymd,
copreqperiodo.copreqperiodo_tipo
FROM copreqperiodo
WHERE copreqperiodo.copreqperiodo_id = ".$periodoantes; 
$vFECx= $base8->GetRow($sql);
$fec_dmax = $vFECx['fecdmy'];
$fecx = $vFECx['fecymd'];
//$_SESSION['info_copreq']['fechax']=$vFECx['fecdmy'];

$sql="SELECT DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%d-%m-%Y') AS fecdmy,
DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%Y-%m-%d') AS fecymd,
copreqperiodo.copreqperiodo_tipo
FROM copreqperiodo
WHERE copreqperiodo.copreqperiodo_id = ".$_GET['copreqperiodo_id']; 
$vFEC= $base8->GetRow($sql);
$fec_dma = $vFEC['fecdmy'];
$fec = $vFEC['fecymd'];
$_SESSION['info_copreq']['fecha']=$vFEC['fecdmy'];

// PROYECTADO AL (2)
	 
$sql="SELECT `copreqproyectado`.copreqproyectado_valor as valor
      FROM `copreqcerrado`
      INNER JOIN `copreqproyectado` ON (`copreqcerrado`.copreqcerrado_id = `copreqproyectado`.copreqcerrado_id)
      WHERE
     `copreqcerrado`.proyecto_id = $idProyecto AND 
     `copreqcerrado`.copreqperiodo_id = $copreqperiodo_id2 ";
$py2_x = $base8->Execute($sql);
$py2_c=0; $py2_c = $py2_x->RecordCount();
if($py2_c>0){$FechaProyectado2 = $vFECx['fecdmy'];}else{$FechaProyectado2 = 'PRESUPUESTO';}
$_SESSION['info_copreq']['fechax']=$FechaProyectado2;





// REPROCESO DE MANO DE OBRA //
// BUSCA ULTIMO LIBRO DE REMUNERACIONES CERRADO
if($vFEC['copreqperiodo_tipo']==1) 
{
  // periodo de remuneraciones
  $periodo_remuneracion=substr($fec_dma,3,7);
}
else
{
  $sql="SELECT periodo.periodo_codigo  FROM periodo WHERE periodo.periodo_orden=
  ( SELECT periodo.periodo_orden-1 FROM periodo WHERE periodo.periodo_codigo = '".substr($fec_dma,3,7)."' )";
  $periodo_remuneracion=$base3->GetOne($sql);
}  
//echo $periodo_remuneracion;

$sql="SELECT `periodoproyecto`.periodoproyecto_estado FROM `periodoproyecto`
WHERE `periodoproyecto`.proyecto_codigo = $idProyecto AND `periodoproyecto`.periodo_codigo = '".$periodo_remuneracion."'";
$periodo_remuneracion_estado=$base3->GetOne($sql);

// se obtiene la fechas del periodo
$sql="SELECT  `remuneracion`.`tramo`.tramo_mesini,
              `remuneracion`.`tramo`.tramo_diaini,
              `remuneracion`.`tramo`.tramo_mester,
              `remuneracion`.`tramo`.tramo_diater
      FROM    `GESPRO`.`proyecto`
      INNER JOIN `remuneracion`.`tramo` ON (`GESPRO`.`proyecto`.tramo_id = `remuneracion`.`tramo`.tramo_id)
      WHERE `GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
$vTRA= $base8->GetRow($sql);


$ano=substr($periodo_remuneracion,3,4);$mes=intval(substr($periodo_remuneracion,0,2))+$vTRA['tramo_mesini'];
if($mes==0){$mes=12;$ano=$ano-1;};$mes=str_pad($mes,2,'0',STR_PAD_LEFT );
$fec_desde=$ano.'-'.$mes.'-'.str_pad(intval($vTRA['tramo_diaini']),2,'0',STR_PAD_LEFT );

$ano=substr($periodo_remuneracion,3,4);$mes=intval(substr($periodo_remuneracion,0,2))+$vTRA['tramo_mester'];
if($mes>12){$mes=1;$ano=$ano+1;};$mes=str_pad($mes,2,'0',STR_PAD_LEFT );
$fec_hasta=$ano.'-'.$mes.'-'.str_pad(intval($vTRA['tramo_diater']),2,'0',STR_PAD_LEFT );


  
  
//comienza a recalcular cada NIF del periodo
//rescata la cantidad de dias registrados en obra en el periodo de remuneraciones que corresponde
//que es el ultimo periodo cerrado de remuneraciones 
$sql="SELECT manoobra.personal_nif,SUM(`turno`.turno_factor) AS dias
FROM manoobra
INNER JOIN `turno` ON (manoobra.turno_id = `turno`.turno_id)
WHERE
manoobra.proyecto_codigo = $idProyecto AND 
manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta'
GROUP BY manoobra.personal_nif";
$vNIF = $base8->GetArray($sql);
foreach($vNIF AS $dNIF)
{	
/*
   $sql="SELECT trae_costoempresa_haberes($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].") as haberes,trae_costoempresa_leyes($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].") as leyes";
   $costo=$base3->GetRow($sql);
   $costodiario_haberes=$costo['haberes']/$dNIF['dias'];
   $costodiario_leyes=$costo['leyes']/$dNIF['dias'];   
   $costodiario_finiquitos  =0; 
*/   
   $sql="SELECT trae_costoempresa_haberes($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].") as haberes,trae_costoempresa_leyessociales($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].") as leyes,
    trae_feriadoproporcional($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].",'$cadenatermino') as provfiniquito";
   $costo=$base3->GetRow($sql); //echo $sql.'<br>';
   $costodiario_haberes=$costo['haberes']/$dNIF['dias'];
   $costodiario_leyes=$costo['leyes']/$dNIF['dias'];   
   $costodiario_finiquitos  = $costo['provfiniquito']/$dNIF['dias']; 
   
		
	 // busca cada digitacion y actualiza costo dia
	 $sql="UPDATE manoobra 
	          SET manoobra.manoobra_valor=$costodiario_haberes*( IF(manoobra.turno_id=3,1,0.5)),
	              manoobra.manoobra_prov1=$costodiario_leyes*( IF(manoobra.turno_id=3,1,0.5)),
				  manoobra.manoobra_prov2=$costodiario_finiquitos*( IF(manoobra.turno_id=3,1,0.5)),
	              manoobra.manoobra_estado=0          
            WHERE manoobra.proyecto_codigo = $idProyecto AND 
                  manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec' AND 
                  manoobra.personal_nif = ".$dNIF['personal_nif'];
	 //$grabacion= $base8->Execute($sql);			
  }
  
  
//}

$hora=date('H:m:s');
$fecha=date('d/m/Y');



  	 $sql="SELECT proyecto.proyecto_nombre as nompyt,proyecto.proyecto_direccionobra,remuneracion.empresa.empresa_nombre as nomemp,DATE_FORMAT(proyecto.proyecto_inicioobra,'%d-%m-%Y') as fini,DATE_FORMAT(proyecto.proyecto_terminoobra,'%d-%m-%Y') as fter
     FROM proyecto INNER JOIN remuneracion.empresa ON (proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
     WHERE proyecto.proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 
  	 $sql="SELECT presupuesto_id,presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE proyecto_codigo = $idProyecto ORDER BY presupuesto_version DESC LIMIT 1";
	 $press= $base4->GetRow($sql);
     $idPresupuesto=$press['presupuesto_id'];
     $_SESSION['info_copreq']['nom_empresa']=$nombrePresupuesto['nomemp']; 
	 $_SESSION['info_copreq']['nom_proyecto']=$nombrePresupuesto['nompyt']; 
     $_SESSION['info_copreq']['obr_fini']=$nombrePresupuesto['fini']; 
	 $_SESSION['info_copreq']['obr_fter']=$nombrePresupuesto['fter']; 
	 

     // MANO DE OBRA PERSONAL SUPERIOR

     // PERIODOS A CALCULAR

     $periodo_inicio_obra=substr($_SESSION['info_copreq']['obr_fini'],3,7);
     $periodo_termino_obra=substr($fec_dma,3,7);

     $sql="SELECT `periodo`.periodo_orden FROM `periodo` WHERE `periodo`.periodo_codigo = '".$periodo_inicio_obra."'";
	 $cod_ini= $base3->GetOne($sql);

     $sql="SELECT `periodo`.periodo_orden FROM `periodo` WHERE `periodo`.periodo_codigo = '".$periodo_termino_obra."'";
	 $cod_ter= $base3->GetOne($sql);
	 if($vFEC['copreqperiodo_tipo']==0){--$cod_ter;}
	 
	 // CICLO PERSONAL SUPERIOR
	 $tot_psup=0;
	 
	 $sql = "SELECT DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%m-%Y') AS copreqperiodo_fecha FROM `copreqperiodo` WHERE `copreqperiodo`.copreqperiodo_id = $copreqperiodo_id";
		$cod_periodo = $base8->GetOne($sql);
		
		$sql="SELECT
 				  SUM(remuneracion.trae_costoempresa_acumulado(remuneracion.altabaja.proyecto_codigo, '".$cod_periodo."', remuneracion.altabaja.personal_nif, remuneracion.periodo.periodo_orden)) + 
				  SUM((remuneracion.trae_prov_finiquito_acu(remuneracion.altabaja.proyecto_codigo, '".$cod_periodo."', remuneracion.altabaja.personal_nif, remuneracion.periodo.periodo_orden))) 
                   FROM
				  remuneracion.altabajaproyecto ab1
				  INNER JOIN remuneracion.altabaja ON (ab1.altabaja_folio = remuneracion.altabaja.altabaja_folio)
				  INNER JOIN remuneracion.cargos ON (remuneracion.altabaja.cargos_codigo = remuneracion.cargos.cargos_codigo)
				  INNER JOIN `GESPRO`.`proyecto` ON (ab1.proyecto_codigo = `GESPRO`.`proyecto`.proyecto_codigo)
				  INNER JOIN remuneracion.periodo ON (DATE_FORMAT(GESPRO.proyecto.proyecto_inicioobra, '%m-%Y') = remuneracion.periodo.periodo_codigo)
			 WHERE
				  ab1.proyecto_codigo = $idProyecto AND remuneracion.cargos.cargos_st = 'S'
		          AND ab1.periodo_codigo = '".$cod_periodo."'";
        $tot_psup= $base8->GetOne($sql);
	 
	 if($vFEC['copreqperiodo_tipo']==0)
	 {
        if($cod_ter<$cod_ini){$cod_ter=$cod_ini;}
	 
		$tot_psup=$tot_psup+(($tot_psup/(($cod_ter-$cod_ini)+1))/2);

	 }

	 // CICLO PERSONAL TERRENO
	
		$sql="SELECT
 				  SUM(remuneracion.trae_costoempresa_acumulado(remuneracion.altabaja.proyecto_codigo, '".$cod_periodo."', remuneracion.altabaja.personal_nif, remuneracion.periodo.periodo_orden)) + 
				  SUM((remuneracion.trae_prov_finiquito_acu(remuneracion.altabaja.proyecto_codigo, '".$cod_periodo."', remuneracion.altabaja.personal_nif, remuneracion.periodo.periodo_orden))) 
                   FROM
				  remuneracion.altabajaproyecto ab1
				  INNER JOIN remuneracion.altabaja ON (ab1.altabaja_folio = remuneracion.altabaja.altabaja_folio)
				  INNER JOIN remuneracion.cargos ON (remuneracion.altabaja.cargos_codigo = remuneracion.cargos.cargos_codigo)
				  INNER JOIN `GESPRO`.`proyecto` ON (ab1.proyecto_codigo = `GESPRO`.`proyecto`.proyecto_codigo)
				  INNER JOIN remuneracion.periodo ON (DATE_FORMAT(GESPRO.proyecto.proyecto_inicioobra, '%m-%Y') = remuneracion.periodo.periodo_codigo)
			 WHERE
				  ab1.proyecto_codigo = $idProyecto AND remuneracion.cargos.cargos_st = 'T'
		          AND ab1.periodo_codigo = '".$cod_periodo."'";
        $tot_pter= $base8->GetOne($sql);
		
		
	 //}
	 if($vFEC['copreqperiodo_tipo']==0)
	 {
         if($cod_ter<$cod_ini){$cod_ter=$cod_ini;}
		$tot_pter=$tot_pter+(($tot_pter/($cod_ter-$cod_ini+1))/2);
	 }

	 // CICLO PERSONAL VIGILANCIA
	 
	 $sql="SELECT
 				  SUM(remuneracion.trae_costoempresa_acumulado(remuneracion.altabaja.proyecto_codigo, '".$cod_periodo."', remuneracion.altabaja.personal_nif, remuneracion.periodo.periodo_orden)) + 
				  SUM((remuneracion.trae_prov_finiquito_acu(remuneracion.altabaja.proyecto_codigo, '".$cod_periodo."', remuneracion.altabaja.personal_nif, remuneracion.periodo.periodo_orden))) 
                   FROM
				  remuneracion.altabajaproyecto ab1
				  INNER JOIN remuneracion.altabaja ON (ab1.altabaja_folio = remuneracion.altabaja.altabaja_folio)
				  INNER JOIN remuneracion.cargos ON (remuneracion.altabaja.cargos_codigo = remuneracion.cargos.cargos_codigo)
				  INNER JOIN `GESPRO`.`proyecto` ON (ab1.proyecto_codigo = `GESPRO`.`proyecto`.proyecto_codigo)
				  INNER JOIN remuneracion.periodo ON (DATE_FORMAT(GESPRO.proyecto.proyecto_inicioobra, '%m-%Y') = remuneracion.periodo.periodo_codigo)
			 WHERE
				  ab1.proyecto_codigo = $idProyecto AND remuneracion.cargos.cargos_st = 'V'
		          AND ab1.periodo_codigo = '".$cod_periodo."'";
        $tot_pvig= $base8->GetOne($sql);
	 
	 if($vFEC['copreqperiodo_tipo']==0)
	 {
        if($cod_ter<$cod_ini){$cod_ter=$cod_ini;}
		$tot_pvig=$tot_pvig+(($tot_pvig/($cod_ter-$cod_ini+1))/2);
	 }

	 
class PDF extends FPDF
{
    
	function Header()
	{
	/*
	$posactY=$this->GetY();
	$posactX=$this->GetX();
	$this->SetY(-100);$this->SetX(-800);
	$ruta=IMAGENES_DIR."TEST.jpg";$this->Image($ruta,$this->SetY(-100),$this->SetX(-800));
	$this->SetY($posactY);
	$this->SetX($posactX);
    */

	$this->SetFont("Arial","B",10);
	$this->Cell( 100,4,$_SESSION['info_copreq']['nom_empresa'],0,0,'L',0);
	$this->Cell( 18,4,'',0,0,'L',0);
	$this->Cell( 120,4,'CONTROL PRESUPUESTARIO COPRE AL '.$_SESSION['info_copreq']['fecha'],1,0,'C',0);
	$this->Ln();
	
	$this->Cell( 100,4,$_SESSION['info_copreq']['nom_proyecto'],0,0,'L',0);
	$this->Cell( 18,4,'',0,0,'L',0);	$this->SetFont("Arial","B",6);
	$this->Cell( 120,4,'INICIO DE OBRA :'.$_SESSION['info_copreq']['obr_fini'].'  TERMINO DE OBRA :'.$_SESSION['info_copreq']['obr_fter'],1,0,'C',0);
	$this->Ln();
	

	$this->SetFont("Arial","B",6);
	$this->Cell( 6,4,"","LTR",0,'C',0);
	$this->Cell(60,4,"","LTR",0,'C',0);
	$this->Cell(51,4,"Presupuesto Original",1,0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(120,4,"Real a la fecha de Control",1,0,'C',0);
	
	
	
	$this->Ln();
	
	
	$this->Cell( 6,4,"","LR",0,'C',0);
	$this->Cell(60,4,$_SESSION['info_copreq']['fechadesde'],"LR",0,'C',0);
	$this->Cell( 6,4,"","LR",0,'C',0);
	$this->Cell(12,4,"","LR",0,'C',0);
	$this->Cell(15,4,"Precio","LR",0,'C',0);
	$this->Cell(18,4,"","LR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(16,4,"","LR",0,'C',0);
	$this->Cell(16,4,"Mano de","LR",0,'C',0);
	$this->Cell(16,4,"","LR",0,'C',0);
	$this->Cell(16,4,"Arriendos y","LR",0,'C',0);
	$this->Cell(16,4,"Costo Real","LR",0,'C',0);
	$this->Cell(12,4,"","LR",0,'C',0);
	$this->Cell(16,4,"Precio","LR",0,'C',0);
	$this->Cell(12,4,"Avance","LR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(19,4,"Presupuestado","LTR",0,'C',0);
	$this->Cell(17,4,"Diferencia","LTR",0,'C',0);
	$this->Cell(17,4,"Proyectado al","LTR",0,'C',0);
	$this->Cell(17,4,"Proyectado al","LTR",0,'C',0);
	$this->Cell(17,4,"","LTR",0,'C',0);
	
	$this->Ln();
	
	$this->Cell( 6,4,"Item","LBR",0,'C',0);
	$this->Cell(60,4,"Descripcion de Partida","LBR",0,'C',0);
	$this->Cell( 6,4,"UM","LBR",0,'C',0);
	$this->Cell(12,4,"Cantidad","LBR",0,'C',0);
	$this->Cell(15,4,"Unitario","LBR",0,'C',0);
	$this->Cell(18,4,"TOTAL $","LBR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(16,4,"Materiales","LBR",0,'C',0);
	$this->Cell(16,4,"Obra","LBR",0,'C',0);
	$this->Cell(16,4,"SubContrato","LBR",0,'C',0);
	$this->Cell(16,4,"Otros Gastos","LBR",0,'C',0);
	$this->Cell(16,4,"Actual","LBR",0,'C',0);
	$this->Cell(12,4,"Cantidad","LBR",0,'C',0);
	$this->Cell(16,4,"Unitario","LBR",0,'C',0);
	$this->Cell(12,4,"Actual(%)","LBR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);

	$this->Cell(19,4,"segun avance","LBR",0,'C',0);
	$this->Cell(17,4,"Proyectada","LBR",0,'C',0);
	$this->Cell(17,4,$_SESSION['info_copreq']['fecha'],"LBR",0,'C',0);
	$this->Cell(17,4,$_SESSION['info_copreq']['fechax'],"LBR",0,'C',0);
	$this->Cell(17,4,"Diferencia","LBR",0,'C',0);
	$this->Ln(7);
    //$ruta=IMAGENES_DIR."copia.jpg";$this->Image($ruta,30,50);$this->SetY(-260);
    
	}
}
	 
	 
$pdf = new PDF('L','mm','Legal'); // Creamos una instancia de la clase HTML2FPDF	 

$pdf->AddPage(); // Creamos una pagina


$pdf->SetFont("Arial","U",10);


//QUERY LISTADO DATOS EN LA TABLA
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
	 ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
	  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
	  AND capitulo.capitulo_copreq = 0 
	  AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."' ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);


$pdf->Ln();

 	 $X=1;
 	 
     foreach($results AS $result)
     {	
     $sumasfinales=0;

$pdf->SetFont("Arial","B",6);
//$pdf->Cell( 6,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell( 6,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell(60,6,$result['capitulo_nombre'],0,0,'L',0);
$pdf->Ln();
    
    ///////////////////////////////////PARTIDAS////////////////////////////////////////
     	
     	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto ,p.partida_codigo as codpar
			 FROM LOGPRE.presupuestopartida AS pr 
			 JOIN LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
			 JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
			 WHERE pr.presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."' ORDER BY p.partida_nombre";
			 $resultsS= $base4->GetArray($sql);
			 //print $sql;
			 
			 $y=1;
		     foreach($resultsS AS $resultS)
		     {	 
		     	$valorUnitario=0;
			    $sumaManoObra=0;
			    $sumaManoObra1=0;
			    $sumaManoObra2=0;
			    $sumaManoObra3=0;
			    $sumaManoObra4=0;
			    $sumaManoObra5=0;
			    $valorUnitario1=0;
			    $valorUnitario2=0;
			    $valorUnitario3=0;
			    $valorUnitario4=0;
			    $valorUnitario5=0;
			    $valorUnitario6=0;	
		     	$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$resultS['presupuestopartida_id']."'";
		     	$results_0= $base4->Execute($sql);
			 	$cuenta_registros0=$results_0->RecordCount();
				$results0= $base4->GetArray($sql);
				foreach($results0 AS $result0) 
				{
							if($cuenta_registros0 > 0){			 		
				     			$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result0['presupuestorecursos_id']."'";
				 				$results_2= $base4->Execute($sql);
			 					$cuenta_registros2=$results_2->RecordCount();
								$results2= $base4->GetArray($sql);
								if($cuenta_registros2 > 0){
										$valorUnitario7=0;
										$valorUnitario2=0;
										$valorUnitario5=0;
										$sumaManoObra2=0;
					 					foreach($results2 AS $result2) 
				     					{		     			
				     						$sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result2['presupuestorecursos_id2']."'";
					 						$results_3= $base4->Execute($sql);
			 								$cuenta_registros3=$results_3->RecordCount();
				     						$results3= $base4->GetArray($sql);
				     						if($cuenta_registros3 > 0){
				     						$valorUnitario3=0;
				     						$sumaManoObra3=0;
				     						$sumaManoObra5=0;
					 								foreach($results3 AS $result3) 
				     								{		     				
				     									$valorUnitario_3= ($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     									$valorUnitario3=$valorUnitario3+$valorUnitario_3;
				     									if($result3['cargo_id']!=0){
			         											$sumaManoObra_3= (($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']) * 0.35);
			         			 								$sumaManoObra3=$sumaManoObra3+$sumaManoObra_3;
				     									}			     						     					
				     								}	
		 				
				     								$valorUnitario3=$valorUnitario3+$sumaManoObra3;
				     								$valorUnitario4=$result2['presupuestorecursos_recursocantidad']*$valorUnitario3;
				     								$valorUnitario5=$valorUnitario5+$valorUnitario4;			 			
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra5= $valorUnitario4 * 0.35;
				     								}	
				     				
				     						}
				     						else{
													$valorUnitario_2= ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     								$valorUnitario2=$valorUnitario2+$valorUnitario_2;
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra2= $sumaManoObra2 + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
			         			 					}
				     						}	
				     						
				     					}	
				     					$valorUnitario7=$valorUnitario5+$valorUnitario2+$sumaManoObra2;
				     					$valorUnitario7=$valorUnitario7*$result0['presupuestorecursos_recursocantidad'];
				     					$valorUnitario6=$valorUnitario6+$valorUnitario7;	     			
								 }
							else{
													$valorUnitario_1= ($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1=$valorUnitario1+$valorUnitario_1;
				     								if($result0['cargo_id']!=0){
			         										$sumaManoObra1= $sumaManoObra1 + (($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']) * 0.35);
			         			 					}
					    		}		
				     	   }
				}	
						 // print $sumaManoObra1;
		     			 $sumaManoObra=$sumaManoObra1;
						 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
						 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
			         	 $sumaFinal=$resultS['presupuestopartida_partidacantidad'] * $valorUnitario;
			         	 $cuenta_registros=$cuenta_registros2;         	 
			         	 //print $result['recurso_precio'];
			         	 //print $valorUnitario;


						 $pdf->SetFont("Arial","",6);
 						 $pdf->Cell( 6,4,$X.'.'.$y,1,0,'L',0);
						 $pdf->Cell(60,4,$resultS['partida_nombre'],1,0,'L',0);
 						 $pdf->Cell( 6,4,$resultS['umedida_corto'],1,0,'C',0);
						 $pdf->Cell(12,4,formatoNumero2($resultS['presupuestopartida_partidacantidad'],1),1,0,'R',0);
						 $pdf->Cell(15,4,formatoNumero2($valorUnitario,0),1,0,'R',0);
						 $pdf->Cell(18,4,formatoNumero2($sumaFinal,0),1,0,'R',0);
						 
	                     $pdf->Cell( 1,4,"",0,0,'C',0);
						 
						 
	                     // CLASE MATERIALES 
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*`movimientobodegadetalle`.movimientobodegadetalle_punitario) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fec."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $vMT= $base8->GetOne($sql);
						 
	                     $pdf->Cell(16,4,formatoNumero2($vMT,0),1,0,'R',0);
						 $TC_vMT=$TC_vMT+$vMT;
						 $TG_vMT=$TG_vMT+$vMT;
						 
						 // para copreq anterior
	                     // CLASE MATERIALES (moneda peso)
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*`movimientobodegadetalle`.movimientobodegadetalle_punitario) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fecx."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $wMT= $base8->GetOne($sql);
					 
                      

						 // CLASE MANO DE OBRA   COPREQ ACTUAL
						 $sql="SELECT SUM((manoobra.manoobra_valor + manoobra.manoobra_prov1 + manoobra.manoobra_prov2 + manoobra.manoobra_prov3)) AS FIELD_1
                         FROM manoobra
                         WHERE manoobra.proyecto_codigo = $idProyecto AND manoobra.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         manoobra.manoobra_fecha <= '".$fec."'";
						 $vMO = $base8->GetOne($sql);
						 
						 if($resultS['codpar']==173){$vMO=$vMO+$tot_psup;} // suma oficina central 
						 if($resultS['codpar']==9)  {$vMO=$vMO+$tot_pter;} // suma oficina central						 
						 if($resultS['codpar']==177){$vMO=$vMO+$tot_pvig;} // suma oficina central						 						 
						 
						 
						 
						 // CLASE MANO DE OBRA   COPREQ ANTERIOR
						 $sql="SELECT SUM((manoobra.manoobra_valor + manoobra.manoobra_prov1 + manoobra.manoobra_prov2 + manoobra.manoobra_prov3)) AS FIELD_1
                         FROM manoobra
                         WHERE manoobra.proyecto_codigo = $idProyecto AND manoobra.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         manoobra.manoobra_fecha <= '".$fecx."'";
						 $wMO = $base8->GetOne($sql);

	                     $pdf->Cell(16,4,formatoNumero2($vMO,0),1,0,'R',0);
						 $TC_vMO=$TC_vMO+$vMO;
						 $TG_vMO=$TG_vMO+$vMO;
						 
						 // CLASE SUBCONTRATO COPREQ ACTUAL
						 $sql="SELECT COALESCE(SUM(estadopago.estadopago_valor),0) AS monto
                         FROM estadopago
                         INNER JOIN subcontratopartida ON (estadopago.subcontratopartida_id = subcontratopartida.subcontratopartida_id)
                         INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
                         WHERE
                         subcontrato.proyecto_id = $idProyecto AND 
                         subcontratopartida.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         estadopago.estadopago_fecha <= '".$fec."'";
						 $vSC = $base8->GetOne($sql);
						 // CLASE SUBCONTRATO COPREQ ANTERIOR
						 $sql="SELECT COALESCE(SUM(estadopago.estadopago_valor),0) AS monto
                         FROM estadopago
                         INNER JOIN subcontratopartida ON (estadopago.subcontratopartida_id = subcontratopartida.subcontratopartida_id)
                         INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
                         WHERE
                         subcontrato.proyecto_id = $idProyecto AND 
                         subcontratopartida.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         estadopago.estadopago_fecha <= '".$fecx."'";
						 $wSC = $base8->GetOne($sql);
	                     $pdf->Cell(16,4,formatoNumero2($vSC,0),1,0,'R',0);
						 $TC_vSC=$TC_vSC+$vSC;
						 $TG_vSC=$TG_vSC+$vSC;
						 
						 
						 // CLASE OTROS (caja chica) COPREQ ACTUAL
						 $sql="SELECT COALESCE( SUM(cajachica.cajachica_monto),0)
                         FROM cajachica
                         WHERE
                         cajachica.proyecto_id = $idProyecto AND cajachica.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         cajachica.cajachica_fecha <= '".$fec."'";
						 $vOT1 = $base8->GetOne($sql);
						 // CLASE OTROS (arriendos) COPREQ ACTUAL
						 $wdia=substr($fec,8,2);
						 $wmes=substr($fec,5,2);
						 $wano=substr($fec,0,4);
						 
			 
						 $sql="SELECT arriendo.arriendo_valordia AS VALORDIA,
								       DATEDIFF(IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d') > date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d')), date_format(arriendocontrol.arriendocontrol_fdesde,
								       '%Y-%m-%d')) + 1 AS DIAS,
								       arriendoperiodo.arriendoperiodo_control1 AS CONSIDERA,
								       date_format(arriendocontrol.arriendocontrol_fdesde, '%d-%m-%Y') AS DESDE
								       ,
								       IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%Y-%m-%d') >
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%Y-%m-%d'),
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%d-%m-%Y'),
								       date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%d-%m-%Y')) AS HASTA
								       ,
								       arriendo.arriendo_id
								FROM arriendo
								     INNER JOIN arriendocontrol ON (arriendo.arriendo_id =
								     arriendocontrol.arriendo_id)
								     INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id =
								     arriendoperiodo.arriendoperiodo_id)
								WHERE arriendo.proyecto_id = $idProyecto AND
								      arriendocontrol.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
								      arriendocontrol.arriendocontrol_fdesde < '".$fec."'";
						 
                         $results = $base8->GetArray($sql);
						 //---- BUSCA SABADOS,DOMINGOS Y FERIADOS
						 $vOT = 0;
						 foreach($results as $vOT2m){
						 $considera=$vOT2m['CONSIDERA'];
						 $periodo_desde=$vOT2m['DESDE'];
						 $periodo_hasta=$vOT2m['HASTA'];
						 $dias=$vOT2m['DIAS'];
						
						 $cuentafueras=0;
						 $periodo_desde_ano=substr($periodo_desde,6,4);
						 $periodo_desde_mes=substr($periodo_desde,3,2);
						 $periodo_desde_dia=substr($periodo_desde,0,2);
						 $periodo_hasta_ano=substr($periodo_hasta,6,4);
						 $periodo_hasta_mes=substr($periodo_hasta,3,2);
						 $periodo_hasta_dia=substr($periodo_hasta,0,2);
						 //print $periodo_desde_mes;
						 for ($i = 0; $i <= $dias; $i++) 
						 {
						  $dia=date('Y-m-d',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  $marca='';
						 // print '<br>d'.$dia;
						  //FERIADO
						  //$link = conecta(3);
						  $sql="SELECT feriado_fecha FROM feriados WHERE feriado_fecha = '".$dia."'";
						  $fer_x = $base3->Execute($sql);
						  $fer_c = $fer_x->RecordCount();
						  if($fer_c>0)
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));  
							$marca='F';
						  }	  
						  else
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  }
						  if($tipo_dia==1){$xdia='L';}
						  if($tipo_dia==2){$xdia='M';}
						  if($tipo_dia==3){$xdia='X';}
						  if($tipo_dia==4){$xdia='J';}  
						  if($tipo_dia==5){$xdia='V';}
						  if($tipo_dia==6){$xdia='S';}  
						  if($tipo_dia==0){$xdia='D';}
						
						  if($tipo_dia==6 or $tipo_dia==0)
						  {
							   if(  !eregi($xdia,$considera)  ){$resta='S';$cuentafueras++; }else{$resta='N';}
						  }
						
						  if($marca=='F' and (  eregi($xdia,$considera)))
						  {
							   if(  eregi($xdia,$considera)  ){$resta='S';$cuentafueras++;}else{$resta='N';}  
						  }
						 }
						 $vOT2 = ($vOT2m['DIAS']-$cuentafueras)*$vOT2m['VALORDIA'];
						 //----
						 //print $vOT2m['DIAS'] .'-'.$cuentafueras.'-'.$vOT2m['VALORDIA'];
						 $vOTX=$vOT2;
						 //print $vOT1.'<br>';
						 $vOT = $vOT + $vOTX;
						 }/////////FIN FOREACH
						 $vOT = $vOT + $vOT1;
						 
						 // CLASE OTROS (caja chica) COPREQ ANTERIOR
						 $sql="SELECT COALESCE( SUM(cajachica.cajachica_monto),0)
                         FROM cajachica
                         WHERE
                         cajachica.proyecto_id = $idProyecto AND cajachica.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         cajachica.cajachica_fecha <= '".$fecx."'";
						 $wOT1 = $base8->GetOne($sql);
						 // CLASE OTROS (arriendos) COPREQ ACTUAL
						 $wdia=substr($fecx,8,2);
						 $wmes=substr($fecx,5,2);
						 $wano=substr($fecx,0,4);
						 
						 
						 $sql="SELECT arriendo.arriendo_valordia AS VALORDIA,
								       DATEDIFF(IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d') > date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d')), date_format(arriendocontrol.arriendocontrol_fdesde,
								       '%Y-%m-%d')) + 1 AS DIAS,
								       arriendoperiodo.arriendoperiodo_control1 AS CONSIDERA,
								       date_format(arriendocontrol.arriendocontrol_fdesde, '%d-%m-%Y') AS DESDE
								       ,
								       IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%Y-%m-%d') >
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%Y-%m-%d'),
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%d-%m-%Y'),
								       date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%d-%m-%Y')) AS HASTA
								       ,
								       arriendo.arriendo_id
								FROM arriendo
								     INNER JOIN arriendocontrol ON (arriendo.arriendo_id =
								     arriendocontrol.arriendo_id)
								     INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id =
								     arriendoperiodo.arriendoperiodo_id)
								WHERE arriendo.proyecto_id = $idProyecto AND
								      arriendocontrol.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
								      arriendocontrol.arriendocontrol_fdesde < '".$fecx."'";
						 
                         $results = $base8->GetArray($sql);
						 //---- BUSCA SABADOS,DOMINGOS Y FERIADOS
                         $wOT = 0;
						 foreach($results as $vOT2m){
						 $considera=$vOT2m['CONSIDERA'];
						 $periodo_desde=$vOT2m['DESDE'];
						 $periodo_hasta=$vOT2m['HASTA'];
						 $dias=$vOT2m['DIAS'];

						 $cuentafueras=0;
						 $periodo_desde_ano=substr($periodo_desde,6,4);
						 $periodo_desde_mes=substr($periodo_desde,3,2);
						 $periodo_desde_dia=substr($periodo_desde,0,2);
						 $periodo_hasta_ano=substr($periodo_hasta,6,4);
						 $periodo_hasta_mes=substr($periodo_hasta,3,2);
						 $periodo_hasta_dia=substr($periodo_hasta,0,2);
						 
						 $dia_ini=date('Y-m-d',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia,$periodo_desde_ano));
						 $dia_fin=date('Y-m-d',mktime(0,0,0,$periodo_hasta_mes,$periodo_hasta_dia,$periodo_hasta_ano));
						
						 for ($i = 0; $i <= $dias; $i++) 
						 {
						  $dia=date('Y-m-d',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  $marca='';
						
						  //FERIADO
						  //$link = conecta(3);
						  $sql="SELECT feriado_fecha FROM feriados WHERE feriado_fecha = '".$dia."'";
						  $fer_x = $base3->Execute($sql);
						  $fer_c = $fer_x->RecordCount();
						  if($fer_c>0)
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));  
							$marca='F';
						  }	  
						  else
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  }
						  if($tipo_dia==1){$xdia='L';}
						  if($tipo_dia==2){$xdia='M';}
						  if($tipo_dia==3){$xdia='X';}
						  if($tipo_dia==4){$xdia='J';}  
						  if($tipo_dia==5){$xdia='V';}
						  if($tipo_dia==6){$xdia='S';}  
						  if($tipo_dia==0){$xdia='D';}
						
						  if($tipo_dia==6 or $tipo_dia==0)
						  {
							   if(  !eregi($xdia,$considera)  ){$resta='S';$cuentafueras++;}else{$resta='N';}
						  }
						
						  if($marca=='F' and (  eregi($xdia,$considera)))
						  {
							   if(  eregi($xdia,$considera)  ){$resta='S';$cuentafueras++;}else{$resta='N';}  
						  }
						 }
						 $wOT2 = ($vOT2m['DIAS']-$cuentafueras)*$vOT2m['VALORDIA'];
						 //----

						 $wOTs=$wOT1+$wOT2;
						 
						 $wOT = $wOT + $wOTs;
						 }
	                     $pdf->Cell(16,4,formatoNumero2($vOT,0),1,0,'R',0);
						 $TC_vOT=$TC_vOT+$vOT;
						 $TG_vOT=$TG_vOT+$vOT;
						 // COSTO REAL ACTUAL
						 $costoRealActual=$vMT+$vMO+$vSC+$vOT;
						 $wcostoRealActual=$wMT+$wMO+$wSC+$wOT;
	                     $pdf->Cell(16,4,formatoNumero2($costoRealActual,0),1,0,'R',0);
                         $TC_costoRealActual=$TC_costoRealActual+$costoRealActual;
						 $TG_costoRealActual=$TG_costoRealActual+$costoRealActual;
						 
                         // CANTIDAD 
						 $sql="SELECT avance.avance_id,avance.avance_porcentaje,avance.avance_cantidad
                         FROM avance
                         WHERE avance.proyecto_codigo = $idProyecto AND 
                         avance.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         avance.avance_fecha<='".$fec."'
                         ORDER BY avance.avance_id DESC LIMIT 1";
 						 $vCAN= $base8->GetRow($sql);
	                     $pdf->Cell(12,4,formatoNumero2($vCAN['avance_cantidad'],1),1,0,'R',0);
                         // CANTIDAD COPREQ ANTERIOR 
						 $sql="SELECT avance.avance_id,avance.avance_porcentaje,avance.avance_cantidad
                         FROM avance
                         WHERE avance.proyecto_codigo = $idProyecto AND 
                         avance.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         avance.avance_fecha<='".$fecx."'
                         ORDER BY avance.avance_id DESC LIMIT 1";
 						 $wCAN= $base8->GetRow($sql);
						 
						 
						 
						 // PRECIO UNITARIO
						 if($vCAN['avance_cantidad']>0)
						 {
						   $PrecioUnitario=$costoRealActual/$vCAN['avance_cantidad'];
						 }
						 else
						 {
						   $PrecioUnitario=0;
						 }
	                     $pdf->Cell(16,4,formatoNumero2($PrecioUnitario,0),1,0,'R',0);
						 
						 // PRECIO UNITARIO COPREQ ANTERIOR
						 if($wCAN['avance_cantidad']>0)
						 {
						   $wPrecioUnitario=$wcostoRealActual/$wCAN['avance_cantidad'];
						 }
						 else
						 {
						   $wPrecioUnitario=0;
						 }
						 
						 // AVANCE ACTUAL (%)
	                     $pdf->Cell(12,4,formatoNumero2($vCAN['avance_porcentaje'],1),1,0,'C',0);
	
	                     $pdf->Cell( 1,4,"",0,0,'C',0);

	                     // PRESUPUESTADO SEGUN AVANCE
						 $PresupuestadoSegunAvance=($sumaFinal*$vCAN['avance_porcentaje'])/100;
	                     // PRESUPUESTADO SEGUN AVANCE COPREQ ANTERIOR
						 $wPresupuestadoSegunAvance=($sumaFinal*$wCAN['avance_porcentaje'])/100;
						 
						 $pdf->Cell(19,4,formatoNumero2($PresupuestadoSegunAvance,0),1,0,'R',0);
						 $TC_PresupuestadoSegunAvance=$TC_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 $TG_PresupuestadoSegunAvance=$TG_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 
						 // DIFERENCIA ACTUAL
						 $DiferenciaActual=$costoRealActual-$PresupuestadoSegunAvance;


						 
						 // DIFERENCIA ACTUAL COPREQ ANTERIOR
						 $wDiferenciaActual=$wcostoRealActual-$wPresupuestadoSegunAvance;
						 
						 //$pdf->Cell(17,4,formatoNumero2($DiferenciaActual,0),1,0,'R',0);
						 //$TC_DiferenciaActual=$TC_DiferenciaActual+$DiferenciaActual;
						 //$TG_DiferenciaActual=$TG_DiferenciaActual+$DiferenciaActual;
						 
						 
						 
						 // PROYECTADO AL (1)
						 if($vCAN['avance_cantidad']>0)
						 {
						   if($costoRealActual>0){$Proyectado1=($PrecioUnitario*$vCAN['avance_cantidad']*100)/$vCAN['avance_porcentaje'];}else{$Proyectado1=0;}
						 }
						 else
						 {
						    if($costoRealActual==0){$Proyectado1=$sumaFinal;}else{$Proyectado1=$sumaFinal;}
						 }
						 $TC_Proyectado1=$TC_Proyectado1+$Proyectado1;
						 $TG_Proyectado1=$TG_Proyectado1+$Proyectado1;
//						 $pdf->Cell(17,4,formatoNumero2($Proyectado1,0),1,0,'R',0);
						 
						 // DIFERENCIA ACTUAL es cambiada por DIFERENCIA PROYECTADA --> se mantiene nombre de variable						 
                         $DiferenciaActual=$sumaFinal-$Proyectado1;
						 $pdf->Cell(17,4,formatoNumero2($DiferenciaActual,0),1,0,'R',0);
						 $TC_DiferenciaActual=$TC_DiferenciaActual+$DiferenciaActual;
						 $TG_DiferenciaActual=$TG_DiferenciaActual+$DiferenciaActual;
						 
 						 $pdf->Cell(17,4,formatoNumero2($Proyectado1,0),1,0,'R',0);
						 
				 						 
						 // PROYECTADO AL (2)
						 $sql="SELECT `copreqproyectado`.copreqproyectado_valor as valor
                         FROM `copreqcerrado`
                         INNER JOIN `copreqproyectado` ON (`copreqcerrado`.copreqcerrado_id = `copreqproyectado`.copreqcerrado_id)
                         WHERE
                         `copreqcerrado`.proyecto_id = $idProyecto AND 
                         `copreqcerrado`.copreqperiodo_id = $copreqperiodo_id2 AND 
                         `copreqproyectado`.presupuestopartida_id = ".$resultS['presupuestopartida_id'];
						 $py2_x = $base8->Execute($sql);
						 $py2_c=0; $py2_c = $py2_x->RecordCount();
						 if($py2_c>0){$Proyectado2 = $base8->GetOne($sql);}else{$Proyectado2 = $sumaFinal;}
						 $TC_Proyectado2=$TC_Proyectado2+$Proyectado2;
						 $TG_Proyectado2=$TG_Proyectado2+$Proyectado2;
						 $pdf->Cell(17,4,formatoNumero2($Proyectado2,0),1,0,'R',0);
						 
						 
						 
						 
						 
						 $Diferencia=$Proyectado2-$Proyectado1;
						 $TC_Diferencia=$TC_Diferencia+$Diferencia;
						 $TG_Diferencia=$TG_Diferencia+$Diferencia;
						 
						 $pdf->Cell(17,4,formatoNumero2($Diferencia,0),1,0,'R',0);
						 
						 $pdf->Ln();

		                 //cambio de colores de las filas
		
						 $y++;
						 $finales=$finales+$valorUnitario;
						 $sumasfinales=$sumasfinales+$sumaFinal;
						 $sumasfinales2=$sumasfinales2+$sumaFinal;		
		     }
     				
     	////////////////////////////////////////////////////////////////////////////////////
     	    
    $X++;
        //cambio de colores de las filas
 
$pdf->SetFont("Arial","B",6);
$pdf->Ln(2);

// TOTALES DE CAPITULO
$pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,"TOTAL CAPITULO",1,0,'R',0);
$pdf->Cell( 6,4,"",0,0,'C',0);
$pdf->Cell(12,4,"",0,0,'R',0);
$pdf->Cell(33,4,formatoNumero2($sumasfinales,0),1,0,'R',0);

$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(16,4,formatoNumero2($TC_vMT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vMO,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vSC,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vOT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_costoRealActual,0),1,0,'R',0);
$pdf->Cell(28,4,"",0,0,'R',0);

if($sumasfinales>0){ $TC_AvanceActual=($TC_PresupuestadoSegunAvance/$sumasfinales)*100; }
else { $TC_AvanceActual=0; }

$pdf->Cell(12,4,formatoNumero2($TC_AvanceActual,1),1,0,'C',0);

$pdf->Cell( 1,4,"",0,0,'C',0);

$pdf->Cell(19,4,formatoNumero2($TC_PresupuestadoSegunAvance,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_DiferenciaActual,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Proyectado1,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Proyectado2,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Diferencia,0),1,0,'R',0);



$TC_vMT=0;$TC_vMO=0;$TC_vSC=0;$TC_vOT=0;$TC_costoRealActual=0;$TC_PresupuestadoSegunAvance=0;
$TC_DiferenciaActual=0;$TC_Proyectado1=0;$TC_Proyectado2=0;$TC_Diferencia=0;


$pdf->Ln();
    
}

$pdf->Ln(2);
$pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,"TOTAL GENERAL",1,0,'R',0);
$pdf->Cell( 6,4,"",0,0,'C',0);
$pdf->Cell(12,4,"",0,0,'R',0);
$pdf->Cell(33,4,formatoNumero2($sumasfinales2,2),1,0,'R',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMO,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vSC,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vOT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_costoRealActual,0),1,0,'R',0);
$pdf->Cell(28,4,"",0,0,'R',0);
if($sumasfinales2==0){$TG_AvanceActual=0;}else{$TG_AvanceActual=($TG_PresupuestadoSegunAvance/$sumasfinales2)*100;};

$pdf->Cell(12,4,formatoNumero2($TG_AvanceActual,1),1,0,'C',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(19,4,formatoNumero2($TG_PresupuestadoSegunAvance,0),1,0,'R',0);
$pdf->Cell(17,4,"",0,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado1,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado2,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Diferencia,0),1,0,'R',0);
$pdf->Ln(8);
$pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,"TOTAL GENERAL EN U.F. (".$press['presupuesto_uf'].")",1,0,'R',0);
$pdf->Cell( 6,4,"",0,0,'C',0);
$pdf->Cell(12,4,"",0,0,'R',0);
$pdf->Cell(33,4,formatoNumero2($sumasfinales2/$press['presupuesto_uf'],2),1,0,'R',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMT/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMO/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vSC/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vOT/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_costoRealActual/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(28,4,"",0,0,'R',0);
$pdf->Cell(12,4,formatoNumero2($TG_AvanceActual,1),1,0,'C',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(19,4,formatoNumero2($TG_PresupuestadoSegunAvance/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(17,4,"",0,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado1/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado2/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Diferencia/$press['presupuesto_uf'],0),1,0,'R',0);

$pdf->Ln();   

// PRESTAMO A OTRAS OBRAS
$pdf->SetFont("Arial","B",6);
$pdf->Cell( 6,6,'.',0,0,'L',0);
$pdf->Cell(60,6,'PRESTAMOS',0,0,'L',0);
$pdf->Ln();
$pdf->SetFont("Arial","",6);
$sql="SELECT 
GESPRO.proyecto.proyecto_nombre as proyecto,
SUM((movimientobodegadetalle.movimientobodegadetalle_cantidad * movimientobodegadetalle.movimientobodegadetalle_punitario)) as monto
FROM movimientobodega
INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
INNER JOIN GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = GESPRO.proyecto.proyecto_codigo)
WHERE
movimientobodega.tipomovimiento_id = 'SPTM' AND 
movimientobodega.proyecto_id = $idProyecto
GROUP BY GESPRO.proyecto.proyecto_nombre";

$results= $base8->GetArray($sql);
foreach($results AS $prestamo)
{	
  $pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,strtoupper($prestamo['proyecto']),1,0,'L',0);
  $pdf->Cell( 6,4,"",0,0,'C',0);
  $pdf->Cell(12,4,"",0,0,'R',0);
  $pdf->Cell(33,4,"",0,0,'R',0);
  $pdf->Cell( 1,4,"",0,0,'C',0);
  $pdf->Cell(16,4,formatoNumero2($prestamo['monto'],0),1,0,'R',0);
  $pdf->Ln();
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////CAPITULOS NO INCLUIDOS EN EL COPREQ///////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



$pdf->SetFont("Arial","U",10);


//QUERY LISTADO DATOS EN LA TABLA
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
	 ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
	  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
	  AND capitulo.capitulo_copreq = 1 
	  AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."' ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);


$pdf->Ln();

 	 $X=1;
 	 
     foreach($results AS $result)
     {	
     $sumasfinales=0;
	 $TC_vMT=0;
	 $TC_vMO=0;
	 $TC_vSC=0;
	 $TC_vOT=0;
	 $TC_costoRealActual=0;
	 $TC_AvanceActual=0;
	 $TC_PresupuestadoSegunAvance=0;
	 $TC_DiferenciaActual=0;
	 $TC_Proyectado1=0;
	 $TC_Proyectado2=0;
	 $TC_Diferencia=0;

$pdf->SetFont("Arial","B",6);
//$pdf->Cell( 6,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell( 6,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell(60,6,$result['capitulo_nombre'],0,0,'L',0);
$pdf->Ln();
    
    ///////////////////////////////////PARTIDAS////////////////////////////////////////
     	
     	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto ,p.partida_codigo as codpar
			 FROM LOGPRE.presupuestopartida AS pr 
			 JOIN LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
			 JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
			 WHERE pr.presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."' ORDER BY p.partida_nombre";
			 $resultsS= $base4->GetArray($sql);
			 //print $sql;
			 
			 $y=1;
		     foreach($resultsS AS $resultS)
		     {	 
		     	$valorUnitario=0;
			    $sumaManoObra=0;
			    $sumaManoObra1=0;
			    $sumaManoObra2=0;
			    $sumaManoObra3=0;
			    $sumaManoObra4=0;
			    $sumaManoObra5=0;
			    $valorUnitario1=0;
			    $valorUnitario2=0;
			    $valorUnitario3=0;
			    $valorUnitario4=0;
			    $valorUnitario5=0;
			    $valorUnitario6=0;	
		     	$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$resultS['presupuestopartida_id']."'";
		     	$results_0= $base4->Execute($sql);
			 	$cuenta_registros0=$results_0->RecordCount();
				$results0= $base4->GetArray($sql);
				foreach($results0 AS $result0) 
				{
							if($cuenta_registros0 > 0){			 		
				     			$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result0['presupuestorecursos_id']."'";
				 				$results_2= $base4->Execute($sql);
			 					$cuenta_registros2=$results_2->RecordCount();
								$results2= $base4->GetArray($sql);
								if($cuenta_registros2 > 0){
										$valorUnitario7=0;
										$valorUnitario2=0;
										$valorUnitario5=0;
										$sumaManoObra2=0;
					 					foreach($results2 AS $result2) 
				     					{		     			
				     						$sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result2['presupuestorecursos_id2']."'";
					 						$results_3= $base4->Execute($sql);
			 								$cuenta_registros3=$results_3->RecordCount();
				     						$results3= $base4->GetArray($sql);
				     						if($cuenta_registros3 > 0){
				     						$valorUnitario3=0;
				     						$sumaManoObra3=0;
				     						$sumaManoObra5=0;
					 								foreach($results3 AS $result3) 
				     								{		     				
				     									$valorUnitario_3= ($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     									$valorUnitario3=$valorUnitario3+$valorUnitario_3;
				     									if($result3['cargo_id']!=0){
			         											$sumaManoObra_3= (($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']) * 0.35);
			         			 								$sumaManoObra3=$sumaManoObra3+$sumaManoObra_3;
				     									}			     						     					
				     								}	
		 				
				     								$valorUnitario3=$valorUnitario3+$sumaManoObra3;
				     								$valorUnitario4=$result2['presupuestorecursos_recursocantidad']*$valorUnitario3;
				     								$valorUnitario5=$valorUnitario5+$valorUnitario4;			 			
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra5= $valorUnitario4 * 0.35;
				     								}	
				     				
				     						}
				     						else{
													$valorUnitario_2= ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     								$valorUnitario2=$valorUnitario2+$valorUnitario_2;
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra2= $sumaManoObra2 + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
			         			 					}
				     						}	
				     						
				     					}	
				     					$valorUnitario7=$valorUnitario5+$valorUnitario2+$sumaManoObra2;
				     					$valorUnitario7=$valorUnitario7*$result0['presupuestorecursos_recursocantidad'];
				     					$valorUnitario6=$valorUnitario6+$valorUnitario7;	     			
								 }
							else{
													$valorUnitario_1= ($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1=$valorUnitario1+$valorUnitario_1;
				     								if($result0['cargo_id']!=0){
			         										$sumaManoObra1= $sumaManoObra1 + (($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']) * 0.35);
			         			 					}
					    		}		
				     	   }
				}	
						 // print $sumaManoObra1;
		     			 $sumaManoObra=$sumaManoObra1;
						 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
						 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
			         	 $sumaFinal=$resultS['presupuestopartida_partidacantidad'] * $valorUnitario;
			         	 $cuenta_registros=$cuenta_registros2;         	 
			         	 //print $result['recurso_precio'];
			         	 //print $valorUnitario;


						 $pdf->SetFont("Arial","",6);
 						 $pdf->Cell( 6,4,$result['presupuestocapitulo_orden'].'.'.$y,1,0,'L',0);
						 $pdf->Cell(60,4,$resultS['partida_nombre'],1,0,'L',0);
 						 $pdf->Cell( 6,4,$resultS['umedida_corto'],1,0,'C',0);
						 $pdf->Cell(12,4,formatoNumero2($resultS['presupuestopartida_partidacantidad'],1),1,0,'R',0);
						 $pdf->Cell(15,4,formatoNumero2($valorUnitario,0),1,0,'R',0);
						 $pdf->Cell(18,4,formatoNumero2($sumaFinal,0),1,0,'R',0);
						 
	                     $pdf->Cell( 1,4,"",0,0,'C',0);
						 
						 
	                     // CLASE MATERIALES 
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*`movimientobodegadetalle`.movimientobodegadetalle_punitario) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fec."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $vMT= $base8->GetOne($sql);
						 
	                     $pdf->Cell(16,4,formatoNumero2($vMT,0),1,0,'R',0);
						 $TC_vMT=$TC_vMT+$vMT;
						 $TG_vMT=$TG_vMT+$vMT;
						 
						 // para copreq anterior
	                     // CLASE MATERIALES (moneda peso)
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*`movimientobodegadetalle`.movimientobodegadetalle_punitario) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fecx."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $wMT= $base8->GetOne($sql);
					 
                      

						 // CLASE MANO DE OBRA   COPREQ ACTUAL
						 $sql="SELECT SUM((manoobra.manoobra_valor + manoobra.manoobra_prov1 + manoobra.manoobra_prov2 + manoobra.manoobra_prov3)) AS FIELD_1
                         FROM manoobra
                         WHERE manoobra.proyecto_codigo = $idProyecto AND manoobra.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         manoobra.manoobra_fecha <= '".$fec."'";
						 $vMO = $base8->GetOne($sql);
						 
						 if($resultS['codpar']==173){$vMO=$vMO+$tot_psup;} // suma oficina central 
						 if($resultS['codpar']==9)  {$vMO=$vMO+$tot_pter;} // suma oficina central						 
						 if($resultS['codpar']==177){$vMO=$vMO+$tot_pvig;} // suma oficina central						 						 
						 
						 
						 
						 // CLASE MANO DE OBRA   COPREQ ANTERIOR
						 $sql="SELECT SUM((manoobra.manoobra_valor + manoobra.manoobra_prov1 + manoobra.manoobra_prov2 + manoobra.manoobra_prov3)) AS FIELD_1
                         FROM manoobra
                         WHERE manoobra.proyecto_codigo = $idProyecto AND manoobra.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         manoobra.manoobra_fecha <= '".$fecx."'";
						 $wMO = $base8->GetOne($sql);

	                     $pdf->Cell(16,4,formatoNumero2($vMO,0),1,0,'R',0);
						 $TC_vMO=$TC_vMO+$vMO;
						 $TG_vMO=$TG_vMO+$vMO;
						 
						 // CLASE SUBCONTRATO COPREQ ACTUAL
						 $sql="SELECT COALESCE(SUM(estadopago.estadopago_valor),0) AS monto
                         FROM estadopago
                         INNER JOIN subcontratopartida ON (estadopago.subcontratopartida_id = subcontratopartida.subcontratopartida_id)
                         INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
                         WHERE
                         subcontrato.proyecto_id = $idProyecto AND 
                         subcontratopartida.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         estadopago.estadopago_fecha <= '".$fec."'";
						 $vSC = $base8->GetOne($sql);
						 // CLASE SUBCONTRATO COPREQ ANTERIOR
						 $sql="SELECT COALESCE(SUM(estadopago.estadopago_valor),0) AS monto
                         FROM estadopago
                         INNER JOIN subcontratopartida ON (estadopago.subcontratopartida_id = subcontratopartida.subcontratopartida_id)
                         INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
                         WHERE
                         subcontrato.proyecto_id = $idProyecto AND 
                         subcontratopartida.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         estadopago.estadopago_fecha <= '".$fecx."'";
						 $wSC = $base8->GetOne($sql);
	                     $pdf->Cell(16,4,formatoNumero2($vSC,0),1,0,'R',0);
						 $TC_vSC=$TC_vSC+$vSC;
						 $TG_vSC=$TG_vSC+$vSC;
						 
						 
						 // CLASE OTROS (caja chica) COPREQ ACTUAL
						 $sql="SELECT COALESCE( SUM(cajachica.cajachica_monto),0)
                         FROM cajachica
                         WHERE
                         cajachica.proyecto_id = $idProyecto AND cajachica.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         cajachica.cajachica_fecha <= '".$fec."'";
						 $vOT1 = $base8->GetOne($sql);
						 // CLASE OTROS (arriendos) COPREQ ACTUAL
						 $wdia=substr($fec,8,2);
						 $wmes=substr($fec,5,2);
						 $wano=substr($fec,0,4);
						 
			 
						 $sql="SELECT arriendo.arriendo_valordia AS VALORDIA,
								       DATEDIFF(IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d') > date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d')), date_format(arriendocontrol.arriendocontrol_fdesde,
								       '%Y-%m-%d')) + 1 AS DIAS,
								       arriendoperiodo.arriendoperiodo_control1 AS CONSIDERA,
								       date_format(arriendocontrol.arriendocontrol_fdesde, '%d-%m-%Y') AS DESDE
								       ,
								       IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%Y-%m-%d') >
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%Y-%m-%d'),
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%d-%m-%Y'),
								       date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%d-%m-%Y')) AS HASTA
								       ,
								       arriendo.arriendo_id
								FROM arriendo
								     INNER JOIN arriendocontrol ON (arriendo.arriendo_id =
								     arriendocontrol.arriendo_id)
								     INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id =
								     arriendoperiodo.arriendoperiodo_id)
								WHERE arriendo.proyecto_id = $idProyecto AND
								      arriendocontrol.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
								      arriendocontrol.arriendocontrol_fdesde < '".$fec."'";
						 
                         $results = $base8->GetArray($sql);
						 //---- BUSCA SABADOS,DOMINGOS Y FERIADOS
						 $vOT = 0;
						 foreach($results as $vOT2m){
						 $considera=$vOT2m['CONSIDERA'];
						 $periodo_desde=$vOT2m['DESDE'];
						 $periodo_hasta=$vOT2m['HASTA'];
						 $dias=$vOT2m['DIAS'];
						
						 $cuentafueras=0;
						 $periodo_desde_ano=substr($periodo_desde,6,4);
						 $periodo_desde_mes=substr($periodo_desde,3,2);
						 $periodo_desde_dia=substr($periodo_desde,0,2);
						 $periodo_hasta_ano=substr($periodo_hasta,6,4);
						 $periodo_hasta_mes=substr($periodo_hasta,3,2);
						 $periodo_hasta_dia=substr($periodo_hasta,0,2);
						 //print $periodo_desde_mes;
						 for ($i = 0; $i <= $dias; $i++) 
						 {
						  $dia=date('Y-m-d',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  $marca='';
						 // print '<br>d'.$dia;
						  //FERIADO
						  //$link = conecta(3);
						  $sql="SELECT feriado_fecha FROM feriados WHERE feriado_fecha = '".$dia."'";
						  $fer_x = $base3->Execute($sql);
						  $fer_c = $fer_x->RecordCount();
						  if($fer_c>0)
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));  
							$marca='F';
						  }	  
						  else
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  }
						  if($tipo_dia==1){$xdia='L';}
						  if($tipo_dia==2){$xdia='M';}
						  if($tipo_dia==3){$xdia='X';}
						  if($tipo_dia==4){$xdia='J';}  
						  if($tipo_dia==5){$xdia='V';}
						  if($tipo_dia==6){$xdia='S';}  
						  if($tipo_dia==0){$xdia='D';}
						
						  if($tipo_dia==6 or $tipo_dia==0)
						  {
							   if(  !eregi($xdia,$considera)  ){$resta='S';$cuentafueras++; }else{$resta='N';}
						  }
						
						  if($marca=='F' and (  eregi($xdia,$considera)))
						  {
							   if(  eregi($xdia,$considera)  ){$resta='S';$cuentafueras++;}else{$resta='N';}  
						  }
						 }
						 $vOT2 = ($vOT2m['DIAS']-$cuentafueras)*$vOT2m['VALORDIA'];
						 //----
						 //print $vOT2m['DIAS'] .'-'.$cuentafueras.'-'.$vOT2m['VALORDIA'];
						 $vOTX=$vOT2;
						 //print $vOT1.'<br>';
						 $vOT = $vOT + $vOTX;
						 }/////////FIN FOREACH
						 $vOT = $vOT + $vOT1;
						 
						 // CLASE OTROS (caja chica) COPREQ ANTERIOR
						 $sql="SELECT COALESCE( SUM(cajachica.cajachica_monto),0)
                         FROM cajachica
                         WHERE
                         cajachica.proyecto_id = $idProyecto AND cajachica.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         cajachica.cajachica_fecha <= '".$fecx."'";
						 $wOT1 = $base8->GetOne($sql);
						 // CLASE OTROS (arriendos) COPREQ ACTUAL
						 $wdia=substr($fecx,8,2);
						 $wmes=substr($fecx,5,2);
						 $wano=substr($fecx,0,4);
						 
						 
						 $sql="SELECT arriendo.arriendo_valordia AS VALORDIA,
								       DATEDIFF(IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d') > date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(arriendocontrol.arriendocontrol_fhasta,
								       '%Y-%m-%d'), date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
								       '%Y-%m-%d')), date_format(arriendocontrol.arriendocontrol_fdesde,
								       '%Y-%m-%d')) + 1 AS DIAS,
								       arriendoperiodo.arriendoperiodo_control1 AS CONSIDERA,
								       date_format(arriendocontrol.arriendocontrol_fdesde, '%d-%m-%Y') AS DESDE
								       ,
								       IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%Y-%m-%d') >
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%Y-%m-%d'),
								       date_format(arriendocontrol.arriendocontrol_fhasta, '%d-%m-%Y'),
								       date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%d-%m-%Y')) AS HASTA
								       ,
								       arriendo.arriendo_id
								FROM arriendo
								     INNER JOIN arriendocontrol ON (arriendo.arriendo_id =
								     arriendocontrol.arriendo_id)
								     INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id =
								     arriendoperiodo.arriendoperiodo_id)
								WHERE arriendo.proyecto_id = $idProyecto AND
								      arriendocontrol.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
								      arriendocontrol.arriendocontrol_fdesde < '".$fecx."'";
						 
                         $results = $base8->GetArray($sql);
						 //---- BUSCA SABADOS,DOMINGOS Y FERIADOS
                         $wOT = 0;
						 foreach($results as $vOT2m){
						 $considera=$vOT2m['CONSIDERA'];
						 $periodo_desde=$vOT2m['DESDE'];
						 $periodo_hasta=$vOT2m['HASTA'];
						 $dias=$vOT2m['DIAS'];

						 $cuentafueras=0;
						 $periodo_desde_ano=substr($periodo_desde,6,4);
						 $periodo_desde_mes=substr($periodo_desde,3,2);
						 $periodo_desde_dia=substr($periodo_desde,0,2);
						 $periodo_hasta_ano=substr($periodo_hasta,6,4);
						 $periodo_hasta_mes=substr($periodo_hasta,3,2);
						 $periodo_hasta_dia=substr($periodo_hasta,0,2);
						 
						 $dia_ini=date('Y-m-d',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia,$periodo_desde_ano));
						 $dia_fin=date('Y-m-d',mktime(0,0,0,$periodo_hasta_mes,$periodo_hasta_dia,$periodo_hasta_ano));
						
						 for ($i = 0; $i <= $dias; $i++) 
						 {
						  $dia=date('Y-m-d',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  $marca='';
						
						  //FERIADO
						  //$link = conecta(3);
						  $sql="SELECT feriado_fecha FROM feriados WHERE feriado_fecha = '".$dia."'";
						  $fer_x = $base3->Execute($sql);
						  $fer_c = $fer_x->RecordCount();
						  if($fer_c>0)
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));  
							$marca='F';
						  }	  
						  else
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  }
						  if($tipo_dia==1){$xdia='L';}
						  if($tipo_dia==2){$xdia='M';}
						  if($tipo_dia==3){$xdia='X';}
						  if($tipo_dia==4){$xdia='J';}  
						  if($tipo_dia==5){$xdia='V';}
						  if($tipo_dia==6){$xdia='S';}  
						  if($tipo_dia==0){$xdia='D';}
						
						  if($tipo_dia==6 or $tipo_dia==0)
						  {
							   if(  !eregi($xdia,$considera)  ){$resta='S';$cuentafueras++;}else{$resta='N';}
						  }
						
						  if($marca=='F' and (  eregi($xdia,$considera)))
						  {
							   if(  eregi($xdia,$considera)  ){$resta='S';$cuentafueras++;}else{$resta='N';}  
						  }
						 }
						 $wOT2 = ($vOT2m['DIAS']-$cuentafueras)*$vOT2m['VALORDIA'];
						 //----

						 $wOTs=$wOT1+$wOT2;
						 
						 $wOT = $wOT + $wOTs;
						 }
	                     $pdf->Cell(16,4,formatoNumero2($vOT,0),1,0,'R',0);
						 $TC_vOT=$TC_vOT+$vOT;
						 $TG_vOT=$TG_vOT+$vOT;
						 // COSTO REAL ACTUAL
						 $costoRealActual=$vMT+$vMO+$vSC+$vOT;
						 $wcostoRealActual=$wMT+$wMO+$wSC+$wOT;
	                     $pdf->Cell(16,4,formatoNumero2($costoRealActual,0),1,0,'R',0);
                         $TC_costoRealActual=$TC_costoRealActual+$costoRealActual;
						 $TG_costoRealActual=$TG_costoRealActual+$costoRealActual;
						 
                         // CANTIDAD 
						 $sql="SELECT avance.avance_id,avance.avance_porcentaje,avance.avance_cantidad
                         FROM avance
                         WHERE avance.proyecto_codigo = $idProyecto AND 
                         avance.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         avance.avance_fecha<='".$fec."'
                         ORDER BY avance.avance_id DESC LIMIT 1";
 						 $vCAN= $base8->GetRow($sql);
	                     $pdf->Cell(12,4,formatoNumero2($vCAN['avance_cantidad'],1),1,0,'R',0);
                         // CANTIDAD COPREQ ANTERIOR 
						 $sql="SELECT avance.avance_id,avance.avance_porcentaje,avance.avance_cantidad
                         FROM avance
                         WHERE avance.proyecto_codigo = $idProyecto AND 
                         avance.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         avance.avance_fecha<='".$fecx."'
                         ORDER BY avance.avance_id DESC LIMIT 1";
 						 $wCAN= $base8->GetRow($sql);
						 
						 
						 
						 // PRECIO UNITARIO
						 if($vCAN['avance_cantidad']>0)
						 {
						   $PrecioUnitario=$costoRealActual/$vCAN['avance_cantidad'];
						 }
						 else
						 {
						   $PrecioUnitario=0;
						 }
	                     $pdf->Cell(16,4,formatoNumero2($PrecioUnitario,0),1,0,'R',0);
						 
						 // PRECIO UNITARIO COPREQ ANTERIOR
						 if($wCAN['avance_cantidad']>0)
						 {
						   $wPrecioUnitario=$wcostoRealActual/$wCAN['avance_cantidad'];
						 }
						 else
						 {
						   $wPrecioUnitario=0;
						 }
						 
						 // AVANCE ACTUAL (%)
	                     $pdf->Cell(12,4,formatoNumero2($vCAN['avance_porcentaje'],1),1,0,'C',0);
	
	                     $pdf->Cell( 1,4,"",0,0,'C',0);

	                     // PRESUPUESTADO SEGUN AVANCE
						 $PresupuestadoSegunAvance=($sumaFinal*$vCAN['avance_porcentaje'])/100;
	                     // PRESUPUESTADO SEGUN AVANCE COPREQ ANTERIOR
						 $wPresupuestadoSegunAvance=($sumaFinal*$wCAN['avance_porcentaje'])/100;
						 
						 $pdf->Cell(19,4,formatoNumero2($PresupuestadoSegunAvance,0),1,0,'R',0);
						 $TC_PresupuestadoSegunAvance=$TC_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 $TG_PresupuestadoSegunAvance=$TG_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 
						 // DIFERENCIA ACTUAL
						 $DiferenciaActual=$costoRealActual-$PresupuestadoSegunAvance;


						 
						 // DIFERENCIA ACTUAL COPREQ ANTERIOR
						 $wDiferenciaActual=$wcostoRealActual-$wPresupuestadoSegunAvance;
						 
						 //$pdf->Cell(17,4,formatoNumero2($DiferenciaActual,0),1,0,'R',0);
						 //$TC_DiferenciaActual=$TC_DiferenciaActual+$DiferenciaActual;
						 //$TG_DiferenciaActual=$TG_DiferenciaActual+$DiferenciaActual;
						 
						 
						 
						 // PROYECTADO AL (1)
						 if($vCAN['avance_cantidad']>0)
						 {
						   if($costoRealActual>0){$Proyectado1=($PrecioUnitario*$vCAN['avance_cantidad']*100)/$vCAN['avance_porcentaje'];}else{$Proyectado1=$sumaFinal;}
						 }
						 else
						 {
						    if($costoRealActual==0){$Proyectado1=$sumaFinal;}else{$Proyectado1=$sumaFinal;}
						 }
						 $TC_Proyectado1=$TC_Proyectado1+$Proyectado1;
						 $TG_Proyectado1=$TG_Proyectado1+$Proyectado1;
//						 $pdf->Cell(17,4,formatoNumero2($Proyectado1,0),1,0,'R',0);
						 
						 // DIFERENCIA ACTUAL es cambiada por DIFERENCIA PROYECTADA --> se mantiene nombre de variable						 
                         $DiferenciaActual=$sumaFinal-$Proyectado1;
						 $pdf->Cell(17,4,formatoNumero2($DiferenciaActual,0),1,0,'R',0);
						 $TC_DiferenciaActual=$TC_DiferenciaActual+$DiferenciaActual;
						 $TG_DiferenciaActual=$TG_DiferenciaActual+$DiferenciaActual;
						 
 						 $pdf->Cell(17,4,formatoNumero2($Proyectado1,0),1,0,'R',0);
						 
				 						 
						 // PROYECTADO AL (2)
						 $sql="SELECT `copreqproyectado`.copreqproyectado_valor as valor
                         FROM `copreqcerrado`
                         INNER JOIN `copreqproyectado` ON (`copreqcerrado`.copreqcerrado_id = `copreqproyectado`.copreqcerrado_id)
                         WHERE
                         `copreqcerrado`.proyecto_id = $idProyecto AND 
                         `copreqcerrado`.copreqperiodo_id = $copreqperiodo_id2 AND 
                         `copreqproyectado`.presupuestopartida_id = ".$resultS['presupuestopartida_id'];
						 $py2_x = $base8->Execute($sql);
						 $py2_c=0; $py2_c = $py2_x->RecordCount();
						 if($py2_c>0){$Proyectado2 = $base8->GetOne($sql);}else{$Proyectado2 = $sumaFinal;}
						 $TC_Proyectado2=$TC_Proyectado2+$Proyectado2;
						 $TG_Proyectado2=$TG_Proyectado2+$Proyectado2;
						 $pdf->Cell(17,4,formatoNumero2($Proyectado2,0),1,0,'R',0);
						 
						 
						 
						 
						 
						 $Diferencia=$Proyectado2-$Proyectado1;
						 $TC_Diferencia=$TC_Diferencia+$Diferencia;
						 $TG_Diferencia=$TG_Diferencia+$Diferencia;
						 
						 $pdf->Cell(17,4,formatoNumero2($Diferencia,0),1,0,'R',0);
						 
						 $pdf->Ln();

		                 //cambio de colores de las filas
		
						 $y++;
						 $finales=$finales+$valorUnitario;
						 $sumasfinales=$sumasfinales+$sumaFinal;
						 $sumasfinales2=$sumasfinales2+$sumaFinal;		
		     }
     				
     	////////////////////////////////////////////////////////////////////////////////////
     	    
    $X++;
        //cambio de colores de las filas
 
$pdf->SetFont("Arial","B",6);
$pdf->Ln(2);

// TOTALES DE CAPITULO
$pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,"TOTAL CAPITULO",1,0,'R',0);
$pdf->Cell( 6,4,"",0,0,'C',0);
$pdf->Cell(12,4,"",0,0,'R',0);
$pdf->Cell(33,4,formatoNumero2($sumasfinales,0),1,0,'R',0);

$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(16,4,formatoNumero2($TC_vMT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vMO,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vSC,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vOT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_costoRealActual,0),1,0,'R',0);
$pdf->Cell(28,4,"",0,0,'R',0);

if($sumasfinales>0){ $TC_AvanceActual=($TC_PresupuestadoSegunAvance/$sumasfinales)*100; }
else { $TC_AvanceActual=0; }

$pdf->Cell(12,4,formatoNumero2($TC_AvanceActual,1),1,0,'C',0);

$pdf->Cell( 1,4,"",0,0,'C',0);

$pdf->Cell(19,4,formatoNumero2($TC_PresupuestadoSegunAvance,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_DiferenciaActual,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Proyectado1,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Proyectado2,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Diferencia,0),1,0,'R',0);



$TC_vMT=0;$TC_vMO=0;$TC_vSC=0;$TC_vOT=0;$TC_costoRealActual=0;$TC_PresupuestadoSegunAvance=0;
$TC_DiferenciaActual=0;$TC_Proyectado1=0;$TC_Proyectado2=0;$TC_Diferencia=0;


$pdf->Ln();
    
}

$pdf -> Output('COPREQ_'.$_SESSION['info_copreq']['fecha'].'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  



?>
