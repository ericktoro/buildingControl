<?php
include("../../lib/config.php");

$solicitudRecursoID = $_POST['solicitudRecursoID'];
/*
$sql = "select * from solicitudrecursopresupuesto where solicitudRecursoPresupuesto_id = $solicitudRecursoID";
$result = $base8->GetRow($sql);
*/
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


foreach ($result as $listadoSolicitudes) {
	if($listadoSolicitudes['tipoVisacion']==1){
		$solicitudID = $listadoSolicitudes['solicitudID'];
		$cantidadSolicitud = $listadoSolicitudes['cantidadRecurso'];
		$partidaNombre = $listadoSolicitudes['partidaNombre'];
		$recursoNombre = $listadoSolicitudes['recursoNombre'];
		$obraNombre = $listadoSolicitudes['obraNombre'];
		$fechaSolicitud1 = $listadoSolicitudes['fechaRecurso'];
		$usuarioSolicitud1 = $listadoSolicitudes['usuarioRecurso'];
		$observacionSolicitud1 = $listadoSolicitudes['observacionRecurso'];
		$obraid = $listadoSolicitudes['obraid'];
	}
}

foreach ($result as $listadoSolicitudes2) {
	if(($listadoSolicitudes2['tipoVisacion']==2)||($listadoSolicitudes2['tipoVisacion']==3)){
		$fechaVisacion2 = $listadoSolicitudes2['fechaVisacion'];
		$usuarioVisacion2 = $listadoSolicitudes2['usuarioVisacion'];
		$observacionVisacion2 = $listadoSolicitudes2['observacionVisacion'];
	}
	if($listadoSolicitudes2['tipoVisacion']==2){
		$aprobado2 = 'Si';
	}
	if($listadoSolicitudes2['tipoVisacion']==3){
		$aprobado2 = 'No';
	}
}

foreach ($result as $listadoSolicitudes3) {
	if(($listadoSolicitudes3['tipoVisacion']==4)||($listadoSolicitudes3['tipoVisacion']==5)){
		$fechaVisacion3 = $listadoSolicitudes3['fechaVisacion'];
		$usuarioVisacion3 = $listadoSolicitudes3['usuarioVisacion'];
		$observacionVisacion3 = $listadoSolicitudes3['observacionVisacion'];
	}
	if($listadoSolicitudes3['tipoVisacion']==4){
		$aprobado3 = 'Si';
	}
	if($listadoSolicitudes3['tipoVisacion']==5){
		$aprobado3 = 'Si';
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
			 <p>El usuario '.$usuarioVisacion3.' ha realizado la siguiente visacion de recurso para la obra '.$obraNombre.':</p>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
				<tr height="25">
					<td width="50%" align="center">Solicitud Numero:</td>
					<td width="50%" align="center">'.$solicitudID.'</td>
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
					<td width="50%" align="center">Cantidad:</td>
					<td width="50%" align="center">'.$cantidadSolicitud.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Solicitado por:</td>
					<td width="50%" align="center">'.$usuarioSolicitud1.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Fecha de solicitud:</td>
					<td width="50%" align="center">'.$fechaSolicitud1.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Observaciones:</td>
					<td width="50%" align="center">'.$observacionSolicitud1.'</td>
				</tr>
				<tr height="50">
					<td width="100%" align="center" colspan="2">Visacion del Gerente de Construccion:</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Visado por:</td>
					<td width="50%" align="center">'.$usuarioVisacion2.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Fecha de visacion:</td>
					<td width="50%" align="center">'.$fechaVisacion2.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Aprobado:</td>
					<td width="50%" align="center">'.$aprobado2.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Observaciones:</td>
					<td width="50%" align="center">'.$observacionVisacion2.'</td>
				</tr>
				<tr height="50">
					<td width="100%" align="center" colspan="2">Visacion de Presupuesto:</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Visado por:</td>
					<td width="50%" align="center">'.$usuarioVisacion3.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Fecha de visacion:</td>
					<td width="50%" align="center">'.$fechaVisacion3.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Aprobado:</td>
					<td width="50%" align="center">'.$aprobado3.'</td>
				</tr>
				<tr height="25">
					<td width="50%" align="center">Observaciones:</td>
					<td width="50%" align="center">'.$observacionVisacion3.'</td>
				</tr>
			</table>';
$cuerpo.= '
			</body>
			</html>';
 

$headers= "MIME-Version: 1.0\r\n"; 
$headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 			 
$headers.= "From: Sistema de Control de Obra  <robot@perseverancia.cl>\r\n";

$asunto = "Solicitud de recurso: ".$solicitudRecursoID." - ".$recursoNombre;


$sql = "select * from proyecto where proyecto_codigo = $obraid";
$result3 = $base6->GetRow($sql);

$usuarioGerente = $result3['proyecto_gerente'];

$sql = "select * from usuario where usuario_nombre = '$usuarioGerente'";
$result4 = $base->GetRow($sql);

$emailGerente = $result4['usuario_correo'];

$email = "cvalenzuela@perseverancia.cl,ctorrent@perseverancia.cl,jespinoza@perseverancia.cl,".$emailGerente;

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