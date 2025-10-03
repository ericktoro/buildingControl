<?php
$usuarioId=$_GET['usuarioId'];
$fecha=date('Y-m-d');
$hora=date('H:i:s');
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
/*
$script_body='onload="refrescarTablaChat(\''.$usuarioId.'\'); refrescarDiv(\''.$usuarioId.'\')"';
if ($usuarioId == ""){ $usuarioId="Todos"; }	
$script_body='onload="refrescarTablaUsuarios(\''.$usuarioId.'\'); refrescarDiv(\''.$usuarioId.'\')"';
*/
$script_body='onload="refrescarTablaChatPrivado(); refrescarDiv()"';


$contenido.='<table width="100%" height="330px" border="0" bgcolor="'.$color7.'">
			 <tr>
				<td width="100%" height="250px" valign="top"><input type="hidden" id="usuario" value="'.$usuarioId.'" ><div id="detalle"></div></td>
			 </tr>
			 <tr>
				<td width="100%" height="70px" ><textarea cols="23" rows="3" id="msg" onBlur="enviarMsg(\''.$fecha.'\',\''.$hora.'\',\''.$nombreUsuario.'\',\''.$usuarioId.'\')"></textarea>
								</td>
			 </tr>
			 </table>';
			 
?>