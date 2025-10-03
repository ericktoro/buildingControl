<?php
//$base8->debug=true;
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$idProyecto=$_COOKIE['Obra'];
	$fechaActual=date('Y-m-d');
	$idInventario=$_POST['idInventario'];



$contenido.='<fieldset>
			 <legend>Detalle de Inventarios</legend>';

$contenido.='<form name="form2" >
<input type="hidden" id="idUsuario" value="'.$nombreUsuario.'">
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
			   <td valign="top" width="1%" align="right"></td>
			   <td valign="top" width="1%" align="right"><!--<input type="radio" name="accion" value="1" checked="checked"/> --></td>
			 <td valign="top" width="25%" align="right">Ingresar Folio: </td>
			 <td valign="top" width="25%" align="left"><input type="text" id="idInventario" value="'.$idInventario.'"></td>
			 </tr>
			 <tr>
			   <td valign="top" width="1%" align="right">REGULARIZADOS</td>
			   <td valign="top" width="1%" align="right"><input type="checkbox" id="regularizados" value="1" /></td>
			    <td valign="top" width="25%" align="right">&nbsp;</td>
				 <td valign="top" width="25%" align="right">&nbsp;</td>            
		     </tr>
			 <tr height="25">
				<td width="100%" align="center" colspan="4"><input type="button" id="buscarInventario" class="boton" value="Buscar Inventario" onclick="refrescarTablaDetalleInventario(1);"/></td>
			 </tr></table></form>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="detalleInventario"></div></td>
			 </tr>
			 </table>
			 </fieldset>';

?>