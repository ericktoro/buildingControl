<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$umedida_id=$_POST['umedida_id'];
$umedida_nombre = $_POST["umedida_nombre"];
$umedida_corto = $_POST["umedida_corto"];

//creacion objeto active record
//$base2->debug=true;
class UnidadesMedidas extends ADOdb_Active_Record{}
$UnidadMedidaR = new UnidadesMedidas($prefijo.'LOGABA.umedida');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$UnidadMedidaR->umedida_nombre=$umedida_nombre;	
	$UnidadMedidaR->umedida_corto=$umedida_corto;	
 	$UnidadMedidaR->save();
     header("Location: ?go=unidadesMedidas");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$UnidadMedidaR->Load("umedida_id='$umedida_id'");
	$UnidadMedidaR->umedida_nombre=$umedida_nombre;	
	$UnidadMedidaR->umedida_corto=$umedida_corto;
 	$UnidadMedidaR->save();
	 header("Location: ?go=unidadesMedidas");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$UnidadMedidaR->Load("umedida_id='$umedida_id'");
	$UnidadMedidaR->delete();
     header("Location: ?go=unidadesMedidas");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$UnidadMedidaR->Load("umedida_id='$id_get'");
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $UnidadMedidaR->Load("umedida_id='$id_get'");
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <center>
             <div STYLE="width:400px">
             <p>'.$titulo.'Unidad de Medida</p>
             <form id="validacion" name="form1" method="post" action="?go=operacionUnidadMedida" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="umedida_id" type="hidden"  value="'.$UnidadMedidaR->umedida_id.'" />
			    </td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="umedida_nombre" type="text"  value="'.$UnidadMedidaR->umedida_nombre.'" class="required"/></div></td>
	         </tr>
			  <tr>
	            <td widtd="50%" align="left">Nombre Corto *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="umedida_corto" type="text"  value="'.$UnidadMedidaR->umedida_corto.'" class="required"/></div></td>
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

    					'.$boton.'
	           			<button class="btn btn-primary" name="Submit2" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>		
				</td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	         </form>
	         </div>
	         </div>';
  
?>
