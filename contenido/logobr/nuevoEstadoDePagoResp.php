<?php

$idSubContrato=$_GET['idSubContrato'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');
$idProyecto=$_COOKIE['Obra'];

$sql = "DELETE FROM estadopagotemp WHERE usuario_id = '$nombreUsuario' ";
$base8->Execute($sql);

 	    $sql=" SELECT 
				  COALESCE(MAX(`anexo`.anexo_codigo),0)
				FROM
				  `anexo`
				WHERE
				  `anexo`.subcontrato_id = $idSubContrato";
		$anexo= $base8->GetOne($sql);
		
		//print $sql;
		if($anexo > 0){
		
			 $sql=" SELECT 
					  anexodetalle.anexodetalle_descripcion AS subcontratodetalle_descripcion,
					  anexodetalle.presupuestopartida_id,
					  anexodetalle.umedida_id,
					  anexodetalle.anexodetalle_cantidad AS subcontratodetalle_cantidad,
					  anexodetalle.anexodetalle_valor AS subcontratodetalle_punitario,
					  anexodetalle.anexodetalle_total AS subcontratodetalle_total,
					  ".$prefijo."LOGPRE.partida.partida_nombre,
					  anexodetalle.anexodetalle_id AS subcontratodetalle_id,
					  ".$prefijo."LOGABA.umedida.umedida_nombre
					FROM
					  ".$prefijo."LOGPRE.presupuestopartida
					  INNER JOIN anexodetalle ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = anexodetalle.presupuestopartida_id)
					  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
					  INNER JOIN ".$prefijo."LOGABA.umedida ON (anexodetalle.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
					WHERE
					  anexodetalle.anexo_id = $anexo 
					ORDER BY 
					  anexodetalle.anexodetalle_descripcion";		
		
		}
		else
		{

			 $sql="	SELECT 
					  `subcontratodetalle`.subcontratodetalle_descripcion,
					  `subcontratodetalle`.subcontratodetalle_cantidad,
					  `subcontratodetalle`.subcontratodetalle_punitario,
					  `subcontratodetalle`.subcontratodetalle_total,
					  `subcontratodetalle`.subcontratodetalle_id,
					  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
					  `".$prefijo."LOGABA`.`umedida`.umedida_nombre,
					  `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id
					FROM
					  `".$prefijo."LOGPRE`.`presupuestopartida`
					  INNER JOIN `subcontratodetalle` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = `subcontratodetalle`.presupuestopartida_id)
					  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
					  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`subcontratodetalle`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
					WHERE
					  `subcontratodetalle`.subcontrato_id = $idSubContrato 
					ORDER BY 
					   `subcontratodetalle`.subcontratodetalle_descripcion";
				   
		}
		
		$resultado= $base8->Execute($sql); 
		$cuenta_registros=$resultado->RecordCount();
		$results= $base8->GetArray($sql);		
		

$sql="	SELECT 
		  `subcontratoF`.subcontrato_retencion
		FROM
		  `subcontratoF`
		WHERE
		  `subcontratoF`.subcontrato_id = $idSubContrato";
$retenciones= $base8->GetOne($sql);


$contenido='<div id="flotante"><span id="posicion"></span></div>';

$contenido.='<fieldset> 
			<legend>Detalle</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			   <tr height="25">
						<th align="center"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'"/></th>
				</tr>
			</table>	
			<table id="demo" width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			   <tr height="25">
						<th align="center" colspan="6"></th>
						<th align="center" colspan="2">Nuevo Avance</th>
						<th align="center" colspan="2">Acumulado</th>
						<th align="center" colspan="2">A Pago</th>
				</tr>
				 <tr height="25">
						<th width="5%" align="center">Item</th>
						<th width="20%" align="center">Descripcion</th>						
						<th width="5%" align="center">U.M.</th>
						<th width="5%" align="center">Cantidad</th>
						<th width="8%" align="center">P.U.</th>
						<th width="8%" align="center">Total</th>
						<th width="7%" align="center">%</th>
						<th width="8%" align="center">$</th>
						<th width="7%" align="center">%</th>
						<th width="8%" align="center">$</th>
						<th width="7%" align="center">%</th>
						<th width="10%" align="center">$</th>						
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
				  `estadopagoF`.subcontratodetalle_id = ".$result['subcontratodetalle_id']." 
				GROUP BY `estadopagoF`.subcontratodetalle_id";
		 $actual= $base8->GetRow($sql);
		 
		 $porcenta=$actual['porcentaje'];
		 $valr=$actual['valor'];
		 if($porcenta == ''){ $porcenta = 0; }
		 if($valr == ''){ $valr = 0; }

$contenido.='  <tr height="25">
				   <td class="total" align="center">'.$x.'</td>
				   <td class="total" align="left" title="\''.$result['partida_nombre'].'\'">'.$result['subcontratodetalle_descripcion'].'</td>
				   <td class="total" align="left">'.$result['umedida_nombre'].'</td>
				   <td class="total" align="right">'.formatoNumero($result['subcontratodetalle_cantidad']).'</td>
				   <td class="total" align="right">$ '.formatoNumero($result['subcontratodetalle_punitario']).'</td>
				   <td class="total" align="right">$ '.formatoNumero($result['subcontratodetalle_total']).'</td>
				   <td class="total" align="center"><input type="text" size="4" id="'.$x.'porcentaje"  onBlur="cambiarEstadoPagoTemp(this.value,'.$result['presupuestopartida_id'].',\''.$nombreUsuario.'\','.$x.','.$result['subcontratodetalle_total'].','.$porcenta.','.$valr.','.$result['subcontratodetalle_id'].')" title="Ingrese % Avance (Solo Numeros, del '.formatoNumero($porcenta+1).' al 100)" ></td>
				   <td class="total" align="right">$ <input class="inputdesabil" type="text" size="8" id="'.$x.'total" onKeyDown="return false" title="Valor del detalle de Estado de Pago"></td>
				   <td class="total" align="right">'.formatoNumero($porcenta).' %</td>
				   <td class="total" align="right">$ '.formatoNumero($valr).'</td>
				   <td class="total" align="right"><input type="text" size="4" id="'.$x.'porcentaje2" onKeyDown="return false" class="inputdesabil" title="Porcentaje Real a Pagar"> %</td>
				   <td class="total" align="right">$ <input class="inputdesabil" type="text" size="12" id="'.$x.'total2" onKeyDown="return false" <input class="inputdesabil" type="text" size="8" id="'.$x.'total" onKeyDown="return false" title="Pago"></td>		  
			   </tr>';

$x++;	
$total = $total + $result['subcontratodetalle_total'];
$porcentajeActual = $porcentajeActual + $porcenta;
$valorActual = $valorActual + $valr;
$retencionActual = $retencionActual + $actual['retencion'];

     }
$x--;	 
//$porcentajeActual = $porcentajeActual / $x;
$porcentajeActual = ($valorActual * 100) / $total;

$contenido.=' <tr height="25">
				   <td class="total" align="right" colspan="5">Subtotales</td>
				   <td class="total" align="right">$ '.formatoNumero($total).'</td>
				   <td class="total" align="right"><input type="text" size="4" id="porcentajes" class="inputdesabil" onKeyDown="return false" title="Porcentaje Total del Nuevo Avance"> %</td>
				   <td class="total" align="right">$ <input type="text" size="8" id="totales" class="inputdesabil" onKeyDown="return false" title="Cantidad Total del Nuevo Avance"><input type="hidden" id="totalR" value="'.$total.'"><input type="hidden" id="filasR" value="'.$x.'"></td>
				   <td class="total" align="right">'.formatoNumero2($porcentajeActual,2).' %</td>
				   <td class="total" align="right">$ '.formatoNumero($valorActual).'</td>
				   <td class="total" align="right"><input type="text" size="4" id="porcentajes2" class="inputdesabil" onKeyDown="return false" title="Porcentaje Total a Pagar"> %</td>
				   <td class="total" align="right">$ <input type="text" size="12" id="totales2" class="inputdesabil" onKeyDown="return false" title="Pago"></td>			 
			  </tr>';
			  
			 $retencionTotal = ($total * $retenciones) / 100;
			  
$contenido.=' <tr height="25">
				   <td class="total" align="right" colspan="5">Retenciones</td>
				   <td class="total" align="right" title="Monto de Retencion Equivalente a los Montos Contratados">$ '.formatoNumero($retencionTotal).'</td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right">$ '.$retencionActual.'</td>
				   <td class="total" align="right"></td>
				   <td class="total" align="right">$ <input type="text" size="12" id="retenciones" class="inputdesabil" onKeyDown="return false" title="Retencion"></td>			 
			  </tr>';
			  
$contenido.=' <tr height="25">
				   <td class="total" align="right" colspan="5">Total a Pagar</td>
				   <td class="total" align="right" colspan="6"></td>
				   <td class="total" align="right">$ <input type="text" size="12" id="apago" class="inputdesabil" onKeyDown="return false" title="A Pagar"></td>			 
			  </tr>';
			  
$contenido.='  <tr height="25">
				   <td class="total" align="center" colspan="4"></td>
				   <td class="total" align="center" colspan="3"><input type="button" class="boton" value="Aceptar" id="aceptar" onClick="guardarEstadoPago('.$idSubContrato.',\''.$nombreUsuario.'\')" title="Guardar Nuevo Estado de Pago"></td>
				   <td class="total" align="right" colspan="5"></td>
			  </tr>';
			  
$contenido.='  </table>';

//$ <input type="text" size="8" id="totalesDif" class="inputdesabil" onKeyDown="return false">


?>