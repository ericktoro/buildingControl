<?php

$idSubContrato=$_GET['idSubContrato'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');
$idProyecto=$_COOKIE['Obra'];

$sql = "DELETE FROM estadopagotemp WHERE usuario_id = '$nombreUsuario' ";
$base8->Execute($sql);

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

    $sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A' AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
    $rs=$base8->GetArray($sql3);
    $periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

$script_body='onload="periodosDate();"';

$contenido='<div id="flotante"><span id="posicion"></span></div>';

$contenido.='
            <input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			   <tr height="25">
						<th align="center"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'"/></th>
				</tr>
			</table>	
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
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
				   <td class="total" align="center"><input type="text" class="input-mini" id="'.$x.'porcentaje"  onBlur="cambiarEstadoPagoTemp(this.value,'.$result['presupuestopartida_id'].',\''.$nombreUsuario.'\','.$x.','.$result['subcontratodetalle_total'].','.$porcenta.','.$valr.','.$result['subcontratodetalle_id'].')" title="Ingrese % Avance (Solo Numeros, del '.formatoNumero($porcenta+1).' al 100)" ></td>
				   <td class="total" align="right"><input class="inputdesabil input-small" placeholder="$"  type="text" id="'.$x.'total" onKeyDown="return false" title="Valor del detalle de Estado de Pago"></td>
				   <td class="total" align="right">'.formatoNumero($porcenta).' %</td>
				   <td class="total" align="right">$ '.formatoNumero($valr).'</td>
				   <td class="total" align="right"><input type="text" class="input-mini" id="'.$x.'porcentaje2" onKeyDown="return false" class="inputdesabil" title="Porcentaje Real a Pagar" placeholder="%"></td>
				   <td class="total" align="right"><input class="inputdesabil input-small" placeholder="$" type="text" size="12" id="'.$x.'total2" onKeyDown="return false" <input class="inputdesabil" type="text" size="8" id="'.$x.'total" onKeyDown="return false" title="Pago"></td>		  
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
				   <td class="total" align="right"><input type="text" size="4" id="porcentajes" class="inputdesabil input-mini" onKeyDown="return false" title="Porcentaje Total del Nuevo Avance" placeholder="%"></td>
				   <td class="total" align="right"><input type="text" size="8" id="totales" placeholder="$" class="inputdesabil input-small" onKeyDown="return false" title="Cantidad Total del Nuevo Avance"><input type="hidden" id="totalR" value="'.$total.'"><input type="hidden" id="filasR" value="'.$x.'"></td>
				   <td class="total" align="right">'.formatoNumero2($porcentajeActual,2).' %</td>
				   <td class="total" align="right">$ '.formatoNumero($valorActual).'</td>
				   <td class="total" align="right"><input type="text" size="4" id="porcentajes2" class="inputdesabil input-mini" onKeyDown="return false" title="Porcentaje Total a Pagar" placeholder="%"></td>
				   <td class="total" align="right"><input type="text" size="12" id="totales2" placeholder="$" class="inputdesabil input-small" onKeyDown="return false" title="Pago"></td>			 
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
				   <td class="total" align="right"><input type="text" size="12" id="retenciones" placeholder="$" class="inputdesabil input-small" onKeyDown="return false" title="Retencion"></td>			 
			  </tr>';
			  
$contenido.=' <tr height="25">
				   <td class="total" align="right" colspan="5">Total a Pagar</td>
				   <td class="total" align="right" colspan="6"></td>
				   <td class="total" align="right"><input type="text" size="12" id="apago" placeholder="$" class="inputdesabil input-small" onKeyDown="return false" title="A Pagar"></td>			 
			  </tr>';
			  
$contenido.='  <tr height="25">
				   <td class="total" align="center" colspan="4"></td>
				   <td class="total" align="center" colspan="3"><button class="btn btn-primary" type="button" id="aceptar" onclick="guardarEstadoPago('.$idSubContrato.',\''.$nombreUsuario.'\')" title="Guardar Nuevo Estado de Pago"><i class="icon-ok icon-white"></i> Aceptar</button></td>
				   <td class="total" align="right" colspan="5"></td>
			  </tr>';
			  

$contenido.='  </table>';

//$ <input type="text" size="8" id="totalesDif" class="inputdesabil" onKeyDown="return false">


?>