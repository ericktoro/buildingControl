<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');


	$sql = "SELECT DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%d-%m-%Y') AS copreqperiodo_fecha, `copreqperiodo`.copreqperiodo_id
			FROM
			  `copreqperiodo`
			WHERE
			  `copreqperiodo`.copreqperiodo_fecha >= ( SELECT
			  `proyecto_inicioobra`
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			WHERE `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto)
			ORDER BY `copreqperiodo`.copreqperiodo_id";	
	$menu_fecha = $base8->Execute($sql);	
	
	$sql = "SELECT DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%d-%m-%Y') AS copreqperiodo_fecha, `copreqperiodo`.copreqperiodo_id
        FROM `copreqperiodo` WHERE copreqperiodo_id = -1 ORDER BY `copreqperiodo`.copreqperiodo_id";
	$menu_fecha2 = $base8->Execute($sql);


//$script_body='onload="refrescarTablaObrasInfCopre()"';	

$contenido.='<div class="hero-unit">
             <p>Informe Control Presupuestario</p> 
             <center>   ';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				 <td align="right" width="15%">Fecha Hasta:</td>
	             <td align="left" width="15%">'.$menu_fecha->GetMenu('copreqperiodo_id','',true,'','','id="copreqperiodo_id" onChange="cargar_fechasCopre(this.options[this.selectedIndex].value)"').'</td>
				 <td align="right" width="15%">Fecha Desde:</td>
	             <td align="left" width="15%">'.$menu_fecha2->GetMenu('copreqperiodo_id2','',true,'','','id="copreqperiodo_id2"').'</td>
	             <td align="center" width="40%"><button type="button" name="Submit" class="btn btn-primary" onClick="refrescarTablaCopreFinal()" /><i class="icon-ok icon-white"></i> Generar</button></td>
			</tr>
			</table>			
			
			</div>
			
			
			<div id="up" style="display: none">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			 	<td align="right" width="100%"><a href="javascript:efectoDatos(); muestraIcono(1)"><img src="'.IMAGENES_DIR .'up.png" width="25px" height="25px" border="0" /></a></td>
			</tr>
			</table>
			</div>
			
			
			<div id="down" style="display: none">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			 	<td align="right" width="100%"><a href="javascript:efectoDatos(); muestraIcono(2)"><img src="'.IMAGENES_DIR .'down.png" width="25px" height="25px" border="0" /></a></td>
			</tr>
			</table>
			</div>
			
			';
	
$contenido.='<table width="1000px" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr>
			 	<td align="center" width="100%" valign="top"><div id="superiorIzq"></div></td>
			</tr>
			</table>';


?>