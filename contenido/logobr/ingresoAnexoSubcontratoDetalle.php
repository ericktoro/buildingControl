<?php 
//$base8->debug=true;

$idProyecto=$_COOKIE['Obra'];			
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$idDetalleSubcontrato=$_GET['idDetalleSubcontrato'];
$subcontrato_id=$_GET['subcontrato_id'];

$sql="SELECT 
			  `subcontratodetalletemp`.*,
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
			  `".$prefijo."LOGPRE`.`partida`.partida_codigo
			FROM
			  `".$prefijo."LOGPRE`.`presupuestopartida`
			  INNER JOIN `subcontratodetalletemp` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = `subcontratodetalletemp`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			  `subcontratodetalletemp`.subcontratodetalle_id =  '$idDetalleSubcontrato'";
$partidas = $base8->GetRow($sql);
		
$sql="SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre ";
$menu_umedida = $base2->Execute($sql);	
		
$sql="SELECT umedida_nombre FROM umedida WHERE umedida_id = ".$partidas['umedida_id']."";
$umedida_nombre = $base2->GetOne($sql);		

$sql="SELECT moneda_nombre, moneda_id FROM moneda ORDER BY moneda_nombre";
$menu_moneda = $base2->Execute($sql);	


    




if($idDetalleSubcontrato == 0){ $disabled=''; }
else{ $disabled='disabled="disabled"'; }

$contenido='<table id="demo" width="100%">';

$contenido.='	<tr height="25">
					<td valign="top"> Partida: </td>
					<td valign="top"><input type="text" id="idPartidas" size="5" onBlur="traerPartidaPresup(this.value,'.$idProyecto.')" value="'.$partidas['partida_codigo'].'" '.$disabled.'><input type="hidden" id="idPartida" size="10" value="'.$partidas['presupuestopartida_id'].'"> <input type="text" id="partida" '.$disabled.' value="'.$partidas['partida_nombre'].'" onkeypress="autocompletar(6,this.value)" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)"  size="30" title="Busqueda predictiva, tipear las primeras letras del nombre de la partida, la cual mostrar resultados asociados"/><p id="response2"></p></td>
				</tr>';

$contenido.='	<tr height="25">
					<td valign="top"> Descripcion: </td>
					<td valign="top"><input type="text" id="subcontrato_nombre" '.$disabled.' value="'.$partidas['subcontratodetalle_descripcion'].'" size="40" title="Nombre Identificador del Trabajo a Realizar"/></td>
				</tr>';
	
$contenido.='	<tr height="25">
					<td valign="top"> Unidad Medida: </td>
					<td valign="top">'.$menu_umedida->GetMenu('idUMedida',$umedida_nombre,true,'','','id="idUMedida" '.$disabled.' title="Seleccione Unidad de Medida"').'</td>
				</tr>';
				
$contenido.='	<tr height="25">
					<td valign="top"> Cantidad: </td>
					<td valign="top"><input type="text" id="cantidad" value="'.floor($partidas['subcontratodetalle_cantidad']).'" title="Ingresar solo Numeros, sin Puntos o Decimales" /></td>
				</tr>';
				
$contenido.='	<tr height="25">
					<td valign="top"> Precio Unitario: </td>
					<td valign="top"><input type="text" id="punitario" value="'.$partidas['subcontratodetalle_punitario'].'" title="Ingresar solo Numeros, sin Puntos o Decimales" /></td>
				</tr>';

$contenido.='	<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" id="aceptar" type="button" onclick="generarTemporalIngresoDetalleAnexo(\''.$nombreUsuario.'\','.$idProyecto.','.$idDetalleSubcontrato.','.$subcontrato_id.')" title="Guardar Detalle de Subcontrato, de Forma \'Temporal\'"><i class="icon-ok icon-white"></i> Aceptar</button></td>
  				</tr>
			</table>';




?>