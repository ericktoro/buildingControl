<?PHP
//$base->debug= true;

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$script_body='onload="refrescarTablaRubros(1)"';


$contenido.='<div class="hero-unit">
             <p>Rubros</p>
             <table width="100%"><tr><td align="center">

			 Buscar :
			 <input type="text" name="var2temp2" id="var2temp2" size="20" value="'.$varTemp2.'">
			 <button class="btn btn-primary" type="button" onclick="refrescarTablaRubros(1)"><i class="icon-search icon-white"></i> Buscar</button>

			</td></tr></table>';
$contenido.='<div id="examinador"></div>
			 </div>';

?>