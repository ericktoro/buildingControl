<?php
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$fechaActual=$_POST['start_date'];
$idInventario=$_POST['idInventario'];

if ($idInventario == 0) {
	$sql="SELECT `inventario`.inventario_id
	FROM `inventario`
	WHERE `inventario`.inventario_id NOT IN (SELECT
	 `inventariodetalle`.inventario_id FROM inventariodetalle) ORDER BY `inventario`.inventario_id DESC";
			$idInventario=$base8->GetOne($sql);
		
		
	if ($idInventario>0){
	$sql = "DELETE FROM inventario WHERE inventario_id = $idInventario";
	$base8->Execute($sql);
	}
	
	$sql="SELECT MAX(inventario_id) FROM inventario";
		$idInventario=$base8->GetOne($sql);
		
		$idInventario=$idInventario+1;
	$sql = "INSERT INTO inventario(inventario_id,proyecto_id, inventario_fecha, inventario_realizadopor) VALUES 
													 ('$idInventario','$idProyecto', '$fechaActual','$nombreUsuario')";
	$base8->Execute($sql);
	
	
	}

$sql = "SELECT 
		  `".$prefijo."LOGABA`.`familia`.familia_nombre,
		  `".$prefijo."LOGABA`.`familia`.familia_id
		FROM
		  ".$prefijo."LOGOBR.movimientobodega
		  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
		  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
		  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
		  INNER JOIN `".$prefijo."LOGABA`.`familia` ON (".$prefijo."LOGABA.recurso.familia_id = `".$prefijo."LOGABA`.`familia`.familia_id)
		WHERE
		  (movimientobodega.proyecto_id = '$idProyecto')
		GROUP BY
		  `".$prefijo."LOGABA`.`familia`.familia_id
		  Order By   `".$prefijo."LOGABA`.`familia`.familia_nombre";
		$menu_familia = $base2->Execute($sql);	
		
$contenido.='<center><H1>..::::::MODULO NO OPERATIVO::::::..</H1><fieldset>
			 <legend>Generar Inventario</legend>';

$contenido.='<form name="form1" id="form1">
		<input type="hidden" id="seleccion" value="1">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			  <tr height="25">
			   <td valign="top" width="2%" align="right"><select onChange="seleccionCantidadRecurso(this.value)" name="activar"   id="activar">
			   <option name="1a1" id="1a1" value="1">1 a 1</option>
			   <option name="todo" id="todo" value="2">Todos</option>
			   <option name="familia" id="familia" value="3">Por Familia</option>
				
				</select> </td>
			   <td valign="top" width="4%" align="right">Stock al: </td>
			   <td valign="top" width="10%" align="left"><input type="text" id="fechaActual" readonly="readonly" value="'.$fechaActual.'"></td>
			 <td valign="top" width="10%" align="left" rowspan="5"><div id="verListadoRecursos" style="visibility:hidden"><select name="recursos"   multiple="multiple"  id="recursos"  style="width:100%">
          </select></div></td>
			 </tr>
			 <tr height="25">
			   <td valign="top" width="2%" align="right"></td>
			    <td valign="top" width="4%" align="right"> Folio:</td>
			 <td valign="top" width="10%" align="left"><input type="text" id="idInventario"  readonly="readonly" value="'.$idInventario.'"></td>
			 
			 </tr>
			 <tr  height="25">
			   <td valign="top" width="4%" align="right"></td>
			   <td valign="top" width="4%" align="right"><div id="verRec1"> Recurso: </div></td>
				<td valign="top" width="10%" align="left"><div id="verRec2"><input type="hidden" id="idProyecto" value="'.$idProyecto.'"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onKeyPress="autocompletar(7,this.value)" onKeyUp="autocompletar(7,this.value)" onClick="autocompletar(7,this.value)" onBlur="autocompletar(7,\'#\')" /><p id="response"></p></div></td>
				
			 </tr>
			 <tr  height="25">
			   <td valign="top" width="4%" align="right"><div id="porRecurso" ><input type="button" id="btn1a1" class="boton" value="Agregar Recurso" onclick="ingresarRecursoInv()"/></div><div id="todos"  style="visibility:hidden"><input type="button" id="btntodos" class="boton" value="Agregar Todo" onclick="ingresarRecursoInv()"/></div><div id="porFamilia" style="visibility:hidden"><input type="button" id="btnFR" class="boton" value="Agregar Recursos" onclick="ingresarRecursoInv()"/></div></td>
			   <td valign="top" width="1%" align="right"><div id="porFamilia1" style="visibility:hidden"> Familia: </div></td>
				<td valign="top" width="10%" align="left"><div id="porFamilia2" style="visibility:hidden"> '.$menu_familia->GetMenu('familia_id',$nombreFamilia,true,'','',''.$disabled.'id="familia_id" onChange="verRecursosFamilia(this.options[this.selectedIndex].value);"').' 
				
				
				</div></td>
				
			 </tr>
			 
			 </table><input name="idRecursos" type="hidden" id="idRecursos" size="30"></form>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="inventario"></div></td>
			 </tr>
			 </table>
			 </fieldset>';

?>