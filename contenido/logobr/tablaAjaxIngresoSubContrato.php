<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['nombreArriendo']))
     {
          $nombreArriendo = $_REQUEST['nombreArriendo'];
         // print $nombreArriendo;
     }
	 if (isset($_REQUEST['proveedor_id']))
     {
          $proveedor_id = $_REQUEST['proveedor_id'];
         // print $proveedor_id;
     }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
         // print $proveedor_id;
     }

     
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

		$sql=" SELECT 
				  subcontratodetalletemp.subcontratodetalle_descripcion,
				  subcontratodetalletemp.subcontratodetalle_cantidad,
				  subcontratodetalletemp.subcontratodetalle_punitario,
				  subcontratodetalletemp.subcontratodetalle_total,
				  `".$prefijo."LOGABA`.`umedida`.umedida_nombre,
				  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
				  subcontratodetalletemp.subcontratodetalle_id
				FROM
				  `".$prefijo."LOGABA`.`umedida`
				  INNER JOIN subcontratodetalletemp ON (`".$prefijo."LOGABA`.`umedida`.umedida_id = subcontratodetalletemp.umedida_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (subcontratodetalletemp.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
				WHERE
				  usuario_id = '$nombreUsuario'";

	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);

	
if($opcion > 0){

$imagenPdf=IMAGENES_DIR."pdf.png";

?>
		<center><br><br><br><br><br><br>
		<div class="alert alert-info">
		    SubContrato - <a href="subContratoPdf.php?idProceso=<?=$opcion?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="45" height="45" title="Imprimir PDF del Subcontrato" /></a>
		</div>
<?php 
}
else
{
?>
<br><br>	
<p>Detalle</p>
<table class="table table-bordered table-striped">
	<tr>
            <td colspan="7" style="text-align: right"><button class="btn btn-primary" type="button" onclick="ventana(72)"  title="Ingresar Detalle Subcontrato"><i class="icon-plus icon-white"></i></button>
            </td>
	</tr>
    <tr>
	  		<th width="30%" style="text-align: center">Partida</th>
            <th width="25%" style="text-align: center">Descripcion</th>
			<th width="10%" style="text-align: center">Cantidad</th>
			<th width="10%" style="text-align: center">U.M.</th>
			<th width="10%" style="text-align: center">P. Unitario</th>
			<th width="10%" style="text-align: center">Total</th>
			<th width="5%" style="text-align: center"></th>
	</tr>
<?     
     $x=0;
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {		
		  
		?>
		<tr >
		           <td style="text-align: left"><?=$result['partida_nombre'];?></td>
		           <td style="text-align: left"><?=$result['subcontratodetalle_descripcion'];?> </td>
				   <td style="text-align: right"><?=$result['subcontratodetalle_cantidad'];?></td>
				   <td style="text-align: left"><?=$result['umedida_nombre'];?></td>	
				   <td style="text-align: right">$ <?=formatoNumero($result['subcontratodetalle_punitario']);?></td>
				   <td style="text-align: right">$ <?=formatoNumero($result['subcontratodetalle_total']);?></td>
				   <td style="text-align: center" title="Eliminar"><button class="btn btn-primary" type="button" onclick="eliminarTemporalIngresoDetalle(<?=$result['subcontratodetalle_id'];?>)"><i class="icon-minus icon-white"></i></button>
				   </td>
		</tr>
				  
		<?php 	
		$x++;
     }
     if($x > 0){
 ?>
 		<tr>		
		           <td style="text-align: center" colspan="7"><button class="btn btn-primary" id="guardar" type="button" onClick="guardarSubContrato('<?=$nombreUsuario?>',<?=$idProyecto?>)"><i class="icon-ok icon-white"></i> Guardar</button>
		           </td>
		</tr>
  <? } ?>	
</table>	

<?
}
}
?>
