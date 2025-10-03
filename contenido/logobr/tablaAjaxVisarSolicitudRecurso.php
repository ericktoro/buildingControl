<?
include("../../lib/config.php");

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	$idProyecto=$_COOKIE['Obra'];
	session_start();
	
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

	$sql = "SELECT
				s.*, date_format(
					s.solicitudRecurso_fecha,
					'%d-%m-%Y'
				)AS solicitudmaterial_fechaingreso,
				p.partida_nombre,
				MAX(
					solicitudRecursoVisacion.tipovisacion_id
				)AS estado,
				persever_LOGABA.recurso.recurso_nombre
			FROM
				persever_LOGOBR.solicitudRecurso s
			INNER JOIN persever_LOGPRE.presupuestopartida pp ON(
				s.partida_id = pp.presupuestopartida_id
			)
			INNER JOIN persever_LOGPRE.partida p ON(
				pp.partida_id = p.partida_codigo
			)
			INNER JOIN solicitudRecursoVisacion ON(
				s.solicitudrecurso_id = solicitudRecursoVisacion.solicitudrecurso_id
			)
			INNER JOIN persever_LOGABA.recurso ON persever_LOGABA.recurso.recurso_id = s.recurso_id
			WHERE
				s.obra_id = $idProyecto
			GROUP BY
				s.solicitudrecurso_id
			HAVING
				estado < 3
			ORDER BY
				s.solicitudrecurso_id";

	$result = $base8->GetArray($sql);
	//echo $sql;
}
?>
	<table class="table table-bordered table-striped">
    <tr height="20">
  		<td width="10%" style="text-align: center">Nro. Solicitud</td>
        <td width="15%" style="text-align: center">Partida</td>
		<td width="11%" style="text-align: center">Recurso</td>
        <td width="5%" style="text-align: center">Cantidad</td>
		<td width="10%" style="text-align: center">Fecha de Solicitud</td>
		<td width="15%" style="text-align: center">Observaciones</td>
		<td width="10%" style="text-align: center">Solicitado por</td>
		<td width="10%" style="text-align: center"></td>
	</tr>
<?
	foreach ($result as $listadoSolicitudes) {
		if($listadoSolicitudes['estado']==1){
		?>
	<tr height="20">
  		<td width="10%" style="text-align: center"><?=$listadoSolicitudes['solicitudRecurso_id']?></td>
        <td width="15%" style="text-align: center"><?=$listadoSolicitudes['partida_nombre']?></td>
		<td width="11%" style="text-align: center"><?=$listadoSolicitudes['recurso_nombre']?></td>
        <td width="5%" style="text-align: center"><?=$listadoSolicitudes['solicitudRecurso_cantidad']?></td>
		<td width="10%" style="text-align: center"><?=$listadoSolicitudes['solicitudRecurso_fecha']?></td>
		<td width="15%" style="text-align: center"><?=$listadoSolicitudes['solicitudRecurso_observacion']?></td>
		<td width="10%" style="text-align: center"><?=$listadoSolicitudes['usuario_nombre']?></td>
		<td width="10%" style="text-align: center"><button class="btn btn-primary" type="button" name="modificar" onclick="ventana(114,<?=$listadoSolicitudes['solicitudRecurso_id'];?>,1,'<?=$_SESSION["datos_user"]["personal_usuariosistema"];?>');"><i class="icon-ok icon-white"></i> Visar</button></td>
	</tr>
	<? }
	}
?>
	</table>