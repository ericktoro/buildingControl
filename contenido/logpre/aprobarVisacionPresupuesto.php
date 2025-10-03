<?php
//$base4->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$fechaIngreso=date('d-m-Y H:i:s');
$fechaActual=date('Y-m-d');
$id_get=$_GET['id_get'];
$perfilCodigo=$_GET['perfilCodigo'];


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

//print '<br><br><br><br><br><br><br><br><br><br><br>'.$sql;


	  /*************/		
				
$contenido='<fieldset>
			<legend>Aprobacion de Presupuesto</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="20">
	  			<td width="70%" align="center" colspan="3"><textarea cols="20" rows="5" id="observacion" ></textarea></td>
				<td width="30%" align="center">

						<input id="enviar" type="button" value="Guardar" class="boton" onClick="aprobarVisacionPresupuesto('.$idProyecto.',\''.$nombreUsuario.'\','.$id_get.','.$perfilCodigo.');">
						<input id="cancelar" type="button" value="Cancelar" class="boton" onClick="javascript:history.go(-1);">
  
				</td>
			</tr>
			</table>
			</fieldset>';



?>
