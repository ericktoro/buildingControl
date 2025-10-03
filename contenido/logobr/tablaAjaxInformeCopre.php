<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
     
	 if (isset($_REQUEST['copreqperiodo_id']))
     {
          $copreqperiodo_id = $_REQUEST['copreqperiodo_id'];
     }
	 if (isset($_REQUEST['copreqperiodo_id2']))
     {
          $copreqperiodo_id2 = $_REQUEST['copreqperiodo_id2'];
         // print $copreqperiodo_id2;
     }
     

	$sql="SELECT DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%d-%m-%Y') AS fecdmy,
	DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%Y-%m-%d') AS fecymd,
	copreqperiodo.copreqperiodo_tipo
	FROM copreqperiodo
	WHERE copreqperiodo.copreqperiodo_id = ".$copreqperiodo_id2; 

	$vFECx= $base8->GetRow($sql);
	
	$fec_dmax = $vFECx['fecdmy'];
	$fecx = $vFECx['fecymd'];
	//$_SESSION['info_copreq']['fechax']=$vFECx['fecdmy'];
	
	$sql="SELECT DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%d-%m-%Y') AS fecdmy,
	DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%Y-%m-%d') AS fecymd,
	copreqperiodo.copreqperiodo_tipo
	FROM copreqperiodo
	WHERE copreqperiodo.copreqperiodo_id = ".$copreqperiodo_id; 

	$vFEC= $base8->GetRow($sql);
	$fec_dma = $vFEC['fecdmy'];
	$fec = $vFEC['fecymd'];
	//$_SESSION['info_copreq']['fecha']=$vFEC['fecdmy'];
	
	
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
$sql="SELECT  `".$prefijo."remuneracion`.`tramo`.tramo_mesini,
              `".$prefijo."remuneracion`.`tramo`.tramo_diaini,
              `".$prefijo."remuneracion`.`tramo`.tramo_mester,
              `".$prefijo."remuneracion`.`tramo`.tramo_diater
      FROM    `".$prefijo."GESPRO`.`proyecto`
      INNER JOIN `".$prefijo."remuneracion`.`tramo` ON (`".$prefijo."GESPRO`.`proyecto`.tramo_id = `".$prefijo."remuneracion`.`tramo`.tramo_id)
      WHERE `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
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
$sql=  "SELECT manoobra.personal_nif,SUM(`turno`.turno_factor) AS dias
		FROM manoobra
		INNER JOIN `turno` ON (manoobra.turno_id = `turno`.turno_id)
		WHERE
		manoobra.proyecto_codigo = $idProyecto AND 
		manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta'
		GROUP BY manoobra.personal_nif"; 
$cadenatermino="20,".substr($periodo_remuneracion,0,2).",".substr($periodo_remuneracion,3,4);

$sql= " SELECT 
		  manoobra.personal_nif,
		  SUM(turno.turno_factor) AS dias,
		  `".$prefijo."remuneracion`.`personal`.personal_tipocontrato AS tipocontrato
		FROM
		  manoobra
		  INNER JOIN turno ON (manoobra.turno_id = turno.turno_id)
		  INNER JOIN `".$prefijo."remuneracion`.`altabaja` ON (manoobra.proyecto_codigo = `".$prefijo."remuneracion`.`altabaja`.proyecto_codigo)
		  AND (manoobra.personal_nif = `".$prefijo."remuneracion`.`altabaja`.personal_nif)
		  INNER JOIN `".$prefijo."remuneracion`.`personal` ON (`".$prefijo."remuneracion`.`altabaja`.personal_codigo = `".$prefijo."remuneracion`.`personal`.personal_codigo)
		WHERE
		  manoobra.proyecto_codigo = $idProyecto AND 
		  manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta'
		GROUP BY
		  manoobra.personal_nif,
		  `".$prefijo."remuneracion`.`personal`.personal_tipocontrato";
$vNIF = $base8->GetArray($sql);

foreach($vNIF AS $dNIF)
{	
   $sql="SELECT trae_costoempresa_haberes($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].") as haberes, 
                trae_costoempresa_leyessociales($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].") as leyes,
                trae_feriadoproporcional($idProyecto,'$periodo_remuneracion',".$dNIF['personal_nif'].",'$cadenatermino') as provfiniquito";
   $costo = $base3->GetRow($sql); 
   
   //echo $sql.'<br>';
   //$costodiario_haberes = $costo['haberes'] / 30;
   //$costodiario_leyes = $costo['leyes'] / 30;   
   
   $costodiario_haberes = $costo['haberes'] / $dNIF['dias'];
   $costodiario_leyes = $costo['leyes'] / $dNIF['dias'];
   //$dNIF['dias'];
   
   $sql= " SELECT variableperiodo.variableperiodo_valor as provfiniquito
		   FROM variableperiodo
		   WHERE
		   variableperiodo.proyecto_codigo = $idProyecto AND 
		   variableperiodo.variable_codigo = 'F888' AND
		   variableperiodo.personal_codigo = ".$dNIF['personal_nif']." AND 
		   variableperiodo.periodo_codigo = '$periodo_remuneracion'";
   $prvfin=$base3->GetOne($sql);
   
   
   //$costodiario_finiquitos  = $prvfin['provfiniquito']/$dNIF['dias']; 
   $costodiario_finiquitos  = $prvfin/$dNIF['dias'];
		//print 'h'.$periodo_remuneracion;
	 // busca cada digitacion y actualiza costo dia
	 $sql="UPDATE manoobra 
	          SET manoobra.manoobra_valor=$costodiario_haberes*( IF(manoobra.turno_id=3,1,0.5)),
	              manoobra.manoobra_prov1=$costodiario_leyes*( IF(manoobra.turno_id=3,1,0.5)),
				  manoobra.manoobra_prov2=$costodiario_finiquitos*( IF(manoobra.turno_id=3,1,0.5)),
	              manoobra.manoobra_estado=0          
            WHERE manoobra.proyecto_codigo = $idProyecto AND 
                  manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta' AND 
                  manoobra.personal_nif = ".$dNIF['personal_nif']; 
	 $grabacion= $base8->Execute($sql);			
} 

$hora=date('H:m:s');
$fecha=date('d/m/Y');

  	 $sql="SELECT proyecto.proyecto_nombre as nompyt,proyecto.proyecto_direccionobra,
  	 ".$prefijo."remuneracion.empresa.empresa_nombre as nomemp,
  	 DATE_FORMAT(proyecto.proyecto_inicioobra,'%d-%m-%Y') as fini,
  	 DATE_FORMAT(proyecto.proyecto_terminoobra,'%d-%m-%Y') as fter
     FROM proyecto INNER JOIN ".$prefijo."remuneracion.empresa ON (proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
     WHERE proyecto.proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 $sql="SELECT presupuesto_id,presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE proyecto_codigo = $idProyecto ORDER BY presupuesto_version DESC LIMIT 1";
	 $press= $base4->GetRow($sql);
     $idPresupuesto=$press['presupuesto_id'];
     //$_SESSION['info_copreq']['nom_empresa']=$nombrePresupuesto['nomemp']; 
	 //$_SESSION['info_copreq']['nom_proyecto']=$nombrePresupuesto['nompyt']; 
     //$_SESSION['info_copreq']['obr_fini']=$nombrePresupuesto['fini']; 
	 //$_SESSION['info_copreq']['obr_fter']=$nombrePresupuesto['fter'];  
	 

     // MANO DE OBRA PERSONAL SUPERIOR

     // PERIODOS A CALCULAR

     $periodo_inicio_obra=substr($nombrePresupuesto['fini'],3,7);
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
		//$tot_psup=$tot_psup+$valor;
		//print '<br>SSS: '.$sql;
	// }
	 //echo $vFEC['copreqperiodo_tipo']; 
	 if($vFEC['copreqperiodo_tipo']==0) //  si es copreq del 15
	 {
        if($cod_ter<$cod_ini){$cod_ter=$cod_ini;}
	 
		$tot_psup=$tot_psup+(($tot_psup/(($cod_ter-$cod_ini)+1))/2);

	 }
     //print '<br>ww: '.$cod_periodo.' - '.$tot_psup;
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
	 
	 if($vFEC['copreqperiodo_tipo']==0)
	 {
         if($cod_ter<$cod_ini){$cod_ter=$cod_ini;}
		$tot_pter=$tot_pter+(($tot_pter/($cod_ter-$cod_ini+1))/2);
	 }

	 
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
	 
	 ?>	 
	 
<div style="float:right;"><a href="reporteCopreqPDF.php?copreqperiodo_id=<?=$copreqperiodo_id?>&copreqperiodo_id2=<?=$copreqperiodo_id2?>"><img src="imagenes/pdf.png" width="25px" height="25px" border="0" /></a></div>
<div style="float:right;"><a href="contenido/logobr/exportaciones/reporteCopreqExcel.php?copreqperiodo_id=<?=$copreqperiodo_id?>&copreqperiodo_id2=<?=$copreqperiodo_id2?>"><img src="imagenes/xls.png" width="25px" height="25px" border="0" /></a></div>
<div style="float:right;"><a href="javascript:ventana(59,'<?=$copreqperiodo_id?>','<?=$copreqperiodo_id2?>')"><img src="imagenes/close.png" width="25px" height="25px" border="0" /></a></div>	 
<div id="cabecera" style="float:right;"></div>	 
<div id="caja_scroll3" style="float:left;">

<fieldset> 
<legend>Detalle Ingresado</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<td width="100%" align="left"><?=$nombrePresupuesto['nomemp'];?></td>
	</tr>
	<tr height="25">
	  		<td width="100%" align="left">CONTROL PRESUPUESTARIO COPRE AL <?=$vFEC['fecdmy'];?></td>
	</tr>
</table>

<?

	 //QUERY DE CAPITULOS (EXCEPTO POR REPARACIONES POR TERREMOTO = ID 28)
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
		 	ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
		  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
		  	AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."'  
		    AND capitulo.capitulo_copreq = 0 
		  ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);	 



?>


<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
 <tr>
    <td class="total" align="center" rowspan="2" width="5%" align="center">Item</td>
    <td class="total" align="center" rowspan="2" width="10%" align="center">Descripcion de Partida</td>
    <td class="total" align="center" height="25" width="20%" align="center" colspan="4">Presupuesto Original</td>
    <td class="total" align="center" colspan="8" width="40%" align="center">Real a la Fecha de Control</td>
    <td class="total" align="center" colspan="5" width="25%" align="center"></td>
  </tr>
  <?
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
  
  
  ?>
  <tr>
    <td class="total" align="center">UM</td>
    <td class="total" align="center">Cantidad</td>
    <td class="total" align="center">Precio Unitario</td>
    <td class="total" align="center">Total $</td>
    <td class="total" align="center">Materiales</td>
    <td class="total" align="center">Mano de Obra</td>
    <td class="total" align="center">SubContrato</td>
    <td class="total" align="center">Arriendos & Otros Gastos</td>
    <td class="total" align="center">Costo Real Actual</td>
    <td class="total" align="center">Cantidad</td>
    <td class="total" align="center">Precio Unitario</td>
    <td class="total" align="center">Avance Actual(%)</td>
    <td class="total" align="center">Presupuesto Segun Avance</td>
    <td class="total" align="center">Diferencia Proyectada</td>
    <td class="total" align="center">Proyectado al <?=$vFEC['fecdmy'];?></td>
    <td class="total" align="center">Proyectado al <?=$FechaProyectado2;?></td>
    <td class="total" align="center">Diferencia</td>
  </tr>
<?     

 	 $X=1;
 	 
     foreach($results AS $result)
     {	
     $sumasfinales=0;
     
?>
  <tr height="25">
       <th align="center"><?=$result['presupuestocapitulo_orden']; ?></th>
	   <th align="left"><?=$result['capitulo_nombre']; ?> </th>
	   <th align="center" colspan="17"></th>
  </tr>
<?	
    
    ///////////////////////////////////PARTIDAS////////////////////////////////////////
     	
     	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto ,p.partida_codigo as codpar
			 FROM ".$prefijo."LOGPRE.presupuestopartida AS pr 
			 JOIN ".$prefijo."LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
			 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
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

			         	 
						 
	                     // CLASE MATERIALES (moneda peso)
						 $sql="	SELECT 
								  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidad * movimientobodegadetalle.movimientobodegadetalle_punitario ) AS valorMat
								FROM
								  movimientobodega
								  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
								  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
								  AND (movimientobodegadetalle.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
								WHERE
								  movimientobodega.tipomovimiento_id = 'SCON' AND 
								  movimientobodega.proyecto_id = $idProyecto AND 
								  movimientobodega.movimientobodega_fecha <= '".$fec."' AND 
								  movimientobodegadetalle.partida_id = ".$resultS['presupuestopartida_id'];
						 $vMT= $base8->GetOne($sql);
						// print $sql;
	                     //$pdf->Cell(16,4,formatoNumero2($vMT,0),1,0,'R',0);
						 $TC_vMT=$TC_vMT+$vMT;
						 $TG_vMT=$TG_vMT+$vMT;
						 

						 // CLASE MANO DE OBRA   COPREQ ACTUAL
						/* $sql=" SELECT SUM((manoobra.manoobra_valor + 
										   manoobra.manoobra_prov1 + 
										   manoobra.manoobra_prov2 + 
										   manoobra.manoobra_prov3)) AS FIELD_1
								 FROM manoobra
								 WHERE manoobra.proyecto_codigo = $idProyecto AND 
									   manoobra.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
									   manoobra.manoobra_fecha <= '".$fec."'"; */
									   
						 $sql=" SELECT manoobra_haberes(".$idProyecto.",".$resultS['presupuestopartida_id'].",'".$fec."') 
						             + manoobra_leyesociales(".$idProyecto.",".$resultS['presupuestopartida_id'].",'".$fec."') 
									 + manoobra_provicionfiniquito(".$idProyecto.",".$resultS['presupuestopartida_id'].",'".$fec."')";
						 $vMO = $base8->GetOne($sql);
						 //print '<br>'.$vMO.' - '.$tot_psup;
						 if($resultS['codpar']==173){$vMO=$vMO+$tot_psup; } // suma oficina central
						 if($resultS['codpar']==9)  {$vMO=$vMO+$tot_pter;} // suma oficina central						 
						 if($resultS['codpar']==177){$vMO=$vMO+$tot_pvig;} // suma oficina central						 						 
						 					 
                         
	                     //$pdf->Cell(16,4,formatoNumero2($vMO,0),1,0,'R',0);
						 $TC_vMO=$TC_vMO+$vMO; //echo $TC_vMO;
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

						 $TC_vSC=$TC_vSC+$vSC;
						 $TG_vSC=$TG_vSC+$vSC;
						 
						 
						 // CLASE OTROS (caja chica) COPREQ ACTUAL
						 $sql="SELECT COALESCE( SUM(cajachica.cajachica_monto),0)
                         FROM cajachica
                         WHERE
                         cajachica.proyecto_id = $idProyecto AND cajachica.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         cajachica.cajachica_fecha <= '".$fec."'";
						 $vOT1 = $base8->GetOne($sql);
						 //print $vOT1;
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

						 $TC_vOT=$TC_vOT+$vOT;
						 $TG_vOT=$TG_vOT+$vOT;
						 // COSTO REAL ACTUAL
						 $costoRealActual=$vMT+$vMO+$vSC+$vOT;
						 $wcostoRealActual=$wMT+$wMO+$wSC+$wOT;
	                     //$pdf->Cell(16,4,formatoNumero2($costoRealActual,0),1,0,'R',0);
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

						 
						 // PRECIO UNITARIO
						 if($vCAN['avance_cantidad']>0)
						 {
						   $PrecioUnitario=$costoRealActual/$vCAN['avance_cantidad'];
						 }
						 else
						 {
						   $PrecioUnitario=0;
						 }


	                     // PRESUPUESTADO SEGUN AVANCE
						 $PresupuestadoSegunAvance=($sumaFinal*$vCAN['avance_porcentaje'])/100;
						 
						 //$pdf->Cell(19,4,formatoNumero2($PresupuestadoSegunAvance,0),1,0,'R',0);
						 $TC_PresupuestadoSegunAvance=$TC_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 $TG_PresupuestadoSegunAvance=$TG_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 
						 
						 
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
                         
						 // DIFERENCIA PROYECTADA
						 $DiferenciaActual=$sumaFinal-$Proyectado1;
						 $TC_DiferenciaActual=$TC_DiferenciaActual+$DiferenciaActual;
						 $TG_DiferenciaActual=$TG_DiferenciaActual+$DiferenciaActual;


				 						 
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
						  if($py2_c>0){ 
						               $Proyectado2 = $base8->GetOne($sql);
									   }
									   else{
									   $Proyectado2 = $sumaFinal;
									   }
						  
						 
						
						 
						 
						 $TC_Proyectado2=$TC_Proyectado2+$Proyectado2;
						 $TG_Proyectado2=$TG_Proyectado2+$Proyectado2;
						 //$pdf->Cell(17,4,formatoNumero2($Proyectado2,0),1,0,'R',0);
						 
						 
						 
						 
						 
						 $Diferencia=$Proyectado2-$Proyectado1;
						 $TC_Diferencia=$TC_Diferencia+$Diferencia;
						 $TG_Diferencia=$TG_Diferencia+$Diferencia;
						 					 
						 ?>						 
						 
						<tr height="25">
							<td class="total" align="center" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Item')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Item"><?=$X.'.'.$y ?></td>
							<td class="total" align="left" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Descripcion de Partida')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Descripcion de Partida"><?=$resultS['partida_nombre']; ?></td>
							<td class="total" align="center" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','UM')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - UM"><?=$resultS['umedida_corto']; ?> </td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Cantidad')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Cantidad"><?=formatoNumero2($resultS['presupuestopartida_partidacantidad'],1); ?> </td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Precio Unitario')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Precio Unitario"><?=formatoNumero2($valorUnitario,0); ?> </td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Total $')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Total $"><?=formatoNumero2($sumaFinal,0); ?></td>							
							<td class="total" align="right" onClick="ventana(53,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Materiales')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Materiales"><?=formatoNumero2($vMT,0); ?></td>							
							<td class="total" align="right" onClick="ventana(56,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Mano de Obra')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Mano de Obra"><?=formatoNumero2($vMO,0); ?></td>							
							<td class="total" align="right" onClick="ventana(54,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','SubContrato')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - SubContrato"><?=formatoNumero2($vSC,0); ?></td>							
							<td class="total" align="right" onClick="ventana(55,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Arriendos & Otros Gastos')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Arriendos & Otros Gastos"><?=formatoNumero2($vOT,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Costo Real Actual')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Costo Real Actual"><?=formatoNumero2($costoRealActual,0); ?></td>							
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Cantidad')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Cantidad"><?=formatoNumero2($vCAN['avance_cantidad'],1); ?></td>							
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Precio Unitario')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Precio Unitario"><?=formatoNumero2($PrecioUnitario,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Avance Actual(%)')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Avance Actual(%)"><?=formatoNumero2($vCAN['avance_porcentaje'],1); ?></td>							
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Presupuesto Segun Avance')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Presupuesto Segun Avance"><?=formatoNumero2($PresupuestadoSegunAvance,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Diferencia Actual')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Diferencia Actual"><?=formatoNumero2($DiferenciaActual,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Proyectado al <?=$vFEC['fecdmy'];?>')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Proyectado al <?=$vFEC['fecdmy'];?>"><?=formatoNumero2($Proyectado1,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Proyectado al <?=$vFECx['fecdmy'];?>')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Proyectado al <?=$vFECx['fecdmy'];?>"><?=formatoNumero2($Proyectado2,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Diferencia')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Diferencia"><?=formatoNumero2($Diferencia,0); ?></td>
						</tr>
						 <?	

		                 //cambio de colores de las filas
		
						 $y++;
						 $finales=$finales+$valorUnitario;
						 $sumasfinales=$sumasfinales+$sumaFinal;
						 $sumasfinales2=$sumasfinales2+$sumaFinal;		
		     }
     				
     	////////////////////////////////////////////////////////////////////////////////////
     	    
    $X++;
        //cambio de colores de las filas
 
//$pdf->SetFont("Arial","B",6);
//$pdf->Ln(2);

// TOTALES DE CAPITULO
if($sumasfinales>0){ $TC_AvanceActual=($TC_PresupuestadoSegunAvance/$sumasfinales)*100; }
else { $TC_AvanceActual=0; }

?>
	<tr height="25">
		<td class="total" align="center"></td>
		<td class="total" align="right">TOTAL CAPITULO</td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="right"><?=formatoNumero2($sumasfinales,0)?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vMT,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vMO,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vSC,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vOT,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_costoRealActual,0); ?></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_AvanceActual,1); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_PresupuestadoSegunAvance,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_DiferenciaActual,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_Proyectado1,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_Proyectado2,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_Diferencia,0); ?></td>
	</tr>
<?	     

$TC_vMT=0;$TC_vMO=0;$TC_vSC=0;$TC_vOT=0;$TC_costoRealActual=0;$TC_PresupuestadoSegunAvance=0;
$TC_DiferenciaActual=0;$TC_Proyectado1=0;$TC_Proyectado2=0;$TC_Diferencia=0;

    
}
	
?>
	<tr height="25">
		<td class="total" align="center"></td>
		<td class="total" align="right">TOTAL GENERAL</td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="right"><?=formatoNumero2($sumasfinales2,0)?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vMT,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vMO,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vSC,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vOT,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TG_costoRealActual,0); ?></td>
		<td class="total" align="right"></td>
		<td class="total" align="right"></td>					
<?php 
if($sumasfinales2==0){$TG_AvanceActual=0;}else{$TG_AvanceActual=($TG_PresupuestadoSegunAvance/$sumasfinales2)*100;};
?>				
		<td class="total" align="right"><?=formatoNumero2($TG_AvanceActual,1); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_PresupuestadoSegunAvance,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_DiferenciaActual,1); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_Proyectado1,0,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TG_Proyectado2,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TG_Diferencia,0); ?></td>
	</tr>

<tr height="25">
		<td class="total" align="center"></td>
		<td class="total" align="right">TOTAL GENERAL EN U.F. <?=$press['presupuesto_uf']?></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="right"><?=formatoNumero2($sumasfinales2/$press['presupuesto_uf'],0)?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vMT/$press['presupuesto_uf'],0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vMO/$press['presupuesto_uf'],0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vSC/$press['presupuesto_uf'],0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_vOT/$press['presupuesto_uf'],0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TG_costoRealActual/$press['presupuesto_uf'],0); ?></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>								
		<td class="total" align="right"><?=formatoNumero2($TG_AvanceActual,1); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_PresupuestadoSegunAvance/$press['presupuesto_uf'],0); ?></td>
		<td class="total" align="right"><?=formatoNumero2(0,1); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TG_Proyectado1/$press['presupuesto_uf'],0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TG_Proyectado2/$press['presupuesto_uf'],0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TG_Diferencia/$press['presupuesto_uf'],0); ?></td>
	</tr>

  <tr height="25">
       <th align="center">-</th>
	   <th align="left">PRESTAMOS</th>
	   <th align="center" colspan="17"></th>
  </tr>
<?
$sql= " SELECT 
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre as proyecto,
		  SUM((movimientobodegadetalle.movimientobodegadetalle_cantidad * movimientobodegadetalle.movimientobodegadetalle_punitario)) as monto
		  ,movimientobodega.proyecto_id,
		  movimientobodega.proyecto_destinoid 
		  FROM
		  movimientobodega
		  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
		  INNER JOIN ".$prefijo."GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
		WHERE
		  movimientobodega.tipomovimiento_id = 'SPTM' AND 
		  movimientobodega.proyecto_id = $idProyecto
		GROUP BY
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre";

	 $results= $base8->GetArray($sql);
     foreach($results AS $prestamo)
     {	
      ?>	 


<tr height="25">
		<td class="total" align="center"></td>
		<td class="total" align="left"><?=$prestamo['proyecto']?></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="right"></td>							
		<td class="total" align="right" onClick="ventana(58,<?=$prestamo['proyecto_id'];?>,<?=$prestamo['proyecto_destinoid'];?>)"><?=formatoNumero2($prestamo['monto'],0); ?></td>							
		<td class="total" align="right"></td>							
		<td class="total" align="right"></td>							
		<td class="total" align="right"></td>
		<td class="total" align="right"></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>								
		<td class="total" align="right"></td>							
		<td class="total" align="right"></td>
		<td class="total" align="right"></td>							
		<td class="total" align="right"></td>
		<td class="total" align="right"></td>
		<td class="total" align="right"></td>
	</tr>

<?

}

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////CAPITULOS NO CARGADOS AL COPREQ///////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	 //QUERY DE CAPITULOS (NO CARGADOS AL COPREQ)
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
		 	ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
		  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
		  	AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."'  
		    AND capitulo.capitulo_copreq = 1 
		  ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);	 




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
  
    

 	// $X=1;
 	 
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
	      
?>
  <tr height="25">
       <th align="center"><?=$result['presupuestocapitulo_orden']; ?></th>
	   <th align="left"><?=$result['capitulo_nombre']; ?> </th>
	   <th align="center" colspan="17"></th>
  </tr>
<?	
    
    ///////////////////////////////////PARTIDAS////////////////////////////////////////
     	
     	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto ,p.partida_codigo as codpar
			 FROM ".$prefijo."LOGPRE.presupuestopartida AS pr 
			 JOIN ".$prefijo."LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
			 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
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

			         	 
						 
	                     // CLASE MATERIALES (moneda peso)
						 $sql="	SELECT 
								  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidad * movimientobodegadetalle.movimientobodegadetalle_punitario ) AS valorMat
								FROM
								  movimientobodega
								  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
								  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
								  AND (movimientobodegadetalle.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
								WHERE
								  movimientobodega.tipomovimiento_id = 'SCON' AND 
								  movimientobodega.proyecto_id = $idProyecto AND 
								  movimientobodega.movimientobodega_fecha <= '".$fec."' AND 
								  movimientobodegadetalle.partida_id = ".$resultS['presupuestopartida_id'];
						 $vMT= $base8->GetOne($sql);
						// print $sql;
	                     //$pdf->Cell(16,4,formatoNumero2($vMT,0),1,0,'R',0);
						 $TC_vMT=$TC_vMT+$vMT;
						 $TG_vMT=$TG_vMT+$vMT;
						 

						 // CLASE MANO DE OBRA   COPREQ ACTUAL
						/* $sql=" SELECT SUM((manoobra.manoobra_valor + 
										   manoobra.manoobra_prov1 + 
										   manoobra.manoobra_prov2 + 
										   manoobra.manoobra_prov3)) AS FIELD_1
								 FROM manoobra
								 WHERE manoobra.proyecto_codigo = $idProyecto AND 
									   manoobra.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
									   manoobra.manoobra_fecha <= '".$fec."'"; */
									   
						 $sql=" SELECT manoobra_haberes(".$idProyecto.",".$resultS['presupuestopartida_id'].",'".$fec."') 
						             + manoobra_leyesociales(".$idProyecto.",".$resultS['presupuestopartida_id'].",'".$fec."') 
									 + manoobra_provicionfiniquito(".$idProyecto.",".$resultS['presupuestopartida_id'].",'".$fec."')";
						 $vMO = $base8->GetOne($sql);
						 //print '<br>'.$vMO.' - '.$tot_psup;
						 if($resultS['codpar']==173){$vMO=$vMO+$tot_psup; } // suma oficina central
						 if($resultS['codpar']==9)  {$vMO=$vMO+$tot_pter;} // suma oficina central						 
						 if($resultS['codpar']==177){$vMO=$vMO+$tot_pvig;} // suma oficina central						 						 
						 					 
                         
	                     //$pdf->Cell(16,4,formatoNumero2($vMO,0),1,0,'R',0);
						 $TC_vMO=$TC_vMO+$vMO; //echo $TC_vMO;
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

						 $TC_vSC=$TC_vSC+$vSC;
						 $TG_vSC=$TG_vSC+$vSC;
						 
						 
						 // CLASE OTROS (caja chica) COPREQ ACTUAL
						 $sql="SELECT COALESCE( SUM(cajachica.cajachica_monto),0)
                         FROM cajachica
                         WHERE
                         cajachica.proyecto_id = $idProyecto AND cajachica.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         cajachica.cajachica_fecha <= '".$fec."'";
						 $vOT1 = $base8->GetOne($sql);
						 //print $vOT1;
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

						 $TC_vOT=$TC_vOT+$vOT;
						 $TG_vOT=$TG_vOT+$vOT;
						 // COSTO REAL ACTUAL
						 $costoRealActual=$vMT+$vMO+$vSC+$vOT;
						 $wcostoRealActual=$wMT+$wMO+$wSC+$wOT;
	                     //$pdf->Cell(16,4,formatoNumero2($costoRealActual,0),1,0,'R',0);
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

						 
						 // PRECIO UNITARIO
						 if($vCAN['avance_cantidad']>0)
						 {
						   $PrecioUnitario=$costoRealActual/$vCAN['avance_cantidad'];
						 }
						 else
						 {
						   $PrecioUnitario=0;
						 }


	                     // PRESUPUESTADO SEGUN AVANCE
						 $PresupuestadoSegunAvance=($sumaFinal*$vCAN['avance_porcentaje'])/100;
						 
						 //$pdf->Cell(19,4,formatoNumero2($PresupuestadoSegunAvance,0),1,0,'R',0);
						 $TC_PresupuestadoSegunAvance=$TC_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 $TG_PresupuestadoSegunAvance=$TG_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 
						 
						 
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
                         
						 // DIFERENCIA PROYECTADA
						 $DiferenciaActual=$sumaFinal-$Proyectado1;
						 $TC_DiferenciaActual=$TC_DiferenciaActual+$DiferenciaActual;
						 $TG_DiferenciaActual=$TG_DiferenciaActual+$DiferenciaActual;


				 						 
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
						 //$pdf->Cell(17,4,formatoNumero2($Proyectado2,0),1,0,'R',0);
						 
						 
						 
						 
						 
						 $Diferencia=$Proyectado2-$Proyectado1;
						 $TC_Diferencia=$TC_Diferencia+$Diferencia;
						 $TG_Diferencia=$TG_Diferencia+$Diferencia;
						 					 
						 ?>						 
						 
						<tr height="25">
							<td class="total" align="center" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Item')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Item"><?=$result['presupuestocapitulo_orden'].'.'.$y ?></td>
							<td class="total" align="left" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Descripcion de Partida')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Descripcion de Partida"><?=$resultS['partida_nombre']; ?></td>
							<td class="total" align="center" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','UM')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - UM"><?=$resultS['umedida_corto']; ?> </td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Cantidad')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Cantidad"><?=formatoNumero2($resultS['presupuestopartida_partidacantidad'],1); ?> </td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Precio Unitario')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Precio Unitario"><?=formatoNumero2($valorUnitario,0); ?> </td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Total $')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Total $"><?=formatoNumero2($sumaFinal,0); ?></td>							
							<td class="total" align="right" onClick="ventana(53,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Materiales')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Materiales"><?=formatoNumero2($vMT,0); ?></td>							
							<td class="total" align="right" onClick="ventana(56,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Mano de Obra')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Mano de Obra"><?=formatoNumero2($vMO,0); ?></td>							
							<td class="total" align="right" onClick="ventana(54,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','SubContrato')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - SubContrato"><?=formatoNumero2($vSC,0); ?></td>							
							<td class="total" align="right" onClick="ventana(55,<?=$resultS['presupuestopartida_id'];?>,<?=$copreqperiodo_id;?>)" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Arriendos & Otros Gastos')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Arriendos & Otros Gastos"><?=formatoNumero2($vOT,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Costo Real Actual')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Costo Real Actual"><?=formatoNumero2($costoRealActual,0); ?></td>							
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Cantidad')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Cantidad"><?=formatoNumero2($vCAN['avance_cantidad'],1); ?></td>							
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Precio Unitario')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Precio Unitario"><?=formatoNumero2($PrecioUnitario,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Avance Actual(%)')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Avance Actual(%)"><?=formatoNumero2($vCAN['avance_porcentaje'],1); ?></td>							
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Presupuesto Segun Avance')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Presupuesto Segun Avance"><?=formatoNumero2($PresupuestadoSegunAvance,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Diferencia Actual')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Diferencia Actual"><?=formatoNumero2($DiferenciaActual,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Proyectado al <?=$vFEC['fecdmy'];?>')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Proyectado al <?=$vFEC['fecdmy'];?>"><?=formatoNumero2($Proyectado1,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Proyectado al <?=$vFECx['fecdmy'];?>')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Proyectado al <?=$vFECx['fecdmy'];?>"><?=formatoNumero2($Proyectado2,0); ?></td>
							<td class="total" align="right" onmouseover="refrescarTablaCabecera('<?=$result['capitulo_nombre'];?>','<?=$resultS['partida_nombre'];?>','Diferencia')" title="<?=$result['capitulo_nombre'];?> - <?=$resultS['partida_nombre'];?> - Diferencia"><?=formatoNumero2($Diferencia,0); ?></td>
						</tr>
						 <?	

		                 //cambio de colores de las filas
		
						 $y++;
						 $finales=$finales+$valorUnitario;
						 $sumasfinales=$sumasfinales+$sumaFinal;
						 $sumasfinales2=$sumasfinales2+$sumaFinal;		
		     }
     				
     	////////////////////////////////////////////////////////////////////////////////////
     	    
    $X++;
        //cambio de colores de las filas
 
//$pdf->SetFont("Arial","B",6);
//$pdf->Ln(2);

// TOTALES DE CAPITULO
if($sumasfinales>0){ $TC_AvanceActual=($TC_PresupuestadoSegunAvance/$sumasfinales)*100; }
else { $TC_AvanceActual=0; }

?>
	<tr height="25">
		<td class="total" align="center"></td>
		<td class="total" align="right">TOTAL CAPITULO</td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>
		<td class="total" align="right"><?=formatoNumero2($sumasfinales,0)?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vMT,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vMO,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vSC,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_vOT,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_costoRealActual,0); ?></td>
		<td class="total" align="center"></td>
		<td class="total" align="center"></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_AvanceActual,1); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_PresupuestadoSegunAvance,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_DiferenciaActual,0); ?></td>							
		<td class="total" align="right"><?=formatoNumero2($TC_Proyectado1,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_Proyectado2,0); ?></td>
		<td class="total" align="right"><?=formatoNumero2($TC_Diferencia,0); ?></td>
	</tr>

<?
}
?>

</table>


</fieldset></div>
<?php 	
	
	

}
?>
