<?php 
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$idPartida=$_GET['idPartida'];
	//print $idPartida;
	$fechaActual=$_GET['fecha'];
	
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
	
	$sql = "(SELECT 
			  manoobra.personal_nif,
			  concat(remuneracion.personal.personal_apaterno, ' ', remuneracion.personal.personal_amaterno, ' ', remuneracion.personal.personal_nombre) AS nombre,
			  SUM(manoobra.manoobra_valor) AS thaberes,
			  SUM(manoobra.manoobra_prov1) AS leyessoc,
			  SUM(manoobra.manoobra_prov2) AS provfini
			FROM
			  manoobra
			  INNER JOIN remuneracion.altabaja ON (manoobra.personal_nif = remuneracion.altabaja.personal_nif)
			  AND (manoobra.proyecto_codigo = remuneracion.altabaja.proyecto_codigo)
			  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
			WHERE
			  manoobra.proyecto_codigo = $idProyecto AND 
			  manoobra.manoobra_fecha <= '$fechaActual' AND 
			  manoobra.presupuestopartida_id = $idPartida
			GROUP BY
			  manoobra.personal_nif,
			  concat(remuneracion.personal.personal_apaterno, ' ', remuneracion.personal.personal_amaterno, ' ', remuneracion.personal.personal_nombre)
			ORDER BY
			  nombre) ";
	
	if($idPart == 173){
		$sql.="	UNION
				(SELECT
				  a.personal_nif,
				  CONCAT(p.personal_apaterno, ' ', p.personal_amaterno, ' ', p.personal_nombre) AS nombre,
				  (`remuneracion`.trae_costoempresa_haberes_acu(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab.altabaja_folio) FROM `remuneracion`.`altabajaproyecto` ab WHERE ab.altabaja_folio = ab1.altabaja_folio) AS thaberes,
				  (`remuneracion`.trae_costoempresa_leyessociales_acu(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab2.altabaja_folio) FROM `remuneracion`.`altabajaproyecto` ab2 WHERE ab2.altabaja_folio = ab1.altabaja_folio) AS leyessoc,
				  0
				FROM
				  `remuneracion`.`altabajaproyecto` ab1
				  INNER JOIN `remuneracion`.`altabaja` a ON (ab1.altabaja_folio = a.altabaja_folio)
				  INNER JOIN `remuneracion`.`cargos` c ON (a.cargos_codigo = c.cargos_codigo)
				  INNER JOIN `remuneracion`.`personal` p ON (a.personal_codigo = p.personal_codigo)
				
				WHERE
				  ab1.proyecto_codigo = $idProyecto AND
				  c.cargos_st = 'S'
				ORDER BY
				  nombre)"; 
	}
	if($idPart == 9){
		$sql.="	UNION
				(SELECT
				  a.personal_nif,
				  CONCAT(p.personal_apaterno, ' ', p.personal_amaterno, ' ', p.personal_nombre) AS nombre,
				  (`remuneracion`.trae_costoempresa_haberes(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab.altabaja_folio) FROM `remuneracion`.`altabajaproyecto` ab WHERE ab.altabaja_folio = ab1.altabaja_folio) AS thaberes,
				  (`remuneracion`.trae_costoempresa_leyessociales(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab2.altabaja_folio) FROM `remuneracion`.`altabajaproyecto` ab2 WHERE ab2.altabaja_folio = ab1.altabaja_folio) AS leyessoc,
				  0
				FROM
				  `remuneracion`.`altabajaproyecto` ab1
				  INNER JOIN `remuneracion`.`altabaja` a ON (ab1.altabaja_folio = a.altabaja_folio)
				  INNER JOIN `remuneracion`.`cargos` c ON (a.cargos_codigo = c.cargos_codigo)
				  INNER JOIN `remuneracion`.`personal` p ON (a.personal_codigo = p.personal_codigo)
				
				WHERE
				  ab1.proyecto_codigo = $idProyecto AND
				  c.cargos_st = 'T'
				ORDER BY
				  nombre)";
	}
	if($idPart == 177){
		$sql.="	UNION
				(SELECT
				  a.personal_nif,
				  CONCAT(p.personal_apaterno, ' ', p.personal_amaterno, ' ', p.personal_nombre) AS nombre,
				  (`remuneracion`.trae_costoempresa_haberes(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab.altabaja_folio) FROM `remuneracion`.`altabajaproyecto` ab WHERE ab.altabaja_folio = ab1.altabaja_folio) AS thaberes,
				  (`remuneracion`.trae_costoempresa_leyessociales(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab2.altabaja_folio) FROM `remuneracion`.`altabajaproyecto` ab2 WHERE ab2.altabaja_folio = ab1.altabaja_folio) AS leyessoc,
				  0
				FROM
				  `remuneracion`.`altabajaproyecto` ab1
				  INNER JOIN `remuneracion`.`altabaja` a ON (ab1.altabaja_folio = a.altabaja_folio)
				  INNER JOIN `remuneracion`.`cargos` c ON (a.cargos_codigo = c.cargos_codigo)
				  INNER JOIN `remuneracion`.`personal` p ON (a.personal_codigo = p.personal_codigo)
				
				WHERE
				  ab1.proyecto_codigo = $idProyecto AND
				  c.cargos_st = 'V'
				ORDER BY
				  nombre)";
	}
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
	
	//////////cargos
	$sql="	(SELECT 
			  `remuneracion`.`cargos`.cargos_nombre,
			  SUM(manoobra.manoobra_valor) AS thaberes,
			  SUM(manoobra.manoobra_prov1) AS leyessoc,
			  SUM(manoobra.manoobra_prov2) AS provfini
			FROM
			  manoobra
			  INNER JOIN remuneracion.altabaja ON (manoobra.personal_nif = remuneracion.altabaja.personal_nif)
			  AND (manoobra.proyecto_codigo = remuneracion.altabaja.proyecto_codigo)
			  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
			  INNER JOIN `remuneracion`.`cargos` ON (remuneracion.altabaja.cargos_codigo = `remuneracion`.`cargos`.cargos_codigo)
			WHERE
			  manoobra.proyecto_codigo = $idProyecto AND 
			  manoobra.manoobra_fecha <= '$fechaActual' AND 
			  manoobra.presupuestopartida_id = $idPartida
			GROUP BY
			  `remuneracion`.`cargos`.cargos_nombre) ";
	if($idPart == 173){		  
	$sql.=" UNION
			(SELECT 
			  c.cargos_nombre AS nombre,
			  (remuneracion.trae_costoempresa_haberes_acu(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab.altabaja_folio) FROM remuneracion.altabajaproyecto ab WHERE ab.altabaja_folio = ab1.altabaja_folio) AS thaberes,
			  (remuneracion.trae_costoempresa_leyessociales_acu(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab2.altabaja_folio) FROM remuneracion.altabajaproyecto ab2 WHERE ab2.altabaja_folio = ab1.altabaja_folio) AS leyessoc,
			  0 AS FIELD_1
			FROM
			  remuneracion.altabajaproyecto ab1
			  INNER JOIN remuneracion.altabaja a ON (ab1.altabaja_folio = a.altabaja_folio)
			  INNER JOIN remuneracion.cargos c ON (a.cargos_codigo = c.cargos_codigo)
			  INNER JOIN remuneracion.personal p ON (a.personal_codigo = p.personal_codigo)
			WHERE
			  ab1.proyecto_codigo = $idProyecto AND
			  c.cargos_st = 'S'
			GROUP BY nombre) ";		  
	}
	//print $periodo;
	if($idPart == 9){		  
	$sql.=" UNION 
			(SELECT 
			  c.cargos_nombre AS nombre,
			  (remuneracion.trae_costoempresa_haberes(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab.altabaja_folio) FROM remuneracion.altabajaproyecto ab WHERE ab.altabaja_folio = ab1.altabaja_folio) AS thaberes,
			  (remuneracion.trae_costoempresa_leyessociales(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab2.altabaja_folio) FROM remuneracion.altabajaproyecto ab2 WHERE ab2.altabaja_folio = ab1.altabaja_folio) AS leyessoc,
			  0 AS FIELD_1
			FROM
			  remuneracion.altabajaproyecto ab1
			  INNER JOIN remuneracion.altabaja a ON (ab1.altabaja_folio = a.altabaja_folio)
			  INNER JOIN remuneracion.cargos c ON (a.cargos_codigo = c.cargos_codigo)
			  INNER JOIN remuneracion.personal p ON (a.personal_codigo = p.personal_codigo)
			WHERE
			  ab1.proyecto_codigo = $idProyecto AND
			  c.cargos_st = 'T'
			GROUP BY nombre)";		  
	}
	if($idPart == 177){		  
	$sql.=" UNION
	        (SELECT 
			  c.cargos_nombre AS nombre,
			  (remuneracion.trae_costoempresa_haberes(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab.altabaja_folio) FROM remuneracion.altabajaproyecto ab WHERE ab.altabaja_folio = ab1.altabaja_folio) AS thaberes,
			  (remuneracion.trae_costoempresa_leyessociales(a.proyecto_codigo, '$periodo', a.personal_nif)) / (SELECT COUNT(ab2.altabaja_folio) FROM remuneracion.altabajaproyecto ab2 WHERE ab2.altabaja_folio = ab1.altabaja_folio) AS leyessoc,
			  0 AS FIELD_1
			FROM
			  remuneracion.altabajaproyecto ab1
			  INNER JOIN remuneracion.altabaja a ON (ab1.altabaja_folio = a.altabaja_folio)
			  INNER JOIN remuneracion.cargos c ON (a.cargos_codigo = c.cargos_codigo)
			  INNER JOIN remuneracion.personal p ON (a.personal_codigo = p.personal_codigo)
			WHERE
			  ab1.proyecto_codigo = $idProyecto AND
			  c.cargos_st = 'V'
			GROUP BY nombre )";		  
	}
	$resultados2= $base8->Execute($sql);
	$cuenta_registros2=$resultados2->RecordCount();
	$results2= $base8->GetArray($sql);
	//print $sql;
	
$contenido.='<fieldset> 
			<legend>Detalle</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="20%" align="center">Nif</th>
							  		<th width="50%" align="center">Nombre</th>
									<th width="10%" align="center">Haberes</th>
									<th width="10%" align="center">Leyes Sociales</th>
									<th width="10%" align="center">Prov. Finiquito</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results AS $result) 
						     {	
			if($result['thaberes'] > 0){			     
			$contenido.=' <tr height="25">
						       <td class="total" align="center">'.$result['personal_nif'].'</td>
							   <td class="total" align="left">'.$result['nombre'].'</td>
							   <td class="total" align="right">'.formatoNumero2($result['thaberes'],0).'</td>
							   <td class="total" align="right">'.formatoNumero2($result['leyessoc'],0).'</td>
							   <td class="total" align="right">'.formatoNumero2($result['provfini'],0).'</td>
						  </tr>';
			}
							 $suma = $suma + $result['thaberes'];
							 $suma2 = $suma2 + $result['leyessoc'];
							 $suma3 = $suma3 + $result['provfini'];
						     }
			$contenido.=' <tr height="25">
						       <th align="right" colspan="3">'.formatoNumero2($suma,0).'</th>
						       <th align="right">'.formatoNumero2($suma2,0).'</th>
						       <th align="right">'.formatoNumero2($suma3,0).'</th>
						  </tr>';			     
						  $sumaFinal = $suma + $suma2 + $suma3; 
			$contenido.=' <tr height="25">
						       <th align="right" colspan="5">'.formatoNumero2($sumaFinal,0).'</th>
						  </tr>';	  
			$contenido.='</table>';
			
			
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="50%" align="center">Cargo</th>
									<th width="10%" align="center">Haberes</th>
									<th width="10%" align="center">Leyes Sociales</th>
									<th width="10%" align="center">Prov. Finiquito</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results2 AS $result2) 
						     {	
			if($result2['thaberes'] > 0){			     
			$contenido.=' <tr height="25">
							   <td class="total" align="left">'.$result2['cargos_nombre'].'</td>
							   <td class="total" align="right">'.formatoNumero2($result2['thaberes'],0).'</td>
							   <td class="total" align="right">'.formatoNumero2($result2['leyessoc'],0).'</td>
							   <td class="total" align="right">'.formatoNumero2($result2['provfini'],0).'</td>
						  </tr>';
			}
							 $sumaS = $sumaS + $result2['thaberes'];
							 $suma2S = $suma2S + $result2['leyessoc'];
							 $suma3S = $suma3S + $result2['provfini'];
						     }
			$contenido.=' <tr height="25">
						       <th align="right" colspan="2">'.formatoNumero2($sumaS,0).'</th>
						       <th align="right">'.formatoNumero2($suma2S,0).'</th>
						       <th align="right">'.formatoNumero2($suma3S,0).'</th>
						  </tr>';			     
						  $sumaFinalS = $sumaS + $suma2S + $suma3S; 
			$contenido.=' <tr height="25">
						       <th align="right" colspan="4">'.formatoNumero2($sumaFinalS,0).'</th>
						  </tr>';	  
			$contenido.='</table>';
			
$contenido.='</fieldset>';	
	
	
	
?>