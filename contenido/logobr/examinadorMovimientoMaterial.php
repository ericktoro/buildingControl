<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaActual=date('Y-m-d');


$contenido.='
			 <div class="hero-unit">
			 <p>Examinador Material</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td valign="top" width="50%" align="right"> Recurso: </td>
				<td valign="top" width="50%" align="left"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(7,this.value)" onkeyup="autocompletar(7,this.value)" onclick="autocompletar(7,this.value)" /><p id="response"></p> </td>
			 </tr>
			 <tr height="25">
				<td width="100%" align="center" colspan="2"><button class="btn btn-primary" id="generar" type="button" onclick="refrescarTablaExaminadorMovimientoMaterial(1)"><i class="icon-search icon-white"></i> Buscar</button></td>
			 </tr>
			';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="examinador"></div></td>
			 </tr>
			 </table>
			 </div>';
/*			 
 <tr height="25">
				<td width="100%" align="right" colspan="2"><a href="contenido/logobr/exportaciones/excelMovimientoMaterial.php"><img src="'.IMAGENES_DIR .'xls.png" border="0" width="45px" height="45px" /></a></td>
			 </tr>
 * 
 */
?>