<?php
//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];


//creacion objeto active record
//$base2->debug=true;
class Recursos extends ADOdb_Active_Record{}
$RecursoR = new Recursos($prefijo.'LOGABA.recurso');

$sql = "SELECT umedida_id FROM recursoumedida WHERE recurso_id = '$id_get' AND recursoumedida_tipo = 'P'";
$IdMedidaPresupuesto=$base2->GetOne($sql);

$sql = "SELECT MAX(recurso_id) AS recurso FROM recurso";
$IDRecurso=$base2->GetOne($sql)+1;

///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
	$opcionvalue = 0;
	$titulo="Ingreso de ";
	$disabled2="disabled=disabled";
}

$sql = "SELECT familia_nombre, familia_id FROM familia ORDER BY familia_nombre";
		$menu_familia = $base2->Execute($sql);	
		
$sql = "SELECT recursoreferido_nombre, recursoreferido_id FROM recursoreferido WHERE recursoreferido_id <> '10000000' ORDER BY recursoreferido_nombre";
		$menu_recursosReferidos = $base2->Execute($sql);			
		
$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedidaPresup = $base2->Execute($sql);	
		
$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedidaSecundaria = $base2->Execute($sql);	
		
function quitarComillas($valor)
{
//$s = ereg_replace(�[����]�,�a�,$s);
$valor = str_replace('"','',$valor);
return $valor;
}					

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <center>
			 <p>'.$titulo.'Recurso</p>
              <table width="50%" border="0" cellpadding="1" cellspacing="1" align="center">
	         <tr>
	            <td width="50%" align="left"></td>
	            <td width="50%" align="left">
				<input name="recurso_id" id="recurso_id" type="hidden"  value="'.$IDRecurso.'" />
			    </td>
	         </tr>
	         <tr>
	            <td width="50%" align="left">Nombre *</td>
	            <td width="50%" align="left">
			    <input name="recurso_nombre" id="recurso_nombre" type="text"  value="'.$RecursoR->recurso_nombre.'" onBlur="validarComilla(this.value);" /></td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Es Referencia</td>
	            <td width="50%" align="left">
				<input type="checkbox" name="opcionReferido" id="opcionReferido" '.$checked.' onClick="referido();" />
				<input name="referidos" id="referidos" type="hidden" value="'.$opcionvalue.'" /></td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Referido *</td>
	            <td width="50%" align="left">
			    '.$menu_recursosReferidos->GetMenu('recursoreferido_id',$recursoreferido_nombre,true,'','',''.$disabled.' id="recursoreferido_id" onChange="cambiarEstadoReferidos(this.options[this.selectedIndex].value);"').'</td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Familia *</td>
	            <td width="50%" align="left">
			    '.$menu_familia->GetMenu('familia_id',$nombreFamilia,true,'','',''.$disabled.'id="familia_id"').'</td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Dias Solicitados </td>
	            <td width="50%" align="left">
			    <input name="recurso_dias_sol" '.$disabled.' id="recurso_dias_sol" type="text"  value="'.$RecursoR->recurso_dias_sol.'" onkeypress="return num(event);" onBlur="validarDias2(this.value);"/></td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Dias Negociados </td>
	            <td width="50%" align="left">
			    <input name="recurso_dias_neg" '.$disabled.' id="recurso_dias_neg" type="text"  value="'.$RecursoR->recurso_dias_neg.'" onkeypress="return num(event);" onBlur="validarDias(this.value);"/></td>
	         </tr>
			  <tr>
	            <td width="50%" align="left">U.M. Principal *</td>
	            <td width="50%" align="left">
			    '.$menu_unidadMedidaPresup->GetMenu('umedida_idPre',$nombreUnidadPresupuesto,true,'','',''.$disabled.'id="umedida_idPre"').'</td>
	         </tr>
	         <tr>
	            <td width="50%" align="left">Codigo de Barra (Code-128) *</td>
	            <td width="50%" align="left">
			    <input name="recurso_codbarra" id="recurso_codbarra" type="text"  value="'.$RecursoR->recurso_codbarra.'" onBlur="validarCodigoBarra(this.value);" /></td>
	         </tr>
	         <tr>
	            <td width="50%" align="left">Codigo de Barra Secundario (Code-128) *</td>
	            <td width="50%" align="left">
			    <input name="recurso_codbarra2" id="recurso_codbarra2" type="text"  value="'.$RecursoR->recurso_codbarra2.'" onBlur="validarCodigoBarra(this.value);" /></td>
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

  						<button class="btn btn-primary" type="button" value="Guardar" id="guarda" onClick="IngresoRecurso();"><i class="icon-ok icon-white"></i> Guardar</button>
						<input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/>
	           		 	<button class="btn btn-primary" name="Submit2" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
				</td>
	         </tr>
	         </table>
             <br>
             <p>'.$titulo.'Unidad Medida Secundaria</p>
	         <table width="50%" border="0" cellpadding="1" cellspacing="1" align="center">
            <tr>
	            <td width="50%" >U.M. Secundaria </td>
			    <td width="50%" >'.$menu_unidadMedidaSecundaria->GetMenu('umedida_idSec',$nombreUnidadSecundaria,true,'','','id="umedida_idSec"').'
				</td>
			<tr>
			</tr>	
				<td  width="50%" >Rendimiento </td>
				<td  width="50%" ><input name="factorSecundario" id="factorSecundario" type="text" size="2" /> </td>
			
			</tr>	
			<tr>
				<td  width="100%" colspan="2" style="text-align: center;" >	
				 	 <button class="btn btn-primary" type="button" id="agregar" onClick="IngresoUnidadMedidaSec('.$IDRecurso.');" ><i class="icon-plus icon-white"></i> Agregar</button>
				</td>	
	         </tr>
			 <tr>
			    <td width="100%" colspan="2" >
				<div id="tablaUnidadMedidaSecundaria"></div>
				</td>
			 </tr>

             <tr>
			 <td width="100%" colspan="2" >
			 			<div id="tablaRecursos"></div>
						<div id="tablaRecursosAgregados"></div>
			 </td>
			 </tr>
			 </table>
	         </div>';
			 
$script_body='onUnload="borrarUnidadMedidaSec('.$IDRecurso.')"';	
 
?>
