<?php

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//creacion objeto active record
//$base4->debug=true;
class Presupuestos extends ADOdb_Active_Record{}
$PresupuestoR = new Presupuestos($prefijo.'LOGPRE.presupuestobase');


///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="modificar"){
	$PresupuestoR->Load("presupuestobase_id='$id_get'");	
	$opcionvalue=$PresupuestoR->presupuestobase_activo;	
	if ($opcionvalue == "N") { $checked='checked="checked"'; }	
	$titulo="Modificacion de ";
}	

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$script_body='onload="refrescarTablaPartidas('.$id_get.'); refrescarTablaPartidasPresupuesto('.$id_get.')"';

$contenido.='<center>
             <div STYLE="width:80%">
             <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr>
			 <td with="50%" valign="top">
             <fieldset>
             <legend>'.$titulo.'Presupuesto</legend>
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	          <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="presupuestobase_id" id="presupuestobase_id" type="hidden"  value="'.$PresupuestoR->presupuestobase_id.'" />
			    </td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <input name="presupuestobase_nombre" id="presupuestobase_nombre" type="text"  value="'.$PresupuestoR->presupuestobase_nombre.'" onBlur="validarDias(this.value);"/></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Descripcion *</td>
	            <td widtd="50%" align="left">
			    <textarea name="presupuestobase_descripcion" id="presupuestobase_descripcion" >'.$PresupuestoR->presupuestobase_descripcion.'</textarea></td>
	         </tr>
 			 <tr>
	            <td widtd="50%" align="left">No Activo</td>
	            <td widtd="50%" align="left">
				<input type="checkbox" name="capitoActivo" id="capitoActivo" '.$checked.' onchange="capitulos_activos();" />
				<input name="capitulo_activo" id="capitulo_activo" type="hidden" value="'.$opcionvalue.'" /></td>
	         </tr>		 
		     <tr>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">Los Campos con (*) son Obligatorios</td>
	         </tr>
	         <tr>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">
				<a href="#" onclick="effectSlide(); return false;">Activar Botones</a>
				<div id="toggle_appear" style="background:'.$color10.'; display:none;">
 				 	<div>
						 <input type="button" value="Modificar" id="guarda" class="boton" onClick="modificaPresupuesto();" />
	           			 <input type="button" name="Submit2" class="boton" value="Salir" onClick="javascript:history.go(-1);" />
	            		 <input name="opcionValidaRecurso" id="opcionValidaRecurso" value="1" type="hidden"/>
					</div>
				</div>		
				</td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	         </fieldset>
			 </td>
			 <td width="50%" valign="top">
			 			<div id="tablaPartidas"></div>
						<div id="tablaPartidasPresupuesto"></div>
			 </td>
			 </tr>
			 </table>
	         </div>';
   
?>
