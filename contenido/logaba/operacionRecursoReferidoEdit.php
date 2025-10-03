<?php
//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];


//creacion objeto active record
//$base2->debug=true;
class Recursos extends ADOdb_Active_Record{}
$RecursoR = new Recursos($prefijo.'LOGABA.recurso');

class RecursosReferidos extends ADOdb_Active_Record{}
$RecursoReferidoR = new RecursosReferidos($prefijo.'LOGABA.recursoreferido');

///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="modificar"){
	//$RecursoReferidoR->Load("recursoreferido_id='$id_get'");
	$sql="SELECT * FROM recursoreferido WHERE recursoreferido_id = '$id_get'";
	$results=$base2->GetRow($sql);
	$titulo="Modificacion de ";
	$disabled2="disabled=disabled";
}		

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$script_body='onload="refrescarTablaRecursos3('.$id_get.'); refrescarTablaRecursosAgregados('.$id_get.')"';	

$contenido.='<center>
             <div STYLE="width:80%">
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr>
			 <td width="50%" valign="top">
             <fieldset>
             <legend>'.$titulo.'Recurso</legend>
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
	         <tr>
	            <td width="50%" align="left">Nombre *</td>
	            <td width="50%" align="left">
			    <input name="recurso_nombre" id="recurso_nombre" type="text"  value="'.$results['recursoreferido_nombre'].'" /></td>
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
    					<input type="button" value="Guardar" id="guarda" class="boton" onClick="modificarRecursoRequerido('.$id_get.');" />
						<input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/>
	            		<input type="button" name="Submit2" class="boton" value="Cancelar" onclick="javascript:history.go(-1);" />
	           		</div>
				</div>		
				</td>
	         </tr>
	         </table>
	         </fieldset>
			 </td>
			 <td width="50%" valign="top">
			 			<div id="tablaRecursos"></div>
						<div id="tablaRecursosAgregados"></div>
			 </td>
			 </tr>
			 </table>
	         </div>';

?>
