<?php 
//$base8->debug=true;

$idProyecto=$_COOKIE['Obra'];			
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
		
$sql="SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre ";
		$menu_umedida = $base2->Execute($sql);	

$sql="SELECT moneda_nombre, moneda_id FROM moneda ORDER BY moneda_nombre";
		$menu_moneda = $base2->Execute($sql);	

$contenido='<table  width="100%">';

$contenido.='	<tr height="25">
					<td valign="top"> Partida: </td>
					<td valign="top"><input type="text" id="idPartidas" class="input-mini" placeholder="Numero Partida" onBlur="traerPartidaPresup(this.value,'.$idProyecto.')" ><input type="hidden" id="idPartida"  size="10"> <input type="text" id="partida" onkeypress="autocompletar(6,this.value)" placeholder="Nombre Partida" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)" size="30" title="Busqueda predictiva, tipear las primeras letras del nombre de la partida, la cual mostrar resultados asociados"/><p id="response2"></p></td>
				</tr>';

$contenido.='	<tr height="25">
					<td valign="top"> Descripcion: </td>
					<td valign="top"><input type="text" id="subcontrato_nombre" size="40" title="Nombre Identificador del Trabajo a Realizar"/></td>
				</tr>';
	
$contenido.='	<tr height="25">
					<td valign="top"> Unidad Medida: </td>
					<td valign="top">'.$menu_umedida->GetMenu('idUMedida',$umedida_nombre,true,'','','id="idUMedida" title="Seleccione Unidad de Medida"').'</td>
				</tr>';
				
$contenido.='	<tr height="25">
					<td valign="top"> Cantidad: </td>
					<td valign="top"><input type="text" id="cantidad" title="Ingresar solo Numeros, sin Puntos o Decimales" /></td>
				</tr>';
				
$contenido.='	<tr height="25">
					<td valign="top"> Precio Unitario: </td>
					<td valign="top"><input type="text" id="punitario" title="Ingresar solo Numeros, sin Puntos o Decimales" /></td>
				</tr>';


$contenido.='	<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" id="aceptar" type="button" onclick="generarTemporalIngresoDetalle(\''.$nombreUsuario.'\','.$idProyecto.')" title="Guardar Detalle de Subcontrato, de Forma \'Temporal\'"><i class="icon-ok icon-white"></i> Aceptar</button></td>
  				</tr>
			</table>';




?>