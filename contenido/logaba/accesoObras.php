<?php

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


$sql="
		SELECT 
		  usuario.usuario_nombreapellido,
		  usuario.usuario_nombre		  
		FROM
		  usuario
		  INNER JOIN acceso ON (usuario.usuario_nombre = acceso.usuario_nombre)
		WHERE 
		  acceso.sistema_id = '10'";	
$result = $base->GetArray($sql);			

   //PROYECTOS CARGADOS AL USUARIO
	$sql="SELECT CONVERT(p.proyecto_codigocopre USING utf8) optionValue,
	 CONVERT(p.proyecto_nombre USING utf8) optionDisplay FROM  ".$prefijo."GESPRO.proyecto p
	  WHERE p.proyecto_codigo IN (SELECT ue.proyecto_codigo FROM 
	  ".$prefijo."LOGABA.accesobras ue WHERE ue.usuario_id='$usuario') ORDER BY p.proyecto_nombre";  
	$cargados= $base9->GetArray($sql);
	 
	 //PROYECTOS NO CARGADOS CON EL USUARIO
	 $sql="SELECT CONVERT(p.proyecto_codigocopre USING utf8) optionValue,
	  CONVERT(p.proyecto_nombre USING utf8) optionDisplay  FROM  ".$prefijo."GESPRO.proyecto p 
	  WHERE p.proyecto_codigo NOT IN (SELECT ue.proyecto_codigo FROM   
	  ".$prefijo."LOGABA.accesobras ue WHERE ue.usuario_id='$usuario') ORDER BY p.proyecto_nombre";  
	 $noCargados =$base9->GetArray($sql);


//$script_body='onload="llenarObras();"';
$contenido.='<div class="hero-unit">
             <p>Asignacion de Proyectos</p>';
$contenido.='
			<table align="center">
			<tr>
				<td>
					Usuario :
				</td>
				<td>
				<select onchange="cargarObrasUsuario(this.value)" id="usuario">
				<option value ="0">Seleccione</option>';
				
					foreach($result as $fila)
					{
						$contenido.='<option value="'.$fila['usuario_nombre'].'">'.$fila['usuario_nombreapellido'].'</option>';
					}
$contenido.='	
				</select>
				</td>
			</tr>
			</table><br><br>
			';
$contenido.='<div id="obras">
			</div>
			</div>';			
			





















?>