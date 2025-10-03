<?php 
//$base8->debug=true;

	//$idProyecto=$_COOKIE['Obra'];
	$idProyecto=$_GET['idProyecto'];
	$idProyectoDestino=$_GET['idProyectoDestino'];
	
	$sql="SELECT copreqperiodo.copreqperiodo_fecha
		  FROM copreqperiodo
		  WHERE copreqperiodo.copreqperiodo_id = ".$fechaActual; 
	$fechaActual= $base8->GetOne($sql);
	
	
	$sql = "SELECT
			  ".$prefijo."GESPRO.proyecto.proyecto_codigo,
			  `".$prefijo."LOGABA`.`recurso`.recurso_id,
			  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			  SUM((movimientobodegadetalle.movimientobodegadetalle_cantidad * movimientobodegadetalle.movimientobodegadetalle_punitario)) AS suma
			
			FROM
			  movimientobodega
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN ".$prefijo."GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			WHERE
			  movimientobodega.tipomovimiento_id = 'SPTM' AND
			  movimientobodega.proyecto_id = $idProyecto AND
			  movimientobodega.proyecto_destinoid = $idProyectoDestino
			GROUP BY
			  ".$prefijo."GESPRO.proyecto.proyecto_codigo,
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  `".$prefijo."LOGABA`.`recurso`.recurso_nombre";
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
	

	
$contenido.='<fieldset> 
			<legend>Detalle</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr>
			    	<td width="35%" align="left" valign="top">
						<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="55%" align="center">Material</th>
									<th width="25%" align="center">Suma</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results AS $result) 
						     {	
			if($result['suma'] > 0){			     
			$contenido.=' <tr height="25">
						       <td class="total" align="left" OnClick="refrescarTablaDetallePrestamoCopre('.$result['recurso_id'].','.$idProyecto.','.$idProyectoDestino.')">'.$result['recurso_nombre'].'</td>
							   <td class="total" align="right" OnClick="refrescarTablaDetallePrestamoCopre('.$result['recurso_id'].','.$idProyecto.','.$idProyectoDestino.')">'.formatoNumero2($result['suma'],0).'</td>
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
					</td>
					
				 </tr>
			</table>';

$contenido.='</fieldset>';	
	
	
	
?>