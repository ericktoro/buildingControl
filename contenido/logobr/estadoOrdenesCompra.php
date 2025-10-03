
<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');


$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
$UsuarioProy=$base6->GetOne($sql);	

//$script_body='onload="refrescarTablaObrasOC()"';	

$contenido.='<div class="hero-unit">
			<p>Estado Ordenes Compra</p>';
			/*
if($UsuarioProy == 0){
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="33%"></td>
				<td align="center" width="33%">
				<a href="#" onclick="efectoObra(); return false;">Mostrar Obras</a>
				<div id="div_obras" style="background:'.$color10.'; display:none;">
 				 	<div id="obras"></div>
 				</div>	
				</td>
				<td width="33%"></td>
			</tr>
			</table>';
}
*/
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			  <td align="left"></td>
			  <td align="left"></td>
  			  <td align="left"></td>
			  <td align="left"></td>
			  <td align="left"><a href="contenido/logobr/exportaciones/excelEstadoOrdenesCompra.php"><img src="'.IMAGENES_DIR.'xls.png" width="45px" height="45px" border="0"></a></td>
			  <td align="left"><a href="#"></td>
			</tr>
			<tr height="25">
			  <td align="left">Partida:</td>
			  <td align="left"><input type="text" name="partida_nombre" id="partida_nombre"  value="'.$_POST["partida_nombre"].'"/></td>
  			  <td align="left"><input type="hidden" name="idProyecto" id="idProyecto"  value="'.$idProyecto.'"/></td>
			  <td align="left"></td>
			  <td align="left"></td>
			  <td align="left"></td>
			</tr>
  			<tr height="25">
				<td width="25%" align="left">Recurso: </td>
				<td width="25%" align="left"><input type="text" name="recurso_nombre" id="recurso_nombre" value="'.$_POST["recurso_nombre"].'"/></td>
				<td width="25%" ><button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaEstadoOrdenesCompra(1)"><i class="icon-search icon-white"></i> Buscar</button></td>
				<td width="25%" ><button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go();"><i class="icon-refresh icon-white"></i> Limpiar</button></td>
				<td align="left">N O. Compra</td>
			  	<td align="left"><input name="ordencompra_id" type="text" id="ordencompra_id" value="'.$_POST["ordencompra_id"].'"></td>
			</tr>
			</table>
			
			<table width="100%"><tr><td align="center"><div id="detalle"></div></td></tr></table>
			</div>';
			

?>