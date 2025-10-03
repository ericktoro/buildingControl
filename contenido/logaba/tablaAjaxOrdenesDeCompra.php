<?

		include("../../lib/config.php");
		//$base8->debug=true;
		
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	 if (isset($_REQUEST['buscar'])) 
     {
          $buscar = $_REQUEST['buscar'];
	 }
	 
	    $TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  

	  $sql="
	  SELECT ordencompra.*, date_format(ordencompra_fecha, '%d-%m-%Y') AS ordencompra_fecha,
      ".$prefijo."GESPRO.proyecto.proyecto_jefeabastecimiento
	  FROM cotizacion
  	  INNER JOIN ordencompra ON (cotizacion.cotizacion_id = ordencompra.cotizacion_id)
  	  INNER JOIN ".$prefijo."logistica.proveedor ON (cotizacion.proveedor_id = ".$prefijo."logistica.proveedor.proveedor_id)
	  INNER JOIN `procesocompra` ON (`procesocompra`.`procesocompra_id`=cotizacion.`procesocompra_id`)
      AND (`procesocompra`.`procesocompra_id`=`ordencompra`.`procesocompra_id`)
      INNER JOIN ".$prefijo."GESPRO.proyecto on (".$prefijo."GESPRO.proyecto.proyecto_codigo=`procesocompra`.`proyecto_codigo`)
      WHERE `procesocompra`.`proyecto_codigo` = $idProyecto ";
	   
	
	if($buscar != ''){ 
	$sql.=" AND (ordencompra_id LIKE '".$buscar."' OR ".$prefijo."logistica.proveedor.proveedor_nombre LIKE '%".$buscar."%') "; 
	}
	
	$sql.=" ORDER BY ordencompra_id DESC";
	$resultado= $base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	
	
	
	
	$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	//print $sql;


$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
$perfilCodigo=$base->GetOne($sql);

//print $idCargo;
if($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130 ) 
{ 
	$original=1; 
}
else 
{ 
	$original=0; 
} 

	?>		<table class="table table-bordered table-striped">
               <tr height="20">
				  <th width="10%" style="text-align: center">N O.C</th>
                  <th width="10%" style="text-align: center">N P.C</th>
				  <th width="10%" style="text-align: center">Fecha</th>
				  <th width="10%" style="text-align: center"></th>
				  <th width="10%" style="text-align: center"></th>
				  <th width="10%" style="text-align: center"></th>
				  <th width="10%" style="text-align: center"></th>
				  <th width="10%" style="text-align: center"></th>
				  <th width="10%" style="text-align: center"></th>
                  <th width="10%" style="text-align: center"></th>
                  <th width="10%" style="text-align: center"></th>
			   </tr>
<?
foreach($results AS $result)
{

	$sql=" SELECT 
			  COUNT(movimientobodega.movimientobodega_id)
		   FROM
			  movimientobodega
		   WHERE
			  movimientobodega.ordencompra_id = ".$result['ordencompra_id'];
	$ingresoBodega=$base8->GetOne($sql);
?>
	      		 <tr height="20">
                   <td style="text-align: center"><?=$result['ordencompra_id']?></td>
                   <td style="text-align: center"><?=$result['procesocompra_id']?></td>
				   <td style="text-align: center"><?=$result['ordencompra_fecha']?></td>
				                   
                   <td style="text-align: center"><a href="reporteOrdenCompraPdfCopia.php?idProceso=<?=$result['procesocompra_id']?>&idOrdenCompra=<?=$result['ordencompra_id']?>&original=<?=$original?>"><img src="<?=IMAGENES_DIR?>pdf.png" width="25px" height="25px" border="0" /></a></td>

                   <td style="text-align: center">
				   
<? if((($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130) && $result['ordencompra_estado'] == 0 ) && $result['proyecto_jefeabastecimiento']==$nombreUsuario){ ?>
             	  	   <button class="btn btn-primary" type="button" id="verCotizaciones" onclick="ventana(31,<?=$result['procesocompra_id']?>)"><i class="icon-search icon-white"></i> Cotizacion</button>
<? } ?>
                   </td>
                   
                   
                   <td style="text-align: center">
<? if((($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130) && $ingresoBodega == 0 && $result['ordencompra_estado'] == 0) && $result['proyecto_jefeabastecimiento']==$nombreUsuario){ ?>
               	       <button class="btn btn-primary" type="button" id="analisisPrecioElim" onclick="ventanaDialegs9(<?=$result['ordencompra_id']?>,'<?=$nombreUsuario?>',1)"><i class="icon-remove icon-white"></i> Enviar Nueva S.M</button>
<? } ?>
                   </td>

                   
                   <td style="text-align: center">
<? if((($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130) && $ingresoBodega == 0 && $result['ordencompra_estado'] == 0) && $result['proyecto_jefeabastecimiento']==$nombreUsuario){ ?>
             	   <button class="btn btn-primary" type="button" id="analisisPrecioElim2" onclick="ventanaDialegs9(<?=$result['ordencompra_id']?>,'<?=$nombreUsuario?>',2)"><i class="icon-remove icon-white"></i> No Comprar</button>
<? } ?>
                   </td>

                   
                   <td style="text-align: center">
<? if((($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130) && $result['ordencompra_estado'] == 0) && $result['proyecto_jefeabastecimiento']==$nombreUsuario){ ?>
                   <button class="btn btn-primary" type="button" id="quitar" onclick="ventana(63,<?=$result['ordencompra_id']?>)"><i class="icon-remove icon-white"></i> Quitar Material</button>
<? } ?>
                   </td>
                                
                   <td style="text-align: center">
<? if((($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130) && $result['ordencompra_estado'] == 0) && $result['proyecto_jefeabastecimiento']==$nombreUsuario){ ?>
                   <button class="btn btn-primary" type="button" id="quitar2" onclick="ventana(98,<?=$result['ordencompra_id']?>)"><i class="icon-edit icon-white"></i> Editar Observaciones</button>
<? } ?>
                   </td>                   
                   
                   
                   <td style="text-align: center">
<? if((($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130) && $result['ordencompra_estado'] == 0) && $result['proyecto_jefeabastecimiento']==$nombreUsuario){ ?>
                   <button class="btn btn-primary" type="button" id="facturar" onclick="ventana(85,<?=$result['ordencompra_id']?>)"><i class="icon-list icon-white"></i> Facturar</button>
<? } ?>
                   </td>
                   
                    <td style="text-align: center">
<? if((($perfilCodigo==10 || $perfilCodigo==70 || $perfilCodigo==140 || $perfilCodigo==20 || $perfilCodigo==130) && $result['ordencompra_estado'] == 0) && $result['proyecto_jefeabastecimiento']==$nombreUsuario){ ?>
                   <button class="btn btn-primary" type="button" id="facturar" onclick="ventana(85,<?=$result['ordencompra_id']?>)"><i class="icon-file icon-white"></i> Comp. de Pago</button>
<? } ?>
                   </td>
                   
                   
                   
			   </tr>
<?			   
}

?>


               <tr><td style="text-align: center"colspan="10" >Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>
<? include_once('paginacionTablaAjaxOrdenesDeCompra.php'); ?>
</fieldset>	
<?
}

?>