<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

     
     //paginar
	 	$TAMANO_PAGINA = 10;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	     
     
	 $sql=" (SELECT 
			  presupuestorecursos.recurso_id,
			  presupuestorecursos.recurso_precio,
			  presupuestopartida.presupuestopartida_partidacantidad * presupuestorecursos.presupuestorecursos_recursocantidad presupuestorecursos_recursocantidad,
			  ".$prefijo."LOGABA.umedida.umedida_corto,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  0 cantidad
			FROM
			  ".$prefijo."LOGABA.recursoumedida
			  INNER JOIN presupuestorecursos ON (".$prefijo."LOGABA.recursoumedida.recurso_id = presupuestorecursos.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.recursoumedida.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (presupuestorecursos.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN presupuestopartida ON (presupuestorecursos.partida_codigo = presupuestopartida.presupuestopartida_id)
			WHERE
			 presupuestorecursos.partida_codigo = $idPartida AND presupuestorecursos.recurso_id
			 <> 0 AND ".$prefijo."LOGABA.recursoumedida.recursoumedida_tipo = 'P' 
			 ORDER BY
			 presupuestorecursos.recurso_id)			
			 UNION			
			 (SELECT DISTINCT 0 as recursoreferido_id
			 , 0 as detallecotizacion_precio,
			 0 as detallecotizacion_cantidad,
			 `".$prefijo."LOGABA`.`umedida`.umedida_corto,
			 `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			 COALESCE(
			 (
			  SELECT presupuestorecursos.recurso_id
			 FROM presupuestorecursos
			 WHERE presupuestorecursos.partida_codigo = $idPartida
			 AND presupuestorecursos.recurso_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id),0)
			 as cantidad
			 			 
			 FROM
			 ".$prefijo."LOGOBR.solicitudmaterial INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (
			 ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id =
			 ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id)
			 INNER JOIN
			 ".$prefijo."LOGABA.detalleprocesocompra ON (
			 ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id =
			 ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
			 INNER JOIN
			 ".$prefijo."LOGABA.detalleordencompra ON (
			 ".$prefijo."LOGABA.detalleprocesocompra.detalleprocesocompra_id =
			 ".$prefijo."LOGABA.detalleordencompra.detalleprocesocompra_id)
			 INNER JOIN
			 ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.detalleordencompra.ordencompra_id =
			 ".$prefijo."LOGABA.ordencompra.ordencompra_id)
			 INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (
			 ".$prefijo."LOGABA.detalleprocesocompra.detallecotizacion_id =
			 ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
			 INNER JOIN `".$prefijo."LOGABA`.`umedida`
			 ON (".$prefijo."LOGABA.detallecotizacion.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			 INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGABA.detallecotizacion.material_id =
			 `".$prefijo."LOGABA`.`recurso`.recurso_id)
			
			 WHERE ".$prefijo."LOGOBR.solicitudmaterial.partida_id =
			 $idPartida AND ".$prefijo."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = 0 AND
			 ".$prefijo."LOGABA.ordencompra.ordencompra_estado = 0 
			HAVING cantidad = 0			
			  ORDER BY
			   ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id
			  )";
	 //print $sql;
	 //$results= $base4->GetArray($sql);
	 
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql);

?>

<table class="table table-bordered table-striped">
    <tr height="25">
	  		<th width="100%" style="text-align: center" colspan="2">Saldo</th>
	</tr>
    <tr height="25">
	  		<th width="50%" style="text-align: center">X Comprar</th>
	  		<th width="50%" style="text-align: center">X Gastar</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
      $total = $result['recurso_precio'] * $result['presupuestorecursos_recursocantidad'];
	  
	  $sql="SELECT SUM(valor) AS valor, SUM(cantidad) AS cantidad FROM ztemp_comprasporpartidas WHERE recurso_id = ".$result['recurso_id']." AND usuario_id = '$nombreUsuario' GROUP BY recurso_id ";
      $datos=$base2->GetRow($sql);
	  
	  $cantidad = $result['presupuestorecursos_recursocantidad'] - $datos['cantidad'];
	  $totalFinal = $total - $datos['valor'];
	 // print $sql;
?>
  <tr height="25">
       <td style="text-align: right" ><?=formatoNumero2($cantidad,2); ?></td>
	   <td style="text-align: right" >$ <?=formatoNumero($totalFinal); ?> </td>
  </tr>
<?	

     }
	
?>

</table>	

<?
}
?>
  