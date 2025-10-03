<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	 session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
     $idProyecto=$_COOKIE['Obra'];
	 $sql="SELECT 
			  turno.turno_nombre,
			  LOGPRE.partida.partida_nombre,
			  remuneracion.personal.personal_nombre,
			  remuneracion.personal.personal_apaterno,
			  manoobratemp.manoobratemp_id,
			  remuneracion.altabaja.proyecto_codigo,
			  (SELECT COUNT(mo.manoobratemp_id) FROM manoobratemp AS mo WHERE mo.proyecto_codigo = remuneracion.altabaja.proyecto_codigo AND mo.usuario_id = '$nombreUsuario') AS cantidad
			FROM
			  turno
			  INNER JOIN manoobratemp ON (turno.turno_id = manoobratemp.turno_id)
			  INNER JOIN LOGPRE.presupuestopartida ON (manoobratemp.presupuestopartida_id = LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN LOGPRE.partida ON (LOGPRE.presupuestopartida.partida_id = LOGPRE.partida.partida_codigo)
			  INNER JOIN remuneracion.altabaja ON (manoobratemp.personal_nif = remuneracion.altabaja.personal_nif)
			  AND (manoobratemp.proyecto_codigo = remuneracion.altabaja.proyecto_codigo)
			  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
			WHERE
			  usuario_id = '$nombreUsuario'
			
			HAVING cantidad > 0 
			ORDER BY remuneracion.personal.personal_nombre";
	 $resultas= $base8->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base8->GetArray($sql);
	// print $sql;
?>
<fieldset>
<legend>Detalle Ingresado</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="<?=$color1;?>" height="25">
	  		<th width="43%" align="center">Personal</th>
	  		<th width="10%" align="center">Turno</th>
			<th width="42%" align="center">Partida</th>
			<th width="5%" align="center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
	 ?>
  <tr height="25">
       <td class="sized1" align="center"><?=$result['personal_nombre']; ?> <?=$result['personal_apaterno']; ?></td>
	   <td class="sized1" align="right"><?=$result['turno_nombre']; ?> </td>
	   <td class="sized1" align="right"><?=$result['partida_nombre']; ?> </td>
	   <td class="sized1" align="center"><a href="javascript:borrarControlManoObraTemp(<?= $result['manoobratemp_id']; ?>)"><img src="<?= IMAGENES_DIR ?>remove.png" width="23px" height="23px" border="0" /></a> </td>
  </tr>
<?	
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
	
?>
  <tr height="25">
		<td colspan="4" class="total" align="center">Registros Encontrados: <?=$cuenta_registros;?></td>
  </tr>		
<?php 

if($cuenta_registros > 0){
?>
  <tr height="25">
		<td colspan="4" class="total" align="center"><input type="button" id="buscar" class="boton" value="Ingresar" onClick="ingresarControlManoObraFinal('<?=$nombreUsuario;?>',<?=$idProyecto;?>)"/></td>
  </tr>
 <?php 
}
 
 ?> 
</table>	

</fieldset>
<?
}
?>
