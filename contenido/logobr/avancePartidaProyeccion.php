<?


     $idProyecto=$_COOKIE['Obra'];
     
	 if (isset($_GET['idPartida']))
     {
          $idPartida = $_GET['idPartida'];
     }
	 if (isset($_GET['listar']))
     {
          $listar = $_GET['listar'];
     }

	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
	
	list($mes,$ano,) = explode("-",$periodo);
	 
	 $sql = "SELECT DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%d-%m-%Y') AS copreqperiodo_fecha, `copreqperiodo`.copreqperiodo_id
			FROM
			  `copreqperiodo`
			WHERE
			  `copreqperiodo`.copreqperiodo_fecha >= ( SELECT
			  `proyecto_inicioobra`
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			WHERE `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto) AND date_format(`copreqperiodo`.copreqperiodo_fecha, '%Y%m') >= '".$mes.$ano."'
			ORDER BY `copreqperiodo`.copreqperiodo_id";	
	$menu_fecha = $base8->Execute($sql);	
//	print $sql;
	$sql = "SELECT DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%d-%m-%Y') AS copreqperiodo_fecha, `copreqperiodo`.copreqperiodo_id
        FROM `copreqperiodo` WHERE copreqperiodo_id = -1 ORDER BY `copreqperiodo`.copreqperiodo_id";
	$menu_fecha2 = $base8->Execute($sql);


//$script_body='onload="refrescarTablaObrasInfCopre()"';	

$contenido.='<div id="datos">';

$contenido.='<form name="form1" method="post" action="administrador_ventanas.php?go=avancePartidaProyeccion">
			<table class="table table-bordered table-striped">
			<tr height="25">
				 <td align="right" width="15%">Fecha Hasta:</td>
	             <td align="left" width="15%">'.$menu_fecha->GetMenu('copreqperiodo_id','',true,'','','id="copreqperiodo_id" onChange="cargar_fechasCopre(this.options[this.selectedIndex].value)" class="input-small"').'</td>
				 <td align="right" width="15%">Fecha Desde:</td>
	             <td align="left" width="15%">'.$menu_fecha2->GetMenu('copreqperiodo_id2','',true,'','','id="copreqperiodo_id2" class="input-small"').'</td>
	             <td align="center" width="40%"><button class="btn btn-primary" type="submit" id="Submit" name="Submit" onclick="refrescarTablaCopreFinal(0);"><i class="icon-ok icon-white"></i> Aceptar</button>
				 								<input type="hidden" name="listar" value="1" />
												<input type="hidden" name="idPartida" value="'.$idPartida.'" /></td>
			</tr>
			</table>			
			</form>
			</div>';
					
	
	
	if($listar > 0 ){
	
    
	
	
	
	
	
	
	
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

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


//$
$hora=date('H:m:s');
$fecha=date('d/m/Y');

  	 $sql="SELECT proyecto.proyecto_nombre as nompyt,proyecto.proyecto_direccionobra,".$prefijo."remuneracion.empresa.empresa_nombre as nomemp,DATE_FORMAT(proyecto.proyecto_inicioobra,'%d-%m-%Y') as fini,DATE_FORMAT(proyecto.proyecto_terminoobra,'%d-%m-%Y') as fter
     FROM proyecto INNER JOIN ".$prefijo."remuneracion.empresa ON (proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
     WHERE proyecto.proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 $sql="SELECT presupuesto_id,presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE proyecto_codigo = $idProyecto ORDER BY presupuesto_version DESC LIMIT 1";
	 $press= $base4->GetRow($sql);
     $idPresupuesto=$press['presupuesto_id'];	 


     // PERIODOS A CALCULAR

     $periodo_inicio_obra=substr($nombrePresupuesto['fini'],3,7);
     $periodo_termino_obra=substr($fec_dma,3,7);

     $sql="SELECT `periodo`.periodo_orden FROM `periodo` WHERE `periodo`.periodo_codigo = '".$periodo_inicio_obra."'";
	 $cod_ini= $base3->GetOne($sql);

     $sql="SELECT `periodo`.periodo_orden FROM `periodo` WHERE `periodo`.periodo_codigo = '".$periodo_termino_obra."'";
	 $cod_ter= $base3->GetOne($sql);
	 if($vFEC['copreqperiodo_tipo']==0){--$cod_ter;}
	


	 //QUERY DE CAPITULOS (EXCEPTO POR REPARACIONES POR TERREMOTO = ID 28)
     //$sql = "SELECT p.*, u.umedida_corto FROM ".$prefijo."LOGPRE.partida AS p JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM ".$prefijo."LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT *
			FROM
			  capitulo
			  INNER JOIN presupuestocapitulo ON (capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id)
			  INNER JOIN presupuestopartida ON (presupuestocapitulo.presupuestocapitulo_id = presupuestopartida.presupuestocapitulo_id)
			WHERE
			  presupuestopartida.presupuestopartida_id = $idPartida";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);	 






$contenido.='<table class="table table-bordered table-striped">';
  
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
  
  
  
$contenido.='  <tr>
				<td style="text-align: center">Proyectado al '.$vFEC['fecdmy'].'</td>
				<td style="text-align: center">Proyectado al '.$FechaProyectado2.'</td>
				<td style="text-align: center">Diferencia</td>
			  </tr>';
     

 	 $X=1;
 	 
     foreach($results AS $result)
     {	
     $sumasfinales=0;
     
?>
  <tr>
       <th style="text-align: center"><?=$result['presupuestocapitulo_orden']; ?></th>
	   <th style="text-align: left"><?=$result['capitulo_nombre']; ?> </th>
	   <th style="text-align: center" colspan="17"></th>
  </tr>
<?	
    
    ///////////////////////////////////PARTIDAS////////////////////////////////////////
     	
     	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto ,p.partida_codigo as codpar
					 FROM ".$prefijo."LOGPRE.presupuestopartida AS pr 
					 JOIN ".$prefijo."LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
					 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
			 WHERE pr.presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."' 
			 	   AND pr.presupuestopartida_id = $idPartida 
			 ORDER BY p.partida_nombre";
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
						 $sql="	SELECT copre_materiales($idProyecto,'".$fec."',".$resultS['presupuestopartida_id'].")";
						 $vMT= $base8->GetOne($sql);
						 
						 $TC_vMT=$TC_vMT+$vMT;
						 $TG_vMT=$TG_vMT+$vMT;
						 
						 // MANO DE OBRA							 
						 
						 $sql=" SELECT 
								  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id
								FROM
								  ".$prefijo."LOGPRE.obraspresupuesto
								WHERE
								  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
						 $idPresupuesto=$base3->GetOne($sql);
							 
						 $sql=" SELECT 
								  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo
								FROM
								  ".$prefijo."LOGPRE.obraspresupuesto
								WHERE
								  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
						 $proyectosCodigos=$base3->GetArray($sql);
								
						 $x=0;
						 $results = array();
						 $vMO=0;		  
						 foreach($proyectosCodigos as $proyectoCodigo){						 
						 
						// $sql="	SELECT copre_manoobra(".$proyectoCodigo['proyecto_codigo'].",'".$fec."',".$resultS['presupuestopartida_id'].")";
						 
						 $sql=" SELECT
								  SUM(`manoobra`.manoobra_valor) + SUM(`manoobra`.manoobra_prov1) + SUM(`manoobra`.manoobra_prov2) ";
						 if($resultS['codpar']==173){	
						 $sql.=" + (SELECT
								  COALESCE(SUM(`manoobrasuperior`.manoobrasuperior_valor) + SUM(`manoobrasuperior`.manoobrasuperior_prov1) + SUM(`manoobrasuperior`.manoobrasuperior_prov2),0) AS monto
								FROM
								  `manoobrasuperior`
								WHERE
								  `manoobrasuperior`.manoobrasuperior_fecha <= '".$fec."' AND
								  `manoobrasuperior`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
								  (`manoobrasuperior`.cargos_st = 'S' OR manoobrasuperior.cargos_st = 'G' OR
				  				   manoobrasuperior.cargos_st = '')) ";
						 }	
						 if($resultS['codpar']==9){	
						 $sql.=" + (SELECT
								  COALESCE(SUM(`manoobrasuperior`.manoobrasuperior_valor) + SUM(`manoobrasuperior`.manoobrasuperior_prov1) + SUM(`manoobrasuperior`.manoobrasuperior_prov2),0) AS monto
								FROM
								  `manoobrasuperior`
								WHERE
								  `manoobrasuperior`.manoobrasuperior_fecha <= '".$fec."' AND
								  `manoobrasuperior`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
								  `manoobrasuperior`.cargos_st = 'T') ";
						 }	
						 if($resultS['codpar']==177){	
						 $sql.=" + (SELECT
								  COALESCE(SUM(`manoobrasuperior`.manoobrasuperior_valor) + SUM(`manoobrasuperior`.manoobrasuperior_prov1) + SUM(`manoobrasuperior`.manoobrasuperior_prov2),0) AS monto
								FROM
								  `manoobrasuperior`
								WHERE
								  `manoobrasuperior`.manoobrasuperior_fecha <= '".$fec."' AND
								  `manoobrasuperior`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
								  `manoobrasuperior`.cargos_st = 'V') ";
						 }	
								   
						 $sql.=" FROM
								  `manoobra`
								WHERE
								  `manoobra`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
								  `manoobra`.manoobra_fecha <= '".$fec."' AND
								  `manoobra`.presupuestopartida_id = ".$resultS['presupuestopartida_id']."";
						 
						 
						 
						 $vMOs = $base8->GetOne($sql);
						 $vMO = $vMO + $vMOs;
						 
						 }

						// if($resultS['codpar']==173){$vMO=$vMO+$tot_psup; } // suma oficina central
						// if($resultS['codpar']==9)  {$vMO=$vMO+$tot_pter;} // suma oficina central						 
						// if($resultS['codpar']==177){$vMO=$vMO+$tot_pvig;} // suma oficina central	
						 
						 $TC_vMO=$TC_vMO+$vMO; //echo $TC_vMO;
						 $TG_vMO=$TG_vMO+$vMO;

				
						// CLASE SUBCONTRATO COPREQ ACTUAL						
						$sql="	SELECT copre_subcontratos($idProyecto,'".$fec."',".$resultS['presupuestopartida_id'].")";
						$vSC = $base8->GetOne($sql);
						
						 $TC_vSC=$TC_vSC+$vSC;
						 $TG_vSC=$TG_vSC+$vSC;
						
						// CLASE OTROS (caja chica) COPREQ ACTUAL
						$sql="	SELECT copre_otros($idProyecto,'".$fec."',".$resultS['presupuestopartida_id'].")";
						$vOT1 = $base8->GetOne($sql);
						//print '<br>'.$sql;
						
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
						 
						 //$vOT2 = ($vOT2m['DIAS']-$cuentafueras)*$vOT2m['VALORDIA'];
						 $vOT2 = ($vOT2m['DIAS'])*$vOT2m['VALORDIA'];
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
						 
						 					 
						 
			$contenido.='	<tr height="25">
							
							<td style="text-align: right">'.formatoNumero2($Proyectado1,0).'</td>
							<td style="text-align: right" >'.formatoNumero2($Proyectado2,0).'</td>
							<td style="text-align: right" >'.formatoNumero2($Diferencia,0).'</td>
						</tr>';
						 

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





}
?>

</table>

<?php 	
	
	
	}

?>

