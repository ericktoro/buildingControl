<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['ordenCompra']))
     {
          $ordenCompra = $_REQUEST['ordenCompra'];
         // print $ordenCompra;
     }
	 if (isset($_REQUEST['tipoDocumento']))
     {
          $tipoDocumento = $_REQUEST['tipoDocumento'];
     }
     
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


	$sql="SELECT `movimientobodegadetalletemp`.*, 
		  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
		  `".$prefijo."LOGABA`.`umedida`.umedida_nombre,
		  `".$prefijo."LOGPRE`.`partida`.partida_nombre
		  FROM
		  `movimientobodegadetalletemp`
		  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`movimientobodegadetalletemp`.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
		  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`movimientobodegadetalletemp`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
		  LEFT OUTER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`movimientobodegadetalletemp`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
		  LEFT OUTER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo) 
		  WHERE `movimientobodegadetalletemp`.usuario_id = '$nombreUsuario'";
	
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);
	 //print $sql;
	 
	//print ''.$tipoDocumento;
    //if($tipoDocumento == 'VALCO'){ $op=1; }
    //else{ $op=2; }
	$op=1;
?>
<p>Detalle</p>
<table class="table table-bordered table-striped">
    <tr >
            <td colspan="5" width="100%" style="text-align: right"><button class="btn btn-primary" type="button" onclick="ventana(37,'<?= $nombreUsuario; ?>',<?= $idProyecto; ?>,<?=$op;?>)"><i class="icon-plus icon-white"></i></button>
            </td>
	</tr>
    <tr >
            <th width="30%" style="text-align: center">Descripcion</th>
			<th width="10%" style="text-align: center">U.M.</th>
			<th width="20%" style="text-align: center">Cantidad</th>
			<th width="35%" style="text-align: center">Partida</th>
			<th width="5%" style="text-align: center"></th>
	</tr>
<?     
 	 $x=0;
	 
 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {		
     $z=$x;
    

	?>
	<tr >
	           <td style="text-align: left"><?=$result['recurso_nombre'];?></td>
	           <td style="text-align: center"><?=$result['umedida_nombre'];?> </td>
			   <td style="text-align: right"><?=$result['cantidad_digitada'];?></td>
			   <td style="text-align: left"><?=$result['partida_nombre'];?></td>	
			   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="borrarTempSalidaBodega(<?= $result['movimientobodegadetalletemp_id']; ?>)"><i class="icon-minus icon-white"></i></button>
			   </td>
	</tr>
				  
	<?php 	
	//print $x;			  
	$x++;

	
	}
	
?>

<tr><td colspan="5" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr>
<tr><td colspan="5" style="text-align: center">
	<button class="btn btn-primary" id="guardars" type="button" onclick="guardarSalidaBodega('<?=$nombreUsuario?>',<?=$idProyecto?>)"><i class="icon-ok icon-white"></i> Guardar</button>
</td></tr></table>	
	
<?
}
?>
