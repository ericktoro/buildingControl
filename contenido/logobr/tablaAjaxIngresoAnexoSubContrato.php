<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['subcontrato_id']))
     {
          $subcontrato_id = $_REQUEST['subcontrato_id']; 
     }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion']; 
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $fechaActual=date('Y-m-d');
	 
	 session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
     $perfilCodigo=$base->GetOne($sql);
     //print $perfilCodigo;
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
		
		//print 'ddd'.$perfilCodigo;
		
	if($opcion == 1){	
	
	     $sql="DELETE FROM subcontratodetalletemp WHERE usuario_id = '$nombreUsuario'";
		 $base8->Execute($sql);
		 /*
		 $sql=" SELECT 
				  COALESCE(MAX(`anexo`.anexo_codigo),0)
				FROM
				  `anexo`
				WHERE
				  `anexo`.subcontrato_id = $subcontrato_id";
		$anexo= $base8->GetOne($sql);
		*/
		/*
		if($anexo > 0){
		
		 $sql=" SELECT 
		          anexodetalle.anexodetalle_descripcion as subcontratodetalle_descripcion,
				  anexodetalle.presupuestopartida_id,
				  anexodetalle.umedida_id,
				  anexodetalle.anexodetalle_cantidad as subcontratodetalle_cantidad,
				  anexodetalle.anexodetalle_valor as subcontratodetalle_punitario,
				  anexodetalle.anexodetalle_total as subcontratodetalle_total,
				  LOGPRE.partida.partida_nombre,
				  anexodetalle.anexodetalle_id as subcontratodetalle_id,
				  $anexo as tipo
				FROM
				  LOGPRE.presupuestopartida
				  INNER JOIN anexodetalle ON (LOGPRE.presupuestopartida.presupuestopartida_id = anexodetalle.presupuestopartida_id)
				  INNER JOIN LOGPRE.partida ON (LOGPRE.presupuestopartida.partida_id = LOGPRE.partida.partida_codigo)
				WHERE
				  anexodetalle.anexo_id = $anexo";		
		
		}
		else{
     */
		 $sql=" SELECT 
				  `subcontratodetalle`.subcontratodetalle_descripcion,
				  `subcontratodetalle`.presupuestopartida_id,
				  `subcontratodetalle`.umedida_id,
				  `subcontratodetalle`.subcontratodetalle_cantidad,
				  `subcontratodetalle`.subcontratodetalle_punitario,
				  `subcontratodetalle`.subcontratodetalle_total,
				  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
				  `subcontratodetalle`.subcontratodetalle_id,
				  `subcontratodetalle`.subcontrato_id,
				  0 as tipo
				FROM
				  `subcontratodetalle`
				  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`subcontratodetalle`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
				WHERE
				  `subcontratoF`.subcontrato_id = $subcontrato_id";
	   //  }
		 $results= $base8->GetArray($sql);
		 //print $sql;
		 foreach($results as $result) 
		 {
		 
		 $sql="INSERT INTO subcontratodetalletemp(
					subcontratodetalle_id,
					presupuestopartida_id,
					subcontratodetalle_descripcion,
					umedida_id,
					subcontratodetalle_cantidad,
					subcontratodetalle_punitario,
					subcontratodetalle_total,
					subcontrato_id,
					usuario_id)
			   VALUES (".$result['subcontratodetalle_id'].",
			           ".$result['presupuestopartida_id'].", 
			   		   '".$result['subcontratodetalle_descripcion']."', 
					   ".$result['umedida_id'].", 
					   ".$result['subcontratodetalle_cantidad'].",
					   ".$result['subcontratodetalle_punitario'].", 
					   ".$result['subcontratodetalle_total'].", 					    
					   ".$result['subcontrato_id'].", 			   
					   '$nombreUsuario')";
		 $base8->Execute($sql);
		// print '<br>'.$sql;
		 }
	 
	 }
	 
	 $sql="SELECT 
			  `subcontratodetalletemp`.*,
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre
			FROM
			  `".$prefijo."LOGPRE`.`presupuestopartida`
			  INNER JOIN `subcontratodetalletemp` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = `subcontratodetalletemp`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			  `subcontratodetalletemp`.usuario_id =  '$nombreUsuario'";
      $results= $base8->GetArray($sql);
	 // print $sql;
	 
    //<a href="javascript:ventana(66)">.</a>
?>
<br><br> 
<p>Detalle Ingresado</p>
<?
if($opcion != 3){
?>
<table class="table table-bordered table-striped">

    <tr height="25">
			<td width="100%" style="text-align: right" colspan="6"><button class="btn btn-primary" type="button" onclick="ventana(82,0,<?=$subcontrato_id?>)"><i class="icon-plus icon-white"></i></button>
			</td>
	</tr>
	<tr height="20">
	  		<th width="25%" style="text-align: center">Descripcion</th>
			<th width="25%" style="text-align: center">Partida</th>
			<th width="10%" style="text-align: center">Cantidad</th>
			<th width="10%" style="text-align: center">P.Unitario</th>
			<th width="10%" style="text-align: center">Total</th>
			<th width="5%"  style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results as $result) 
     {	

	 		$sql="SELECT 
			count(estadopagoF.estadopago_transaccion) AS FIELD_1
			FROM
			subcontratodetalle
			INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			WHERE
			subcontratodetalle.subcontrato_id = ".$subcontrato_id."
			and subcontratodetalle.subcontratodetalle_id = ".$result['subcontratodetalle_id']."";
			$contador = $base8->GetOne($sql);
	 
?>
    <tr >
	   <td style="text-align: left"><?=$result['subcontratodetalle_descripcion']; ?> </td>
	   <td style="text-align: left"><?=$result['partida_nombre']; ?> </td>
	   <td style="text-align: right"><?=formatoNumero($result['subcontratodetalle_cantidad']); ?></td>
	   <td style="text-align: right">$ <?=formatoNumero($result['subcontratodetalle_punitario']); ?></td>
	   <td style="text-align: right">$ <?=formatoNumero($result['subcontratodetalle_total']); ?></td>
       
       
	   <td style="text-align: center">
       	<?
		if($contador==0)
      	{ 
	  	?>      
               <button class="btn btn-primary" type="button" onclick="ventana(82,<?= $result['subcontratodetalle_id']; ?>,<?=$subcontrato_id?>)"><i class="icon-edit icon-white"></i></button>
       
		<? 
        } 
        ?>
         
       </td>
    </tr>
<?	

     }
 	 if($opcion == 2){
?>
	<tr height="20">
		
		           <td style="text-align: center" colspan="6"><button class="btn btn-primary" id="aceptar" type="button" onclick="guardarAnexoSubContrato('<?=$nombreUsuario?>')"><i class="icon-ok icon-white"></i> Guardar</button>
		           </td>
	</tr>
<?
	 }
?>
</table>	
<?
}
if($opcion == 3){



$imagenPdf=IMAGENES_DIR."pdf.png";

?>	
	<center><br><br><br><br>
		<div class="alert alert-info">
		    Anexo SubContrato Generado Correctamente
		</div>
<?php 
}
?>

<?
}
?>
