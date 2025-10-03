<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');


			  
	$sql = "SELECT  DISTINCT(DATE_FORMAT(copreqperiodo.copreqperiodo_fecha, '%m-%Y' )) as copreqperiodo_fecha,
			 	    DATE_FORMAT(copreqperiodo.copreqperiodo_fecha, '%m-%Y' ) as copreqperiodo_fecha2
			FROM
			  `copreqperiodo`
			WHERE
			  `copreqperiodo`.copreqperiodo_fecha >= ( SELECT
			  `proyecto_inicioobra`
			FROM
			  `GESPRO`.`proyecto`
			WHERE `GESPRO`.`proyecto`.proyecto_codigo = $idProyecto)
			ORDER BY `copreqperiodo`.copreqperiodo_id";			  
   // print $sql;
	$menu_fecha = $base8->Execute($sql);	


$contenido.='<fieldset>
			<legend>Examinador Mano de Obra Personal Superior</legend>';

$contenido.='<table width="100%" id="demo" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				 <td align="right" width="50%">Periodo Copre:</td>
	             <td align="left" width="50%">'.$menu_fecha->GetMenu('copreqperiodo_id','',false,'','','id="copreqperiodo_id" title="Periodo a Examinar, el periodo se compone entre el 21 del mes anterior y el 20 del periodo seleccionado"').'</td>
			</tr>
			<tr height="25">	 
				 <td align="center" width="100%" colspan="2"><input type="button" name="Submit" class="boton" value="Aceptar" onClick="refrescarTablaExaminadorManoObraPersonalSup()" title="Presione para Examinar Mano de Obra Personal Superior" /></td>
			</tr>
			<tr height="25">	 
				 <td align="center" width="100%" colspan="2"><div id="detalle"></div></td>
			</tr>
			</table>			
			
			</fieldset>';






?>
