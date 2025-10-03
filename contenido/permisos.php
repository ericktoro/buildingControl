<?PHP

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//creacion objeto active record
//$base->debug=true;
class Menus2 extends ADOdb_Active_Record{}
$Menu2R = new Menus2('LOGABA.menu2');

///////////////////////////////////// Opciones ////////////////////////////////////

$sql = "SELECT menu1_descripcion, menu1_codigo FROM menu1 ORDER BY menu1_descripcion";
		$menu_menu1 = $base2->Execute($sql);	
		
$sql = "SELECT menu2_descripcion, menu2_codigo FROM menu2 WHERE menu2_codigo=-1 ORDER BY menu2_descripcion";
		$menu_menu2 = $base2->Execute($sql);			
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             
             <center>
             <p>Permisos</p>
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="menu2_codigo" type="hidden"  value="'.$Menu2R->menu2_codigo.'" />
			    </td>
	         </tr>
			 <tr>
   	            <td widtd="50%" align="left">Menu Nivel 1 </td>
	            <td widtd="50%" align="left">'.$menu_menu1->GetMenu('menu1_codigo',$nombreMenu,true,'','','OnChange="cargar_menus2(this.options[this.selectedIndex].value)"').'</td>
	         </tr>
	          <tr>
   	            <td widtd="50%" align="left">Menu Nivel 2 </td>
	            <td widtd="50%" align="left">'.$menu_menu2->GetMenu('idmenu2',$nombreMenu2,true,'','','OnChange="refrescarPerfilesPermisos(this.options[this.selectedIndex].value)"').'</td>
	         </tr>
	         </table>
			 <div id="divPerfilesPagos"></div>
	        
	         </div>';
  
?>
