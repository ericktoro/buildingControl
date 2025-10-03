<?PHP


$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$sql="SELECT acceso.*, sistema.sistema_nombre, sistema.sistema_ruta FROM acceso JOIN sistema ON acceso.sistema_id = sistema.sistema_id WHERE usuario_nombre = '$nombreUsuario'";
$sistemas2= $base->GetArray($sql);


$sistemas=' <fieldset>
             	<legend>Sistemas</legend>
				<div id="caja_obras">
				<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">';
			foreach($sistemas2 AS $result)
     		{	 
$sistemas.='		 <tr height="25px">	
                        <td align="left">- <a href="'.$result['sistema_ruta'].'">'.$result['sistema_nombre'].'</a></td>		
			         </tr>';
			}	 
		
$sistemas.='   </table>
			   </div>
			   </fieldset>';
			

?>





