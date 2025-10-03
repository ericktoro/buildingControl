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
	
	 $sql="SELECT 
			  `".$prefijo."remuneracion`.`empresa`.empresa_gerente
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`".$prefijo."GESPRO`.`proyecto`.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
			WHERE
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
	$gerenteConstr=$base->GetOne($sql);
    // print $gerenteConstr;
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
		
	
	 if($perfilCodigo == 120){ $query=" AND estadopagoF.estadopago_estado = 1 "; } 
	 if($perfilCodigo == 60){ $query=" AND estadopagoF.estadopago_estado = 2 "; }
	 if($perfilCodigo == 200){ $query=" AND estadopagoF.estadopago_estado = 3 "; }
	 if($perfilCodigo == 50){ $query=" AND estadopagoF.estadopago_estado = 4 "; }
	 if($perfilCodigo == 150){ $query=" AND estadopagoF.estadopago_estado = 4 "; }	 
	 if($perfilCodigo == 80){ $query=" AND estadopagoF.estadopago_estado = 5 "; }
	 if($perfilCodigo == 10){ $query=" AND estadopagoF.estadopago_estado = 6 "; } //10
	 if($perfilCodigo == 150){ $query=" AND (estadopagoF.estadopago_estado = 4 OR estadopagoF.estadopago_estado = 5)"; }
	 if($perfilCodigo == 80){ $query=" AND estadopagoF.estadopago_estado = 5 "; }
	//print $query;
	if($query != ''){
     
	 $sql=" SELECT 
			  SUM(estadopagoF.estadopago_valor) AS valor,
			  SUM(estadopagoF.estadopago_porcentaje) / COUNT(estadopagoF_id) AS porcentaje,
			  estadopagoF.estadopago_transaccion,
			  DATE_FORMAT(estadopagoF.estadopago_fecha,'%d-%m-%Y') as estadopago_fecha,
			  subcontratodetalle.subcontrato_id,
			  subcontratoF.subcontrato_nombre,
			  subcontratoF.proveedor_id,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
			  estadopagoF.estadopago_estado
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			  INNER JOIN subcontratoF ON (subcontratodetalle.subcontrato_id = subcontratoF.subcontrato_id)
			  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (subcontratoF.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
			WHERE
			   subcontratoF.proyecto_id = $idProyecto $query ";
	if($busqueda != ''){ $sql.=" AND estadopago_transaccion = $busqueda "; }		  
	$sql.="	GROUP BY
  			  estadopagoF.estadopago_transaccion
			ORDER BY estadopagoF.estadopago_fecha DESC";
	// print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 
	 }
	
    //<a href="javascript:ventana(66)">.</a>
?>
<br><br> 
<p>Detalle Ingresado</p>

<table class="table table-bordered table-striped">

    <tr>
	  		<th width="5%"  style="text-align: center">Folio</th>
	  		<th width="10%" style="text-align: center">N Sub Contrato</th>
			<th width="25%" style="text-align: center">Sub Contrato</th>
			<th width="10%" style="text-align: center">Fecha</th>
			<th width="25%" style="text-align: center">Proveedor</th>
			<th width="5%"  style="text-align: center"></th>
			<th width="5%"  style="text-align: center">Aprobar</th>
			<th width="5%"  style="text-align: center">Rechazar</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO	
	 if($query != ''){	 
     foreach($results as $result) 
     {	
     if($result['estadopago_estado'] == 1) { 
					$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs4('.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',2,2,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2=''; 
	 }
	 if($result['estadopago_estado'] == 2) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs4('.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',3,3,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(79,'.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',1,4,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';
	 }
	 if($result['estadopago_estado'] == 3) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs4('.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',4,5,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(79,'.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',2,5,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';
	 }
	 if($result['estadopago_estado'] == 4) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs4('.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',5,6,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(79,'.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',3,6,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';
     }
	 if($result['estadopago_estado'] == 5) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs4('.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',6,7,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(79,'.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',4,8,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';
     }
	 if($result['estadopago_estado'] == 6) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs4('.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',7,9,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(79,'.$result['estadopago_transaccion'].',\''.$nombreUsuario.'\',5,10,'.$pagina.')"><i class="icon-minus icon-white"></i></button>'; 
	 }
	 if($result['estadopago_estado'] == 7) { 
					$opcion=''; 
					$opcion2=''; 
	 }
?>
  <tr>
       <td style="text-align: center"><?=$result['estadopago_transaccion']; ?></td>
	   <td style="text-align: center"><?=$result['subcontrato_id']; ?> </td>
	   <td style="text-align: left"><?=$result['subcontrato_nombre']; ?> </td>
	   <td style="text-align: center"><?=$result['estadopago_fecha']; ?></td>
	   <td style="text-align: left"><?= $result['proveedor_nombre']; ?></td>
	   <td style="text-align: center"><a href="estadoPagoPdf.php?estadopago_id=<?= $result['estadopago_transaccion']?>&idSubContrato=<?= $result['subcontrato_id']?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
       <td style="text-align: center"><?= $opcion; ?></td>
       <td style="text-align: center"><?= $opcion2; ?></td>
  </tr>
<?	

     }
	 }
?>
<tr><td colspan="8" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaVisarEstadosDePago.php'); ?>

<?
}
?>
