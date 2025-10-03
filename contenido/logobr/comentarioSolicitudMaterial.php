<?PHP
//$base8->debug=true;

$id_get=$_GET['id_get'];

$sql="  SELECT 
		  `solicitudmaterialvisacion`.solicitudmaterialvisacion_comentario
		FROM
		  `solicitudmaterialvisacion`
		WHERE
		  `solicitudmaterialvisacion`.tipovisacion_id = 1 AND 
		  `solicitudmaterialvisacion`.solicitudmaterial_id = $id_get";
$resultado=$base8->GetOne($sql);		  
		
$contenido.='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr height="25">
				  <td width="100%" align="center" ><textarea rows="2" cols="48" id="comentario">'.$resultado.'</textarea></td>
				</tr> 
				<tr height="25">
				  <td width="100%" align="center" ><button class="btn btn-primary" type="button" id="modificar" onclick="modificarComentarioSolicitud('.$id_get.')"><i class="icon-ok icon-white"></i> Modificar</button></td>
				</tr> 
			</table>
			</fieldset>';

?>