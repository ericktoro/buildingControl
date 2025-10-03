<?php
//$base4->debug=true;

$id_get=$_GET['id_get'];

$script_body='onload="fechaCargar(); refrescarTablaFechasObra('.$id_get.'); refrescarTablaFechaObra2('.$id_get.')"';
$contenido='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
	  			<td width="100%" align="center" colspan="3"><div id="fechasPresuObra2"></div></td>
			</tr>
			<tr height="25">
				<td width="30%" align="left">Fecha Obra: </td>
				<td width="50%" align="left"><input name="start_date" class="input-medium" id="start_date" type="text" onkeydown="return false" value="'.$_POST['start_date'].'" /></td>
				<td width="20%" align="left"><button class="btn btn-primary" id="enviar" type="button" onClick="agregarFechaPresupuestoObra('.$id_get.');"><i class="icon-plus icon-white"></i></button></td>
			</tr>
			<tr height="25">
	  			<td width="100%" align="center" colspan="3"><div id="fechasPresuObra"></div></td>
			</tr>
			</table>';

















?>
