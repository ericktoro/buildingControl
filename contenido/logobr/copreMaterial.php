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
	
	
	$sql = "SELECT 
			  ".$prefijo."LOGABA.recurso.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidad * movimientobodegadetalle.movimientobodegadetalle_punitario ) AS suma
			FROM
			  movimientobodega
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
			  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
			WHERE
			  movimientobodega.tipomovimiento_id = 'SCON' AND 
			  movimientobodega.proyecto_id = $idProyecto AND 
			  movimientobodega.movimientobodega_fecha <= '$fechaActual' AND 
			  movimientobodegadetalle.partida_id = $idPartida AND 
			  ".$prefijo."LOGABA.recurso.familia_id != 34
			GROUP BY
			  ".$prefijo."LOGABA.recurso.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre";
			  
	//print $sql;
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
	
	$sql="  SELECT 
			  ".$prefijo."LOGABA.recurso.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidad * (movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor)) AS suma
			FROM
			  movimientobodega
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
			  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
			WHERE
			  movimientobodega.tipomovimiento_id = 'SCON' AND 
			  movimientobodega.proyecto_id = $idProyecto AND 
			  movimientobodega.movimientobodega_fecha <= '$fechaActual' AND 
			  movimientobodegadetalle.partida_id = $idPartida AND 
			  ".$prefijo."LOGABA.recurso.familia_id = 34
			GROUP BY
			  ".$prefijo."LOGABA.recurso.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre";
	$resultados2= $base8->Execute($sql);
	$cuenta_registros2=$resultados2->RecordCount();
	$results2= $base8->GetArray($sql);	
	//print $sql;
$contenido.='<fieldset> 
			<legend>Detalle</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr>
			    	<td width="35%" align="left" valign="top">
						<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="20%" align="center">Codigo</th>
							  		<th width="55%" align="center">Material</th>
									<th width="25%" align="center">Suma</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results AS $result) 
						     {	
			if($result['suma'] > 0){			     
			$contenido.=' <tr height="25">
						       <td class="total" align="center" OnClick="refrescarTablaDetalleMaterialCopre('.$result['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result['recurso_id'].'</td>
							   <td class="total" align="left" OnClick="refrescarTablaDetalleMaterialCopre('.$result['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result['recurso_nombre'].'</td>
							   <td class="total" align="right" OnClick="refrescarTablaDetalleMaterialCopre('.$result['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.formatoNumero2($result['suma'],0).'</td>
						  </tr>';
			}
							 $suma = $suma + $result['suma'];
						     }
			$contenido.=' <tr height="25">
						       <th align="right" colspan="3">'.formatoNumero2($suma,0).'</th>
						  </tr>';			     
						     
			$contenido.='</table>
					</td>
					<td width="65%" align="left" valign="top" rowspan="2"><div id="detalle"></div></td>
				</tr>
				 <tr>
			    	<td width="35%" align="center">
						<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">	
							<tr height="25">
							  		<th width="20%" align="center">Codigo</th>
							  		<th width="55%" align="center">Material</th>
									<th width="25%" align="center">Suma</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results2 AS $result2) 
						     {	
						     
			$contenido.=' <tr height="25">
						       <td class="total" align="center" OnClick="refrescarTablaDetalleMaterialCopre('.$result2['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result2['recurso_id'].'</td>
							   <td class="total" align="left" OnClick="refrescarTablaDetalleMaterialCopre('.$result2['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result2['recurso_nombre'].'</td>
							   <td class="total" align="right" OnClick="refrescarTablaDetalleMaterialCopre('.$result2['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.formatoNumero2($result2['suma'],0).'</td>
						  </tr>';
							 $suma2 = $suma2 + $result2['suma'];
						     }
			$contenido.=' <tr height="25">
						       <th align="right" colspan="3">'.formatoNumero2($suma2,0).'</th>
						  </tr>';
						  $sumaFinal = $suma2 + $suma;
			$contenido.=' <tr height="25">
						       <th align="right" colspan="3">'.formatoNumero2($sumaFinal,0).'</th>
						  </tr>';
			$contenido.='</table>
					</td>
					
				 </tr>
			</table>';

$contenido.='</fieldset>';	
	
	
	
?>