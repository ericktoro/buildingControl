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

if ($opcion=="modificar"){
	//$RecursoR->Load("recurso_id='$id_get'");
	$sql="SELECT * FROM recurso WHERE recurso_id = '$id_get'";
	$results=$base2->GetRow($sql);
	//print $sql;
	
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

$script_body='onload="refrescarTablaUnidadMedidaSecundaria('.$id_get.')"';

$contenido.='<div class="hero-unit">
             <center>
             <div STYLE="width:50%">
             <p>Recurso</p>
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
			    <input name="recurso_nombre" size="28" id="recurso_nombre" type="text"  value="'.$results['recurso_nombre'].'" onBlur="validarComilla(this.value);" /></td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Familia *</td>
	            <td width="50%" align="left">
			    '.$menu_familia->GetMenu('familia_id',$nombreFamilia,true,'','',''.$disabled.'id="familia_id"').'</td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Dias Solicitados </td>
	            <td width="50%" align="left">
			    <input name="recurso_dias_sol" '.$disabled.' id="recurso_dias_sol" type="text"  value="'.$results['recurso_dias_sol'].'" onkeypress="return num(event);" onBlur="validarDias2(this.value);"/></td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Dias Negociados </td>
	            <td width="50%" align="left">
			    <input name="recurso_dias_neg" '.$disabled.' id="recurso_dias_neg" type="text"  value="'.$results['recurso_dias_neg'].'" onkeypress="return num(event);" onBlur="validarDias(this.value);"/></td>
	         </tr>
			  <tr>
	            <td width="50%" align="left">U.M. Principal *</td>
	            <td width="50%" align="left">
			    '.$menu_unidadMedidaPresup->GetMenu('umedida_idPre',$nombreUnidadMedidaPresup,true,'','',''.$disabled.'id="umedida_idPre"').'</td>
	         </tr>
	         <tr>
	            <td width="50%" align="left">Codigo de Barra (Code-128) *</td>
	            <td width="50%" align="left">
			    <input name="recurso_codbarra" id="recurso_codbarra" '.$disabled.' type="text"  value="'.$results['recurso_codigobarra'].'" onBlur="validarCodigoBarra(this.value);" /></td>
	         </tr>
	         <tr>
	            <td width="50%" align="left">Codigo de Barra Secundario (Code-128) *</td>
	            <td width="50%" align="left">
			    <input name="recurso_codbarra2" id="recurso_codbarra2" '.$disabled.' type="text"  value="'.$results['recurso_codigobarra2'].'" onBlur="validarCodigoBarra(this.value);" /></td>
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
    					 <button class="btn btn-primary" type="button" value="Guardar" id="guarda" onClick="modificarRecurso('.$id_get.');"><i class="icon-ok icon-white"></i> Modificar</button>
						 <input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/>
	           			 <button class="btn btn-primary" name="Submit2" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
		
	            </td>
	         </tr>
	         </table>

             <br>
             <p>Unidad Medida Secundaria</p>
	         <table width="80%" border="0" cellpadding="1" cellspacing="1" align="center">
            <tr>
	            <td width="50%">U.M. Secundaria </td>
			    <td width="50%">'.$menu_unidadMedidaSecundaria->GetMenu('umedida_idSec',$nombreUnidadSecundaria,true,'','','id="umedida_idSec"').' </td>
			</tr>
			<tr>
			    <td width="50%">Rendimiento</td>
				<td width="50%"><input name="factorSecundario" id="factorSecundario" type="text" size="2" /></td>
			</tr>
			<tr>
			    <td width="100%" colspan="2" style="text-align: center;" >
					<button class="btn btn-primary" type="button" id="agregar" onClick="IngresoUnidadMedidaSec('.$IDRecurso.');" ><i class="icon-plus icon-white"></i> Agregar</button>
				</td>	
	         </tr>
			 <tr>
			    <td width="100%" align="center" colspan="2">
				<div id="tablaUnidadMedidaSecundaria"></div>
				</td>
			 </tr>
			 </table>
             </div>
	         </div>';
			 
//$script_body='onUnload="borrarUnidadMedidaSec('.$IDRecurso.')"';	
  
?>
