<?php


//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$menu1_codigo=$_POST['menu1_codigo'];
$menu1_descripcion = $_POST["menu1_descripcion"];

//creacion objeto active record
//$base2->debug=true;
class Menus1 extends ADOdb_Active_Record{}
$Menu1R = new Menus1($prefijo.'LOGABA.menu1');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$Menu1R->menu1_descripcion=$menu1_descripcion;	
	$Menu1R->menu1_oculto='N';	
 	$Menu1R->save();
     header("Location: ?go=menus");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$Menu1R->Load("menu1_codigo='$menu1_codigo'");
	$Menu1R->menu1_descripcion=$menu1_descripcion;
 	$Menu1R->save();
	 header("Location: ?go=menus");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$Menu1R->Load("menu1_codigo='$menu1_codigo'");
	$Menu1R->delete();
     header("Location: ?go=menus");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		         <input name="operacion" type="hidden" class="boton" value="Guardar" /> ';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$Menu1R->Load("menu1_codigo='$id_get'");
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $Menu1R->Load("menu1_codigo='$id_get'");
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <center>

             <p>'.$titulo.'Menu</p>
             <form name="form1" method="post" action="?go=operacionMenus" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="menu1_codigo" type="hidden"  value="'.$Menu1R->menu1_codigo.'" />
			    </td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="menu1_descripcion" type="text"  value="'.$Menu1R->menu1_descripcion.'" class="required"/></div></td>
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
	         </div>
	         ';
 
?>
