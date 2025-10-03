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
			  subcontrato.subcontrato_id,
			  subcontrato.subcontrato_nombre,
			  SUM(estadopago.estadopago_valor) AS monto
			FROM
			  estadopago
			  INNER JOIN subcontratopartida ON (estadopago.subcontratopartida_id = subcontratopartida.subcontratopartida_id)
			  INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
			WHERE
			  subcontrato.proyecto_id = $idProyecto AND 
			  subcontratopartida.presupuestopartida_id = $idPartida AND 
			  estadopago.estadopago_fecha <= '$fechaActual' AND 
			  subcontrato.proyecto_id = $idProyecto
			GROUP BY subcontrato.subcontrato_id, subcontrato.subcontrato_nombre
			";
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;

	
$contenido.='<fieldset> 
			<legend>Detalle Regularizacion Subcontrato</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr>
			    	<td width="35%" align="left" valign="top">
						<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="20%" align="center">Codigo</th>
							  		<th width="55%" align="center">SubContrato</th>
									<th width="25%" align="center">Monto $</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results AS $result) 
						     {	
			if($result['monto'] > 0){			     
			$contenido.=' <tr height="25">
						       <td class="total" align="center" OnClick="refrescarTablaDetalleSubContraoCopre('.$result['subcontrato_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result['subcontrato_id'].'</td>
							   <td class="total" align="left" OnClick="refrescarTablaDetalleSubContraoCopre('.$result['subcontrato_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result['subcontrato_nombre'].'</td>
							   <td class="total" align="right" OnClick="refrescarTablaDetalleSubContraoCopre('.$result['subcontrato_id'].','.$idPartida.',\''.$fechaActual.'\')">'.formatoNumero2($result['monto'],0).'</td>
						  </tr>';
			}
							 $suma = $suma + $result['monto'];
						     }
			$contenido.=' <tr height="25">
						       <th align="right" colspan="3">'.formatoNumero2($suma,0).'</th>
						  </tr>';			     
						     
			$contenido.='</table>
					</td>
					<td width="65%" align="left" valign="top" rowspan="2"><div id="detalle"></div></td>
				</tr>
				</table>';
$contenido.='</fieldset>';	



/////////////////////////////////////////////////////////////////////////// NUEVO SUBCONTRATO /////////////////////////////////////////////////////////////


$sql="    SELECT
			  ".$prefijo."LOGOBR.estadopagoF.estadopagoF_id,
			  ".$prefijo."LOGOBR.estadopagoF.presupuestopartida_id,
			  DATE_FORMAT(".$prefijo."LOGOBR.estadopagoF.estadopago_fecha,'%d-%m-%Y') AS estadopago_fecha,
			  ".$prefijo."LOGOBR.estadopagoF.estadopago_valor,
			  ".$prefijo."LOGOBR.estadopagoF.estadopago_folio,
			  ".$prefijo."LOGOBR.estadopagoF.subcontratodetalle_id,
			  ".$prefijo."LOGOBR.estadopagoF.estadopago_porcentaje,
			  ".$prefijo."LOGOBR.estadopagoF.estadopago_transaccion,
			  ".$prefijo."LOGOBR.estadopagoF.estadopago_estado,
			  ".$prefijo."LOGOBR.estadopagoF.estadopago_comentario,
			  ".$prefijo."LOGOBR.estadopagoF.estadopago_retencionvalor,
			  ".$prefijo."LOGOBR.subcontratodetalle.subcontratodetalle_descripcion,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  ".$prefijo."LOGOBR.subcontratodetalle.subcontratodetalle_cantidad,
			  ".$prefijo."LOGOBR.subcontratodetalle.subcontratodetalle_punitario,
			  ".$prefijo."LOGOBR.subcontratodetalle.subcontratodetalle_total,
			  ".$prefijo."logistica.proveedor.proveedor_nombre,
			  ".$prefijo."logistica.proveedor.proveedor_rut,
			  ".$prefijo."logistica.proveedor.proveedor_dv,
			  ".$prefijo."LOGOBR.subcontratoF.subcontrato_id,
			  ".$prefijo."LOGOBR.subcontratodetalle.subcontratodetalle_id
			FROM ".$prefijo."LOGOBR.estadopagoF 
				 LEFT JOIN ".$prefijo."LOGOBR.subcontratodetalle ON (".$prefijo."LOGOBR.subcontratodetalle.subcontratodetalle_id = ".$prefijo."LOGOBR.estadopagoF.subcontratodetalle_id)
				 LEFT JOIN ".$prefijo."LOGOBR.subcontratoF ON (".$prefijo."LOGOBR.subcontratodetalle.subcontrato_id = ".$prefijo."LOGOBR.subcontratoF.subcontrato_id)
				 LEFT JOIN ".$prefijo."LOGPRE.presupuestopartida ON (".$prefijo."LOGOBR.subcontratodetalle.presupuestopartida_id =".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
				 LEFT JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
				 LEFT JOIN ".$prefijo."logistica.proveedor ON (".$prefijo."LOGOBR.subcontratoF.proveedor_id = ".$prefijo."logistica.proveedor.proveedor_id)
			WHERE ".$prefijo."LOGOBR.estadopagoF.estadopago_fecha <= '$fechaActual' AND
				  ".$prefijo."LOGOBR.estadopagoF.presupuestopartida_id = $idPartida AND
				  ".$prefijo."LOGOBR.estadopagoF.estadopago_estado = 6 AND 
				  ".$prefijo."LOGOBR.subcontratoF.proyecto_id = $idProyecto";
$resultados= $base8->Execute($sql);
$cuenta_registros=$resultados->RecordCount();
$results= $base8->GetArray($sql);
//print $sql;

$contenido.='<fieldset> 
			<legend>Detalle Estados de Pago</legend>

						<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="10%" align="center">Folio</th>
							  		<th width="25%" align="center">Estado de Pago</th>
									<th width="25%" align="center">Proveedor</th>
									<th width="10%" align="center">Rut</th>
									<th width="10%" align="center">Fecha</th>
									<th width="10%" align="center">% a Pago</th>
									<th width="10%" align="center">Monto $</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results as $result) 
						     {	
		     
			$contenido.=' <tr height="25">
						       <td class="total" align="center" >'.$result['estadopago_transaccion'].'</td>
							   <td class="total" align="left" >'.$result['subcontratodetalle_descripcion'].'</td>
							   <td class="total" align="left" >'.$result['proveedor_nombre'].'</td>
							   <td class="total" align="center" >'.formatoNumero2($result['proveedor_rut'],0).'-'.$result['proveedor_dv'].'</td>
							   <td class="total" align="center" >'.$result['estadopago_fecha'].'</td>
							   <td class="total" align="center" >'.$result['estadopago_porcentaje'].'</td>
							   <td class="total" align="right"> '.formatoNumero2($result['estadopago_valor'],0).'</td>
						  </tr>';

							 $suma2 = $suma2 + $result['estadopago_valor'];
						     }
							 
							 $suma3 = $suma2 + $suma;
							 
			$contenido.=' <tr height="25">
						       <th align="right" colspan="7">'.formatoNumero2($suma2,0).'</th>
						  </tr>
						  <tr height="25">
						       <th align="right" colspan="7">Total: '.formatoNumero2($suma3,0).'</th>
						  </tr>';			     
						     
			$contenido.='</table>';
$contenido.='</fieldset>';	



	
	
	
?>