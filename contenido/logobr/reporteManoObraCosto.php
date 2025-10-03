
<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');
$fecha=date('Ym');
	
$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
$UsuarioProy=$base6->GetOne($sql);	

$sql=" SELECT DISTINCT 
		  (remuneracion.periodo.periodo_codigo) AS FIELD_1, 
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
		FROM
		  remuneracion.periodo,
		  GESPRO.proyecto
		WHERE
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2)) >= CONCAT(SUBSTRING(GESPRO.proyecto.proyecto_inicioobra, 1, 4), '', SUBSTRING(GESPRO.proyecto.proyecto_inicioobra, 6, 2)) AND 
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2)) <= CONCAT(SUBSTRING(GESPRO.proyecto.proyecto_terminoobra, 1, 4), '', SUBSTRING(GESPRO.proyecto.proyecto_terminoobra, 6, 2)) AND
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
  		  <= '$fecha' AND
		  GESPRO.proyecto.proyecto_codigo = $idProyecto";
$menu_periodo1 = $base8->Execute($sql);

$sql=" SELECT DISTINCT 
		  (remuneracion.periodo.periodo_codigo) AS FIELD_1, 
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
		FROM
		  remuneracion.periodo,
		  GESPRO.proyecto
		WHERE
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2)) >= CONCAT(SUBSTRING(GESPRO.proyecto.proyecto_inicioobra, 1, 4), '', SUBSTRING(GESPRO.proyecto.proyecto_inicioobra, 6, 2)) AND 
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2)) <= CONCAT(SUBSTRING(GESPRO.proyecto.proyecto_terminoobra, 1, 4), '', SUBSTRING(GESPRO.proyecto.proyecto_terminoobra, 6, 2)) AND
		  CONCAT(SUBSTRING(remuneracion.periodo.periodo_codigo, 4, 4), '', SUBSTRING(remuneracion.periodo.periodo_codigo, 1, 2))
  		  <= '$fecha' AND
		  GESPRO.proyecto.proyecto_codigo = $idProyecto";
$menu_periodo2 = $base8->Execute($sql);


$contenido.='<fieldset>
			<legend>Detalle Mano de Obra</legend>';
			/*
if($UsuarioProy == 0){
$script_body='onload="refrescarTablaObrasInfCopre()"';	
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
$contenido.='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			  <td align="left" valign="center" >Desde: </td>
			  <td align="left" valign="center">'.$menu_periodo1->GetMenu('start_date',$tipomovimiento_nombre,true,'','','id="start_date"').'</td>
  			  <td align="left" valign="center">Hasta:</td>
			  <td align="left" valign="center">'.$menu_periodo2->GetMenu('end_date',$tipomovimiento_nombre,true,'','','id="end_date"').'</td>
			  <td align="left" valign="center"><a href="#"><img src="'.IMAGENES_DIR.'pdf.png" width="25px" height="25px" border="0" onClick="javascript:pfdDetalleManoObraCosto()" /></a> </td>
			  <td align="left" > <a href="#"><img src="'.IMAGENES_DIR.'xls.png" width="25px" height="25px" border="0" onClick="javascript:xlsDetalleManoObraCosto()" /></a> </td>
			</tr>
  			<tr height="25">
				<td width="25%" align="left" valign="center">Nombre: </td>
				<td width="25%" align="left" valign="center"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(14,this.value)" onkeyup="autocompletar(14,this.value)" onclick="autocompletar(14,this.value)"  size="30"/><p id="response"></p></td>
				<td width="25%" valign="center">Cargo:</td>
				<td width="25%" valign="center"><input type="hidden" id="idCargo" size="10"> <input type="text" id="cargo" onkeypress="autocompletar(15,this.value)" onkeyup="autocompletar(15,this.value)" onclick="autocompletar(15,this.value)"  size="30"/><p id="response3"></p></td>
				<td align="left" valign="center"></td>
			  	<td align="left" valign="center"></td>
			</tr>
			<tr height="25">
				<td align="center" valign="center" colspan="6"><input type="button" id="buscar" class="boton" value="Buscar" onclick="refrescarTablaManoObraCosto(1)"/>
												 			   <input type="reset" id="limpiar" class="boton" value="Limpiar"  onClick="limpiarDetalleManoObra();"/></td>
			</tr>
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center"><div id="detalle" class="div_ajax"></div></td>
			</tr>
			</table>
			</fieldset>
			';
			
		
   

?>