<?PHP
//$base4->debug= true;
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 

	 if (isset($_REQUEST['var2temp']))
     {
          $var2temp = $_REQUEST['var2temp'];
	 }
	 if($var2temp != ""){ $sql.=" WHERE rubro_nombre LIKE '%$var2temp%'"; }
 	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	 $perfilCodigo=$base->GetOne($sql);
	  
	  if($perfilCodigo<>140 && $perfilCodigo<>10){ $cond="WHERE evaluacionproveedor.usuario_codigo='".$nombreUsuario."'"; }
	  

	$sql="	SELECT 
			  evaluacionproveedor.evaluacionproveedor_codigo,
			  evaluacionproveedor.usuario_codigo,
			  evaluacionproveedor.proyecto_codigo,
			  evaluacionproveedor.proveedor_codigo,
			  DATE_FORMAT(evaluacionproveedor.evaluacionproveedor_fecha, '%d-%m-%Y') AS evaluacionproveedor_fecha,
			  evaluacionproveedor.evaluacionproveedor_periodo,
			  evaluacionproveedor.nota1,
			  evaluacionproveedor.nota2,
			  evaluacionproveedor.nota3,
			  evaluacionproveedor.nota4,
			  evaluacionproveedor.nota5,
			  evaluacionproveedor.nota6,
			  evaluacionproveedor.nota7,
			  evaluacionproveedor.nota8,
			  evaluacionproveedor.nota9,
			  evaluacionproveedor.nota10,
			  evaluacionproveedor.nota11,
			  evaluacionproveedor.nota12,
			  evaluacionproveedor.promedio1,
			  evaluacionproveedor.promedio2,
			  evaluacionproveedor.promedio3,
			  evaluacionproveedor.promedio4,
			  evaluacionproveedor.promedio5,
			  evaluacionproveedor.ponderado1,
			  evaluacionproveedor.ponderado2,
			  evaluacionproveedor.ponderado3,
			  evaluacionproveedor.ponderado4,
			  evaluacionproveedor.ponderado5,
			  evaluacionproveedor.notafinal,
			  evaluacionproveedor.comentario,
			  ".$prefijo."logistica.proveedor.proveedor_nombre,
			  ".$prefijo."logistica.proveedor.proveedor_dv,
			  ".$prefijo."logistica.proveedor.proveedor_rut,
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  `".$prefijo."remuneracion`.`personal`.personal_amaterno,
			  `".$prefijo."remuneracion`.`personal`.personal_apaterno,
			  `".$prefijo."remuneracion`.`personal`.personal_nombre
			FROM
			  ".$prefijo."logistica.proveedor
			  INNER JOIN evaluacionproveedor ON (".$prefijo."logistica.proveedor.proveedor_id = evaluacionproveedor.proveedor_codigo)
			  LEFT OUTER JOIN ".$prefijo."GESPRO.proyecto ON (evaluacionproveedor.proyecto_codigo = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN `".$prefijo."remuneracion`.`personal` ON (evaluacionproveedor.usuario_codigo = `".$prefijo."remuneracion`.`personal`.personal_usuariosistema) 
			 $cond   
			ORDER BY
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  ".$prefijo."logistica.proveedor.proveedor_nombre";
				//if($var2temp != ""){ $sql.=" WHERE rubro_nombre LIKE '%$var2temp%'"; }
	$resultado= $base12->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base12->GetArray($sql);

?>
	<div align="right"><a href="contenido/logaba/exportaciones/examinadorEvaluacionProveedorXls.php"><img src="imagenes/xls.png" width="25px" height="25px" border="0" /></a></div>
		 	 		 
	            <center><table width="97%" cellpadding="0" cellspacing="0" >
				   <tr>
					  <th width="20%">Proyecto</th>
					  <th width="20%">Proveedor</th>
                      <th width="20%">Rut Proveedor</th>
					  <th width="20%">Evaluador</th>
                      <th width="20%">Nota Final</th>
				   </tr>

<?				   
  
	foreach($results as $result)
	{
?>
	              <tr height="20">
					   <td class="total" align="left"><?=$result['proyecto_nombre']?> </td>
					   <td class="total" align="left"><?=$result['proveedor_nombre'] ?></td>
                       <td class="total" align="left"><?=formatoNumero($result['proveedor_rut']) ?> - <?=$result['proveedor_dv'] ?></td>
					   <td class="total" align="left"><?=$result['personal_nombre'] ?> <?=$result['personal_apaterno'] ?> <?=$result['personal_amaterno'] ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['notafinal'],1) ?></td>
				  </tr>
<?	} ?>
	

	
	                  <tr><td colspan="5" align="center" height="20" class="total">Numero de registros encontrados:  <?=$cuenta_registros?></td></tr>
				</table>	

<?
}
?>