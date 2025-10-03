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
     //print $perfilCodigo;
     //paginar 
		
	
	 if($perfilCodigo == 40  ){ $query=" AND `inventario`.inventario_estado = 2 "; }
	 if($perfilCodigo == 60 ){ $query=" AND `inventario`.inventario_estado = 3 "; }
	 if($perfilCodigo == 50 ){ $query=" AND `inventario`.inventario_estado = 5 "; }
	 if($perfilCodigo == 80 ){ $query=" AND `inventario`.inventario_estado = 7 "; }
	 if($perfilCodigo == 150  ){ $query=" AND (`inventario`.inventario_estado = 5 OR `inventario`.inventario_estado = 7) "; }
	 if($perfilCodigo == 210 || $perfilCodigo == 10){ $query=" AND `inventario`.inventario_estado = 9 "; }
	
	
	if($query != ''){
     
     $sql=" SELECT 
			  `inventario`.inventario_codigo,
			  DATE_FORMAT(`inventario`.inventario_fecha, '%d-%m-%Y') AS inventario_fecha,
			  `inventario`.inventario_estado
			FROM
			  `inventario`
			WHERE
			  `inventario`.proyecto_codigo = $idProyecto $query ";
	if($busqueda != ''){ $sql.=" AND `inventario`.inventario_codigo = $busqueda "; }		  
	$sql.="	ORDER BY `inventario`.inventario_fecha DESC";
	
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);
	 
	 }
	// print $sql;
    //<a href="javascript:ventana(66)">.</a>
?>
 <br>
<p>Detalle Ingresado</p>

<table class="table table-bordered table-striped">

    <tr >
	  		<th width="5%"  style="text-align: center">Folio Inventario</th>
	  		<th width="10%" style="text-align: center">Fecha</th>
			<th width="5%"  style="text-align: center"></th>
			<th width="5%"  style="text-align: center">Aprobar</th>
			<th width="5%"  style="text-align: center">Rechazar</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO	
	 if($query != ''){	 
     foreach($results as $result) 
     {	

	 if($result['inventario_estado'] == 2) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs8('.$result['inventario_codigo'].',\''.$nombreUsuario.'\',3)"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(89,'.$result['inventario_codigo'].',\''.$nombreUsuario.'\',4)"><i class="icon-minus icon-white"></i></button>'; 
	 }
	 if($result['inventario_estado'] == 3) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs8('.$result['inventario_codigo'].',\''.$nombreUsuario.'\',5)"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(89,'.$result['inventario_codigo'].',\''.$nombreUsuario.'\',6)"><i class="icon-minus icon-white"></i></button>'; 
					
	 }
	 if($result['inventario_estado'] == 5) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs8('.$result['inventario_codigo'].',\''.$nombreUsuario.'\',7)"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(89,'.$result['inventario_codigo'].',\''.$nombreUsuario.'\',8)"><i class="icon-minus icon-white"></i></button>'; 
	 }
	 if($result['inventario_estado'] == 7) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs8('.$result['inventario_codigo'].',\''.$nombreUsuario.'\',9)"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(89,'.$result['inventario_codigo'].',\''.$nombreUsuario.'\',10)"><i class="icon-minus icon-white"></i></button>'; 
	 }
	 if($result['inventario_estado'] == 9) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs8('.$result['inventario_codigo'].',\''.$nombreUsuario.'\',11)"><i class="icon-ok icon-white"></i></button>'; 
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(89,'.$result['inventario_codigo'].',\''.$nombreUsuario.'\',12)"><i class="icon-minus icon-white"></i></button>'; 
	 }

?>
  <tr>        
       <td style="text-align: center"><?=$result['inventario_codigo']; ?> <input name="" type="hidden"  id="proyecto_codigo" value="<?=$idProyecto?>"/></td>
	   <td style="text-align: center"><?=$result['inventario_fecha']; ?> </td>
	   <td style="text-align: center"><a href="contenido/logobr/exportaciones/excelControlInventarioDetalle.php?inventario_codigo=<?= $result['inventario_codigo']?>"><img src="<?= IMAGENES_DIR ?>xls.png" width="25px" height="25px" border="0" /></a> </td>
       <td style="text-align: center"><?= $opcion; ?></td>
       <td style="text-align: center"><?= $opcion2; ?></td>
  </tr>
<?	

     }
	 }
?>
<tr><td colspan="5" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr></table>	



<?
}
?>
