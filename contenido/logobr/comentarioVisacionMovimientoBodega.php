<?php
//tipoVisacion="+opcion2+'&idMovimientoBodega='+opcion3+'&idObra='+obra.value+'&idUsuario='+usuario.value;


$tipoVisacion = $_GET['tipoVisacion'];
$idMovimientoBodega = $_GET['idMovimientoBodega'];
$idObra = $_GET['idObra'];
$idUsuario = $_GET['idUsuario'];

$contenido='
			<input name="" type="hidden" id="user" value="'.$idUsuario.'">
			<input name="" type="hidden" id="idObra" value="'.$idObra.'">  
			<input name="" type="hidden" id="tipoVisacionxx" value="'.$tipoVisacion.'">
			<input name="" type="hidden" id="idMovimientoBodegaxx" value="'.$idMovimientoBodega.'">
			<table width="100%">
                <tr height="180px">
					<td align="center"> Comentario: </td>
					<td align="center"><textarea rows="6" cols="20" id="comentario"></textarea></td>
				</tr>
				<tr height="25">
	  				<td align="center" colspan="2">
					<input type="button" id="Rechazar" onClick="cancelarMovimientoBodega()" value="Rechazar" class="btn btn-primary"></td>
  				</tr>
			</table>';
?>
