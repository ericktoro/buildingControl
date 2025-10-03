<?php

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];
$fecha=date('Ymd');

//creacion objeto active record
//$base4->debug=true;

///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $titulo="Ingreso de ";
	$valors="";
	$boton='<button class="btn btn-primary" id="guarda" type="button" onClick="IngresoPresupuestoCompleto();"><i class="icon-ok icon-white"></i> Guardar</button>';
}
if ($opcion=="modificar"){
	$sql = "SELECT * FROM presupuesto WHERE presupuesto_id='$id_get'";
	$resultados=$base4->GetRow($sql);	
	$titulo="Modificacion de ";
	$valors=$id_get;
	$boton='<button class="btn btn-primary" id="guarda" type="button" onClick="ModificaPresupuestoCompleto('.$id_get.');"><i class="icon-ok icon-white"></i> Modificar</button>';
}	
if ($opcion=="eliminar"){
	$sql = "SELECT * FROM presupuesto WHERE presupuesto_id='$id_get'";
	$resultados=$base4->GetRow($sql);	
	$titulo="Eliminacion de ";
	$valors=$id_get;
	$disabled='disabled="disabled"';
	$boton='<button class="btn btn-primary" id="guarda" type="button" onClick="EliminaPresupuestoCompleto('.$id_get.');"><i class="icon-ok icon-white"></i> Eliminar</button>';
}

$sql = "SELECT proyecto_nombre, proyecto_codigo FROM proyecto WHERE proyecto_estado = 1 ORDER BY proyecto_nombre";
		$menu_proyectos = $base6->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT proyecto_nombre FROM proyecto WHERE proyecto_codigo = ".$resultados['proyecto_codigo'];		
		$nombreProyecto=$base6->GetOne($sql);		}
				
$sql = "SELECT CONCAT(presupuesto_nombre,' - ',presupuesto_version), presupuesto_id FROM presupuesto ORDER BY presupuesto_nombre";
		$menu_presupuestos = $base4->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT presupuesto_nombre FROM presupuesto WHERE presupuesto_id = ".$resultados['presupuestobase_id'];		
		$nombrePresupuestoBase=$base4->GetOne($sql);		}				
$pagina="";
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////
if($opcion!="nuevo"){ $script_body='onload="refrescarTablaCapitulos('.$id_get.',\''.$pagina.'\',\''.$opcion.'\')"'; }
$contenido.='<center>
             <div class="hero-unit">
             <div STYLE="width:100%">
             <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr>
			 <td width="20%" valign="top" rowspan="2">

             <p>'.$titulo.'Presupuesto</p>
	         <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td width="30%" align="left"></td>
	            <td width="70%" align="left">
				<input name="presupuestobase_id" type="hidden"  value="'.$id_get.'" />
				<input name="presupuesto_fecha" id="presupuesto_fecha" type="hidden"  value="'.$fecha.'" />
				<input name="presupuesto_id" id="presupuesto_id" type="hidden" value="'.$valors.'" />
				<input name="capitulo_id" id="capitulo_id" type="hidden" />
			    </td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">Proyecto *</td>
	            <td width="50%" align="left">
			    '.$menu_proyectos->GetMenu('proyecto_codigo',$nombreProyecto,true,'','','id="proyecto_codigo" $disabled').'</td>
	         </tr>';
if ($opcion=="nuevo"){			 
$contenido.='<tr>
	            <td width="50%" align="left">Presupuesto Base </td>
	            <td width="50%" align="left">
			    '.$menu_presupuestos->GetMenu('presupuestobase_ids',$nombrePresupuestoBase,true,'','','id="presupuestobase_ids"').'</td>
	         </tr>'; }			 
$contenido.='
	         <tr>
	            <td width="50%" align="left">Nombre Presupuesto*</td>
	            <td width="50%" align="left">
			    <input name="presupuesto_nombre" id="presupuesto_nombre" '.$disabled.' type="text" value="'.$resultados['presupuesto_nombre'].'" /></td>
	         </tr>
			 <tr>
	            <td width="50%" align="left">UF *</td>
	            <td width="50%" align="left">
			    <input name="presupuesto_uf" id="presupuesto_uf" '.$disabled.' type="text" value="'.$resultados['presupuesto_uf'].'" /></td>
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

    					'.$boton.'
	            		<button class="btn btn-primary" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
	            		<input name="opcionValidaRecurso" id="opcionValidaRecurso" type="hidden"/>

				</td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	        
			 </td>
			 <td width="40%" valign="top"><div id="tablaCapitulos" class="div_ajax3"></div></td>
			 <td width="40%" valign="top"><div id="tablaPartidasPresu" class="div_ajax3"></div></td>
			 </tr>			 
			 <tr>
			 	<td width="100%" valign="top" colspan="2"><div id="tablaRecursosPresu" class="div_ajax3"></td>
			 </tr>
			 </table>
	         </div>
	         </div>';
  
?>
