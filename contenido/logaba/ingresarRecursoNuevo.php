<?php

$sql = "SELECT umedida_id FROM recursoumedida WHERE recurso_id = '$id_get' AND recursoumedida_tipo = 'P'";
$IdMedidaPresupuesto=$base2->GetOne($sql);

$sql = "SELECT MAX(recurso_id) AS recurso FROM recurso";
$IDRecurso=$base2->GetOne($sql)+1;

$sql = "SELECT familia_nombre, familia_id FROM familia ORDER BY familia_nombre";
		$menu_familia = $base2->Execute($sql);	
		
$sql = "SELECT recursoreferido_nombre, recursoreferido_id FROM recursoreferido WHERE recursoreferido_id <> '10000000' ORDER BY recursoreferido_nombre";
		$menu_recursosReferidos = $base2->Execute($sql);			
		
$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedidaPresup = $base2->Execute($sql);	
		
$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedidaSecundaria = $base2->Execute($sql);	



$contenido='
<br>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr>
			 <td width="50%" valign="top">
             <fieldset>
             <legend>Ingreso de Recurso</legend>
	         <table width="80%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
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
  						<input type="button" value="Guardar" id="guarda" class="boton" onClick="IngresoRecurso();" />
						<input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/>
	           		 	<input type="button" name="Submit2" class="boton" value="Cancelar" onclick="parent.win.close();" />
					</div>
				</div>	
				</td>
	         </tr>
	         </table>
</fieldset>
<br>
<fieldset>
';
?>
