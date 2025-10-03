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
			  `subcontratoF`.subcontrato_id,
			  `subcontratoF`.subcontrato_nombre,
			  DATE_FORMAT(`subcontratoF`.subcontrato_fecha,'%d-%m-%Y') as subcontrato_fecha,
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre, 
			  `subcontratoF`.subcontrato_estado
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			  INNER JOIN `subcontratoF` ON (`".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = `subcontratoF`.proyecto_id)
			  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (`subcontratoF`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
			WHERE
			  `subcontratoF`.proyecto_id = $idProyecto AND subcontrato_estado >= 6 AND subcontrato_estado < 11 ";
	if($busqueda != ''){ $sql.=" AND subcontrato_id = $busqueda OR subcontrato_nombre LIKE '%$busqueda%' "; }		  
	$sql.="	ORDER BY
			  `subcontratoF`.subcontrato_nombre";
	
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 

	 
    //<a href="javascript:ventana(66)">.</a>
?>
<br><br> 
<p>Detalle Ingresado</p>
<table class="table table-bordered table-striped">

    <tr >
	  		<th width="5%"  style="text-align: center">Folio</th>
	  		<th width="20%" style="text-align: center">SubContrato</th>
			<th width="7%"  style="text-align: center">Fecha</th>
			<th width="20%" style="text-align: center">Proveedor</th>
			<th width="5%"  style="text-align: center"></th>
			<th width="15%" style="text-align: center">Anexo Sub Contrato</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results as $result) 
     {	
	 
	 $sql="SELECT
 			 ROUND(SUM(estadopagoF.estadopago_porcentaje) / (SELECT
			  COUNT(`subcontratodetalle`.subcontratodetalle_id)
			FROM
			  `subcontratodetalle`
			  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
			WHERE
			  `subcontratoF`.subcontrato_id = ".$result['subcontrato_id'].")) AS porcentaje			
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			WHERE
			  subcontratodetalle.subcontrato_id = ".$result['subcontrato_id']." 
			GROUP BY subcontratodetalle.subcontrato_id";
	 $porcentaje= $base8->GetOne($sql);
	 //print '<br>'.$sql;
?>
  <tr>
       <td style="text-align: center"><?=$result['subcontrato_id']; ?></td>
	   <td style="text-align: left"><?=$result['subcontrato_nombre']; ?> </td>
	   <td style="text-align: center"><?=$result['subcontrato_fecha']; ?> </td>
	   <td style="text-align: left"><?=$result['proveedor_nombre']; ?></td>
	   <td style="text-align: center"><a href="anexoSubContratoPdf.php?idProceso=<?= $result['subcontrato_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
       <td style="text-align: center">
      <?
       $query="SELECT count(subcontratodetalle_version)
		FROM  `subcontratodetalleversion` where `subcontratodetalleversion`.`subcontrato_id` =".$result['subcontrato_id']."";
	  	$anexoContrato = $base8->GetOne($query); 
		//if($nombreUsuario=='sistemas')
		//{
	  ?>
               <button class="btn btn-primary" type="button" onclick="ventana(94,<?= $result['subcontrato_id']; ?>)"><i class="icon-list-alt icon-white"></i></button>
     <? //} ?>
     
       </td>
      
  </tr>
<?
     }
	
?>
<tr><td colspan="6" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaAnexoSubContrato.php'); ?>

<?
}
?>