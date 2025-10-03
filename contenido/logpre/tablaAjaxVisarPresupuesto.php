<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	//print 'ddd'.$nombreUsuario;
	
	$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
    $perfilCodigo=$base->GetOne($sql);
	//$perfilCodigo = 10;
	
	if($perfilCodigo == 30 || $perfilCodigo == 10){ $condicion=" AND (presupuesto.presupuestoestado_id = 1 OR presupuesto.presupuestoestado_id = 4
											   OR presupuesto.presupuestoestado_id = 6 OR presupuesto.presupuestoestado_id = 8 
											   OR presupuesto.presupuestoestado_id = 10) "; 	
							 $boton1 = 2;
	                         $boton2 = 1;	
							}
	if($perfilCodigo == 330){ $condicion=" AND presupuesto.presupuestoestado_id = 2 "; 
							  $boton1 = 3;
	                          $boton2 = 4;
							}
	if($perfilCodigo == 150 || $perfilCodigo == 80){ $condicion=" AND presupuesto.presupuestoestado_id = 3 "; 
													 $boton1 = 5;
	                          						 $boton2 = 6;	
												    }
	if($perfilCodigo == 90){ $condicion=" AND presupuesto.presupuestoestado_id = 5 "; 
							 $boton1 = 7;
	                       	 $boton2 = 8;	
						   }
	if($perfilCodigo == 340){ $condicion=" AND presupuesto.presupuestoestado_id = 7 "; 
							  $boton1 = 9;
	                          $boton2 = 10;
							}
	//print $perfilCodigo;
	
	$sql=" SELECT 
			  presupuesto.presupuesto_id,
			  presupuesto.presupuesto_nombre,
			  presupuesto.proyecto_codigo,
			  presupuesto.presupuestobase_id,
			  presupuesto.presupuesto_version,
			  DATE_FORMAT(presupuesto.presupuesto_fecha,'%d-%m-%Y') as presupuesto_fecha,
			  presupuesto.presupuesto_uf,
			  presupuestoestado.presupuestoestado_nombre
			FROM
			  presupuestoestado
			  INNER JOIN presupuesto ON (presupuestoestado.presupuestoestado_id = presupuesto.presupuestoestado_id)
			WHERE
			  presupuesto.proyecto_codigo = $idProyecto $condicion
		 ";
		 //print $sql;
	$resultado= $base4->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base4->GetArray($sql);
	// print $sql;
//usuario_id
?>
<fieldset>
<legend>Detalle</legend>
  <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="20">
	  		<th width="20%">N Presupuesto</th>
            <th width="20%">Version</th>
			<th width="20%">Fecha </th>
			<th width="5%">Pdf </th>
			<th width="5%"></th>
			<th width="5%"></th>
			<th width="5%"></th>
			<th width="5%"></th>
	</tr>
<?     

	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results as $result) 
     {
     
     $imagenPdf=IMAGENES_DIR."pdf.png";
	
	?>
	<tr height="20">
	           <td class="total" align="center"><?=$result['presupuesto_id'];?></td>
	           <td class="total" align="center"><?=$result['presupuesto_version'];?></td>
			   <td class="total" align="center"><?=$result['presupuesto_fecha'];?></td>
			   <td class="total" align="center"><a href="reportePresupustoDetalladoPdf.php?idProyecto=<?=$idProyecto?>&vers=<?=$result['presupuesto_version']?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="25" height="25" /></a></td>
			   <td class="total" align="center"><input type="button" name="ver2" value="Comentario" class="boton" onClick="ventana(109,<?=$result['presupuesto_id'];?>);"></td>
			   <td class="total" align="center"><input type="button" name="ver" value="Aprobar" class="boton" onClick="ventana(110,<?=$result['presupuesto_id'];?>,<?=$perfilCodigo?>);"></td>
			   <td class="total" align="center"><? if($perfilCodigo != 30) {?> <input type="submit" name="modificar" value="Rechazar" class="boton" onClick="ventana(111,<?=$result['presupuesto_id'];?>,<?=$perfilCodigo?>);"> <? } ?></td>
			   <td class="total" align="center"><? if($perfilCodigo = 340) {?> <input type="submit" name="subir" value="Subir" class="boton" onClick="ventana(112,<?=$result['presupuesto_id'];?>,<?=$perfilCodigo?>);"> <? } ?></td>
	</tr>
	
	<?php  
	$x++;


	}

?>

<tr><td colspan="7" align="center" class="total" height="20">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	
</fieldset>
<?
}
?>
