<?PHP

include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 

	 if (isset($_REQUEST['var2temp']))
     {
          $var2temp = $_REQUEST['var2temp'];
	 }
	 
	 session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

	 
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

	 $sql="SELECT 
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  date_format(copreqperiodo.copreqperiodo_fecha, '%d-%m-%Y') AS copreqperiodo_fecha,
			  date_format(copreqcerrado.copreqcerrado_fecha, '%d-%m-%Y') AS copreqcerrado_fecha,
			  copreqcerrado.copreqcerrado_nombresistema,
			  copreqcerrado.copreqcerrado_observacion
			FROM
			  copreqcerrado
			  INNER JOIN ".$prefijo."GESPRO.proyecto ON (copreqcerrado.proyecto_id = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN copreqperiodo ON (copreqcerrado.copreqperiodo_id = copreqperiodo.copreqperiodo_id)
			  INNER JOIN `".$prefijo."LOGABA`.`accesobras` ON (copreqcerrado.proyecto_id = `".$prefijo."LOGABA`.`accesobras`.proyecto_codigo)
			WHERE
			  `".$prefijo."LOGABA`.`accesobras`.usuario_id = '$nombreUsuario'
			ORDER BY
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  copreqperiodo.copreqperiodo_fecha
			   ";
	 $resultas= $base8->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");


//$script_body='onload="cargarIndicadores()"';
	 	 
?>			 			 
            <center>
            <br>
			<p>Detalle</p>
			<table class="table table-bordered table-striped">
               <tr>
				  <th width="25%" style="text-align: center">Nombre</th>
                  <th width="15%" style="text-align: center">Periodo</th>
				  <th width="15%" style="text-align: center">Fecha Cierre</th>
				  <th width="40%" style="text-align: center">Observacion</th>
				  <th width="5%"></th>
               </tr>
<?   
foreach($results AS $result)
{
?>
               <tr>
                   <td style="text-align: left"><?=$result['proyecto_nombre']?></td>
                   <td style="text-align: center"><?=$result['copreqperiodo_fecha'] ?></td>
				   <td style="text-align: center"><?=$result['copreqcerrado_fecha']?> </td>
				   <td style="text-align: left"><?=$result['copreqcerrado_observacion']?></td>
				   <td style="text-align: center"><a href="informesCopre/<?=$result['copreqcerrado_nombresistema']?>" target="blank"><img src="<?= IMAGENES_DIR?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
			  </tr>
<?			  
}
?>
              <tr><td colspan="5" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>
              <? include_once('paginacionTablaAjaxExaminadorCopreCerrado.php'); ?>
<?
}
?>