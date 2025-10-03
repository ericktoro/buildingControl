<?php 
//$base8->debug=true;
$idProyecto=$_COOKIE['Obra'];
	 
$idInventario=$_GET['idInventario'];
$idUsuario=$_GET['idUsuario'];
$visacion=$_GET['visacion'];


$contenido='<table width="100%">
                <input name="" type="hidden"  id="proyecto_codigo" value="'.$idProyecto.'"/>
                <tr height="180px">
					<td align="center"> Comentario: </td>
					<td align="center"><textarea rows="6" cols="20" id="comentario"></textarea></td>
				</tr>
				<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" id="Rechazar" type="button" onclick="rechazarControlInventario('.$idInventario.',\''.$idUsuario.'\','.$visacion.')"><i class="icon-ok icon-white"></i> Rechazar</button></td>
  				</tr>
			</table>';


?>