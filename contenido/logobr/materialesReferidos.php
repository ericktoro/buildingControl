<?php
//$base4->debug=true;

$id_get=$_GET['id_get'];
$idPresupuestoRecurso=$_GET['idPresupuestoRecurso'];
$raiz=$_GET['raiz'];
$obra=$_GET['obra'];
$usuario=$_SESSION["datos_user"]["personal_usuariosistema"];


$sql="SELECT recurso_idpadre FROM recurso WHERE recurso_id = '$id_get'";
$idPadre=$base2->GetOne($sql);

$sql="SELECT recurso_id, recurso_nombre FROM recurso WHERE recurso_idpadre = '$idPadre'";
$results=$base2->GetArray($sql);


//$script_body='onload="fechaCargar(); refrescarTablaFechasObra('.$id_get.'); refrescarTablaFechaObra2('.$id_get.')"';
$contenido='<fieldset>
			<legend>Fechas de Solicitud de Material</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">';
foreach ($results as $result){			
$contenido.='<tr height="25">
	  			<td width="100%" align="left"><a href="#" onclick="asignarReferido('.$result['recurso_id'].','.$idPresupuestoRecurso.','.$raiz.','.$obra.',\''.$usuario.'\');">'.$result['recurso_nombre'].'</a></td>
			</tr>';
		}	
$contenido.='</table>
			</fieldset>';

















?>
