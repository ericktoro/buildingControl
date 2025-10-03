<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$familia_id=$_POST['familia_id'];
$familia_nombre = $_POST["familia_nombre"];
$familia_corto = $_POST["familia_corto"];
$clase_id = $_POST["clase_id"];
$familia_id2=$_POST['familia_id2'];

//creacion objeto active record
//$base2->debug=true;
class Familias extends ADOdb_Active_Record{}
$FamiliaR = new Familias($prefijo.'LOGABA.familia');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$FamiliaR->familia_nombre=$familia_nombre;	
	$FamiliaR->familia_corto=$familia_corto;
	$FamiliaR->clase_id=$clase_id;	
 	$FamiliaR->save();
     header("Location: ?go=familias");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$FamiliaR->Load("familia_id='$familia_id'");
	$FamiliaR->familia_nombre=$familia_nombre;	
	$FamiliaR->familia_corto=$familia_corto;
	$FamiliaR->clase_id=$clase_id;
 	$FamiliaR->save();
	 header("Location: ?go=familias");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$sql="UPDATE recurso SET familia_id = '$familia_id2' WHERE familia_id='$familia_id'";	
	$base2->Execute($sql);
	$FamiliaR->Load("familia_id='$familia_id'");
	$FamiliaR->delete();
     header("Location: ?go=familias");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$FamiliaR->Load("familia_id='$id_get'");
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $FamiliaR->Load("familia_id='$id_get'");
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}

$sql = "SELECT clase_nombre, clase_id FROM clase ORDER BY clase_nombre";
		$menu_clase = $base2->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT clase_nombre FROM clase WHERE clase_id = ".$FamiliaR->clase_id;		
		$nombreClase=$base2->GetOne($sql);		}
		
$sql = "SELECT familia_nombre, familia_id FROM familia ORDER BY familia_nombre";
		$menu_familia = $base2->Execute($sql);		
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <center>
             <div STYLE="width:400px">
			 <p>'.$titulo.'Familia</p>
             <form id="validacion" name="form1" method="post" action="?go=operacionFamilia" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="familia_id" type="hidden"  value="'.$FamiliaR->familia_id.'" />
			    </td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <input name="familia_nombre" type="text"  value="'.$FamiliaR->familia_nombre.'" class="required"/></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Nombre Corto *</td>
	            <td widtd="50%" align="left">
			    <input name="familia_corto" type="text"  value="'.$FamiliaR->familia_corto.'" class="required"/></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Clase *</td>
	            <td widtd="50%" align="left">
			    '.$menu_clase->GetMenu('clase_id',$nombreClase,true,'','','class="validate-selection"').'</td>
	         </tr>';
if ($opcion=="eliminar"){			 
$contenido.='<tr>
	            <td widtd="50%" align="left">Reasignar a Familia *</td>
	            <td widtd="50%" align="left">
			    '.$menu_familia->GetMenu('familia_id2',$nombreFamilia,true,'','','class="validate-selection"').'</td>
	         </tr>';			 
}			 
$contenido.='<tr>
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
	           			 <button class="btn btn-primary" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
							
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
