<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idFechaSolicitud']))
     {
          $idFechaSolicitud = $_REQUEST['idFechaSolicitud'];
     }

	 $sql="SELECT date_format(fechasolicitudmaterialtemp_fecha,'%d-%m-%Y') AS fechasolicitudmaterialtemp_fecha, fechasolicitudmaterialtemp_cantidad, fechasolicitudmaterialtemp_id FROM fechasolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '$idFechaSolicitud'";
	 $resultas= $base8->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base8->GetArray($sql);

?>

<table class="table table-bordered table-striped">
    <tr >
	  		<th width="50%" style="text-align: center">Fecha</th>
	  		<th width="40%" style="text-align: center">Cantidad</th>
			<th width="10%" style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
	 ?>
  <tr height="25">
       <td style="text-align: center"><?=$result['fechasolicitudmaterialtemp_fecha']; ?></td>
	   <td style="text-align: right"><?=$result['fechasolicitudmaterialtemp_cantidad']; ?> </td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="borrarFechaPresuObraTemp(<?= $result['fechasolicitudmaterialtemp_id']; ?>,<?=  $idFechaSolicitud; ?>)"><i class="icon-minus icon-white"></i></button></td>
  </tr>
<?	
	$total = $total + $result['fechasolicitudmaterialtemp_cantidad'];

     }
	
?>
  <tr height="25">
       <td style="text-align: center"></td>
	   <td style="text-align: right"><?=formatoNumero2($total,5); ?> </td>
	   <td style="text-align: center"></td>
  </tr>
</table>	

<?
}
?>
