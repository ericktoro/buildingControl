<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $fechaActual=date('Y-m-d');
	 
	 session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
     $perfilCodigo=$base->GetOne($sql);
     //print $perfilCodigo;
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
     
	 $sql=" SELECT 
			  *,
			  date_format(arriendo_fdesde, '%d-%m-%Y') AS arriendo_fdesde,
			  date_format(arriendo_fhasta, '%d-%m-%Y') AS arriendo_fhasta,
			  arriendoperiodo.arriendoperiodo_nombre,
			  solicitudarriendo.solicitudarriendo_cantidad,
			  solicitudarriendo.solicitudarriendo_comentario,
			  solicitudarriendo.usuario_id,
			  solicitudarriendo.solicitudarriendo_fecha,
			  solicitudarriendo.solicitudarriendo_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  ".$prefijo."LOGABA.umedida.umedida_nombre,
			  ".$prefijo."LOGABA.umedida.umedida_corto,
			  ".$prefijo."LOGABA.detalleprocesocompra.procesocompra_id,
			  ".$prefijo."LOGABA.recurso.recurso_id,
			  `detallesolicitudmaterial`.detallesolicitudmaterial_id,
			  `detallesolicitudmaterial`.solicitudmaterial_id,
			  ".$prefijo."LOGABA.detallecotizacion.cotizacion_id
			FROM
			  arriendo
			  INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
			  INNER JOIN solicitudarriendo ON (arriendo.arriendo_id = solicitudarriendo.arriendo_id)
			  INNER JOIN ".$prefijo."LOGABA.detalleordencompra ON (arriendo.detalleordencompra_id = ".$prefijo."LOGABA.detalleordencompra.detalleordencompra_id)
			  INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (".$prefijo."LOGABA.detalleordencompra.detallecotizacion_id = ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGABA.detallecotizacion.material_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.detallecotizacion.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (".$prefijo."LOGABA.detalleordencompra.detalleprocesocompra_id = ".$prefijo."LOGABA.detalleprocesocompra.detalleprocesocompra_id)
			  INNER JOIN `detallesolicitudmaterial` ON (".$prefijo."LOGABA.detallecotizacion.detallesolicitudmaterial_id = `detallesolicitudmaterial`.detallesolicitudmaterial_id)
			WHERE
			  proyecto_id = $idProyecto AND 
			  arriendo_estado = 1 AND 
			  solicitudarriendo.solicitudarriendo_estado = 0
			ORDER BY
			  arriendo_nombre";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 
	 
	 
    //<a href="javascript:ventana(66)">.</a>
?>
<table class="table table-bordered table-striped">
    <tr height="20">
	  		<th width="7%" style="text-align: center">N Arriendo</th>
			<th width="7%" style="text-align: center">N Solicitud</th>
	  		<th width="15%" style="text-align: center">Arriendo</th>
			<th width="20%" style="text-align: center">Recurso</th>
			<th width="10%" style="text-align: center">O.C.</th>
			<th width="8%" style="text-align: center">U.M</th>
			<th width="8%" style="text-align: center">Cantidad</th>
			<th width="10%" style="text-align: center">Por</th>
			<th width="5%" style="text-align: center"></th>
			<th width="5%" style="text-align: center"></th>
			<th width="5%" style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
	 
	 $sql="SELECT COUNT(solicitudarriendo_id) FROM `solicitudarriendo` WHERE  arriendo_id = ".$result['arriendo_id']."";
     $cantidad= $base8->GetOne($sql);
	 
     if($cantidad > 0 ){ $imagen='<i class="icon-ok"></i>'; }
	 else{  $imagen='<i class="icon-remove"></i>'; }

?>
  <tr>
       <td style="text-align: center" ><?=formatoNumero2($result['arriendo_id'],0); ?></td>
	   <td style="text-align: center" ><?=formatoNumero2($result['solicitudarriendo_id'],0); ?></td>
	   <td style="text-align: left" ><?=$result['arriendo_nombre']; ?> </td>
	   <td style="text-align: left" ><?=$result['recurso_nombre']; ?> </td>
	   <td style="text-align: center" ><?=formatoNumero2($result['ordencompra_id'],0); ?> </td>
	   <td style="text-align: center" ><?=$result['umedida_corto']; ?></td>
	   <td style="text-align: center" ><?=formatoNumero2($result['solicitudarriendo_cantidad'],0); ?> </td>
	   <td style="text-align: center" ><?=$result['usuario_id']; ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(69,<?= $result['solicitudarriendo_id']; ?>)"><i class="icon-comment icon-white"></i></button></td>
	   <td style="text-align: center"><a href="pdfArriendo.php?id_get=<?= $result['arriendo_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
       <td style="text-align: center"><button class="btn btn-primary" type="button"  id="Generar" onclick="ventana(71,<?=$result['recurso_id']?>,<?=$result['procesocompra_id']?>,<?=$result['detallesolicitudmaterial_id']?>,'<?=$nombreUsuario?>',<?=$result['cotizacion_id']?>,<?=$result['solicitudarriendo_id'] ?>)"><i class="icon-ok icon-white"></i></button> </td>
 </tr>
<?	

     }
	
?>
<tr height="20">
       <td style="text-align: center" colspan="11">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>	
<?/* include_once('paginacionTablaAjaxArriendosSolicitud.php'); */?>
</fieldset>

<?
}
?>
