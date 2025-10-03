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
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
	 ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
	  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
	  AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."' ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultas=$base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
//se empieza a armar la tabla:

?>

<table width="100%" class="table table-bordered table-striped">
    <tr >
	  		<th width="10%" style="text-align: center">Orden</th>
	  		<th width="60%" style="text-align: center">Nombre</th>
			<th width="15%" style="text-align: center"></th>
			<th width="15%" style="text-align: center"></th>
	</tr>
<?     
 	 $x=1;
     foreach($results AS $result)
     {			
     	
?>
	
  <tr height="25">
       <td style="text-align: center"><?=$result['presupuestocapitulo_orden']; ?></td>
	   <td style="text-align: left"><?=$result['capitulo_nombre']; ?></td>
	   <td style="text-align: center"><?php if($x > 1) { ?><button class="btn btn-primary" type="button" onclick="subirOrdenCapituloPresupuesto(<?= $result['presupuestocapitulo_id']; ?>,<?= $idPresupuesto; ?>)"><i class="icon-arrow-up icon-white"></i></button> <?php }?></td>
 	   <td style="text-align: center"><?php if($cuenta_registros > $x) { ?>	<button class="btn btn-primary" type="button" onclick="bajarOrdenCapituloPresupuesto(<?= $result['presupuestocapitulo_id']; ?>,<?= $idPresupuesto; ?>)"><i class="icon-arrow-down icon-white"></i></button>	<?php }?></td>
 </tr>
<? 
    $x++;
   }
?>
</table>	

<?
}
?>
