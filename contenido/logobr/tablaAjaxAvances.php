<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
     $idProyecto=$_COOKIE['Obra'];
     //print $idPartida;
     
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	 $perfilCodigo=$base->GetOne($sql);
  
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
     
	 $sql="SELECT 
  		   `".$prefijo."LOGABA`.`umedida`.umedida_nombre,
  		   `partida`.partida_nombre,
  			presupuestopartida.presupuestopartida_id,
  			".$prefijo."LOGOBR.avance.avance_fecha,
  			".$prefijo."LOGOBR.avance.avance_porcentaje,
  			".$prefijo."LOGOBR.avance.avance_cantidad, 
  			date_format(".$prefijo."LOGOBR.avance.avance_fecha,'%d-%m-%Y %H:%i:%s') AS avance_fecha
			FROM
  			presupuesto
  			INNER JOIN presupuestopartida ON (presupuesto.presupuesto_id = presupuestopartida.presupuesto_id)
  			LEFT OUTER JOIN ".$prefijo."LOGOBR.avance ON (presupuestopartida.presupuestopartida_id = ".$prefijo."LOGOBR.avance.presupuestopartida_id)
  			INNER JOIN `partida` ON (presupuestopartida.partida_id = `partida`.partida_codigo)
  			INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`partida`.umedida_codigo = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			WHERE
  			presupuesto.proyecto_codigo = '$idProyecto' 
  			AND presupuesto.presupuesto_version = (SELECT
			MAX(presupuesto_version) FROM presupuesto  WHERE
			proyecto_codigo = '$idProyecto')";
	 if($idPartida > 0){ $sql.="AND presupuestopartida.presupuestopartida_id = '$idPartida' "; }
	 $sql.="GROUP BY `partida`.partida_nombre";
	 //print $sql;

	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>

<table class="table table-bordered table-striped">
    <tr >
	  		<th width="35%" style="text-align: center">Partida</th>
	  		<th width="10%" style="text-align: center">Fecha</th>
			<th width="15%" style="text-align: center">%</th>
			<th width="15%" style="text-align: center">Cantidad</th>
			<th width="10%" style="text-align: center">U.M</th>
			<th width="15%" style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     	$sql="SELECT MAX(".$prefijo."LOGOBR.avance.avance_id) AS avance_porcentaje
			  FROM
			  ".$prefijo."LOGOBR.avance
			  WHERE
			  ".$prefijo."LOGOBR.avance.presupuestopartida_id = '".$result['presupuestopartida_id']."'";
     	$avanceID= $base8->GetOne($sql);
     	
     	$sql="SELECT 
			  MAX(".$prefijo."LOGOBR.avance.avance_porcentaje) AS avance_porcentaje,
			  date_format(".$prefijo."LOGOBR.avance.avance_fecha,'%d-%m-%Y') AS avance_fecha,
			  ".$prefijo."LOGOBR.avance.avance_cantidad
			  FROM
			  ".$prefijo."LOGOBR.avance
			  WHERE
			  ".$prefijo."LOGOBR.avance.avance_id = '$avanceID'
			  GROUP BY ".$prefijo."LOGOBR.avance.presupuestopartida_id";
     	$resul= $base8->GetRow($sql);
     	//print $sql;
	 ?>
  <tr >
       <td style="text-align: left"><?=$result['partida_nombre']; ?></td>
	   <td style="text-align: center"><?=$resul['avance_fecha']; ?> </td>
	   <td style="text-align: right"><?=$resul['avance_porcentaje']; ?> </td>
	   <td style="text-align: right"><?=$resul['avance_cantidad']; ?></td>
	   <td style="text-align: left"><?=$result['umedida_nombre']; ?></td>
	   <td style="text-align: center"><? if($resul['avance_porcentaje'] < 100) { ?><button class="btn btn-primary" type="button" id="refrescar" onclick="ventana(41,'<?= $result['partida_nombre']; ?>',<?= $result['presupuestopartida_id']; ?>,<?= $pagina; ?>)"><i class="icon-plus icon-white"></i></button>   <? } ?> 
	   	                              <? if($resul['avance_porcentaje'] == 100 && ($perfilCodigo == 10 ||  $perfilCodigo == 210)) { ?><button class="btn btn-primary" type="button" id="refrescar" onclick="ventana(108,'<?= $result['partida_nombre']; ?>',<?= $result['presupuestopartida_id']; ?>,<?= $pagina; ?>)"><i class="icon-plus icon-white"></i></button><? } ?> 
	   	  							  <? if($perfilCodigo == 10 || $perfilCodigo == 190 || $perfilCodigo == 210) { ?><button class="btn btn-primary" type="button" id="refrescar" onclick="ventana(87,'<?= $result['partida_nombre']; ?>',<?= $result['presupuestopartida_id']; ?>,0)"><i class="icon-list-alt icon-white"></i></button><? } ?>
       </td>
  </tr>
<?	
    //cambio de colores de las filas
 
     }
	
?>
<tr><td colspan="6" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaAjaxAvances.php'); ?> 

<?
}
?>
