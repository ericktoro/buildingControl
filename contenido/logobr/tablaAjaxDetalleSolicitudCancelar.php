<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idDetalleSolicitud']))
     {
          $idDetalleSolicitud = $_REQUEST['idDetalleSolicitud'];
     }
	 if (isset($_REQUEST['idSolicitud']))
     {
          $idSolicitud = $_REQUEST['idSolicitud'];
     }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
     }
if($opcion != 1){
?>

Cancelar Detalle solicitud N: <?=$idDetalleSolicitud;?>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr>
	  		<td width="100%" align="center"><textarea id="comentario" rows="2" cols="40"></textarea>
	  		</td>
	</tr>
	<tr>  		
	  		<td width="100%" align="center"><button class="btn btn-primary" type="button" onclick="eliminarDetalleSolicitud(<?=$idDetalleSolicitud;?>,<?=$idSolicitud;?>);"><i class="icon-minus icon-white"></i> Eliminar</button>
	  		</td>
	</tr>
</table>

<?
}
}
?>
