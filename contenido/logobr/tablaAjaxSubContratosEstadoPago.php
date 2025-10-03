<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idSubContrato']))
     {
          $idSubContrato = $_REQUEST['idSubContrato'];
     }
     $idProyecto=$_COOKIE['Obra'];
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
     
     $sql="DELETE FROM estadopagotemp WHERE usuario_id = '$nombreUsuario'";
     $base8->Execute($sql);
            
	 $sql= "SELECT ".$prefijo."LOGPRE.partida.partida_nombre, subcontratopartida.subcontratopartida_id
			FROM
			  ".$prefijo."LOGPRE.presupuestopartida
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN subcontratopartida ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = subcontratopartida.presupuestopartida_id)
			WHERE
			  subcontratopartida.subcontrato_id = $idSubContrato";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);

?>
 
<p>Detalle Partidas Asignadas</p>
<table class="table table-bordered table-striped">
</tr>
    <tr height="20">
	  		<th width="80%" style="text-align: center">Partida</th>
			<th width="20%" style="text-align: center">Monto</th>
	</tr>
<?     
	 $x=0;
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
      $x++;
      $sql="INSERT INTO estadopagotemp (fila, valor, usuario_id, subcontratopartida_id) VALUES ($x, 0, '$nombreUsuario', '".$result['subcontratopartida_id']."')";
      $base8->Execute($sql);
?>
  <tr >
       <td style="text-align: left"><?= $result['partida_nombre']; ?></td>
	   <td style="text-align: center"><input type="text" class="input-small" id="monto<?=$x;?>" onBlur="cambiarMontoEstadoPago(this.value,'<?=$nombreUsuario;?>',<?=$x;?>)"></td>
  </tr>
 	
<?		
     }	
?>
<tr >
	   <td style="text-align: center"></td>
	   <td style="text-align: center"><button class="btn btn-primary" id="aceptar" type="button" onclick="ventana(52,<?=$idSubContrato;?>)"><i class="icon-ok icon-white"></i> Aceptar</button>
	   </td>
  </tr>
  
</table>	

<?
}
?>
