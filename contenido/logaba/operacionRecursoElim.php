<?php
//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];


//creacion objeto active record
//$base2->debug=true;
class Recursos extends ADOdb_Active_Record{}
$RecursoR = new Recursos($prefijo.'LOGABA.recurso');

//$sql = "SELECT umedida_id FROM recurso WHERE recurso_id = '$id_get'";
//$IDRecurso=$base2->GetOne($sql);

///////////////////////////////////// Opciones ////////////////////////////////////

if ($opcion=="eliminar"){
	$sql="SELECT * FROM recurso WHERE recurso_id = '$id_get'";
	$results=$base2->GetRow($sql);
	$boton='<input type="submit" value="Modificar" class="boton" />
	<input name="operacion" type="hidden" class="boton" value="Modificar" />';	
	$opcionvalue = 0;

}

$sql = "SELECT familia_nombre, familia_id FROM familia ORDER BY familia_nombre";
		$menu_familia = $base2->Execute($sql);	
$sql = "SELECT familia_nombre FROM familia WHERE familia_id = ".$results['familia_id'];	
		$nombreFamilia=$base2->GetOne($sql);	
			
$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedidaPresup = $base2->Execute($sql);	
$sql = "SELECT umedida_nombre FROM umedida JOIN recursoumedida ON umedida.umedida_id = recursoumedida.umedida_id WHERE recursoumedida_tipo = 'P' AND recurso_id = ".$results['recurso_id'];		
		$nombreUnidadMedidaPresup=$base2->GetOne($sql);		
		
$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedidaSecundaria = $base2->Execute($sql);				

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$script_body='onload="refrescarTablaUnidadMedidaSecundaria2('.$id_get.')"';

$contenido.='<center>
             <div STYLE="width:50%">
             <fieldset>
             <legend>Eliminacion Recurso</legend>
	         <table width="80%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td width="50%" align="left"></td>
	            <td width="50%" align="left">
				<input name="recurso_id" id="recurso_id" type="hidden"  value="'.$id_get.'" />
			    </td>
	         </tr>
	         <tr height="25">
	            <td width="50%" align="left">Nombre *</td>
	            <td width="50%" align="left">'.$results['recurso_nombre'].'</td>
	         </tr>
			 <tr height="25">
	            <td width="50%" align="left">Familia *</td>
	            <td width="50%" align="left">'.$nombreFamilia.'</td>
	         </tr>
			 <tr height="25">
	            <td width="50%" align="left">Dias Solicitados </td>
	            <td width="50%" align="left">'.$results['recurso_dias_sol'].'</td>
	         </tr>
			 <tr height="25">
	            <td width="50%" align="left">Dias Negociados </td>
	            <td width="50%" align="left">'.$results['recurso_dias_neg'].'</td>
	         </tr>
			  <tr height="25">
	            <td width="50%" align="left">U.M. Principal *</td>
	            <td width="50%" align="left">'.$nombreUnidadMedidaPresup.'</td>
	         </tr>
	         <tr height="25">
	            <td width="50%" align="left">Codigo de Barra (Code-128) </td>
	            <td width="50%" align="left">'.$results['recurso_dias_neg'].'</td>
	         </tr>
	         <tr height="25">
	            <td width="50%" align="left">Codigo de Barra Secundario (Code-128) </td>
	            <td width="50%" align="left">'.$results['recurso_dias_neg'].'</td>
	         </tr>
		     <tr>
	            <td width="50%" >&nbsp;</td>
	            <td width="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">Los Campos con (*) son Obligatorios</td>
	         </tr>
	         <tr>
	            <td width="50%" >&nbsp;</td>
	            <td width="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">
				<a href="#" onclick="effectSlide(); return false;">Activar Botones</a>
				<div id="toggle_appear" style="background:'.$color10.'; display:none;">
 				 	<div>
    					<input type="button" value="Eliminar" id="guarda" class="boton" onClick="eliminarRecurso('.$id_get.');" />
						<input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/>
	            		<input type="button" name="Submit2" class="boton" value="Cancelar" onclick="javascript:history.go(-1);" />
					</div>
				</div>
				</td>
	         </tr>
	         </table>
	         </fieldset>
			 <fieldset>
             <legend>Unidad Medida Secundaria</legend>
	         <table width="80%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr>
			    <td width="100%" align="center">
				<div id="tablaUnidadMedidaSecundaria2"></div>
				</td>
			 </tr>
			 </table>
			 </fieldset>
	         </div>';
			 
			 
?>
