<?php

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$menu2_codigo=$_POST['menu2_codigo'];
$menu1_codigo=$_POST['menu1_codigo'];
$menu2_descripcion = $_POST["menu2_descripcion"];
$menu2_pagina=$_POST['menu2_pagina'];

//creacion objeto active record
//$base->debug=true;
class Menus2 extends ADOdb_Active_Record{}
$Menu2R = new Menus2($prefijo.'LOGABA.menu2');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$Menu2R->menu1_codigo=$menu1_codigo;	
	$Menu2R->menu2_descripcion=$menu2_descripcion;
	$Menu2R->menu2_pagina=$menu2_pagina;	
 	$Menu2R->save();
     header("Location: ?go=subMenus");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$Menu2R->Load("menu2_codigo='$menu2_codigo'");
	$Menu2R->menu1_codigo=$menu1_codigo;
	$Menu2R->menu2_descripcion=$menu2_descripcion;
	$Menu2R->menu2_pagina=$menu2_pagina;	
 	$Menu2R->save();
	 header("Location: ?go=subMenus");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$Menu2R->Load("menu2_codigo='$menu2_codigo'");
	$Menu2R->delete();
     header("Location: ?go=subMenus");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$Menu2R->Load("menu2_codigo='$id_get'");
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $Menu2R->Load("menu2_codigo='$id_get'");
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}

$sql = "SELECT menu1_descripcion, menu1_codigo FROM menu1 ORDER BY menu1_descripcion";
		$menu_menu1 = $base2->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT menu1_descripcion FROM menu1 WHERE menu1_codigo = ".$Menu2R->menu1_codigo;		
		$nombreMenu=$base2->GetOne($sql);		}		
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <center>

             <p>'.$titulo.'Sub Menu</p>
             <form id="validacion" name="form1" method="post" action="?go=operacionSubMenus" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="menu2_codigo" type="hidden"  value="'.$Menu2R->menu2_codigo.'" />
			    </td>
	         </tr>
			 <tr>
   	            <td widtd="50%" align="left">Menu Nivel 1 *</td>
	            <td widtd="50%" align="left">'.$menu_menu1->GetMenu('menu1_codigo',$nombreMenu,true,'','','class="validate-selection"').'</td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="menu2_descripcion" type="text"  value="'.$Menu2R->menu2_descripcion.'" class="required"/></div></td>
	         </tr>
			  <tr>
	            <td widtd="50%" align="left">Link Pagina *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="menu2_pagina" type="text"  value="'.$Menu2R->menu2_pagina.'" class="required"/></div></td>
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
	            	<button class="btn btn-primary" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
	
				</td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	         </form>
	         </div>';
 
?>
