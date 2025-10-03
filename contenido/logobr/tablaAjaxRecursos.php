<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 if (isset($_REQUEST['raiz']))
     {
          $raiz = $_REQUEST['raiz'];          
     }
	 if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];          
     }
     if ($raiz == 'undefined' || !$raiz) {
     	  $raiz=1;
     	 // print $raiz;
     }
     
     $idProyecto=$_COOKIE['Obra'];
     
	 $sql="SELECT presupuesto_id FROM presupuestopartida WHERE presupuestopartida_id = '$idPartida'";
	 $idPresupuesto=$base4->GetOne($sql);
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
     $perfilCodigo=$base->GetOne($sql);

	 //print $perfilCodigo;
	 
	 //QUERY LISTADO DATOS EN LA TABLA AND f.clase_id = 1

	if($raiz == 1){
	$sql="SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 rec.recurso_nombre , um.umedida_corto, um.umedida_corto, (presu.presupuestorecursos_recursocantidad * par.presupuestopartida_partidacantidad) AS recurso_cantidad 
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     JOIN ".$prefijo."LOGABA.familia AS f ON rec.familia_id = f.familia_id
     JOIN ".$prefijo."LOGPRE.presupuestopartida AS par ON presu.partida_codigo = par.presupuestopartida_id 
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P' 
     UNION 
     SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 p.partida_nombre , um.umedida_corto, um.umedida_corto, (presu.presupuestorecursos_recursocantidad * par.presupuestopartida_partidacantidad) AS recurso_cantidad 
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."LOGPRE.partida AS p ON presu.recurso_id = p.partida_codigo
     JOIN ".$prefijo."LOGABA.umedida AS um ON p.umedida_codigo = um.umedida_id
     JOIN ".$prefijo."LOGPRE.presupuestopartida AS par ON presu.partida_codigo = par.presupuestopartida_id 
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto'";
	}
	if($raiz > 1){
	 $sql="SELECT presu.presupuestorecursos_id".$raiz." AS presupuestorecursos_id, 
	 presu.presupuesto_id, presu.capitulo_codigo, presu.partida_codigo, 
	 presu.presupuestorecursos_partidacantidad, presu.recurso_id, presu.cargo_id, 
	 presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 rec.recurso_nombre , um.umedida_corto, (presu.presupuestorecursos_recursocantidad * par.presupuestopartida_partidacantidad) AS recurso_cantidad 
     FROM ".$prefijo."LOGPRE.presupuestorecursos".$raiz." AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     JOIN ".$prefijo."LOGABA.familia AS f ON rec.familia_id = f.familia_id 
     JOIN ".$prefijo."LOGPRE.presupuestopartida AS par ON presu.partida_codigo = par.presupuestopartida_id 
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P' AND presu.recurso_idpadre = '$idRecurso' 
     UNION      
     SELECT presu.presupuestorecursos_id".$raiz.", presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 p.partida_nombre , um.umedida_corto, (presu.presupuestorecursos_recursocantidad * par.presupuestopartida_partidacantidad) AS recurso_cantidad 
     FROM ".$prefijo."LOGPRE.presupuestorecursos".$raiz." AS presu 
     JOIN ".$prefijo."LOGPRE.partida AS p ON presu.recurso_id = p.partida_codigo
     JOIN ".$prefijo."LOGABA.umedida AS um ON p.umedida_codigo = um.umedida_id
     JOIN ".$prefijo."LOGPRE.presupuestopartida AS par ON presu.partida_codigo = par.presupuestopartida_id 
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto' AND presu.recurso_idpadre = '$idRecurso'";	     		
	
	}
	//print $sql;
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
	
	 $sql="SELECT presupuestocapitulo_id FROM presupuestopartida WHERE presupuestopartida_id = '$idPartida'";
	 $idCapitulo=$base4->GetOne($sql);

//se empieza a armar la tabla:
if ($idPartida != 'undefined') {
	
if($raiz == 1){
	$sql="SELECT p.partida_nombre FROM presupuestopartida AS pp JOIN partida AS p ON pp.partida_id = p.partida_codigo WHERE pp.presupuestopartida_id = '$idPartida'";
	$cabezera=$base4->GetOne($sql);
}
else{
	if($raiz==2){
		$sql="SELECT recurso_id FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'";
		$recurso=$base4->GetOne($sql);
		if($recurso>0){	
			if($recurso > '100000'){
				$sql="SELECT rec.recurso_nombre FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr JOIN ".$prefijo."LOGABA.recurso AS rec ON pr.recurso_id = rec.recurso_id WHERE pr.presupuestorecursos_id = '$idRecurso'";
			}
			else{
				$sql="SELECT partida_nombre FROM presupuestorecursos JOIN partida ON presupuestorecursos.recurso_id = partida.partida_codigo WHERE presupuestorecursos_id = '$idRecurso'";	
			}
			$cabezera=$base4->GetOne($sql);
		}	
		else{
			$sql="SELECT c.cargos_nombre FROM ".$prefijo."remuneracion.cargos AS c JOIN ".$prefijo."LOGPRE.presupuestorecursos AS pr ON c.cargos_codigo = pr.cargo_id WHERE pr.presupuestorecursos_id = '$idRecurso'";
			$cabezera=$base3->GetOne($sql);
		}
	}
	if($raiz==3){
		$sql="SELECT recurso_id FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'";
		$recurso=$base4->GetOne($sql);
		if($recurso>0){	
			if($recurso > '100000'){
				$sql="SELECT rec.recurso_nombre FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr JOIN ".$prefijo."LOGABA.recurso AS rec ON pr.recurso_id = rec.recurso_id WHERE pr.presupuestorecursos_id2 = '$idRecurso'";
			}
			else{
				$sql="SELECT partida_nombre FROM presupuestorecursos2 JOIN partida ON presupuestorecursos2.recurso_id = partida.partida_codigo WHERE presupuestorecursos_id2 = '$idRecurso'";	
			}
			$cabezera=$base4->GetOne($sql);
		}	
		else{
			$sql="SELECT c.cargos_nombre FROM ".$prefijo."remuneracion.cargos AS c JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS pr ON c.cargos_codigo = pr.cargo_id WHERE pr.presupuestorecursos_id2 = '$idRecurso'";
			$cabezera=$base3->GetOne($sql);
		}
		$sql="SELECT recurso_idpadre FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'"; 
		$idRecurso=$base4->GetOne($sql);
	}
}
//print $idPartida." -".$idCapitulo." - ".$idPresupuesto." - ".$idRecurso. " - ".$raiz;
if($raiz == 1){ $nivel='- "NIVEL 1"'; }
if($raiz == 2){ $nivel='- "NIVEL 2"'; }
if($raiz == 3){ $nivel='- "NIVEL 3"'; }

if($idRecurso == undefined || $raiz == 1){ $idRecurso = 0; }

?>
<p>Detalle</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
	<tr>
		<th align="left" width="100%"><?php if($raiz > 1) { ?><a href="javascript:refrescarTablaRecursosObra(<?=$idPartida; ?>,<?=$raiz2=$raiz-1;?>,<?=$idRecurso; ?>)"><?php } ?><?= $cabezera;?> <?= $nivel;?><?php if($raiz > 1) { ?></a> <?php } ?></th>
	</tr>
</table>
<table class="table table-bordered table-striped" >
	
    <tr height="20">
	  		<th width="5%" style="text-align: center">N</th>
	  		<th width="25%" style="text-align: center">Nombre</th>
			<th width="5%" style="text-align: center">UM</th>
			<th width="5%" style="text-align: center"></th>
			<th width="8%" style="text-align: center">Cantidad.</th>
			<th width="15%" style="text-align: center">Fecha en Obra</th>
			<th width="10%" style="text-align: center">Presupuesto</th>
			<th width="10%" style="text-align: center">Solicitado</th>
			<th width="10%" style="text-align: center">Saldo</th>
	</tr>
<?     
 	 $i=1;
	 $array = array(); 
	 ////////////////////////////////////LISTADO COMPLETO	
	 $cantidad3=0;	 
     foreach($results AS $result) 
     {	
	 $cantidad3 = 0;
	 $sql="SELECT SUM(detallesolicitudmaterialtemp_cantidad) FROM detallesolicitudmaterialtemp WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."'";
	 $cantidad2=$base8->GetOne($sql);
	 if($cantidad2 == ''){ $cantidad2 = '0.00000'; }
	 
	 /////////////////////////////////////////////////
	 
	 if($raiz == 1){
	 	
	 	$sql = "SELECT recurso_id 
	 		 	FROM presupuestorecursos  
	 		 	WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."'";
	 	$recurs=$base4->GetOne($sql);

	 			$sql = "SELECT DISTINCT(p.presupuesto_id) 
	 					FROM presupuestorecursos pr
	 					JOIN presupuesto p ON pr.presupuesto_id = p.presupuesto_id
	 					WHERE p.proyecto_codigo = '$idProyecto'";
	 		     $presupuestos=$base4->GetArray($sql);
	 		     	 	
	 		    foreach ($presupuestos as $presupuesto){
	 		    

		 		     $sql="SELECT ds.presupuestorecursos_id 
		 		     	   FROM ".$prefijo."LOGOBR.detallesolicitudmaterial ds 
		 		     	   JOIN ".$prefijo."LOGPRE.presupuestorecursos pr ON ds.presupuestorecursos_id = pr.presupuestorecursos_id 
		 		     	   JOIN ".$prefijo."LOGPRE.presupuesto p ON pr.presupuesto_id = p.presupuesto_id 
		 		     	   WHERE p.presupuesto_id = '".$presupuesto['presupuesto_id']."' 
		 		     	   AND pr.recurso_id = '$recurs'";
		 		     $IDRecur=$base4->GetOne($sql);	   

		 		     if($IDRecur>0){
		 		     	   $sql="SELECT SUM(d.detallesolicitudmaterial_cantidad) 
				 	   			 FROM detallesolicitudmaterial d  
				 	   			 WHERE d.presupuestorecursos_id = '$IDRecur'";
						   $cantidadTemp=$base8->GetOne($sql);

						   $cantidad3=$cantidad3+$cantidadTemp; 
		 		     }	   
					  
	 			}
	 		     
	 }
	 
     if($raiz == 2){
	 	
	 	$sql = "SELECT recurso_id 
	 		 	FROM presupuestorecursos2  
	 		 	WHERE presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."'";
	 	$recurs=$base4->GetOne($sql);

	 			$sql = "SELECT DISTINCT(p.presupuesto_id) 
	 					FROM presupuestorecursos2 pr
	 					JOIN presupuesto p ON pr.presupuesto_id = p.presupuesto_id
	 					WHERE p.proyecto_codigo = '$idProyecto'";
	 		     $presupuestos=$base4->GetArray($sql);
	 		     	 	
	 		    foreach ($presupuestos as $presupuesto){
	 		    

		 		     $sql="SELECT ds.presupuestorecursos_id 
		 		     	   FROM ".$prefijo."LOGOBR.detallesolicitudmaterial ds 
		 		     	   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 pr ON ds.presupuestorecursos_id = pr.presupuestorecursos_id2 
		 		     	   JOIN ".$prefijo."LOGPRE.presupuesto p ON pr.presupuesto_id = p.presupuesto_id 
		 		     	   WHERE p.presupuesto_id = '".$presupuesto['presupuesto_id']."' 
		 		     	   AND pr.recurso_id = '$recurs'";
		 		     $IDRecur=$base4->GetOne($sql);	   

		 		     if($IDRecur>0){
		 		     	   $sql="SELECT SUM(d.detallesolicitudmaterial_cantidad) 
				 	   			 FROM detallesolicitudmaterial d  
				 	   			 WHERE d.presupuestorecursos_id2 = '$IDRecur'";
						   $cantidadTemp=$base8->GetOne($sql);

						   $cantidad3=$cantidad3+$cantidadTemp; 
		 		     }	   
					  
	 			}
	 		     
	 }
	 
     if($raiz == 3){
	 	
	 	$sql = "SELECT recurso_id 
	 		 	FROM presupuestorecursos3  
	 		 	WHERE presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."'";
	 	$recurs=$base4->GetOne($sql);

	 			$sql = "SELECT DISTINCT(p.presupuesto_id) 
	 					FROM presupuestorecursos3 pr
	 					JOIN presupuesto p ON pr.presupuesto_id = p.presupuesto_id
	 					WHERE p.proyecto_codigo = '$idProyecto'";
	 		     $presupuestos=$base4->GetArray($sql);
	 		     	 	
	 		    foreach ($presupuestos as $presupuesto){
	 		    

		 		     $sql="SELECT ds.presupuestorecursos_id 
		 		     	   FROM ".$prefijo."LOGOBR.detallesolicitudmaterial ds 
		 		     	   JOIN ".$prefijo."LOGPRE.presupuestorecursos3 pr ON ds.presupuestorecursos_id = pr.presupuestorecursos_id3 
		 		     	   JOIN ".$prefijo."LOGPRE.presupuesto p ON pr.presupuesto_id = p.presupuesto_id 
		 		     	   WHERE p.presupuesto_id = '".$presupuesto['presupuesto_id']."' 
		 		     	   AND pr.recurso_id = '$recurs'";
		 		     $IDRecur=$base4->GetOne($sql);	   

		 		     if($IDRecur>0){
		 		     	   $sql="SELECT SUM(d.detallesolicitudmaterial_cantidad) 
				 	   			 FROM detallesolicitudmaterial d  
				 	   			 WHERE d.presupuestorecursos_id3 = '$IDRecur'";
						   $cantidadTemp=$base8->GetOne($sql);

						   $cantidad3=$cantidad3+$cantidadTemp; 
		 		     }	   
					  
	 			}
	 		     
	 }
	 
	 
	 /////////////////////////////////////////////////////
	 
	 $cantidad = $cantidad2 + $cantidad3;
	 
	 $sql="SELECT detallesolicitudmaterialtemp_id FROM detallesolicitudmaterialtemp WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."'";
	 $idMaterialTemp=$base8->GetOne($sql);
	 
	 //print $result['recurso_cantidad'];

	 $saldo = $result['recurso_cantidad'] - $cantidad;
	 $raiz2=$raiz+1;
	 if($cantidad == ""){ $cantidad = '0.00000'; }
	 ?>
  <tr height="20" >
       <td style="text-align: center"><?=$result['presupuestorecursos_id']; ?></td>
	   <td style="text-align: left" <?php if($raiz < 3) { ?>onclick="refrescarTablaRecursosObra(<?=$idPartida; ?>,<?=$raiz2;?>,<?=$result['presupuestorecursos_id']; ?>)" <?php } ?>><?=$result['recurso_nombre']; ?> </td>
	   <td style="text-align: center"><?=$result['umedida_corto']; ?></td>
	   <td style="text-align: center"><?php if($raiz < 3 && $result['recurso_id'] < '100000' && $result['recurso_id'] > '0') { ?><img src="<?=IMAGENES_DIR; ?>show_info.png" width="17px" height="17px" border="0" /><?php } ?></td>
 
	   <td style="text-align: center"><?php if($result['recurso_id'] > '100000' || $result['cargo_id'] > '0') { ?><input type="text" id="cantidadInp<?=$i; ?>" class="input-mini" value="<?=$cantidad2;?>" size="4" onblur="ingresarCantidadPresupuestoObra(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idRecurso; ?>,<?=$raiz;?>)"/><?php } ?></td>
	   <td style="text-align: center"><?php if($cantidad2 > '0.00000' && ($result['recurso_id'] > '100000' || $result['cargo_id'] > '0')) { ?><button class="btn btn-primary" name="modificar" type="button" onclick="ventana(13,<?=$idMaterialTemp; ?>)"><i class="icon-calendar icon-white"></i></button><?php } ?></td>
	   <td style="text-align: right"><?php if($result['recurso_id'] > '100000' || $result['cargo_id'] > '0') { ?><?=formatoNumero2($result['recurso_cantidad'],2); ?><?php } ?></td>
 	   <td style="text-align: right"><?php if($result['recurso_id'] > '100000' || $result['cargo_id'] > '0') { ?><?=formatoNumero2($cantidad,2); ?><?php } ?></td>
 	   <td style="text-align: right"><?php if($result['recurso_id'] > '100000' || $result['cargo_id'] > '0') { ?><?=formatoNumero2($saldo,2); ?><?php } ?></td>
  </tr>
<?	
	$i++;
 
     }
	
?>

</table>	


<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	<?if(($idProyecto!=120)&&($idProyecto!=130)){?>
	<tr height="20">
		<td align="right" width="100%"><button class="btn btn-primary" name="modificar" type="button" onclick="ventana(15,<?= $raiz; ?>,<?= $idPartida;?>)"><i class="icon-plus icon-white"></i></button>
		</td>
	</tr>
	<?}else?>
	<?if(($idProyecto==120)||($idProyecto==130)){?>
	<tr height="20">
		<td align="right" width="100%"><button class="btn btn-primary" name="modificar" type="button" onclick="ventana(113,<?= $raiz; ?>,<?= $idPartida;?>)"><i class="icon-plus icon-white"></i></button>
		</td>
	</tr>
	<?}?>
</table>

<?
}
}
?>
