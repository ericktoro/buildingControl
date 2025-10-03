<?php 

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$sql = "SELECT 
		  proyecto.proyecto_nombre,
		  proyecto.proyecto_codigo
		FROM
		  ".$prefijo."LOGABA.accesobras
		  INNER JOIN proyecto ON (".$prefijo."LOGABA.accesobras.proyecto_codigo = proyecto.proyecto_codigo)
		WHERE
		  ".$prefijo."LOGABA.accesobras.usuario_id = '$nombreUsuario'
		GROUP BY
		  proyecto.proyecto_codigo
		ORDER BY
		  proyecto_nombre";
		$menu_proyectos = $base6->Execute($sql);
		
$sql = "SELECT presupuesto_version, presupuesto_version FROM presupuesto WHERE presupuesto_id =-1 ";
		$menu_version = $base4->Execute($sql); 

$contenido='
			<div class="hero-unit">
			<p>Reportes Presupuesto</p>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
				<tr height="25">
						<td width="100%" align="center" colspan="7">'.$menu_proyectos->GetMenu('proyecto_codigo',$nombreProyecto,'0:Seleccione Proyecto','','','id="proyecto_codigo" OnChange="cargar_versiones(this.options[this.selectedIndex].value)"').'
																	'.$menu_version->GetMenu('version',$nombreCiudad,false,'','','id="version"').'</td>
				</tr>
			    <tr height="25" >
				  		<td align="center" ><button class="btn btn-primary" type="button" onclick="refrescarTablaReportes(1)"><i class="icon-list-alt icon-white"></i> Informe</button></td>
				  		<td align="center" ><button class="btn btn-primary" type="button" onclick="refrescarTablaReportes(2)">Desglosado</button></td>
						<td align="center" ><button class="btn btn-primary" type="button" onclick="refrescarTablaReportes(3)">Detallado</button></td>
						<td align="center" ><button class="btn btn-primary" type="button" onclick="refrescarTablaReportes(4)">Listado Insumos</button></td>
						<td align="center" ><button class="btn btn-primary" type="button" onclick="refrescarTablaReportes(5)">Insumos por Partidas</button></td>
						<td align="center" ><button class="btn btn-primary" type="button" onclick="refrescarTablaReportes(6)">Incidencia de Partidas</button></td>
						<td align="center" ><button class="btn btn-primary" type="button" onclick="refrescarTablaReportes(7)">Incidencia de Insumos</button></td>
				</tr>
				</table>
				<div id="tablaReportes"></div>
			</div>';



?>