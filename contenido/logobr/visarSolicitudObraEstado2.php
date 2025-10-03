<?php
//$base4->debug=true;
$id_get=$_GET['id_get'];
$estado=$_GET['estado'];
$nombreUsuario=$_GET['usuario'];
//$fechaIngreso=date('d-m-Y H:i:s');

$sql="  SELECT 
		  `solicitudmaterialvisacion`.solicitudmaterialvisacion_comentario
		FROM
		  `solicitudmaterialvisacion`
		WHERE
		  `solicitudmaterialvisacion`.tipovisacion_id = 1 AND 
		  `solicitudmaterialvisacion`.solicitudmaterial_id = $id_get";
$resultado=$base8->GetOne($sql);

$script_body='onload="refrescarTablaRecursosObra2('.$id_get.')"';

$sql="  SELECT 
		  `solicitudmaterialvisacion`.solicitudmaterialvisacion_comentario
		FROM
		  `solicitudmaterialvisacion`
		WHERE
		  `solicitudmaterialvisacion`.tipovisacion_id = 1 AND 
		  `solicitudmaterialvisacion`.solicitudmaterial_id = $id_get";
$resultado=$base8->GetOne($sql);	

$combo = ' <select id="cambioEstado" class="input-small">
			  <option value="1">Si</option>
			  <option value="2">No</option>
			</select>';		
		
$contenido='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
	  			<td width="100%" align="center" colspan="4"><div id="solicitudMaterial"></div></td>
			</tr>
			<tr height="25">
	  			<td width="100%" align="center" colspan="4"><div id="solicitudMaterialBorrar"></div></td>
			</tr>
			</table>
			<table style="width:100%" border="0" cellpadding="1" cellspacing="1" align="center" class="table table-bordered table-striped">
			<tr height="25">
				<td width="20%" style="text-align: right;">Observaciones:</td>
				<td width="80%" style="text-align: left;" >'.$resultado.'</td>
			</tr>
			<tr>
				<td width="100%" style="text-align: center;" colspan="2" >Aprobar<br>'.$combo.'<br><textarea cols="40" rows="3" id="observacion"></textarea></td>
			</tr>
			<tr>
				<td colspan="3" style="text-align: center;"><button class="btn btn-primary" type="button" id="enviar" onclick="visarSolicitudPresupuestoObra('.$id_get.','.$estado.',\''.$nombreUsuario.'\');"><i class="icon-ok icon-white"></i> Aceptar</button></td>
			</tr>
			</table>
			
			';

?>
<!--
<tr height="25">
				  <td width="100%" align="center" ><button class="btn btn-primary" type="button" id="modificar" onclick="modificarComentarioSolicitud('.$id_get.')"><i class="icon-ok icon-white"></i> Modificar</button></td>
				</tr>
				-->