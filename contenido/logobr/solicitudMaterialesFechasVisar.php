<?php
//$base4->debug=true;

$id_get=$_GET['id_get'];

	 $sql="SELECT date_format(fechasolicitudmaterial_fecha,'%d-%m-%Y') AS fechasolicitudmaterial_fecha, fechasolicitudmaterial_cantidad FROM fechasolicitudmaterial WHERE detallesolicitudmaterial_id = '$id_get'";
	 $resultas= $base8->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base8->GetArray($sql);

$contenido='
			<table class="table table-bordered table-striped">
			<tr>
				<td width="50%" style="text-align: center">Fecha</td>
				<td width="50%" style="text-align: center">Cantidad</td>
			</tr>';
foreach($results AS $result) 
     {
$contenido.='<tr>
	  			<td style="text-align: center" >'.$result['fechasolicitudmaterial_fecha'].'</td>
	  			<td style="text-align: right" >'.$result['fechasolicitudmaterial_cantidad'].'</td>
			</tr>';
	
     }
$contenido.='</table>';

















?>
