<?
include("../../lib/config.php");

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

$codigoCargo=$_REQUEST['codigoCargo'];
$pagina=$_REQUEST['pagina'];
$opcion=$_REQUEST['opcion'];

if($opcion == 1){
	 $sql=" SELECT 
			  cargos.cargos_sueldobase,
			  cargos.cargos_nombre,
			  cargos.cargos_codigo
			FROM
			  cargos
			WHERE
			  cargos.cargos_codigo = $codigoCargo ";
      $dato  = $base3->GetRow($sql);

}

$contenido='
  
<br><br>
<center>
<table width="50%" align="center">
	<tr>
		<td>Cargo</td>
		<td><input type="text" id="cargoNombre" value ="'.$dato['cargos_nombre'].'"></td>
	</tr>
	<tr>
		<td>Sueldo Base</td>
		<td><input type="text" id="cargoSueldo" value ="'.$dato['cargos_sueldobase'].'"></td>
	</tr>
	<tr height="35">
		<td align="center" colspan="2"><button class="btn btn-primary" type="button" onclick="modificarDetalleCargo('.$codigoCargo.','.$pagina.','.$opcion.')"><i class="icon-ok icon-white"></i> Modificar</button></td>
	</tr>
</table>
</center>
';

print $contenido;


}
?>