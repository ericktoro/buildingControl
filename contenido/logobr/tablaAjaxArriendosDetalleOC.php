<?
include("../../lib/config.php");
$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	 if (isset($_REQUEST['ocompra']))
     {
          $ocompra = $_REQUEST['ocompra'];
     }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
     }
     $idProyecto=$_COOKIE['Obra'];
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
  
     
	 $sql=" SELECT 
			  detalleordencompra.ordencompra_id,
			  detalleordencompra.detalleordencompra_id,
			  detallecotizacion.material_id,
			  detallecotizacion.umedida_id,
			  detallecotizacion.detallecotizacion_precio,
			  recurso.recurso_nombre,
			  umedida.umedida_nombre
			FROM
			  detallecotizacion
			  INNER JOIN detalleordencompra ON (detallecotizacion.detallecotizacion_id = detalleordencompra.detallecotizacion_id)
			  INNER JOIN recurso ON (detallecotizacion.material_id = recurso.recurso_id)
			  INNER JOIN umedida ON (detallecotizacion.umedida_id = umedida.umedida_id)
			  INNER JOIN `ordencompra` ON (detalleordencompra.ordencompra_id = `ordencompra`.ordencompra_id)
			WHERE
			  detalleordencompra.ordencompra_id = $ocompra AND 
			  `ordencompra`.ordencompra_estado = 1";

	 $resultado= $base2->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base2->GetArray($sql);

?>
<fieldset> 
<legend>Detalle Ingresado</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<th width="10%" align="center">Codigo</th>
	  		<th width="70%" align="center">Material</th>
			<th width="10%" align="center">Valor Dia</th>
			<th width="10%" align="center"></th>
	</tr>
<?     
$x=1;
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     
?>
  <tr height="25">
       <td class="sized1" align="center"><?=$result['detalleordencompra_id']; ?></td>
	   <td class="total" align="left"><?=$result['recurso_nombre']; ?> / <?=$result['umedida_nombre']; ?> </td>
	   <td class="total" align="center"><input type="text" size="4" id="valordia<?=$x;?>" value="0"/></td>
 	   <td class="total" align="center"><a href="javascript:agregarArriendo(<?=$idProyecto;?>,'<?=$nombreUsuario;?>',<?=$result['detalleordencompra_id'];?>,<?=$ocompra;?>,<?=$x;?>)"><img src="<?= IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a> </td>
  </tr> 
<?	
	$x++;
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
	
?>
</table>	
</fieldset>

<?
}
?>
