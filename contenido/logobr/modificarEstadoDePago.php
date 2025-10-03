<?php

$idEstadoPago=$_GET['idEstadoPago'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');
$idProyecto=$_COOKIE['Obra'];

$sql = "DELETE FROM estadopagotemp WHERE usuario_id = '$nombreUsuario' ";
$base8->Execute($sql);

$sql="	SELECT 
		  subcontratodetalle.subcontratodetalle_descripcion,
		  subcontratodetalle.subcontratodetalle_cantidad,
		  subcontratodetalle.subcontratodetalle_punitario,
		  subcontratodetalle.subcontratodetalle_total,
		  subcontratodetalle.subcontratodetalle_id,
		  ".$prefijo."LOGPRE.partida.partida_nombre,
		  ".$prefijo."LOGABA.umedida.umedida_nombre,
		  ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id,
		  `estadopagoF`.estadopago_fecha,
		  `estadopagoF`.estadopago_valor,
		  `estadopagoF`.estadopago_porcentaje,
		  `estadopagoF`.estadopago_retencionvalor
		FROM
		  ".$prefijo."LOGPRE.presupuestopartida
		  INNER JOIN subcontratodetalle ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = subcontratodetalle.presupuestopartida_id)
		  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  INNER JOIN ".$prefijo."LOGABA.umedida ON (subcontratodetalle.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
		  INNER JOIN `estadopagoF` ON (subcontratodetalle.subcontratodetalle_id = `estadopagoF`.subcontratodetalle_id)
		WHERE
		  `estadopagoF`.estadopago_transaccion = $idEstadoPago
		ORDER BY
		  subcontratodetalle.subcontratodetalle_descripcion";
$resultado= $base8->Execute($sql); 
$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

$sql="  SELECT 
		  `subcontratoF`.subcontrato_retencion
		FROM
		  `subcontratodetalle`
		  INNER JOIN estadopagoF ON (`subcontratodetalle`.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
		  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
		WHERE
		  estadopagoF.estadopago_transaccion = $idEstadoPago
		GROUP BY
		  estadopagoF.estadopago_transaccion";
$retencion= $base8->GetOne($sql); 


$contenido='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			   <tr height="25">
						<th align="center"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'"/></th>
				</tr>
			</table>	
			<table width="100%" id="demo" border="0" cellpadding="1" cellspacing="1" align="center">
			   <tr height="25">
						<th align="center" colspan="6"></th>
						<th align="center" colspan="2">Nuevo Avance</th>
						<th align="center" colspan="2">Acumulado</th>
						<th align="center" colspan="2">A Pago</th>
				</tr>
				 <tr height="25">
						<th width="5%" align="center">Item</th>
						<th width="22%" align="center">Descripcion</th>						
						<th width="5%" align="center">U.M.</th>
						<th width="5%" align="center">Cantidad</th>
						<th width="8%" align="center">P.U.</th>
						<th width="8%" align="center">Total</th>
						<th width="7%" align="center">%</th>
						<th width="8%" align="center">$</th>
						<th width="7%" align="center">%</th>
						<th width="8%" align="center">$</th>
						<th width="7%" align="center">%</th>
						<th width="8%" align="center">$</th>
						
				</tr>';
$x=1;
foreach($results as $result) 
     {	
	 
	  $sql=" SELECT 
			   SUM(`estadopagoF`.estadopago_valor) valor,
			   SUM(`estadopagoF`.estadopago_porcentaje) porcentaje,
			   SUM(`estadopagoF`.estadopago_retencionvalor) retencion
			 FROM
			   `estadopagoF`
			 WHERE
			   `estadopagoF`.subcontratodetalle_id = ".$result['subcontratodetalle_id']." AND 
			   `estadopagoF`.estadopago_transaccion < $idEstadoPago
			 GROUP BY `estadopagoF`.subcontratodetalle_id";
	 $actual= $base8->GetRow($sql);

	 $porcenta=$actual['porcentaje'];
	 $valr=$actual['valor'];
	 $retencionActual=$actual['retencion'];
	 if($porcenta == ''){ $porcenta = 0; }
	 if($valr == ''){ $valr = 0; }
	 if($retencionActual == ''){ $retencionActual = 0; }
	 
	 $sql=" SELECT 
			  SUM(`estadopagoF`.estadopago_valor) valor,
			  SUM(`estadopagoF`.estadopago_porcentaje) porcentaje,
			  SUM(`estadopagoF`.estadopago_retencionvalor) retencion
			FROM
			  `estadopagoF`
			WHERE
			  `estadopagoF`.subcontratodetalle_id = ".$result['subcontratodetalle_id']." AND 
			   `estadopagoF`.estadopago_transaccion <= $idEstadoPago
			GROUP BY `estadopagoF`.subcontratodetalle_id";
	 $nuevo= $base8->GetRow($sql);
	 //print $sql;
	 //$cuentaString = strlen($result2['recurso_nombre']);
	 $string = chunk_split($result['subcontratodetalle_descripcion'],39,'~');
	 list($descripcion,$descripcion2) = explode("~",$string);
	 
	 $string = chunk_split($result['partida_nombre'],35,'~');
	 list($partida,$partida2) = explode("~",$string);
	 
	 $porcentaN = $nuevo['porcentaje'] ;
	 $valrN = $nuevo['valor'];
	 
	 $porcentaAP = $porcentaN - $porcenta;
	 $valrAP = $valrN  - $valr;
	 
	 $sql="SELECT 
			  estadopagoF.estadopagoF_id
			FROM
			  estadopagoF
			WHERE
			  estadopagoF.subcontratodetalle_id = ".$result['subcontratodetalle_id']." AND 
			  estadopagoF.estadopago_transaccion = $idEstadoPago
			GROUP BY
			  estadopagoF.subcontratodetalle_id";
	$estadoPagoF_id= $base8->GetOne($sql);
	
$contenido.='  <tr height="25">
				   <td class="total" align="center">'.$x.'</td>
				   <td class="total" align="left" title="\''.$result['partida_nombre'].'\'">'.$result['subcontratodetalle_descripcion'].'</td>
				   <td class="total" align="left">'.$result['umedida_nombre'].'</td>
				   <td class="total" align="right">'.formatoNumero($result['subcontratodetalle_cantidad']).'</td>
				   <td class="total" align="right">$ '.formatoNumero($result['subcontratodetalle_punitario']).'</td>
				   <td class="total" align="right">$ '.formatoNumero($result['subcontratodetalle_total']).'</td>
				   <td class="total" align="center"><input type="text" class="input-mini" id="'.$x.'porcentaje" value="'.formatoNumero($porcentaN).'" onBlur="cambiarEstadoPagoTempMod(this.value,'.$result['presupuestopartida_id'].',\''.$nombreUsuario.'\','.$x.','.$result['subcontratodetalle_total'].','.$porcenta.','.$valr.','.$result['subcontratodetalle_id'].','.$estadoPagoF_id.')" title="Ingrese % Avance (Solo Numeros, del '.formatoNumero($porcenta+1).' al 100)" ></td>
				   <td class="total" align="right"><input class="inputdesabil input-small" placeholder="$" type="text" size="8" id="'.$x.'total" value="'.formatoNumero($valrN).'" onKeyDown="return false" title="Valor del detalle de Estado de Pago"></td>
				   <td class="total" align="right">'.formatoNumero($porcenta).' %</td>
				   <td class="total" align="right">$ '.formatoNumero($valr).'</td>
				   <td class="total" align="right"><input type="text" class="input-mini" id="'.$x.'porcentaje2" value="'.formatoNumero($porcentaAP).'" onKeyDown="return false" class="inputdesabil" title="Porcentaje Real a Pagar" placeholder="%"></td>
				   <td class="total" align="right"><input class="inputdesabil input-small" type="text" placeholder="$" id="'.$x.'total2" value="'.formatoNumero($valrAP).'" onKeyDown="return false" <input class="inputdesabil" type="text" size="8" id="'.$x.'total" onKeyDown="return false" title="Pago"></td>		  
			   </tr>';
	 

$x++;	
$total = $total + $result['subcontratodetalle_total'];
$porcentajeActual = $porcentajeActual + $porcenta;
$valorActual = $valorActual + $valr;

$valorNuevo = $valorNuevo + $valrN;
$retencionActualT = $retencionActualT + $retencionActual;

     }
$x--;	 
$porcentajeActual = ($valorActual * 100) / $total;
$porcentajeNuevo = ($valorNuevo * 100) / $total;

$retencionTotal = ($total * $retencion) / 100;
$valorPago = $valorNuevo - $valorActual;
$porcentajePago = ($valorPago * 100) / $total;

$retencionPago = ($valorPago * $retencion) / 100;
$totalAPagar = $valorPago - $retencionPago;

$contenido.=' <tr height="25">
				   <td class="total" align="right" colspan="5">Subtotales</td>
				   <td class="total" align="right">$ '.formatoNumero($total).'</td>
				   <td class="total" align="right"><input type="text" class="input-mini" id="porcentajes" value="'.formatoNumero($porcentajeNuevo).'" class="inputdesabil" onKeyDown="return false" title="Porcentaje Total del Nuevo Avance" placeholder="%"></td>
				   <td class="total" align="right"><input type="text" class="input-small" id="totales" value="'.formatoNumero($valorNuevo).'" class="inputdesabil" onKeyDown="return false" title="Cantidad Total del Nuevo Avance"><input type="hidden" id="totalR" value="'.$total.'"><input type="hidden" id="filasR" value="'.$x.'"></td>
				   <td class="total" align="right">'.formatoNumero2($porcentajeActual,2).' %</td>
				   <td class="total" align="right">$ '.formatoNumero($valorActual).'</td>
				   <td class="total" align="right"><input type="text" class="input-mini" id="porcentajes2" value="'.formatoNumero2($porcentajePago,2).'" class="inputdesabil" onKeyDown="return false" title="Porcentaje Total a Pagar"></td>
				   <td class="total" align="right"><input type="text" class="input-small" id="totales2" value="'.formatoNumero($valorPago).'" class="inputdesabil" onKeyDown="return false" title="Pago"></td>			 
			  </tr>';
			  
			  
$contenido.=' <tr height="25">
				   <td class="total" align="right" colspan="5">Retenciones</td>
				   <td class="total" align="right" title="Monto de Retencion Equivalente a los Montos Contratados">$ '.formatoNumero($retencionTotal).'</td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right">$ '.formatoNumero($retencionActualT).'</td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right"><input type="text" class="input-small" id="retenciones" value="'.formatoNumero($retencionPago).'" class="inputdesabil" onKeyDown="return false" title="Retencion"></td>			 
			  </tr>';
			  
$contenido.=' <tr height="25">
				   <td class="total" align="right" colspan="5">Total a Pagar</td>
				   <td class="total" align="right" colspan="6"></td>
				   <td class="total" align="right"><input type="text" class="input-small" id="apago" value="'.formatoNumero($totalAPagar).'" class="inputdesabil" onKeyDown="return false" title="A Pagar"></td>			 
			  </tr>';
			  
$contenido.='  <tr height="25">
				   <td class="total" align="center" colspan="4"></td>
				   <td class="total" align="center" colspan="3"><button class="btn btn-primary" type="button" onclick="guardarEstadoPagoMod('.$idEstadoPago.',\''.$nombreUsuario.'\')"><i class="icon-ok icon-white"></i> Modificar</button></td>
				   <td class="total" align="right" colspan="5"></td>
			  </tr>';
			  
$contenido.='  </table>';
/*
$contenido.=' <tr height="25">
				   <td class="total" align="center" colspan="6"></td>
				   <td class="total" align="right">$ '.formatoNumero($total).'</td>
				   <td class="total" align="right">'.formatoNumero($porcentajeActual).' %</td>
				   <td class="total" align="right">$ '.formatoNumero($valorActual).'</td>
				   <td class="total" align="right"><input type="text" value="'.formatoNumero($porcentajeNuevo).'" size="4" id="porcentajes" class="inputdesabil" onKeyDown="return false"> %</td>
				   <td class="total" align="right">$ <input type="text" value="'.$valorNuevo.'" size="7" id="totales" class="inputdesabil" onKeyDown="return false"><input type="hidden" id="totalR" value="'.$total.'"><input type="hidden" id="filasR" value="'.$x.'"></td>
			  </tr>';
			  
$contenido.='  <tr height="25">
				   <td class="total" align="center" colspan="3"></td>
				   <td class="total" align="center" colspan="3"><input type="button" class="boton" value="Modificar" id="aceptar" onClick="guardarEstadoPagoMod('.$idEstadoPago.',\''.$nombreUsuario.'\')"></td>
				   <td class="total" align="right" colspan="5"></td>
			  </tr>';
			  
$contenido.='  </table>';
*/
//$ <input type="text" size="8" id="totalesDif" class="inputdesabil" onKeyDown="return false">


?>