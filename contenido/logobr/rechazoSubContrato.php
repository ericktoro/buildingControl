<?php 
//$base8->debug=true;
$idSubContrato=$_GET['idSubContrato'];
$nombreUsuario=$_GET['nombreUsuario'];
$estado=$_GET['estado'];
$visacion=$_GET['visacion'];
$pagina=$_GET['pagina'];	


$contenido='<table width="100%">
                <tr height="180px">
					<td align="center"> Comentario: </td>
					<td align="center"><textarea rows="6" cols="20" id="comentario"></textarea></td>
				</tr>
				<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" id="Rechazar" type="button" onclick="rechazarSubContrato('.$idSubContrato.',\''.$nombreUsuario.'\','.$estado.','.$visacion.','.$pagina.')"><i class="icon-ok icon-white"></i> Rechazar</button></td>
  				</tr>
			</table>';


?>