<?PHP
//$base8->debug=true;

$contenido.='<center>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td width="50%" align="right">Buscar Rut: </td>
				<td width="50%" align="left"><input id="rut" type="text" onChange="refrescarTablaProveedoresBuscar(this.value,1)"/></td>
			 </tr>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="examinador"></div></td>
			 </tr>
			 </table>';

?>