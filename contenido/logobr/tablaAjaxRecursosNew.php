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
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 $idProyecto=$_COOKIE['Obra'];

     $sql="SELECT ds.*, r.recurso_nombre, u.umedida_corto 
     FROM ".$prefijo."LOGOBR.detallesolicitudmaterialtemp AS ds
     JOIN ".$prefijo."LOGABA.recurso AS r ON ds.recursoreferido_id = r.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS ru ON r.recurso_id = ru.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS u ON ru.umedida_id = u.umedida_id
     WHERE ds.usuario_id = '$nombreUsuario' AND ds.obra_id = '$idProyecto' 
     AND ds.presupuestorecursos_id = 0 AND ru.recursoumedida_tipo = 'P'";
	 //print $sql;
	 $resultas= $base8->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base8->GetArray($sql);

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
<p>Detalle No Presupuestado</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
	<tr>
		<td align="left" width="80%"><?php if($raiz > 1) { ?><a href="javascript:refrescarTablaRecursosObra(<?=$idPartida; ?>,<?=$raiz2=$raiz-1;?>,<?=$idRecurso; ?>)"><?php } ?><?= $cabezera;?> <?= $nivel;?><?php if($raiz > 1) { ?></a> <?php } ?></td>
	</tr>
</table>
<table class="table table-bordered table-striped">
    <tr height="20">
	  		<th width="5%" style="text-align: center">N</th>
	  		<th width="40%" style="text-align: center">Nombre</th>
			<th width="5%" style="text-align: center">UM</th>
			<th width="8%" style="text-align: center">Cantidad.</th>
			<th width="15%" style="text-align: center">Fecha en Obra</th>
			<th width="15%" style="text-align: center"></th>
	</tr>
<?     
 	 $i=1;
	 $array = array(); 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {		
	 
	 $sql="SELECT SUM(detallesolicitudmaterialtemp_cantidad) FROM detallesolicitudmaterialtemp WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."'";
	 $cantidad2=$base8->GetOne($sql);
	 if($cantidad2 == ''){ $cantidad2 = '0.00000'; }
	 $sql="SELECT SUM(detallesolicitudmaterial_cantidad) FROM detallesolicitudmaterial WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."'";
	 $cantidad3=$base8->GetOne($sql);
	 $cantidad = $cantidad2 + $cantidad3;
	 
	 $sql="SELECT detallesolicitudmaterialtemp_id FROM detallesolicitudmaterialtemp WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."'";
	 $idMaterialTemp=$base8->GetOne($sql);

	 $saldo = $result['presupuestorecursos_recursocantidad'] - $cantidad;
	 $raiz2=$raiz+1;
	 if($cantidad == ""){ $cantidad = '0.00000'; }
	 ?>
  <tr height="20">
       <td style="text-align: center"><?=$result['recursoreferido_id']; ?></td>
	   <td style="text-align: left"><?=$result['recurso_nombre']; ?> </td>
	   <td style="text-align: center"><?=$result['umedida_corto']; ?></td>
	   <td style="text-align: center"><?=$result['detallesolicitudmaterialtemp_cantidad']; ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(13,<?=$result['detallesolicitudmaterialtemp_id']; ?>)"><i class="icon-calendar icon-white"></i></button>
	   </td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="eliminarMaterialSolic(<?=$result['detallesolicitudmaterialtemp_id']; ?>,<?= $raiz;?>,<?= $idPartida;?>)"><i class="icon-minus icon-white"></i></button>
	   </td>
 </tr>
<?	
	$i++;

     }
	
?>

</table>	
<?
}
}
?>
