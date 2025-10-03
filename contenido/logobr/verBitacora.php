<?php
//$base8->debug=true;

$detallesolicitudmaterial_id=$_GET['idDetalleSolicitudMaterial'];
		
$sql="SELECT 
		  ".$prefijo."LOGOBR.solicitudmaterialvisacion.solicitudmaterialvisacion_id AS folio,
		  ".$prefijo."LOGOBR.tipovisacion.tipovisacion_nombre,
		  ".$prefijo."LOGOBR.solicitudmaterialvisacion.usuario_id,
		  date_format(".$prefijo."LOGOBR.solicitudmaterialvisacion.solicitudmaterialvisacion_fecha, '%d-%m-%Y %H:%i:%s') AS FECHASOLICITUD,
		  ".$prefijo."LOGABA.detalleprocesocompra.procesocompra_id, 
		  ".$prefijo."LOGOBR.tipovisacion.tipovisacion_id
		FROM
		  ".$prefijo."LOGOBR.detallesolicitudmaterial
		  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterialvisacion ON (".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.solicitudmaterialvisacion.solicitudmaterial_id)
		  INNER JOIN ".$prefijo."LOGOBR.tipovisacion ON (".$prefijo."LOGOBR.solicitudmaterialvisacion.tipovisacion_id = ".$prefijo."LOGOBR.tipovisacion.tipovisacion_id)
		  LEFT OUTER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id = ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
		WHERE
		  (detallesolicitudmaterial.detallesolicitudmaterial_id = '".$detallesolicitudmaterial_id."')
		
		UNION
		
		SELECT 
		  ".$prefijo."LOGABA.procesocompravisacion.procesocompravisacion_id AS folio,
		  ".$prefijo."LOGOBR.tipovisacion.tipovisacion_nombre,
		  ".$prefijo."LOGABA.procesocompravisacion.usuario_id,
		 date_format(".$prefijo."LOGABA.procesocompravisacion.procesocompravisacion_fecha, '%d-%m-%Y %H:%i:%s') AS FECHASOLICITUD,
		  ".$prefijo."LOGABA.procesocompravisacion.procesocompra_id, 
		  ".$prefijo."LOGOBR.tipovisacion.tipovisacion_id
		FROM
		  ".$prefijo."LOGOBR.detallesolicitudmaterial
		  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id = ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
		  INNER JOIN ".$prefijo."LOGABA.procesocompravisacion ON (".$prefijo."LOGABA.detalleprocesocompra.procesocompra_id = ".$prefijo."LOGABA.procesocompravisacion.procesocompra_id)
		  INNER JOIN ".$prefijo."LOGOBR.tipovisacion ON (".$prefijo."LOGABA.procesocompravisacion.tipovisacion_id = ".$prefijo."LOGOBR.tipovisacion.tipovisacion_id)
		WHERE
		  (detallesolicitudmaterial.detallesolicitudmaterial_id = '".$detallesolicitudmaterial_id."')
		ORDER BY
		  FECHASOLICITUD";
$results=$base8->GetArray($sql);


$contenido='<table class="table table-bordered table-striped" >
			<tr>
	  			<td style="text-align: center">Fecha</td>
	  			<td style="text-align: center">Hora</td>
	  			<td style="text-align: center">Tipo Visacion</td>
	  			<td style="text-align: center">Usuario</td>
	  		</tr>';
			foreach ($results as $result){
$contenido.='<tr>
	  			<td  style="text-align: center">'.substr($result['FECHASOLICITUD'],0,10).'</td>
	  			<td  style="text-align: center">'.substr($result['FECHASOLICITUD'],10,10).'</td>
	  			<td style="text-align: left">'.$result['tipovisacion_nombre'].'</td>
	  			<td style="text-align: left">'; if ($result['tipovisacion_id']<>6){$contenido.=$result['usuario_id'];}else{$contenido.='sistema';}'</td>
			</tr>';
			}
$contenido.='
			<tr><td style="text-align: center" colspan="4">Numero Proceso de Compra: '.$result['procesocompra_id'].'</td></tr>
			</table>';











?>
