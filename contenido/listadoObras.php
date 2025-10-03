<?php
//$base4->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


	$sql="SELECT 
		  ".$prefijo."GESPRO.proyecto.proyecto_codigo,
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre
		FROM
		  ".$prefijo."GESPRO.proyecto
		  INNER JOIN accesobras ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = accesobras.proyecto_codigo)
		
		WHERE
		  accesobras.usuario_id = '$nombreUsuario' 
		ORDER BY
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre";
$resultsx=$base2->GetArray($sql);

$obras_listado.='<fieldset>
             	 <legend>Proyectos</legend>
				 <div class="well well-small">
				 <table width="97%" cellpadding="0" cellspacing="0">
				 ';
												
			foreach($resultsx AS $resultx)
			{									
												
$obras_listado.='<tr>
                   <td align="left" >
                     - <a href="?go='.$go.'" onClick="IntroducirCookie('.$resultx['proyecto_codigo'].')">'.$resultx['proyecto_nombre'].'</a>
		
				   </td>
			  	 </tr>';

}

$obras_listado .='  
					</table></div></fieldset>';	


?>