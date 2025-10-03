<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
	 $idFamilia=$_REQUEST['idFamilia'];
     
   
     
	 $sql="SELECT 
			  ".$prefijo."LOGABA.recurso.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  `".$prefijo."LOGABA`.`familia`.familia_nombre,
			  `".$prefijo."LOGABA`.`familia`.familia_id
			FROM
			  ".$prefijo."LOGOBR.movimientobodega
			  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`familia` ON (".$prefijo."LOGABA.recurso.familia_id = `".$prefijo."LOGABA`.`familia`.familia_id)
			WHERE
			  (movimientobodega.proyecto_id = '$idProyecto') and  
			  (  `".$prefijo."LOGABA`.`familia`.familia_id = '$idFamilia')
			GROUP BY
			  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id ORDER BY   `".$prefijo."LOGABA`.`familia`.familia_nombre ";

	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);
echo '<select name="recursos" size="10"  multiple="multiple"  id="recursos"  style="width:100% ">';

		$indCombo=0;
		     foreach($results AS $result) 
     {	
			echo '	<option value="'.$result[0].'" >'.$result[1].'</option>;\n';
				
		}
echo '</select>

';

}
?>