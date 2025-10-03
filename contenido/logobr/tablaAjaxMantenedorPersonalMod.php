<?
include("../../lib/config.php");

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

$codigoPersonal=$_REQUEST['codigoPersonal'];
$pagina=$_REQUEST['pagina'];
$opcion=$_REQUEST['opcion'];

if($opcion == 1){
	
	 $sql=" SELECT 
			  personal.personal_codigo,
			  personal.personal_rut,
			  personal.personal_dv,
			  personal.personal_nombres,
			  personal.personal_apaterno,
			  personal.personal_amaterno,
			  personal.personal_fnacimiento,
			  personal.personal_direccion,
			  personal.comuna_codigo,
			  personal.nacionalidad_codigo
			FROM
			  personal
			WHERE
			  personal.personal_codigo = $codigoPersonal ";
      $dato  = $base3->GetRow($sql);
	  
	  $sql="SELECT comuna_nombre FROM comuna WHERE comuna_codigo = ".$dato['comuna_codigo']."";
      $comuna_nombre = $base6->GetOne($sql);
	  
	  $sql="SELECT nacionalidad_nombre FROM nacionalidad WHERE nacionalidad_codigo = ".$dato['nacionalidad_codigo']."";
      $nacionalidad_nombre = $base3->GetOne($sql);
}

	$sql = "SELECT comuna_nombre, comuna_codigo 
		    FROM comuna ORDER BY comuna_nombre";
	$menu_comuna = $base6->Execute($sql);
	
	$sql = "SELECT nacionalidad_nombre, nacionalidad_codigo 
		    FROM nacionalidad ORDER BY nacionalidad_nombre";
	$menu_nacionalidad = $base3->Execute($sql);

$contenido.='

  
<br><br>
<center>
<table width="50%" align="center">
	<tr>
		<td>Rut</td>
		<td><input type="text" id="rut" value ="'.$dato['personal_rut'].'" Placeholder="Sin Puntos" onBlur="buscarPersonal(this.value)"> - <input type="text" id="rutdv" value ="'.$dato['personal_dv'].'" class="input-mini"></td>
	</tr>
	<tr>
		<td>Nombres</td>
		<td><input type="text" id="nombres" value ="'.$dato['personal_nombres'].'"></td>
	</tr>
	<tr>
		<td>Apellido Paterno</td>
		<td><input type="text" id="apaterno" value ="'.$dato['personal_apaterno'].'"></td>
	</tr>
	<tr>
		<td>Apellido Materno</td>
		<td><input type="text" id="amaterno" value ="'.$dato['personal_amaterno'].'"></td>
	</tr>
	<tr>
		<td>Fecha Nacimiento</td>
		<td><input type="text" id="fnacimiento" value ="'.$dato['personal_fnacimiento'].'" placeholder="'.date('Y-m-d').'"> Formato: Ano-mes-dia</td>
	</tr>
	<tr>
		<td>Direccion</td>
		<td><input type="text" id="direccion" value ="'.$dato['personal_direccion'].'"></td>
	</tr>
	<tr>
		<td>Comuna</td>
		<td>'.$menu_comuna->GetMenu('comuna',$comuna_nombre,true,'','','id="comuna"').'</td>
	</tr>
	<tr>
		<td>Nacionalidad</td>
		<td>'.$menu_nacionalidad->GetMenu('nacionalidad',$nacionalidad_nombre,true,'','','id="nacionalidad"').'</td>
	</tr>
	<tr height="35">
		<td align="center" colspan="2"><button class="btn btn-primary" type="button" onclick="modificarDetallePersonal('.$codigoPersonal.','.$pagina.','.$opcion.')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
	</tr>
</table>
</center>
';

print $contenido;


}
?>