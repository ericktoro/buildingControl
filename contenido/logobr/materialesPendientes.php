<?php
//$base8->debug=true;
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$idProyecto=$_COOKIE['Obra'];
	$fechaActual=date('Y-m-d');

$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
$UsuarioProy=$base6->GetOne($sql);	
//$script_body='onload="refrescarTablaObrasExamSol(); "';	


$contenido.='<fieldset>
			 <legend>Materiales Pendientes</legend>';

$contenido.='<form name="form2" >
<input type="hidden" id="idUsuario" value="'.$nombreUsuario.'">
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
			   <td valign="top" width="1%" align="right"></td>
			   <td valign="top" width="1%" align="right"><!--<input type="radio" name="accion" value="1" checked="checked"/> --></td>
			 <td valign="top" width="25%" align="right"></td>
			 <td valign="top" width="25%" align="left"><input type="hidden" id="idProyecto" value="'.$idProyecto.'"></td>
			 </tr>
			 <tr>
			   <td valign="top" width="1%" align="right"></td>
			   <td valign="top" width="1%" align="right"></td>
			    <td valign="top" width="25%" align="right">&nbsp;</td>
				 <td valign="top" width="25%" align="right">&nbsp;</td>            
		     </tr>
			 <tr height="25">
				<td width="100%" align="center" colspan="4"><input type="button" id="buscarMateriales" class="boton" value="Buscar Materiales Pendientes" onclick="refrescarTablaMaterialesPendientes(1);"/></td>
			 </tr></table></form>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="materialesPendientes"></div></td>
			 </tr>
			 </table>
			 </fieldset>';

?>