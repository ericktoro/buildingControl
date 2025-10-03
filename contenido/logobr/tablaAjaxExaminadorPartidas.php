<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 

     
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$sql= " SELECT p.partida_nombre, p.partida_codigo
			FROM presupuestopartida AS pp
			JOIN partida AS p ON pp.partida_id = p.partida_codigo
			JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
			WHERE pr.proyecto_codigo = '$idProyecto'
			AND presupuesto_version = (SELECT
			MAX(presupuesto_version) FROM presupuesto  WHERE
			proyecto_codigo = '$idProyecto')
			ORDER BY p.partida_nombre";
	//print $sql;		
	$resultas= $base4->Execute($sql);
	$cuenta_registros=$resultas->RecordCount();
	$results= $base4->GetArray($sql);	
	 	 	

?>
<br><br>
<p>Detalle</p>
<table class="table table-bordered table-striped">
 	<tr>
				<td width="100%" style="text-align: right" colspan="2"><a href="contenido/logobr/exportaciones/excelExaminadorPartidas.php"><img src="<?=IMAGENES_DIR ?>xls.png" border="0" width="45px" height="45px" /></a></td>
			 </tr>
    <tr>
	  		<th width="25%" style="text-align: center">Codigo</th>
	  		<th width="75%" style="text-align: center">Partida</th>
	</tr>
<?     
 	 $x=0;
	 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {		
		?>
		<tr>
		           <td style="text-align: center"><?=$result['partida_codigo'];?></td>
		           <td style="text-align: left"><?=$result['partida_nombre'];?></td>	
		</tr>
				  
		<?php 	
		$x++;
     }

?>
        <tr><td colspan="2" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr>
</table>	

<?
}


?>
