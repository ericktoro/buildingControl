<?php
$subcontrato_id = $_GET['subcontrato_id'];
$idProyecto=$_COOKIE['Obra'];
$sql="
SELECT
  	".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id,
	".$prefijo."LOGPRE.partida.partida_nombre,
	`subcontrato`.`subcontrato_facturacion`,
	`estadopago`.`estadopago_valor`,
	subcontrato.subcontrato_nombre
	FROM
 	".$prefijo."LOGPRE.presupuestopartida
  	INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
  	INNER JOIN estadopago ON (estadopago.subcontratopartida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
  	INNER JOIN `subcontratopartida` ON (`subcontratopartida`.presupuestopartida_id = estadopago.subcontratopartida_id)
	INNER JOIN `subcontrato` ON (`subcontrato`.`subcontrato_id`=`subcontratopartida`.`subcontrato_id`)
    WHERE
    subcontratopartida.subcontrato_id = $subcontrato_id
	GROUP BY
  	estadopago.estadopago_fecha
";
$data = $base8->GetRow($sql);

$sql="  SELECT 
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
			  `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id as partida_codigo
			FROM
			  `".$prefijo."LOGPRE`.`presupuesto`
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGPRE`.`presupuesto`.presupuesto_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuesto_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			  `".$prefijo."LOGPRE`.`presupuesto`.proyecto_codigo = $idProyecto 
			ORDER BY
			   `".$prefijo."LOGPRE`.`partida`.partida_nombre";
$partida = $base2->Execute($sql);

		
$sql="  SELECT 
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre
			FROM
			  `".$prefijo."LOGPRE`.`presupuesto`
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGPRE`.`presupuesto`.presupuesto_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuesto_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			  `".$prefijo."LOGPRE`.`presupuesto`.proyecto_codigo = $idProyecto AND `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = ".$data['presupuestopartida_id']."
			ORDER BY
			   `".$prefijo."LOGPRE`.`partida`.partida_nombre";		

$partidaNombre = $base2->GetOne($sql);	


$contenido.='

<br><br><br>
<table width="100%" align="center">
	<tr>
		<td align="left">Descripcion</td>
		<td align="left"><input name="" id="descripcion" type="text"  size="67" value="'.trim($data['subcontrato_nombre']).'" /></td>
	</tr>
	<tr height="35">
		<td align="left">Partida</td>
		<td align="left">'.$partida->GetMenu('partida_id',$partidaNombre,true,'','','id="partida" ').'</td>
	</tr>
	<tr height="35">
		<td>Facturacion</td>
		<td><input name="" type="text" id="factura" value="'.$data['subcontrato_facturacion'].'"></td>
	</tr>
	<tr height="35">
		<td align="left">Monto</td>
		<td align="left"><input name="" type="text" id="monto" value="'.$data['estadopago_valor'].'"></td>
	</tr>
	<tr height="35">
		<td align="center" colspan="2"><button class="btn btn-primary" type="button" onclick="modificarEstadoPagoRegularizacion('.$subcontrato_id.')"><i class="icon-ok icon-white"></i> Modificar</button></td>
	</tr>
</table>

';

?>