<?php


//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$capitulo_codigo=$_POST['capitulo_codigo'];
$capitulo_nombre = $_POST["capitulo_nombre"];
$capitulo_activo = $_POST["capitulo_activo"];
$capitulo_tipo = $_POST["capitulo_tipo"];
$capitulo_copreq = $_POST['capitulo_copreq'];

//creacion objeto active record
//$base2->debug=true;
class Capitulos extends ADOdb_Active_Record{}
$CapituloR = new Capitulos($prefijo.'LOGPRE.capitulo');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$CapituloR->capitulo_nombre=$capitulo_nombre;
	$CapituloR->capitulo_activo=$capitulo_activo;	
	$CapituloR->capitulo_tipo='P';	
	$CapituloR->capitulo_copreq=$capitulo_copreq;
 	$CapituloR->save();
     header("Location: ?go=capitulos");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$CapituloR->Load("capitulo_codigo='$capitulo_codigo'");
	$CapituloR->capitulo_nombre=$capitulo_nombre;
	$CapituloR->capitulo_activo=$capitulo_activo;
	$CapituloR->capitulo_copreq=$capitulo_copreq;
 	$CapituloR->save();
	 header("Location: ?go=capitulos");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$CapituloR->Load("capitulo_codigo='$capitulo_codigo'");
	$CapituloR->delete();
     header("Location: ?go=capitulos");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		    <input name="operacion" type="hidden" class="boton" value="Guardar" />';
	$opcionvalue="A";	
	$opcionvalue2=0;		 	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$CapituloR->Load("capitulo_codigo='$id_get'");
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			<input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$opcionvalue=$CapituloR->capitulo_activo ;	
	if ($opcionvalue == "N") { $checked='checked="checked"'; }		
	$opcionvalue2=$CapituloR->capitulo_copreq ;	
	if ($opcionvalue2 == 1) { $checked2='checked="checked"'; }		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $CapituloR->Load("capitulo_codigo='$id_get'");
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
            <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$opcionvalue=$CapituloR->capitulo_activo ;	
	if ($opcionvalue == "N") { $checked='checked="checked"'; }	
	$opcionvalue2=$CapituloR->capitulo_copreq ;	
	if ($opcionvalue2 == 1) { $checked2='checked="checked"'; }			
    $titulo="Eliminar ";
}
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <center>

             <p>'.$titulo.'Capitulo</p>
             <form name="form1" method="post" action="?go=operacionCapitulo" >
	         <table widtd="70%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="capitulo_codigo" type="hidden" value="'.$CapituloR->capitulo_codigo.'" />
			    </td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <input name="capitulo_nombre" type="text" value="'.$CapituloR->capitulo_nombre.'" class="required"/></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">No Activo</td>
	            <td widtd="50%" align="left">
				<input type="checkbox" name="capitoActivo" id="capitoActivo" '.$checked.' onchange="capitulos_activos(1);" />
				<input name="capitulo_activo" id="capitulo_activo" type="hidden" value="'.$opcionvalue.'" /></td>
	         </tr>
			 
			 <tr>
	            <td widtd="50%" align="left">No Mostrar en Presup.</td>
	            <td widtd="50%" align="left">
				<input type="checkbox" name="capituloCopreq" id="capituloCopreq" '.$checked2.' onchange="capitulos_activos(2);" />
				<input name="capitulo_copreq" id="capitulo_copreq" type="hidden" value="'.$opcionvalue2.'" /></td>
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
