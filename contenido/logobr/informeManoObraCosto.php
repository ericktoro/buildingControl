<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql="SELECT p.partida_nombre, pp.presupuestopartida_id 
		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto' 
        AND presupuesto_version = (SELECT
		MAX(presupuesto_version) FROM presupuesto  WHERE
		proyecto_codigo = '$idProyecto')
        ORDER BY p.partida_nombre ";		
	$menu_partidas = $base4->Execute($sql);	
		
    $sql = "SELECT documento_nombre, documento_codigo 
			FROM tipodocumento WHERE documento_codigo = 'BOLET' OR documento_codigo = 'FACTU' ORDER BY documento_nombre";
	$menu_tipodocumento = $base10->Execute($sql);
	$script_body='onload="refrescarTablaExaminadorManoObraCosto(1)"';	



$contenido.='<fieldset>
			<legend>Mano Obra Costo</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td align="right" width="10%">Partida:</td>
				<td align="left" width="15%">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,false,'','','id="presupuestopartida_id"').'</td>
				<td width="100%" align="center" colspan="4"><input type="button" id="generar" class="boton" value="Aceptar" onclick="refrescarTablaExaminadorManoObraCosto(1)"/></td>			
			</tr>		

			<tr height="25">
				<td width="100%" align="center" colspan="7"><div id="examinador" class="div_ajax"></div></td>
			</tr>
			</table>
			</fieldset>';

?>