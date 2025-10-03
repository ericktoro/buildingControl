<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 $idProyecto=$_COOKIE['Obra'];

	 if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 if (isset($_REQUEST['fechaActual']))
     {
          $fechaActual = $_REQUEST['fechaActual'];
     }


   $sql="SELECT copreqperiodo.copreqperiodo_fecha
		  FROM copreqperiodo
		  WHERE copreqperiodo.copreqperiodo_id = ".$fechaActual; 
	$fechaActual= $base8->GetOne($sql);
	
	$ano=substr($fechaActual,0,4);
	$mes=substr($fechaActual,5,2);
	$periodo=$mes.'-'.$ano;
	
	
	$sql="SELECT partida.partida_codigo
		  FROM presupuestopartida
  		  INNER JOIN partida ON (presupuestopartida.partida_id = partida.partida_codigo)
		  WHERE presupuestopartida.presupuestopartida_id = $idPartida";
	$idPart= $base4->GetOne($sql);
	
	$sql="  SELECT 
			  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id
			FROM
			  ".$prefijo."LOGPRE.obraspresupuesto
			WHERE
			  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
	$idPresupuesto=$base3->GetOne($sql);
			 
	$sql="  SELECT 
			  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo
			FROM
			  ".$prefijo."LOGPRE.obraspresupuesto
			WHERE
			  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
	$proyectosCodigos=$base3->GetArray($sql);
				
	$x=0;
	$results = array();
				  
	foreach($proyectosCodigos as $proyectoCodigo){
	
	/*
	$sql = " (SELECT 
				  manoobra.personal_nif,
				  CONCAT(remuneracion.personal.personal_apaterno, ' ', remuneracion.personal.personal_amaterno, ' ', remuneracion.personal.personal_nombre) AS nombre,
				  COALESCE(SUM(manoobra.manoobra_valor),0) AS thaberes,
				  COALESCE(SUM(manoobra.manoobra_prov1),0) AS leyessoc,
				  COALESCE(SUM(manoobra.manoobra_prov2),0) AS provfini
				FROM
				  `remuneracion`.`altabaja`
				  INNER JOIN manoobra ON (`remuneracion`.`altabaja`.proyecto_codigo = manoobra.proyecto_codigo)
				  AND (`remuneracion`.`altabaja`.personal_nif = manoobra.personal_nif)
				  INNER JOIN `remuneracion`.`personal` ON (`remuneracion`.`altabaja`.personal_codigo = `remuneracion`.`personal`.personal_codigo)
				WHERE
				  manoobra.manoobra_fecha <= '$fechaActual' AND 
				  manoobra.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
				  manoobra.presupuestopartida_id = $idPartida
				GROUP BY
				  manoobra.personal_nif) 			  
				  
				  
			   ";
	
	if($idPart == 173){
		$sql.="  UNION
				(SELECT
				  0 AS personal_nif,
				  'Costo Oficina Central' AS nombre,
				  SUM(manoobrasuperior.manoobrasuperior_valor) AS thaberes,
				  SUM(manoobrasuperior.manoobrasuperior_prov1) AS leyessoc,
				  SUM(manoobrasuperior.manoobrasuperior_prov2) AS provfini
				FROM
				  manoobrasuperior
				WHERE
				  manoobrasuperior.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
				  manoobrasuperior.manoobrasuperior_fecha <= '$fechaActual' AND
				  (manoobrasuperior.cargos_st = 'S' OR manoobrasuperior.cargos_st = 'G' OR
				  manoobrasuperior.cargos_st = '')
				)";	
	}
	if($idPart == 9){
		$sql.="  UNION
				(SELECT
				  0 AS personal_nif,
				  'Costo Oficina Central' AS nombre,
				  SUM(manoobrasuperior.manoobrasuperior_valor) AS thaberes,
				  SUM(manoobrasuperior.manoobrasuperior_prov1) AS leyessoc,
				  SUM(manoobrasuperior.manoobrasuperior_prov2) AS provfini
				FROM
				  manoobrasuperior
				WHERE
				  manoobrasuperior.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
				  manoobrasuperior.manoobrasuperior_fecha <= '$fechaActual' AND
				  manoobrasuperior.cargos_st = 'T'
				)";	
	}
	if($idPart == 177){
		$sql.="  UNION
				(SELECT
				  0 AS personal_nif,
				  'Costo Oficina Central' AS nombre,
				  SUM(manoobrasuperior.manoobrasuperior_valor) AS thaberes,
				  SUM(manoobrasuperior.manoobrasuperior_prov1) AS leyessoc,
				  SUM(manoobrasuperior.manoobrasuperior_prov2) AS provfini
				FROM
				  manoobrasuperior
				WHERE
				  manoobrasuperior.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
				  manoobrasuperior.manoobrasuperior_fecha <= '$fechaActual' AND
				  manoobrasuperior.cargos_st = 'V'
				)";	
	 * 
	 * 
	 * 
	 */
	 
	 	  $sql="SELECT
					persever_LOGOBR.manoobra.personal_codigo,
					CONCAT(persever_remuneracion.personal.personal_apaterno, ' ', persever_remuneracion.personal.personal_apaterno, ' ', persever_remuneracion.personal.personal_nombres) AS nombre,
					COALESCE(SUM(persever_LOGOBR.manoobra.manoobra_valor),0) AS thaberes,
				    COALESCE(SUM(persever_LOGOBR.manoobra.manoobra_prov1),0) AS leyessoc,
				    COALESCE(SUM(persever_LOGOBR.manoobra.manoobra_prov2),0) AS provfini
				FROM
					persever_LOGOBR.manoobra
					INNER JOIN persever_remuneracion.personal ON persever_remuneracion.personal.personal_rut = persever_LOGOBR.manoobra.personal_codigo	  
				WHERE
				  persever_LOGOBR.manoobra.manoobra_fecha <= '$fechaActual' AND 
				  persever_LOGOBR.manoobra.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
				  persever_LOGOBR.manoobra.presupuestopartida_id = $idPartida
				GROUP BY
				  persever_LOGOBR.manoobra.personal_codigo";
	           
	//}
	
	//print $sql;
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$resultas= $base8->GetArray($sql);
	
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
							 $results[$x]['personal_nif'] = $result['personal_nif'];
							 $results[$x]['nombre'] = $result['nombre'].' '.$pertenece;
							 $results[$x]['thaberes'] = $result['thaberes'];
							 $results[$x]['leyessoc'] = $result['leyessoc'];
							 $results[$x]['provfini'] = $result['provfini'];
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
						      
						} 	
	
	}
	//print $sql;
	
	//////////cargos
	/*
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
				
	$y=0;
	$results2 = array();
				  
	foreach($proyectosCodigos as $proyectoCodigo){
	
	$sql="	(SELECT 
				  `remuneracion`.`cargos`.cargos_nombre,
					  COALESCE(SUM(manoobra.manoobra_valor), 0) AS thaberes,
					  COALESCE(SUM(manoobra.manoobra_prov1), 0) AS leyessoc,
					  COALESCE(SUM(manoobra.manoobra_prov2), 0) AS provfini
					FROM
					  remuneracion.altabaja
					  INNER JOIN manoobra ON (remuneracion.altabaja.proyecto_codigo = manoobra.proyecto_codigo)
					  AND (remuneracion.altabaja.personal_nif = manoobra.personal_nif)
					  INNER JOIN `remuneracion`.`cargos` ON (remuneracion.altabaja.cargos_codigo = `remuneracion`.`cargos`.cargos_codigo)
					WHERE
					  manoobra.manoobra_fecha <= '$fechaActual' AND
					  manoobra.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
					  manoobra.presupuestopartida_id = $idPartida
					GROUP BY
					  `remuneracion`.`cargos`.cargos_nombre) ";
	if($idPart == 173){		  
	$sql.="  UNION
				(SELECT
				  'Costo Oficina Central' AS cargos_nombre,
				  SUM(manoobrasuperior.manoobrasuperior_valor) AS thaberes,
				  SUM(manoobrasuperior.manoobrasuperior_prov1) AS leyessoc,
				  SUM(manoobrasuperior.manoobrasuperior_prov2) AS provfini
				FROM
				  manoobrasuperior
				WHERE
				  manoobrasuperior.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
				  manoobrasuperior.manoobrasuperior_fecha <= '$fechaActual' AND
				  (manoobrasuperior.cargos_st = 'S' OR manoobrasuperior.cargos_st = 'G' OR
				  manoobrasuperior.cargos_st = '')
				)";	  
	}
	//print $periodo;
	if($idPart == 9){		  
	$sql.="  UNION
				(SELECT
				  'Costo Oficina Central' AS cargos_nombre,
				  SUM(manoobrasuperior.manoobrasuperior_valor) AS thaberes,
				  SUM(manoobrasuperior.manoobrasuperior_prov1) AS leyessoc,
				  SUM(manoobrasuperior.manoobrasuperior_prov2) AS provfini
				FROM
				  manoobrasuperior
				WHERE
				  manoobrasuperior.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
				  manoobrasuperior.manoobrasuperior_fecha <= '$fechaActual' AND
				  manoobrasuperior.cargos_st = 'T'
				)";	      
	}
	if($idPart == 177){		  
	$sql.="  UNION
				(SELECT
				  'Costo Oficina Central' AS cargos_nombre,
				  SUM(manoobrasuperior.manoobrasuperior_valor) AS thaberes,
				  SUM(manoobrasuperior.manoobrasuperior_prov1) AS leyessoc,
				  SUM(manoobrasuperior.manoobrasuperior_prov2) AS provfini
				FROM
				  manoobrasuperior
				WHERE
				  manoobrasuperior.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND
				  manoobrasuperior.manoobrasuperior_fecha <= '$fechaActual' AND
				  manoobrasuperior.cargos_st = 'V'
				)";	  
	}
	
	$resultados2= $base8->Execute($sql);
	$cuenta_registros2=$resultados2->RecordCount();
	$resultas2= $base8->GetArray($sql);
	
						foreach($resultas2 as $result){
						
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
						
							 $results2[$y] = array();
							 $results2[$y]['cargos_nombre'] = $result['cargos_nombre'].' '.$pertenece;
							 $results2[$y]['thaberes'] = $result['thaberes'];
							 $results2[$y]['leyessoc'] = $result['leyessoc'];
							 $results2[$y]['provfini'] = $result['provfini'];
							 $results2[$y]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $y++;
						 
						} 
	
	}
	//print $sql;
	 * */
	?>
            <fieldset> 
			<legend>Detalle</legend>
			<table width="750px" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="20%" align="center">Nif</th>
							  		<th width="50%" align="center">Nombre</th>
									<th width="10%" align="center">Haberes</th>
									<th width="10%" align="center">Leyes Sociales</th>
									<th width="10%" align="center">Prov. Finiquito</th>
							</tr>
	<?					 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results as $result) 
						     {	
			if($result['thaberes'] > 0){			     
	?>			
						  <tr height="25">
						       <td class="total" align="center"><?=$result['personal_nif']?></td>
							   <td class="total" align="left"><?=$result['nombre']?></td>
							   <td class="total" align="right"><?=formatoNumero2($result['thaberes'],0)?></td>
							   <td class="total" align="right"><?=formatoNumero2($result['leyessoc'],0)?></td>
							   <td class="total" align="right"><?=formatoNumero2($result['provfini'],0)?></td>
						  </tr>
	<?					  
			}
							 $suma = $suma + $result['thaberes'];
							 $suma2 = $suma2 + $result['leyessoc'];
							 $suma3 = $suma3 + $result['provfini'];
						     }
	?> 
						  <tr height="25">
						       <th align="right" colspan="3"><?=formatoNumero2($suma,0)?></th>
						       <th align="right"><?=formatoNumero2($suma2,0)?></th>
						       <th align="right"><?=formatoNumero2($suma3,0)?></th>
						  </tr>
	<?					  		     
						  $sumaFinal = $suma + $suma2 + $suma3; 
	?>
						  <tr height="25">
						       <th align="right" colspan="5"><?=formatoNumero2($sumaFinal,0)?></th>
						  </tr>	  
			  </table>
			
	<?
	/*
	?>	
  			  <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="60%" align="center">Cargo</th>
									<th width="10%" align="center">Haberes</th>
									<th width="10%" align="center">Leyes Sociales</th>
									<th width="10%" align="center">Prov. Finiquito</th>
							</tr>
	<?					 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results2 as $result2) 
						     {	
			if($result2['thaberes'] > 0){	
	?>		     
			              <tr height="25">
							   <td class="total" align="left"><?=$result2['cargos_nombre']?></td>
							   <td class="total" align="right"><?=formatoNumero2($result2['thaberes'],0)?></td>
							   <td class="total" align="right"><?=formatoNumero2($result2['leyessoc'],0)?></td>
							   <td class="total" align="right"><?=formatoNumero2($result2['provfini'],0)?></td>
						  </tr>
	<?
			}
							 $sumaS = $sumaS + $result2['thaberes'];
							 $suma2S = $suma2S + $result2['leyessoc'];
							 $suma3S = $suma3S + $result2['provfini'];
						     }
	?>
			              <tr height="25">
						       <th align="right" colspan="2"><?=formatoNumero2($sumaS,0)?></th>
						       <th align="right"><?=formatoNumero2($suma2S,0)?></th>
						       <th align="right"><?=formatoNumero2($suma3S,0)?></th>
						  </tr>
	<?     
						  $sumaFinalS = $sumaS + $suma2S + $suma3S; 
	?>
			              <tr height="25">
						       <th align="right" colspan="4"><?=formatoNumero2($sumaFinalS,0)?></th>
						  </tr>  
			 </table>
		<*/
		?>	
</fieldset>
      
<?
      
}



?>