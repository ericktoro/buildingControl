<?php

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//creacion objeto active record
//$base4->debug=true;
class Presupuestos extends ADOdb_Active_Record{}
$PresupuestoR = new Presupuestos($prefijo.'LOGPRE.presupuestobase');


///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="eliminar"){
	$PresupuestoR->Load("presupuestobase_id='$id_get'");	
	$titulo="Eliminacion de ";
	$opcionvalue=$PresupuestoR->presupuestobase_activo;	
	if ($opcionvalue == "N") { $opcionvalue='No Activo'; }
	else { $opcionvalue='Activo'; }
}

$sql = "SELECT capitulo_nombre, capitulo_codigo FROM capitulo ORDER BY capitulo_nombre";
		$menu_capitulo = $base4->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT capitulo_nombre FROM capitulo WHERE capitulo_codigo = ".$PresupuestoR->capitulo_codigo;		
		$nombreCapitulo=$base4->GetOne($sql);		}
		
$sql = "SELECT umedida_nombre, umedida_id FROM umedida ORDER BY umedida_nombre";
		$menu_unidadMedida = $base2->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT umedida_nombre FROM umedida WHERE umedida_id = ".$PresupuestoR->umedida_codigo;		
		$nombreUnidadMedida=$base2->GetOne($sql);		}		

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<center>
             <div STYLE="width:80%">
             <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr>
			 <td with="50%" valign="top">
             <fieldset>
             <legend>'.$titulo.'Partida</legend>
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
			 <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="presupuestobase_id" id="presupuestobase_id" type="hidden"  value="'.$PresupuestoR->presupuestobase_id.'" />
			    </td>
	         </tr>
			 <tr height="25">
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    '.$PresupuestoR->presupuestobase_nombre.'</td>
	         </tr>
	         <tr height="25">
	            <td widtd="50%" align="left">Descripcion *</td>
	            <td widtd="50%" align="left">
			    '.$PresupuestoR->presupuestobase_descripcion.'</td>
	         </tr>
 			 <tr height="25">
	            <td widtd="50%" align="left">Estado</td>
	            <td widtd="50%" align="left">
				'.$opcionvalue.'</td>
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
				<a href="#" onclick="effectSlide(); return false;">Activar Botones</a>
				<div id="toggle_appear" style="background:'.$color10.'; display:none;">
 				 	<div>
						 <input type="button" value="Eliminar" id="guarda" class="boton" onClick="eliminarPresupuesto('.$id_get.');" />
	           			 <input type="button" name="Submit2" class="boton" value="Salir" onClick="javascript:history.go(-1);" />
	            		 <input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/>
					</div>
				</div>
				</td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	         </fieldset>
			 </td>
			 <td width="50%" valign="top">';
			 
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$id_get')" ;
	 $results= $base2->GetArray($sql);
	 
$contenido.='<fieldset>
			 <legend>Partidas Presupuesto</legend>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr bgcolor="#C1DAD7" height="25">
					<td width="10%" align="center">N</td>
					<td width="65%" align="center">Nombre</td>
					<td width="20%" align="center">U.M</td>
			 </tr>';   
     foreach($results AS $result)
     {	 

$contenido.='  <tr>
				   <td align="center">'.$result['partida_codigo'].'</td>
				   <td align="left">'.$result['partida_nombre'].'</td>
				   <td align="center">'.$result['umedida_corto'].'</td>
			   </tr>';	
     }

$contenido.=' </table>	
			  </fieldset>';
						
						
$contenido.='</td>
			 </tr>
			 </table>
	         </div>';

?>
