<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');


	$sql = "SELECT DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%d-%m-%Y') AS copreqperiodo_fecha, `copreqperiodo`.copreqperiodo_id
        FROM `copreqperiodo` ORDER BY `copreqperiodo`.copreqperiodo_id";
	$menu_fecha = $base8->Execute($sql);	
	
	
	$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_codigo = '$idProyecto' AND proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
	$UsuarioProy=$base6->GetOne($sql);
	//print 'user'.$UsuarioProy;
$script_body='onload="refrescarTablaObrasInfCopre()"';	

$contenido.='<fieldset>
			<legend>Informe Copre</legend>';



$contenido.='<form id="form" action="reporteCopreqPDF.php" method="post" >
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			 <td align="left">Fecha:</td>
             <td align="left">'.$menu_fecha->GetMenu('copreqperiodo_id',$x,true,'','','id="copreqperiodo_id"').'</td>
			 <td><input type="submit" name="Submit" value="Generar" /></td>
			</tr>
			</form>
			<table width="100%" id="theTable" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse colstyle-alt paginate-15 max-pages-7" >';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="33%"></td>
				<td align="center" width="33%">
				<a href="#" onclick="efectoObra(); return false;">Mostrar Obras</a>
				<div id="div_obras" style="background:#00A8E6; display:none;">
 				 	<div id="obras"></div>
 				</div>	
				</td>
				<td width="33%"></td>
			</tr>
			</table>';



 $contenido.='</fieldset>';
?>