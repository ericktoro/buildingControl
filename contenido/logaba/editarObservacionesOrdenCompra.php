<?php
$ordenCompra = $_GET['ordenCompra'];
$sql="SELECT ordencompra_comentario FROM ordencompra WHERE ordencompra_id= $ordenCompra";
$comentario = $base2->GetOne($sql);	
$contenido.='

		<br><br><br>
		<table align="center">
		<tr>
			<td align="left">Observacion :</td>
			<td align="left"><textarea name="" cols="30" rows="5" id="observacion" >'.$comentario.'</textarea></td>
			<input name="" type="hidden" id="comentario" value="'.$comentario.'">
			<input name="" type="hidden" id="ordenCompra" value="'.$ordenCompra.'">
		</tr>
		<tr height="25">
			<td align="center" colspan="2"><button class="btn btn-primary" type="button" onclick="modificarComentarioOrdenCompra()"><i class="icon-ok icon-white"></i> Modificar</button></td>
		</tr>
		</table>
';
?>