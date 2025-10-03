<?php
//$base8->debug=true;

$solicitudmaterial_id=$_GET['idSolicitudMaterial'];
		
 $sql="SELECT 
		  solicitudmaterialvisacion.solicitudmaterialvisacion_comentario
		FROM
		  solicitudmaterialvisacion
		WHERE
		  solicitudmaterialvisacion.solicitudmaterial_id = ".$solicitudmaterial_id."";
$results=$base8->GetArray($sql);


$contenido='<table class="table table-bordered table-striped">
			';
			foreach ($results as $result){
$contenido.='<tr>
	  			<td  align="left" >'.$result['solicitudmaterialvisacion_comentario'].'</td>
			</tr>';
			}
$contenido.='</table>';











?>
