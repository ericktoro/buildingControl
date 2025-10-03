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
	 
 

	$sql="	SELECT 
			  rubro_codigo,
			  rubro_nombre
			FROM
			  rubro";
	if($var2temp != ""){ $sql.=" WHERE rubro_nombre LIKE '%$var2temp%'"; }
	$resultado= $base9->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base9->GetArray($sql);

	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	

?>
	         <table width="100%"><tr><td align="left">
             <form id="form5" action="?go=operacionRubros" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
		 			 
	            <center><table class="table table-bordered table-striped" >
				   <tr>
					  <th width="15%" style="text-align: center">Codigo</th>
					  <th width="50%" style="text-align: center">Nombre</th>
					  <th width="15%"></th>
				   </tr>

<?				   
  
	foreach($results as $result)
	{
?>
	              <tr height="20">
					   <td style="text-align: center"><?=$result['rubro_codigo']?> </td>
					   <td style="text-align: left"><?=$result['rubro_nombre'] ?></td>
					   
					   <td style="text-align: center">
	                   <form id="form3" action="?go=operacionRubros" method=post >
	               	   <button class="btn btn-primary" name="modificar" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
					   <input type="hidden" name="opcion" value="modificar">
					   <input type="hidden" name="id_get" value="<?=$result['rubro_codigo']?>">
				        </form>
	            	   </td>
					  
					   </tr>
<?	} ?>
	

	
	                  <tr><td colspan="3" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros?></td></tr>
				</table>	

<?
}
?>