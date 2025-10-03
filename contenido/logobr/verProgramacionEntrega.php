<?php
//$base8->debug=true;

$detallesolicitudmaterial_id=$_GET['idDetalleSolicitudMaterial'];
		
$sql="SELECT 
		  `fechasolicitudmaterial`.fechasolicitudmaterial_id,
		 date_format(fechasolicitudmaterial.fechasolicitudmaterial_fecha, '%d-%m-%Y') AS FECHASOLICITUD,
		  `fechasolicitudmaterial`.fechasolicitudmaterial_cantidad,
		  `fechasolicitudmaterial`.detallesolicitudmaterial_id
		FROM
		  `fechasolicitudmaterial`
		WHERE
		  (detallesolicitudmaterial_id = ".$detallesolicitudmaterial_id.")";
$results=$base8->GetArray($sql);


$contenido='
			<table class="table table-bordered table-striped">
			<tr>
	  			<td style="text-align: center">Fecha</td>
	  			<td style="text-align: center">Cantidad</td>
	  		</tr>';
			foreach ($results as $result){
$contenido.='<tr>
	  			<td style="text-align: center" >'.$result['FECHASOLICITUD'].'</td>
	  			<td style="text-align: center" >'.$result['fechasolicitudmaterial_cantidad'].'</td>
			</tr>';
			}
$contenido.='</table>';











?>
