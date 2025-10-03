<?php
//$base8->debug=true;

$detallesolicitudmaterial_id=$_GET['idDetalleSolicitudMaterial'];
		
$sql = "SELECT 
		  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id,
		  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_comentario
		FROM
		  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`
		WHERE
		  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = $detallesolicitudmaterial_id";
$results=$base8->GetArray($sql);


$contenido='<fieldset>
			<legend>Comentario</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center" >
			<tr height="25" >
	  			<th align="center">Comentario</th>
	  		</tr>';

			foreach ($results as $result){
			
$contenido.='<tr height="25">
	  			<td  align="center" >'.$result['detallesolicitudmaterial_comentario'].'</td>
	  		</tr>';
			}
$contenido.='</table>
			</fieldset>';











?>
