<?PHP
//$base->debug= true;

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$sql="SELECT altabaja.cargos_codigo
		  FROM personal
		  INNER JOIN altabaja ON (personal.personal_codigo = altabaja.personal_codigo)
		  WHERE personal.personal_usuariosistema = '$nombreUsuario' 
	  ORDER BY `altabaja`.`altabaja_folio` DESC
	  ";
$idCargo=$base3->GetOne($sql);

$script_body='onload="refrescarTablaProveedores(1)"';


$contenido.='<div class="hero-unit">
             <p>Mantenedor de Proveedores</p>
             <table width="100%"><tr><td align="center">

			 Buscar :
			 <input type="text" name="var2temp2" id="var2temp2" size="20" value="'.$varTemp2.'">
			 <button class="btn btn-primary" type="button" name="viewnotes2" onclick="refrescarTablaProveedores(1)"><i class="icon-search icon-white"></i> Buscar</button>

			</td></tr></table>';
$contenido.='<div id="examinador"></div>
			 </div>';

?>