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
	// print $perfilCodigo;
	 $sql="SELECT 
			  ".$prefijo."GESPRO.proyecto.proyecto_gerente
			FROM
			  ".$prefijo."GESPRO.proyecto
			WHERE
			  ".$prefijo."GESPRO.proyecto.proyecto_codigo = $idProyecto";
	 $gerenteConstr=$base->GetOne($sql);
	 //print $sql;
     //print $nombreUsuario;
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
	 
	 if($perfilCodigo == 200){ $query=" AND subcontrato_estado = 1 "; }
	 if($perfilCodigo == 120){ $query=" AND subcontrato_estado = 2  "; }	 
	 if($perfilCodigo == 60){ $query=" AND subcontrato_estado = 3 "; }
	 if($perfilCodigo == 50){ $query=" AND subcontrato_estado = 4 "; }
	 if($perfilCodigo == 150){ $query=" AND subcontrato_estado = 4 "; }	 
	 if($perfilCodigo == 80){ $query=" AND subcontrato_estado = 5 "; }
	 if($perfilCodigo == 10){ $query=" AND subcontrato_estado = 6 "; }
	 if($perfilCodigo == 150){ $query=" AND (subcontrato_estado = 4 OR subcontrato_estado = 5)"; }
	 if($perfilCodigo == 80){ $query=" AND subcontrato_estado = 5 "; }
	//print 'dddd'.$perfilCodigo;
	if($query != ''){

	 $sql=" SELECT 
			  `subcontratoF`.subcontrato_id,
			  `subcontratoF`.subcontrato_nombre,
			  DATE_FORMAT(`subcontratoF`.subcontrato_fecha,'%d-%m-%Y') as subcontrato_fecha,
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
			  subcontrato_estado
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			  INNER JOIN `subcontratoF` ON (`".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = `subcontratoF`.proyecto_id)
			  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (`subcontratoF`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
			WHERE
			  `subcontratoF`.proyecto_id = $idProyecto $query ";
	if($busqueda != ''){ $sql.=" AND subcontrato_id = $busqueda OR subcontrato_nombre LIKE '%$busqueda%' "; }		  
	$sql.="	ORDER BY
			  `subcontratoF`.subcontrato_nombre";
	
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 
	 }
	// print $sql;
	 //AND subcontrato_estado = $estado
	 
    //<a href="javascript:ventana(66)">.</a>
?>
<br><br>
<p>Detalle Ingresado</p>
<table class="table table-bordered table-striped">
    <tr >
	  		<th width="5%" style="text-align: center">Folio</th>
	  		<th width="25%" style="text-align: center">SubContrato</th>
			<th width="10%" style="text-align: center">Fecha</th>
			<th width="25%" style="text-align: center">Proveedor</th>
			<th width="10%" style="text-align: center">Documentos</th>
			<th width="5%" style="text-align: center"></th>
			<th width="5%" style="text-align: center">Aprobar</th>
			<th width="5%" style="text-align: center">Rechazar</th>
			<th width="5%" style="text-align: center">Comentarios</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO	
	 if($query != ''){	 
     foreach($results as $result) 
     {	
     //if($result['subcontrato_estado'] == 1) { $img='accept.png'; }
	 //else { $img='unlock.png'; }	
	 
	 //$sql="SELECT MAX(subcontratovisacion_estado) FROM subcontratovisacion WHERE subcontrato_id = ".$result['subcontrato_id']."";
	 // $estado= $base8->GetOne($sql);	 
	 if($result['subcontrato_estado'] == 1) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs2('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',2,2,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(75,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\',11,2,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';  
     }
	 if($result['subcontrato_estado'] == 2) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs2('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',3,3,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(75,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\',1,4,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';  
	 }
	 if($result['subcontrato_estado'] == 3) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs2('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',4,5,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(75,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\',2,5,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';  
	 }
	 if($result['subcontrato_estado'] == 4) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs2('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',5,6,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(75,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\',3,6,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';  
	 }
	 if($result['subcontrato_estado'] == 5) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs2('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',6,7,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(75,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\',4,8,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';  
	 }
	 if($result['subcontrato_estado'] == 6) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs2('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',7,9,'.$pagina.')"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(75,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\',5,10,'.$pagina.')"><i class="icon-minus icon-white"></i></button>';  
     }
	 if($result['subcontrato_estado'] == 7) { 
					$opcion=''; 
					$opcion2=''; 
	 }

	 
?>
  <tr >
       <td style="text-align: center"><?=$result['subcontrato_id']; ?></td>
	   <td align="left"><?=$result['subcontrato_nombre']; ?> </td>
	   <td style="text-align: center"><?=$result['subcontrato_fecha']; ?> </td>
	   <td align="left"><?=$result['proveedor_nombre']; ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(74,<?= $result['subcontrato_id']; ?>)"><i class="icon-list-alt icon-white"></i></button> </td>
	   <td style="text-align: center"><a href="subContratoPdf.php?idProceso=<?= $result['subcontrato_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
       <td style="text-align: center"><?=$opcion?></td>
       <td style="text-align: center"><?=$opcion2?></td>
  	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(76,<?= $result['subcontrato_id']; ?>)"><i class="icon-comment icon-white"></i></button> </td>
  </tr>
<?	
     }
     }
	 
?>
<tr><td colspan="9" style="text-align: center" >Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaMantenedorSubContratoVisar.php'); ?>


<?
}
?>
