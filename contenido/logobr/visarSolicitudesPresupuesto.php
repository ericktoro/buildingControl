<?php
//$base4->debug=true;
$id_get=$_GET['id_get'];
$estado=$_GET['estado'];
//$nombreUsuario=$_GET['usuario'];
$usuarioPresupuesto = $_SESSION["datos_user"]["personal_usuariosistema"];
//$fechaIngreso=date('d-m-Y H:i:s');

$combo = ' <select id="cambioEstado" class="input-small">
			  <option value="1">Si</option>
			  <option value="2">No</option>
			</select>';		

		
$contenido='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="50%" align="right">Aprobar: </td>
				<td width="50%" align="left">'.$combo.'</td>
			</tr>
			<tr height="25">
	  			<td width="100%" align="center" colspan="2">Observacion: <textarea cols="40" rows="3" id="observacion"></textarea></td>
			</tr>
			<tr height="25">	
	  			<td width="100%" align="center" colspan="2">
						<button class="btn btn-primary" type="button" id="enviar" onclick="visarSolicitudesPresupuesto('.$id_get.','.$estado.',\''.$nombreUsuario.'\');"><i class="icon-ok icon-white"></i> Aceptar</button>
 				</td>
			</tr>
			<input type="hidden" value="'.$usuarioPresupuesto.'" id="usuarioPresupuesto"></input>
			</table>';
