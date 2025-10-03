<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];
	 }	
	 if (isset($_REQUEST['idProceso']))
     {
          $idProceso = $_REQUEST['idProceso'];
	 }
	 if (isset($_REQUEST['idSolicitudMaterial']))
     {
          $idSolicitudMaterial = $_REQUEST['idSolicitudMaterial'];
	 }
	 if (isset($_REQUEST['idUsuario']))
     {
          $idUsuario = $_REQUEST['idUsuario'];
	 }	   
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
	 }	 

	 $sql = "SELECT umedida_nombre, umedida_id FROM umedida WHERE umedida_id 
	 		 NOT IN (SELECT umedida_id FROM recursoumedida WHERE recurso_id = '$idRecurso') GROUP BY umedida_nombre";
	 $comboUMedida=$base2->Execute($sql);
//se empieza a armar la tabla:
?>
<fieldset>
<legend>Agregar U.M.</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="<?=$color1;?>" height="25">
	  		<td width="85%" align="center">U.M</td>
			<td width="10%" align="center">Factor</td>
			<td width="5%" align="center"></td>
	</tr>
    <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
	   <td align="left"><?= $comboUMedida->GetMenu('medida_id',$nombreMedida,false,'','','id="medida_id"') ?></td>
	   <td align="center"><input type="text" value="<?=$result['recursoumedida_factor']; ?>" id="numeroFactor" size="3"></td>
	   <td align="center"><a href="javascript:agregarUnidadMedida(<?= $idRecurso; ?>,<?= $idProceso; ?>,<?=$idSolicitudMaterial;?>,'<?=$idUsuario;?>',<?=$opcion;?>)"><img src="<?= IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a> </td>
   </tr>

</table>
</fieldset>
<?
}
?>
