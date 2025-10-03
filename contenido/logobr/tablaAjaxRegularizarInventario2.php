<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	
$recurso_codigo=$_REQUEST['recurso_codigo'];
$idInventario=$_REQUEST['idInventario'];
$idProyecto=$_COOKIE['Obra'];

session_start();
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

           $sql=" SELECT
			 inventariotempregularizacion.inventariotempregularizacion_cantidad,
			 tiporegularizacion.tiporegularizacion_nombre,
			 inventariotempregularizacion.inventariotempregularizacion_comentario,
			 inventariotempregularizacion.inventariotempregularizacion_codigo,
			 `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			 `inventariotemp`.`usuario_codigo`,
			 inventariotempregularizacion.`proyecto_codigo`
			 FROM inventariotemp
			 
			 INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (inventariotemp.recurso_codigo = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			 
			 INNER JOIN inventariotempregularizacion ON (inventariotemp.recurso_codigo = inventariotempregularizacion.recurso_codigo)
			 AND (inventariotemp.usuario_codigo = inventariotempregularizacion.usuario_codigo)
			 AND (inventariotemp.`proyecto_codigo` = inventariotempregularizacion.`proyecto_codigo`)
			
			 INNER JOIN tiporegularizacion ON (inventariotempregularizacion.tiporegularizacion_codigo = tiporegularizacion.tiporegularizacion_codigo)
			 
			 WHERE
		     inventariotemp.recurso_codigo = $recurso_codigo AND 
		     inventariotemp.usuario_codigo = '$nombreUsuario' AND
		     inventariotemp.proyecto_codigo = $idProyecto
		   ";
$cantidad=$base8->GetOne($sql);
$results=$base8->GetArray($sql);
//print $sql;


?>
    <br>
	<table class="table table-bordered table-striped">
           
        <tr>
             <th width="25%" style="text-align: center">Recurso</th>
             <th width="10%" style="text-align: center">Cantidad</th>
             <th width="25%" style="text-align: center">Motivo</th>
             <th width="30%" style="text-align: center">Comentario</th>
             <th width="5%" style="text-align: center"></th>
          </tr>
<?

foreach($results as $result){

?>          
          
        <tr>
             <td style="text-align: left"><?=$result['recurso_nombre']?></td>
             <td style="text-align: right"><?=number_format($result['inventariotempregularizacion_cantidad'],0,",",".")?></td>
             <td style="text-align: left"><?=$result['tiporegularizacion_nombre']?></td>
             <td style="text-align: left"><?=$result['inventariotempregularizacion_comentario']?></td>
             <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="eliminarTempRegularizarInventario(<?=$recurso_codigo?>,<?=$idInventario?>,'<?=$nombreUsuario?>',<?=$result['inventariotempregularizacion_codigo']?>)"><i class="icon-minus icon-white"></i></button> </td>
          </tr>
<?


}

?>      
      
    </table>
  
     
<?

	
}

?>