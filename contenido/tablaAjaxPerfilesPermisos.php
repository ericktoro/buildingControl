<?
include ("../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 

     if (isset($_REQUEST['idMenu2']))
     {
          $idMenu2 = $_REQUEST['idMenu2'];
     }
	 //QUERY LISTADO PERFILES
     $sql = "SELECT * FROM perfil " ;
	 $perfiles= $base2->GetArray($sql);
	 //QUERY LISTADO ACCESOS
	 $sql = "SELECT * FROM acceso WHERE menu2_codigo = ".$idMenu2;
	 $accesos= $base2->GetArray($sql);

//se empieza a armar la tabla:

?>
	    <p>Perfiles</p>
		<table class="table table-bordered table-striped" style="width: 50%">
<?     
     $par ="even";    
     foreach($perfiles AS $result)
     {
	 $sql="SELECT acceso_codigo FROM acceso WHERE menu2_codigo = ".$idMenu2." AND perfil_codigo = ".$result['perfil_codigo'];	 	
	 $acceso=$base2->GetOne($sql); 
	 if ($acceso != "") { $check="checked='checked'"; $valorCambio=$acceso; }
	 else { $check=" "; $valorCambio=0; }
?>
   		<tr>
	        <td widtd="50%" align="left">
			<input type="checkbox" <?= $check; ?> name="idPerfil" onchange="cambiaPerfil(<?= $result['perfil_codigo']; ?>,<?= $idMenu2; ?>,<?= $valorCambio; ?>);" />
			<?= $result['perfil_nombre']; ?>
			</td>
	    </tr>
<?
     } 
?>
<input name="codigoMenu2" id="codigoMenu2" type="hidden"  value="<?= $idMenu2; ?>" />
</table>	
<?
}
?>
