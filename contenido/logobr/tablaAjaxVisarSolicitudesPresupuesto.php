<?
include("../../lib/config.php");

$idProyecto=$_COOKIE['Obra'];
$usuarioPresupuesto = $_SESSION["datos_user"]["personal_usuariosistema"];

$sql = "SELECT
			s.solicitudRecurso_id AS solicitudID,
			s.usuario_nombre AS solicitudUsuario,
			date_format(
				s.solicitudRecurso_fecha,
				'%d-%m-%Y'
			)AS solicitudFecha,
			s.solicitudRecurso_cantidad AS solicitudCantidad,
			s.solicitudRecurso_observacion AS solicitudObservacion,
			p.partida_nombre AS solicitudPartida,
			MAX(sv.tipovisacion_id)AS estado,
			persever_LOGABA.recurso.recurso_nombre AS solicitudRecurso,
			sv.solicitudRecursoVisacion_fecha AS visacionFecha,
			sv.usuario_nombre AS visacionUsuario,
			sv.solicitudRecursoVisacion_observacion AS visacionObservacion
		FROM
			persever_LOGOBR.solicitudRecurso s
		INNER JOIN persever_LOGPRE.presupuestopartida pp ON(s.partida_id = pp.presupuestopartida_id)
		INNER JOIN persever_LOGPRE.partida p ON(pp.partida_id = p.partida_codigo)
		INNER JOIN solicitudRecursoVisacion sv ON(s.solicitudRecurso_id = sv.solicitudrecurso_id)
		INNER JOIN persever_LOGABA.recurso ON persever_LOGABA.recurso.recurso_id = s.recurso_id
		WHERE
			s.obra_id = $idProyecto
		GROUP BY
			s.solicitudRecurso_id
		HAVING
			estado < 3
		ORDER BY
			s.solicitudRecurso_id";

$result = $base8->GetArray($sql);


?>

<table class="table table-bordered table-striped">
    <tr height="20">
  		<td width="6%" style="text-align: center">Nro. Solicitud</td>
        <td width="13%" style="text-align: center">Partida</td>
		<td width="11%" style="text-align: center">Recurso</td>
        <td width="5%" style="text-align: center">Cantidad</td>
		<!--<td width="9%" style="text-align: center">Fecha de Solicitud</td>
		<td width="15%" style="text-align: center">Observaciones de Solicitud</td>
		<td width="10%" style="text-align: center">Solicitado por</td>-->
		<td width="10%" style="text-align: center">Fecha de Visación</td>
		<td width="15%" style="text-align: center">Observaciones de Visación</td>
		<td width="10%" style="text-align: center">Visado por</td>
		<td width="10%" style="text-align: center"></td>
	</tr>
	<?foreach ($result as $listadoSolicitudes) {?>
	
	<tr height="20">
  		<td width="6%" style="text-align: center"><?=$listadoSolicitudes['solicitudID']?></td>
        <td width="13%" style="text-align: center"><?=$listadoSolicitudes['solicitudPartida']?></td>
		<td width="11%" style="text-align: center"><?=$listadoSolicitudes['solicitudRecurso']?></td>
        <td width="5%" style="text-align: center"><?=$listadoSolicitudes['solicitudCantidad']?></td>
		<!--<td width="9%" style="text-align: center"><?=$listadoSolicitudes['solicitudFecha']?></td>
		<td width="15%" style="text-align: center"><?=$listadoSolicitudes['solicitudObservacion']?></td>
		<td width="10%" style="text-align: center"><?=$listadoSolicitudes['solicitudUsuario']?></td>-->
		<td width="10%" style="text-align: center"><?=$listadoSolicitudes['visacionFecha']?></td>
		<td width="15%" style="text-align: center"><?=$listadoSolicitudes['visacionObservacion']?></td>
		<td width="10%" style="text-align: center"><?=$listadoSolicitudes['visacionUsuario']?></td>
		
		<td width="10%" style="text-align: center"><button class="btn btn-primary" type="button" name="modificar" onclick="ventana(115,<?=$listadoSolicitudes['solicitudID'];?>,1);"><i class="icon-ok icon-white"></i> Visar</button></td>
	</tr>
	<?}?>

</table>
