<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
     }
	
	 //QUERY LISTADO DATOS EN LA TABLA
     //$sql = "SELECT p.*, u.umedida_corto FROM ".$prefijo."LOGPRE.partida AS p JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM ".$prefijo."LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
	 ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
	  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
	  AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."' ORDER BY presupuestocapitulo_orden";
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);
//se empieza a armar la tabla:

?>
<table class="table table-bordered table-striped">
    <tr >
	  		<th width="20%" style="text-align: center">N</th>
	  		<th width="60%" style="text-align: center">Nombre</th>
			<th width="20%" style="text-align: center"></th>
	</tr>
<?     
 
     foreach($results AS $result)
     {	
   /*  	
?>
	
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center">Capitulo</td>
	   <td align="left" ><?=$result['capitulo_nombre']; ?></td>
	   <td align="left"></td>
  </tr>
<? 
*/
	////////////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////PARTIDAS/////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////////
	
	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto 
	 FROM ".$prefijo."LOGPRE.presupuestopartida AS pr 
	 JOIN ".$prefijo."LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
	 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
	 WHERE pr.presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."' ORDER BY p.partida_nombre";
	 //print $sql;
	 $resultas2= $base4->Execute($sql);
	 $cuenta_registros2=$resultas2->RecordCount();
	 $results2= $base4->GetArray($sql);

	 foreach($results2 AS $result2)
     {
     	/*
?>
  <tr height="25" style="background-color:<?= $color4; ?>" onMouseOver="this.style.backgroundColor='<?= $color5; ?>'" onMouseOut="this.style.backgroundColor='<?= $color4; ?>'">
       <td align="center">Partida</td>
	   <td align="left" ><?=$result2['partida_nombre']; ?></td>
	   <td align="center"><?=$result2['umedida_corto']; ?></td>
  </tr>
<?
  */   	
	 
	 ///////////////////////////////////////////////////////////////////////////////////
	 //////////////////////////////////////////////////////////////////////////////////////
	 ///////////////////////////////////////Recursos///////////////////////////////////
	 /////////////////////////////////////////////////////////////////////////////////////
	 
     $sql="SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 rec.recurso_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P'
     UNION 
     SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 p.partida_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."LOGPRE.partida AS p ON presu.recurso_id = p.partida_codigo
     JOIN ".$prefijo."LOGABA.umedida AS um ON p.umedida_codigo = um.umedida_id
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.presupuesto_id = '$idPresupuesto'
     UNION 
     SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 c.cargos_nombre, 'DIA' 
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."remuneracion.cargos AS c ON presu.cargo_id = c.cargos_codigo 
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.cargo_id <> 0 AND 
     presu.recurso_id = 0 AND presu.presupuesto_id = '$idPresupuesto' ";
     $resultas3= $base4->Execute($sql);
	 $cuenta_registros3=$resultas3->RecordCount();
	 $results3= $base4->GetArray($sql);

	 foreach($results3 AS $result3)
     {
     if($result3['recurso_id'] >= 100000 || $result3['cargo_id'] > 0) {
     if($result3['recurso_id'] >= 100000){ $opcion=1; $idRec=$result3['recurso_id']; }
     if($result3['cargo_id'] > 0){ $opcion=2; $idRec=$result3['cargo_id']; }
     	
 ?>    
     <tr height="25">
	   <td style="text-align: center">Recurso Nivel 1</td>
	   <td style="text-align: left"><?=$result3['recurso_nombre']; ?> - <?=$result3['umedida_corto']; ?> </td>
	   <td style="text-align: center"><input type="text" class="input-mini" id="precio<?=$i; ?>" value="<?= redondearNumero($result3['recurso_precio']); ?>" size="8" onblur="cambiarValorPresupuestos(this.value,<?=$idRec; ?>,<?=$idPresupuesto; ?>,<?=$opcion; ?>)" /> </td>
	 </tr>
<?php   
     }
	//////////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////////////RAIZ 2////////////////////////////////////////

	$sql="SELECT presu.presupuestorecursos_id2 AS presupuestorecursos_id, 
	 presu.presupuesto_id, presu.capitulo_codigo, presu.partida_codigo, 
	 presu.presupuestorecursos_partidacantidad, presu.recurso_id, presu.cargo_id, 
	 presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 rec.recurso_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P' AND presu.recurso_idpadre = '".$result3['presupuestorecursos_id']."'
     UNION      
     SELECT presu.presupuestorecursos_id2, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 p.partida_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS presu 
     JOIN ".$prefijo."LOGPRE.partida AS p ON presu.recurso_id = p.partida_codigo
     JOIN ".$prefijo."LOGABA.umedida AS um ON p.umedida_codigo = um.umedida_id
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.presupuesto_id = '$idPresupuesto' AND presu.recurso_idpadre = '".$result3['presupuestorecursos_id']."'
     UNION 
     SELECT presu.presupuestorecursos_id2 AS presupuestorecursos_id, 
	 presu.presupuesto_id, presu.capitulo_codigo, presu.partida_codigo, 
	 presu.presupuestorecursos_partidacantidad, presu.recurso_id, presu.cargo_id, 
	 presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 c.cargos_nombre, 'DIA' 
     FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS presu 
     JOIN ".$prefijo."remuneracion.cargos AS c ON presu.cargo_id = c.cargos_codigo 
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.cargo_id <> 0 AND 
     presu.recurso_id = 0 AND presu.presupuesto_id = '$idPresupuesto' AND presu.recurso_idpadre = '".$result3['presupuestorecursos_id']."'";	     		

	 $resultas4= $base4->Execute($sql);
	 $cuenta_registros4=$resultas4->RecordCount();
	 $results4= $base4->GetArray($sql);

	 foreach($results4 AS $result4)
     {
     	if($result4['recurso_id'] >= 100000 || $result4['cargo_id'] > 0) {
     	if($result4['recurso_id'] >= 100000){ $opcion=1; $idRec=$result4['recurso_id']; }
     	if($result4['cargo_id'] > 0){ $opcion=2; $idRec=$result4['cargo_id']; }
 ?>    
     <tr height="25" style="background-color:<?= $color9; ?>" onMouseOver="this.style.backgroundColor='<?= $color10; ?>'" onMouseOut="this.style.backgroundColor='<?= $color9; ?>'">
	   <td class="sized1" align="center">Recurso Nivel 2</td>
	   <td class="sized1" align="left"><?=$result4['recurso_nombre']; ?> - <?=$result4['umedida_corto']; ?> </td>
	   <td class="sized1" align="center"><input type="text" id="precio<?=$i; ?>" value="<?= redondearNumero($result4['recurso_precio']); ?>" size="8" onblur="cambiarValorPresupuestos(this.value,<?=$idRec; ?>,<?=$idPresupuesto; ?>,<?=$opcion; ?>)" /></td>
	 </tr>
<?php   
     	}
	///////////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////RECURSO 3 /////////////////////////////////////////

     $sql="SELECT presu.presupuestorecursos_id3 AS presupuestorecursos_id, 
	 presu.presupuesto_id, presu.capitulo_codigo, presu.partida_codigo, 
	 presu.presupuestorecursos_partidacantidad, presu.recurso_id, presu.cargo_id, 
	 presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 rec.recurso_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P' AND presu.recurso_idpadre = '".$result4['presupuestorecursos_id']."'
     UNION      
     SELECT presu.presupuestorecursos_id3, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 p.partida_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS presu 
     JOIN ".$prefijo."LOGPRE.partida AS p ON presu.recurso_id = p.partida_codigo
     JOIN ".$prefijo."LOGABA.umedida AS um ON p.umedida_codigo = um.umedida_id
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.presupuesto_id = '$idPresupuesto' AND presu.recurso_idpadre = '".$result4['presupuestorecursos_id']."'
     UNION 
     SELECT presu.presupuestorecursos_id3 AS presupuestorecursos_id, 
	 presu.presupuesto_id, presu.capitulo_codigo, presu.partida_codigo, 
	 presu.presupuestorecursos_partidacantidad, presu.recurso_id, presu.cargo_id, 
	 presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 c.cargos_nombre, 'DIA' 
     FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS presu 
     JOIN ".$prefijo."remuneracion.cargos AS c ON presu.cargo_id = c.cargos_codigo 
     WHERE presu.partida_codigo = '".$result2['presupuestopartida_id']."' AND presu.cargo_id <> 0 AND 
     presu.recurso_id = 0 AND presu.presupuesto_id = '$idPresupuesto' AND presu.recurso_idpadre = '".$result4['presupuestorecursos_id']."'";	     		

	 $resultas5= $base5->Execute($sql);
	 $cuenta_registros5=$resultas4->RecordCount();
	 $results5= $base4->GetArray($sql);

	 foreach($results5 AS $result5)
     {
     	if($result5['recurso_id'] >= 100000 || $result5['cargo_id'] > 0) {
     	if($result5['recurso_id'] >= 100000){ $opcion=1; $idRec=$result5['recurso_id']; }
     	if($result5['cargo_id'] > 0){ $opcion=2; $idRec=$result5['cargo_id']; }
 ?>    
     <tr height="25" style="background-color:<?= $color10; ?>" onMouseOver="this.style.backgroundColor='<?= $color11; ?>'" onMouseOut="this.style.backgroundColor='<?= $color10; ?>'">
	   <td class="sized1" align="center">Recurso Nivel 3</td>
	   <td class="sized1" align="left"><?=$result5['recurso_nombre']; ?> - <?=$result5['umedida_corto']; ?> </td>
	   <td class="sized1" align="center"><input type="text" id="precio<?=$i; ?>" value="<?= redondearNumero($result5['recurso_precio']); ?>" size="8" onblur="cambiarValorPresupuestos(this.value,<?=$idRec; ?>,<?=$idPresupuesto; ?>,<?=$opcion; ?>)" /></td>
	 </tr>
<?php   
     	}
     }
	
     }
     }
     }
    }
?>
</table>	
<?
}
?>
