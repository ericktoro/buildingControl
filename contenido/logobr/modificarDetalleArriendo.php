<?php
$arriendo_id = $_GET['arriendo_id'];

$sql="
		SELECT 
		arriendo_nombre,
		arriendo_gdespacho,
		recurso_nombre,
		recurso_id
		FROM
		".$prefijo."GESPRO.proyecto
		INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
		INNER JOIN arriendo ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = arriendo.proyecto_id)
		INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
		INNER JOIN ".$prefijo."LOGABA.detalleordencompra ON (arriendo.detalleordencompra_id = ".$prefijo."LOGABA.detalleordencompra.detalleordencompra_id)
		INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (".$prefijo."LOGABA.detalleordencompra.detallecotizacion_id = ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
		INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGABA.detallecotizacion.material_id = ".$prefijo."LOGABA.recurso.recurso_id)
		INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.detallecotizacion.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
		INNER JOIN `".$prefijo."LOGABA`.`cotizacion` ON (".$prefijo."LOGABA.detallecotizacion.cotizacion_id = `".$prefijo."LOGABA`.`cotizacion`.cotizacion_id)
		WHERE
		`arriendo`.arriendo_id = $arriendo_id
		";
$data= $base8->GetRow($sql);

$sql="SELECT 
      `recurso`.recurso_nombre,
     `recurso`.recurso_id
     
      FROM
     `recurso`  WHERE recurso_id= ".$data['recurso_id']." 
      ORDER BY `recurso`.recurso_nombre";
$dato  = $base2->GetRow($sql);

$sql="SELECT 
      `recurso`.recurso_nombre,
     `recurso`.recurso_id
      FROM
     `recurso`
      ORDER BY `recurso`.recurso_nombre";
$recurso  = $base2->Execute($sql);



$contenido.='
  
<br><br><br>
<table width="100%" align="center">
	<tr height="35">
		<td>Nombre Arriendo</td>
		<td><input name="" type="text" size="70" id="arriendo" value ="'.$data['arriendo_nombre'].'"></td>
	</tr>
	<tr height="35">
		<td align="left">Recurso</td>
		<td align="left">'.$recurso->GetMenu('recurso_id',$dato['recurso_nombre'],true,'','','id="recurso" ').'</td>
	</tr>
	<tr height="35">
		<td>Guia Despacho</td>
		<td><input name="" type="text" id="gdespacho" value ="'.$data['arriendo_gdespacho'].'"></td>
	</tr>
	<tr height="35">
		<td align="center" colspan="2"><button class="btn btn-primary" type="button" onclick="modificarDetalleArriendo('.$arriendo_id.')"><i class="icon-ok icon-white"></i> Modificar</button></td>
	</tr>
</table>

';
//$partida->GetMenu('partida_id',$dato['partida_nombre'],true,'','','id="partida" ').'


?>
