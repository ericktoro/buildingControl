<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=control_inventario.xls");
header("Pragma: no-cache");
header("Expires: 0");

//$base8->debug=true;
     $idInventario = $_GET['inventario_codigo'];
     $idProyecto=$_COOKIE['Obra'];
    		
	 $fechaActual=date('Y-m-d');	



//////////////////////////////////////////////////////////////////ENVIO DE CORREO ///////////////////////////////////////////////////////////////////
	
		   $sql="   SELECT 
					  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
					FROM
					  `".$prefijo."GESPRO`.`proyecto`
					WHERE
					  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
		   $proyecto=$base8->GetRow($sql);
		   
		  
		   
		   
		   $sql="SELECT 
				  `inventario`.inventario_codigo,
				  DATE_FORMAT(`inventario`.inventario_fecha, '%d-%m-%Y') AS inventario_fecha,
				  `inventario`.usuario_codigo,
				  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
				  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo,
				  `inventario`.inventario_estado
				 FROM
				  `".$prefijo."GESPRO`.`proyecto`
				  INNER JOIN `inventario` ON (`".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = `inventario`.proyecto_codigo)
				 WHERE
				  `inventario`.inventario_codigo = $idInventario"; 
		   $inventario=$base8->GetRow($sql);
		   
		  // print 'dddd'.$idInventario;
		   $cuerpo.='
			 
			 <table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
	         <tr height="25" bgcolor="#B5B5B5" > 
	            <th width="10%" align="center">Folio Inventario </th>
				<th width="20%" align="center" >Fecha de Control</th>
				<th width="20%" align="center" >Usuario </th>
				<th width="50%" align="center" >Proyecto </th>
	         </tr>
			 <tr >
	            <td align="center" >'.$inventario['inventario_codigo'].' </td>
				<td align="center" >'.$inventario['inventario_fecha'].'</td>
				<td align="left" >'.$inventario['usuario_codigo'].' </td>
				<td align="left" >'.$inventario['proyecto_nombre'].' </td>
	         </tr>
			 </table><br><br>';
			 
		if($inventario['inventario_estado'] >= 11)	{ 
			 
		$sql=" SELECT 
				  `inventariodetalle`.recurso_codigo,
				  `inventariodetalle`.recurso_nombre,
				  `inventariodetalle`.umedida_corto,
				  `inventariodetalle`.inventariodetalle_punitario,
				  `inventariodetalle`.inventariodetalle_cantidad,
				  `inventariodetalle`.inventariodetalle_total,
				  `inventariodetalle`.tipomovimiento_codigo,
				  DATE_FORMAT(inventariodetalle.inventariodetalle_fechaumov, '%d-%m-%Y') As inventariodetalle_fechaumov,
				  SUM(`inventarioregularizacion`.inventarioregularizacion_cantidad) AS inventarioregularizacion_cantidad,
				  `inventariodetalle`.inventariodetalle_cantidad - SUM(`inventarioregularizacion`.inventarioregularizacion_cantidad) AS diferenciaCantidad,
				  SUM(`inventarioregularizacion`.inventarioregularizacion_cantidad) * `inventariodetalle`.inventariodetalle_punitario AS diferenciaValor,
				  `inventariodetalle`.inventariodetalle_codigo
				FROM
				  `inventarioregularizacion`
				  INNER JOIN `inventariodetalle` ON (`inventarioregularizacion`.inventariodetalle_codigo = `inventariodetalle`.inventariodetalle_codigo)
				  INNER JOIN `tiporegularizacion` ON (`inventarioregularizacion`.tiporegularizacion_codigo = `tiporegularizacion`.tiporegularizacion_codigo)
				WHERE
				  `inventariodetalle`.inventario_codigo = $idInventario
				GROUP BY
				  `inventariodetalle`.recurso_codigo";			 
		 $results=$base8->GetArray($sql);	 
		 
		}
	
		else{
			
			//print 'dddd'.$inventario['inventario_estado'];
			
		$sql="
		SELECT 
				  inventariodetalle.inventariodetalle_codigo,
				  inventariodetalle.inventario_codigo,
				  inventariodetalle.recurso_codigo,
				  inventariodetalle.inventariodetalle_punitario,
				  inventariodetalle.inventariodetalle_cantidad,
				  inventariodetalle.inventariodetalle_total,
				  inventariodetalle.tipomovimiento_codigo,
				  inventariodetalle.umedida_corto,
				  inventariodetalle.recurso_nombre,
				  DATE_FORMAT(inventariodetalle.inventariodetalle_fechaumov, '%d-%m-%Y') AS inventariodetalle_fechaumov,
				  inventariotemp.inventariotemp_cantidad,
				  inventariodetalle.inventariodetalle_cantidad - inventariotemp.inventariotemp_cantidad AS diferenciaCantidad,
				  SUM(inventariotempregularizacion.inventariotempregularizacion_cantidad) AS inventarioregularizacion_cantidad,
				  `tiporegularizacion`.tiporegularizacion_nombre,
				  inventariotempregularizacion.inventariotempregularizacion_cantidad,
				  inventariotempregularizacion.inventariotempregularizacion_comentario,
				  inventariotempregularizacion.inventariotempregularizacion_foliovale,
				  inventariodetalle.inventariodetalle_punitario * inventariotempregularizacion.inventariotempregularizacion_cantidad AS diferenciaValor,
				  inventariotempregularizacion.tiporegularizacion_codigo,
				   `LOGABA`.`umedida`.umedida_id,
  				  inventario.proyecto_codigo
				FROM
				   inventario
				   INNER JOIN inventariodetalle ON (inventario.inventario_codigo = inventariodetalle.inventario_codigo) AND (inventario.`proyecto_codigo` = `inventariodetalle`.`proyecto_codigo`)
				   INNER JOIN inventariotemp ON (inventariodetalle.recurso_codigo = inventariotemp.recurso_codigo) AND (inventariodetalle.`proyecto_codigo` = `inventariotemp`.`proyecto_codigo`)
				   LEFT OUTER JOIN inventariotempregularizacion ON (inventariodetalle.recurso_codigo = inventariotempregularizacion.recurso_codigo)
				   AND (inventariotemp.usuario_codigo = inventariotempregularizacion.usuario_codigo) AND (`inventariotemp`.`proyecto_codigo` = `inventariotempregularizacion`.`proyecto_codigo`)
				   INNER JOIN `tiporegularizacion` ON (inventariotempregularizacion.tiporegularizacion_codigo = `tiporegularizacion`.tiporegularizacion_codigo)
				   INNER JOIN `LOGABA`.`umedida` ON (inventariodetalle.umedida_corto = `LOGABA`.`umedida`.umedida_corto)
				WHERE
				  inventario.inventario_codigo = $idInventario AND 
				  inventario.proyecto_codigo = ".$inventario['proyecto_codigo']." AND 
				  inventariotemp.usuario_codigo = '".$inventario['usuario_codigo']."'
				GROUP BY
				  inventariodetalle.recurso_codigo
				HAVING
				  inventariodetalle.inventariodetalle_cantidad <> inventariotemp.inventariotemp_cantidad
				ORDER BY
				  inventariodetalle.recurso_nombre
		
		
		
		
		
		";	
			/*
		 $sql="SELECT 
				  inventariodetalle.inventariodetalle_codigo,
				  inventariodetalle.inventario_codigo,
				  inventariodetalle.recurso_codigo,
				  inventariodetalle.inventariodetalle_punitario,
				  inventariodetalle.inventariodetalle_cantidad,
				  inventariodetalle.inventariodetalle_total,
				  inventariodetalle.tipomovimiento_codigo,
				  inventariodetalle.umedida_corto,
				  inventariodetalle.recurso_nombre,
				  DATE_FORMAT(inventariodetalle.inventariodetalle_fechaumov, '%d-%m-%Y') AS inventariodetalle_fechaumov,
				  inventariotemp.inventariotemp_cantidad,
				  inventariodetalle.inventariodetalle_cantidad - inventariotemp.inventariotemp_cantidad AS diferenciaCantidad,
				  SUM(inventariotempregularizacion.inventariotempregularizacion_cantidad) AS inventarioregularizacion_cantidad,
				  `tiporegularizacion`.tiporegularizacion_nombre,
				  inventariotempregularizacion.inventariotempregularizacion_cantidad,
				  inventariotempregularizacion.inventariotempregularizacion_comentario,
				  inventariotempregularizacion.inventariotempregularizacion_foliovale,
				  inventariodetalle.inventariodetalle_punitario * inventariotempregularizacion.inventariotempregularizacion_cantidad AS diferenciaValor
				FROM
				 inventario
				  INNER JOIN inventariodetalle ON (inventario.inventario_codigo = inventariodetalle.inventario_codigo) AND (inventario.`proyecto_codigo` = `inventariodetalle`.`proyecto_codigo`)
				  INNER JOIN inventariotemp ON (inventariodetalle.recurso_codigo = inventariotemp.recurso_codigo) AND (inventariodetalle.`proyecto_codigo` = `inventariotemp`.`proyecto_codigo`)
				  LEFT OUTER JOIN inventariotempregularizacion ON (inventariodetalle.recurso_codigo = inventariotempregularizacion.recurso_codigo)
				 AND (inventariotemp.usuario_codigo = inventariotempregularizacion.usuario_codigo) AND (`inventariotemp`.`proyecto_codigo` = `inventariotempregularizacion`.`proyecto_codigo`)
				  INNER JOIN `tiporegularizacion` ON (inventariotempregularizacion.tiporegularizacion_codigo = `tiporegularizacion`.tiporegularizacion_codigo)
				WHERE
				  inventario.inventario_codigo = $idInventario AND 
				  inventario.proyecto_codigo = ".$inventario['proyecto_codigo']." AND 
				  inventariotemp.usuario_codigo = '".$inventario['usuario_codigo']."'
				GROUP BY
				  inventariodetalle.recurso_codigo
				HAVING
				  inventariodetalle.inventariodetalle_cantidad <> inventariotemp.inventariotemp_cantidad
				ORDER BY
				  inventariodetalle.recurso_nombre";	*/	 
		 $results=$base8->GetArray($sql);	 	
			
			
		}
		
		
		
			 
	$cuerpo.='<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25" bgcolor="#A6CFF9" > 
	            <th align="center" colspan="8">Informacion Sistema Logistica </th>
				<th align="center" colspan="3" >Inventario</th>
	         </tr>
	         <tr height="25" bgcolor="#A6CFF9" > 
	            <th width="10%" align="center">Codigo </th>
				<th width="20%" align="center" >Detalle del Recurso</th>
				<th width="5%" align="center" >UM </th>
				<th width="10%" align="center" >P. Unitario </th>
				<th width="5%" align="center" >Total Stock en Bodega </th>
				<th width="5%" align="center" >Valorizacion de Stock</th>
				<th width="5%" align="center" >Diferencia de Inventario</th>
				<th width="10%" align="center" >Valorizacion de Diferencias</th>
				<th width="10%" align="center" >Cantidad Regularizada</th>
				<th width="10%" align="center" >Tipo</th>
				<th width="10%" align="center" >Observacion</th>
	         </tr>';
			 
	foreach($results as $result){		 
			 
	$cuerpo.='<tr bgcolor="#A6CFF9">
	            <td align="center" >'.$result['recurso_codigo'].' </td>
				<td align="center" >'.$result['recurso_nombre'].'</td>
				<td align="left" >'.$result['umedida_corto'].' </td>
				<td align="right" >'.number_format($result['inventariodetalle_punitario'],0,",",".").' </td>
				<td align="right" >'.number_format($result['inventariodetalle_cantidad'],0,",",".").' </td>
				<td align="right" >'.number_format($result['inventariodetalle_total'],0,",",".").' </td>
				<td align="center" >'.number_format($result['inventarioregularizacion_cantidad'],0,",",".").' </td>
				<td align="center" >'.number_format($result['diferenciaValor'],0,",",".").' </td>	
				<td align="center" ></td>	
				<td align="center" ></td>	
				<td align="center" ></td>				
	         </tr>';
			 
			if($inventario['inventario_estado'] > 11)	{ 
			 
			$sql=" SELECT 
					  inventarioregularizacion.inventarioregularizacion_cantidad,
					  inventarioregularizacion.tiporegularizacion_comentario,
					  tiporegularizacion.tiporegularizacion_nombre,
					  inventarioregularizacion.tiporegularizacion_codigo
					FROM
					  inventarioregularizacion
					  INNER JOIN tiporegularizacion ON (inventarioregularizacion.tiporegularizacion_codigo = tiporegularizacion.tiporegularizacion_codigo)
					WHERE
					  inventarioregularizacion.inventariodetalle_codigo = '".$result['inventariodetalle_codigo']."'
					  "; 
            $detalles=$base8->GetArray($sql);
			
			}
		    else{
					
			$sql="SELECT 
					  `inventariotempregularizacion`.tiporegularizacion_codigo,
					  `inventariotempregularizacion`.inventariotempregularizacion_cantidad as inventarioregularizacion_cantidad,
					  `inventariotempregularizacion`.inventariotempregularizacion_comentario as tiporegularizacion_comentario,
					  `tiporegularizacion`.tiporegularizacion_nombre
				   FROM
					  `tiporegularizacion`
					  INNER JOIN `inventariotempregularizacion` ON (`tiporegularizacion`.tiporegularizacion_codigo = `inventariotempregularizacion`.tiporegularizacion_codigo)
					WHERE
					  `inventariotempregularizacion`.recurso_codigo = ".$result['recurso_codigo']." AND 
					  `inventariotempregularizacion`.usuario_codigo = '".$inventario['usuario_codigo']."'
					   AND `inventariotempregularizacion`.`proyecto_codigo` = '".$inventario['proyecto_codigo']."'";
             $detalles=$base8->GetArray($sql);
			 
			}
			
			foreach($detalles as $detalle){
				
			$cuerpo.='<tr >
						<td align="center" > </td>
						<td align="center" ></td>
						<td align="left" > </td>
						<td align="right" > </td>
						<td align="right" > </td>
						<td align="right" ></td>
						<td align="center" > </td>
						<td align="center" > </td>	
						<td align="center" >'.number_format($detalle['inventarioregularizacion_cantidad'],0,",",".").'</td>	
						<td align="center" >'.$detalle['tiporegularizacion_nombre'].'</td>	
						<td align="left" >'.$detalle['tiporegularizacion_comentario'].'</td>				
					 </tr>';			
				
				if($detalle['tiporegularizacion_codigo'] == 1) { $totalMermas = $totalMermas + $detalle['inventarioregularizacion_cantidad']; } //mermas
				if($detalle['tiporegularizacion_codigo'] == 2) { $totalPerdidas = $totalPerdidas + $detalle['inventarioregularizacion_cantidad']; } //perdida
				if($detalle['tiporegularizacion_codigo'] == 3) { $totalRobos = $totalRobos + $detalle['inventarioregularizacion_cantidad']; } //robo
				if($detalle['tiporegularizacion_codigo'] == 4) { $totalConsumoND = $totalConsumoND + $detalle['inventarioregularizacion_cantidad']; } //consumo no digitado
				if($detalle['tiporegularizacion_codigo'] == 5) { $totalConsumoNE = $totalConsumoNE + $detalle['inventarioregularizacion_cantidad']; } //consumo no emitido
				if($detalle['tiporegularizacion_codigo'] == 6) { $totalDevProv = $totalDevProv + $detalle['inventarioregularizacion_cantidad']; } //devolucion proveedor no digitado
				
				if($detalle['tiporegularizacion_codigo'] == 1) { $totalMermasV = $totalMermasV + $detalle['inventarioregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //mermas
				if($detalle['tiporegularizacion_codigo'] == 2) { $totalPerdidasV = $totalPerdidasV + $detalle['inventarioregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //perdida
				if($detalle['tiporegularizacion_codigo'] == 3) { $totalRobosV = $totalRobosV + $detalle['inventarioregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //robo
				if($detalle['tiporegularizacion_codigo'] == 4) { $totalConsumoNDV = $totalConsumoNDV + $detalle['inventarioregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //consumo no digitado
				if($detalle['tiporegularizacion_codigo'] == 5) { $totalConsumoNEV = $totalConsumoNEV + $detalle['inventarioregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //consumo no emitido
				if($detalle['tiporegularizacion_codigo'] == 6) { $totalDevProvV = $totalDevProvV + $detalle['inventarioregularizacion_cantidad'] * $result['inventariodetalle_punitario']; } //devolucion proveedor no digitado
				
				
			}
			
			
	}
	
    $cuerpo.='</table>';
	
	$totales = $totalMermas + $totalPerdidas + $totalRobos + $totalConsumoND + $totalConsumoNE + $totalDevProv;
	$totalesV = $totalMermasV + $totalPerdidasV + $totalRobosV + $totalConsumoNDV + $totalConsumoNEV + $totalDevProvV;
	
	$cuerpo.='
			 <br>
			 <table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
	         <tr height="25" bgcolor="#B5B5B5" > 
	            <th width="30%" align="center">DIFERENCIA TIPO</th>
				<th width="30%" align="center" >DIFERENCIA CANTIDAD</th>
				<th width="30%" align="center" >DIFERENCIA VALOR </th>
	         </tr>
			 <tr >
	            <td align="left" >MERMAS </td>
				<td align="right" >'.number_format($totalMermas,0,",",".").'</td>
				<td align="right" >'.number_format($totalMermasV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >PERDIDAS </td>
				<td align="right" >'.number_format($totalPerdidas,0,",",".").'</td>
				<td align="right" >'.number_format($totalPerdidasV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >ROBOS </td>
				<td align="right" >'.number_format($totalRobos,0,",",".").'</td>
				<td align="right" >'.number_format($totalRobosV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >CONSUMOS NO DIGITADOS </td>
				<td align="right" >'.number_format($totalConsumoND,0,",",".").'</td>
				<td align="right" >'.number_format($totalConsumoNDV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >CONSUMOS NO EMITIDOS </td>
				<td align="right" >'.number_format($totalConsumoNE,0,",",".").'</td>
				<td align="right" >'.number_format($totalConsumoNEV,0,",",".").' </td>
	         </tr>
			  <tr >
	            <td align="left" >DEVOLUCION PROVEEDORES NO DIGITADOS </td>
				<td align="right" >'.number_format($totalDevProv,0,",",".").'</td>
				<td align="right" >'.number_format($totalDevProvV,0,",",".").' </td>
	         </tr>
			 <tr >
	            <th align="left" >TOTALES </th>
				<td align="right" >'.number_format($totales,0,",",".").'</td>
				<td align="right" >'.number_format($totalesV,0,",",".").' </td>
	         </tr>
			 </table><br><br>';	
			 
	print $cuerpo;

?>			 