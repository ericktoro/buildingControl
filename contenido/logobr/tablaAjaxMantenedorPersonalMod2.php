<?
include("../../lib/config.php");

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	$idProyecto=$_COOKIE['Obra'];

	$codigoPersonal=$_REQUEST['codigoPersonal'];
	$pagina=$_REQUEST['pagina'];
	$opcion=$_REQUEST['opcion'];
	$ingresoCodigo=$_REQUEST['ingresoCodigo'];

if($opcion == 1){
	
	 $sql=" SELECT 
			  ingresosalida.ingresosalida_codigo,
			  ingresosalida.ingresosalida_numcontrato,
			  ingresosalida.personal_codigo,
			  ingresosalida.proyecto_codigo,
			  ingresosalida.cargos_codigo,
			  ingresosalida.ingresosalida_fingreso,
			  ingresosalida.ingresosalida_fegreso,
			  ingresosalida.usuario_codigo,
			  ingresosalida.ingresosalida_fdigitacion
			FROM
			  ingresosalida
			WHERE
			  ingresosalida.personal_codigo = $codigoPersonal AND 
			  ingresosalida.ingresosalida_codigo = $ingresoCodigo";
      $dato  = $base3->GetRow($sql);
	  
	  
	  $sql="SELECT cargos_nombre FROM cargos WHERE cargos_codigo = ".$dato['cargos_codigo']."";
      $cargos_nombre = $base3->GetOne($sql);
}

	
	$sql = "SELECT cargos_nombre, cargos_codigo 
		    FROM cargos ORDER BY cargos_nombre";
	$menu_cargos = $base3->Execute($sql);

$contenido.='

  
<br><br>
<center>
<table width="50%" align="center">

	<tr>
		<td>Numero de Contrato</td>
		<td><input type="text" id="numcontrato" value ="'.$dato['ingresosalida_numcontrato'].'"></td>
	</tr>
	<tr>
		<td>Fecha de Ingreso</td>
		<td><input type="text" id="fingreso" value ="'.$dato['ingresosalida_fingreso'].'" placeholder="'.date('Y-m-d').'"> Formato: Ano-mes-dia</td>
	</tr>
	<tr>
		<td>Fecha de Salida</td>
		<td><input type="text" id="fsalida" value ="'.$dato['ingresosalida_fegreso'].'" placeholder="'.date('Y-m-d').'"> Formato: Ano-mes-dia</td>
	</tr>
	<tr>
		<td>Cargo</td>
		<td>'.$menu_cargos->GetMenu('cargo',$cargos_nombre,true,'','','id="cargo"').'</td>
	</tr>
	<tr height="35">
		<td align="center" colspan="2"><button class="btn btn-primary" type="button" onclick="modificarDetallePersonal2('.$codigoPersonal.','.$pagina.','.$opcion.','.$idProyecto.','.$ingresoCodigo.')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
	</tr>
</table>
</center>
';

print $contenido;


}
?>