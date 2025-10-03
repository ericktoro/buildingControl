<?php

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$partida_codigo=$_POST['partida_codigo'];
$partida_nombre = $_POST["partida_nombre"];
$umedida_codigo = $_POST["umedida_codigo"];
$partida_descripcion = $_POST["partida_descripcion"];

//creacion objeto active record
//$base4->debug=true;
class Partidas extends ADOdb_Active_Record{}
$PartidaR = new Partidas($prefijo.'LOGPRE.partida');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$PartidaR->partida_codigo=$partida_codigo;
	$PartidaR->partida_nombre=$partida_nombre;	
	$PartidaR->umedida_codigo=$umedida_codigo;
	$PartidaR->partida_descripcion=$partida_descripcion;	
 	$PartidaR->save();
     header("Location: ?go=partidas");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$PartidaR->Load("partida_codigo='$partida_codigo'");
	$PartidaR->partida_codigo=$partida_codigo;
	$PartidaR->partida_nombre=$partida_nombre;	
	$PartidaR->umedida_codigo=$umedida_codigo;
	$PartidaR->partida_descripcion=$partida_descripcion;
 	$PartidaR->save();
	 header("Location: ?go=partidas");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$PartidaR->Load("partida_codigo='$partida_codigo'");
	$PartidaR->delete();
     header("Location: ?go=partidas");
}
///////////////////////////////////// Opciones ////////////////////////////////////

if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		    <input name="operacion" type="hidden" class="boton" value="Guardar" />';
	$disabled='';		 	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$PartidaR->Load("partida_codigo='$id_get'");
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			<input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='';
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $PartidaR->Load("partida_codigo='$id_get'");
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
            <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}

$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedida = $base2->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT umedida_nombre FROM umedida WHERE umedida_id = ".$PartidaR->umedida_codigo;		
		$nombreUnidadMedida=$base2->GetOne($sql);		}		

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <center>

             <p>'.$titulo.'Partida</p>
             <form id="validacion" name="form1" method="post" action="?go=operacionPartida">
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="partida_codigo" type="hidden"  value="'.$id_get.'" />
			    </td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <input name="partida_nombre" id="partida_nombre" '.$disabled.' type="text"  value="'.$PartidaR->partida_nombre.'" onBlur="validarDias(this.value)" class="required"/></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Unidad de Medida *</td>
	            <td widtd="50%" align="left">
			    '.$menu_unidadMedida->GetMenu('umedida_codigo',$nombreUnidadMedida,true,'','','id="umedida_codigo" class="validate-selection" '.$disabled.' ').'</td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Descripcion *</td>
	            <td widtd="50%" align="left">
			    <textarea name="partida_descripcion" id="partida_descripcion" class="required" '.$disabled.'>'.$PartidaR->partida_descripcion.'</textarea></td>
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
	            		<input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/> 
				</td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	         </form>	        
	         </div>';
 
?>
