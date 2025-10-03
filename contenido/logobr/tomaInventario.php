<?php
//$base4->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$fechaIngreso=date('d-m-Y H:i:s');

 $sql="SELECT altabaja.cargos_codigo FROM altabaja, personal WHERE personal.personal_usuariosistema = '$nombreUsuario' and 
 personal.personal_codigo = altabaja.personal_codigo and 
 altabaja.personal_ingreso <= DATE_FORMAT(NOW(),'%Y-%m-%d') and altabaja.personal_egreso>=DATE_FORMAT(NOW(),'%Y-%m-%d')";
 $personal=$base3->GetOne($sql);  
	/*	
$sql = "SELECT p.partida_nombre, pp.presupuestopartida_id 
		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto' ORDER BY p.partida_nombre";
*/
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
		
		
$contenido='<fieldset>
			<legend>Solicitud de Materiales</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<input id="idProyecto" type="hidden" value="'.$idProyecto.'" />
				<input id="idUsuario" type="hidden" value="'.$nombreUsuario.'" />
	  			<th width="20%" align="center"></th>
				<th width="30%" align="left"></th>
				<th width="20%" align="center">Fecha Ingreso: </th>
				<th width="30%" align="left">'.$fechaIngreso.'</th>
			</tr>
			<tr bgcolor="'.$color1.'" height="25">
	  			<th width="20%" align="center">Partida: </th>
				<th width="30%" align="left">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,true,'','','id="presupuestopartida_id" onChange="vaciarTemporales(\''.$nombreUsuario.'\','.$idProyecto.',this.options[this.selectedIndex].value)"').'</th>
				<th width="20%" align="center">Fecha Obra: </th>
				<th width="30%" align="left"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaIngreso.'" /></th>
			</tr>
			<tr height="25">
	  			<td width="100%" align="center" colspan="4"><div id="solicitudMaterial"></div></td>
			</tr>
			<tr height="25">
	  			<td width="100%" align="center" colspan="4"><div id="solicitudMaterialNew"></div></td>
			</tr>
			<tr height="25">
	  			<td width="70%" align="center" colspan="3"><textarea cols="80" rows="5" id="observacion" onkeypress="return soloLetras(event)"></textarea></td>
				<td width="30%" align="center">
				<a href="#" onclick="effectSlide(); return false;">Activar Botones</a>
				 <div id="toggle_appear" style="background:'.$color10.'; display:none;">
 				 	<div>
						<input id="enviar" type="button" value="Guardar" class="boton" onClick="agregarSolicitudPresupuestoObra('.$idProyecto.',\''.$nombreUsuario.'\');">
						<input id="cancelar" type="button" value="Cancelar" class="boton" onClick="javascript:history.go(-1);">
				    </div>
				 </div>   
				</td>
			</tr>
			</table>
			</fieldset>';











?>
