<?php
include("../../lib/config.php");

$solicitudRecursoID = $_POST['solicitudRecursoID'];

$sql = "SELECT
			persever_LOGOBR.solicitudRecursoVisacion.solicitudRecurso_id as solicitudID,
			persever_LOGPRE.presupuesto.presupuesto_nombre as obraNombre,
			persever_LOGPRE.partida.partida_nombre as partidaNombre,
			persever_LOGABA.recurso.recurso_nombre as recursoNombre,
			persever_LOGOBR.solicitudRecurso.solicitudRecurso_cantidad as cantidadRecurso,
			persever_LOGOBR.solicitudRecurso.solicitudRecurso_fecha as fechaRecurso,
			persever_LOGOBR.solicitudRecurso.usuario_nombre as usuarioRecurso,
			persever_LOGOBR.solicitudRecurso.solicitudRecurso_observacion as observacionRecurso,
			persever_LOGOBR.solicitudRecursoVisacion.usuario_nombre as usuarioVisacion,
			persever_LOGOBR.solicitudRecursoVisacion.solicitudRecursoVisacion_fecha as fechaVisacion,
			persever_LOGOBR.solicitudRecursoVisacion.solicitudRecursoVisacion_observacion as observacionVisacion,
			persever_LOGOBR.solicitudRecursoVisacion.tipovisacion_id as tipoVisacion
		FROM
			persever_LOGOBR.solicitudRecursoVisacion
			INNER JOIN persever_LOGOBR.solicitudRecurso ON persever_LOGOBR.solicitudRecursoVisacion.solicitudRecurso_id = persever_LOGOBR.solicitudRecurso.solicitudRecurso_id
			INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGOBR.solicitudRecurso.partida_id = persever_LOGPRE.presupuestopartida.presupuestopartida_id
			INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
			INNER JOIN persever_LOGPRE.presupuesto ON persever_LOGOBR.solicitudRecurso.obra_id = persever_LOGPRE.presupuesto.proyecto_codigo
			INNER JOIN persever_LOGABA.recurso ON persever_LOGOBR.solicitudRecurso.recurso_id = persever_LOGABA.recurso.recurso_id
		WHERE
			persever_LOGOBR.solicitudRecursoVisacion.solicitudRecurso_id = $solicitudRecursoID";

$result = $base8->GetArray($sql);

foreach ($result as $solicitud) {
	if($solicitud['tipoVisacion']==1){
		$solicitudID = $solicitud['solicitudID'];
		$obraNombre = $solicitud['obraNombre'];
		$partidaNombre = $solicitud['partidaNombre'];
		$recursoNombre = $solicitud['recursoNombre'];
		$cantidadRecurso = $solicitud['cantidadRecurso'];
		$fechaRecurso = $solicitud['fechaRecurso'];
		$usuarioRecurso = $solicitud['usuarioRecurso'];
		$observacionRecurso = $solicitud['observacionRecurso'];
	}
	if(($solicitud['tipoVisacion']==2)||$solicitud['tipoVisacion']==3){
		$usuarioVisacion = $solicitud['usuarioVisacion'];
		$fechaVisacion = $solicitud['fechaVisacion'];
		$observacionVisacion = $solicitud['observacionVisacion'];
	}
	if($solicitud['tipoVisacion']==2){
		$aprobado = "Si";
	}
	if($solicitud['tipoVisacion']==3){
		$aprobado = "No";
	}
}

$cuerpo.='	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
			<html xmlns="http://www.w3.org/1999/xhtml">
			<head>
			<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
			<title>'.$textoTitulo.'</title>
			</head>
			<body><center>
			 <div STYLE="width:500">
			 <p>El usuario '.$usuarioVisacion.' ha realizado la siguiente visacion de recurso para la obra '.$obraNombre.':</p>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 	<tr height="25">
					<td width="100%" align="center" colspan="2"><b>Solicitud</b></td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Solicitud Numero:</td>
					<td width="50%" align="center">'.$solicitudID.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Solicitado por:</td>
					<td width="50%" align="center">'.$usuarioRecurso.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Partida:</td>
					<td width="50%" align="center">'.$partidaNombre.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Recurso:</td>
					<td width="50%" align="center">'.$recursoNombre.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Cantidad salicitada:</td>
					<td width="50%" align="center">'.$cantidadRecurso.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Fecha de solicitud:</td>
					<td width="50%" align="center">'.$fechaRecurso.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Observaciones de la solicitud:</td>
					<td width="50%" align="center">'.$observacionRecurso.'</td>
				</tr>
				<tr height="25">
					<td width="100%" align="center" colspan="2"><b>Visacion</b></td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Visado por:</td>
					<td width="50%" align="center">'.$usuarioVisacion.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Fecha de visacion:</td>
					<td width="50%" align="center">'.$fechaVisacion.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Aprobado:</td>
					<td width="50%" align="center">'.$aprobado.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Observacion de la visacion:</td>
					<td width="50%" align="center">'.$observacionVisacion.'</td>
				</tr>
			</table>';
			if($aprobado=='Si'){
$cuerpo.= '	<p>Ingrese en el sistema de control de obra para incluir el material solicitado y visado.</p>';
			}
$cuerpo.= '	</body>
			</html>';
 
//echo $cuerpo;
$headers= "MIME-Version: 1.0\r\n"; 
$headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 			 
$headers.= "From: Sistema de Control de Obra  <robot@perseverancia.cl>\r\n";

$asunto = "Solicitud de recurso: ".$solicitudRecursoID." - ".$recursoNombre;

$email = "cvalenzuela@perseverancia.cl,jespinoza@perseverancia.cl,ctorrent@perseverancia.cl";

$email2 = "ysoares@perseverancia.cl";

if(mail($email,$asunto,$cuerpo,$headers)){
	$error = 0;
	$mensaje = "Se ha enviado un correo notificando la solicitud.";
}else{
	$error = 1;
	$mensaje =  "Error al enviar correo de notificación de la solicitud";
}
	
	$respuesta= array($error,$mensaje);	

    echo $json->encode($respuesta);

?>
