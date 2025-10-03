<?php
//$base4->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$fechaIngreso=date('d-m-Y h:m:s');


$sql = "SELECT p.partida_nombre, pp.presupuestopartida_id 
		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto' ORDER BY p.partida_nombre";		
		$menu_partidas = $base4->Execute($sql);

$contenido='<fieldset>
			<legend>Solicitud de Materiales</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
	  			<td width="20%" align="center"></td>
				<td width="30%" align="left"></td>
				<td width="20%" align="center">Fecha Ingreso: </td>
				<td width="30%" align="left">'.$fechaIngreso.'</td>
			</tr>
			<tr bgcolor="#C1DAD7" height="25">
	  			<td width="20%" align="center">Partida: </td>
				<td width="30%" align="left">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,true,'','','onChange="cargar"').'</td>
				<td width="20%" align="center">Fecha Obra: </td>
				<td width="30%" align="left"><input name="start_date" id="start_date" class="date-pick" onkeydown="return false" value="'.$_POST['start_date'].'" /></td>
			</tr>
			<tr height="25">
	  			<td width="20%" align="center">Detalle</td>
				<td width="30%" align="left"></td>
				<td width="20%" align="center"></td>
				<td width="30%" align="left"></td>
			</tr>
			<tr height="25">
	  			<td width="100%" align="center" colspan="4"><div id="solicitudMaterial"></div></td>
			</tr>
			</table>
			</fieldset>';











?>
