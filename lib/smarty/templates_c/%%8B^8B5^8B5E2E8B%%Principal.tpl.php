<?php /* Smarty version 2.6.18, created on 2016-05-16 12:36:01
         compiled from Principal.tpl */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>  
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta HTTP-EQUIV="Cache-Control" CONTENT ="no-cache" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="assets/css/bootstrap-responsive.css" rel="stylesheet">
<title><?php echo $this->_tpl_vars['titulo_web']; ?>
</title>

<!--[if IE]><link rel="stylesheet" href="<?php echo $this->_tpl_vars['paginacion_alin_css']; ?>
" type="text/css" /><!--><!---->

<link href="<?php echo $this->_tpl_vars['estilo_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['default_ventanas_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['estilo_ventanas_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['jquery_ui_css']; ?>
" rel="stylesheet" type="text/css" />
<link href="<?php echo $this->_tpl_vars['jquery_bootstrap_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['jquery_bootstrap_min_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['fileinput_css']; ?>
" rel="stylesheet" type="text/css" />
<link href="<?php echo $this->_tpl_vars['fileinput_min_css']; ?>
" rel="stylesheet" type="text/css" />

<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['menu_js']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['prototype']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery']; ?>
"></script> 

<!--<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['json']; ?>
"></script>-->
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['paginacion']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['tablas']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['validacion']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['efectos']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['windows']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['windows_efectos']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['date']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_data']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['ventanas_prototype']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['scriptaculous']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['funciones_sistema']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['funciones_logaba']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['funciones_logpre']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['funciones_logobr']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_ui']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['tools_jquery']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['flash_player']; ?>
"></script> 
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap']; ?>
"></script> 
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_min']; ?>
"></script> 
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_transition']; ?>
"></script> 
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_dropdown']; ?>
"></script> 
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_tab']; ?>
"></script> 
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_application']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_collapse']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_modal']; ?>
"></script> 
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['fileinput_js']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['fileinput_min_js']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['fileinput_es_js']; ?>
"></script>

<!--<script src="http://www.bci.cl/common/include/valores.js"></script>-->

<?php echo '
<script type="text/javascript" charset="ISO-8859-1">
var $j = jQuery.noConflict();
    
   $j(document).ready(function()
    {       
      $j(\'#start_date\').datepicker(
      { dateFormat: \'yy-mm-dd\',
        minDate: \'-3Y\',
        maxDate: \'+5Y\', 
        changeMonth: true,
        changeYear: true,
        numberOfMonths: 1,
        dayNamesMin: [\'Do\', \'Lu\', \'Ma\', \'Mi\', \'Ju\', \'Vi\', \'Sa\'],
        monthNames: [\'Enero\', \'Febrero\', \'Marzo\', \'Abril\', \'Mayo\', 
                     \'Junio\', \'Julio\', \'Agosto\', \'Septiembre\', 
                     \'Octubre\', \'Noviembre\', \'Diciembre\'],
        monthNamesShort: [\'Ene\', \'Feb\', \'Mar\', \'Abr\',
                          \'May\', \'Jun\', \'Jul\', \'Ago\', 
                           \'Sep\', \'Oct\', \'Nov\', \'Dic\']  
      });                              
	   $j("#demo td[title]").tooltip({
			position: "bottom right"
		});
	   $j("#demo img[title]").tooltip({
			position: "center right"
		});
	   
	   $j("#demo :input").tooltip({
			position: "center right",
			events: {
					input: \'mouseover, mouseout\',
					checkbox: \'mouseover, mouseout\',
					date: \'mouseover, mouseout\'
			}

		});
		
		
  }); 

</script>
'; ?>

<?php echo ' <script type="text/javascript">function sortCompleteCallback(tableId) {tablePaginater.showPage(tableId); } </script>'; ?>



</head>
<body <?php echo $this->_tpl_vars['script_body']; ?>
 >



            <div class="container-fluid " >

		    <div class="row-fluid label-inverse ">
		    	<div class="span6 letra_superior">
		    	    USUARIO:[<?php echo $this->_tpl_vars['nombre']; ?>
] || OBRA:[<?php echo $this->_tpl_vars['obra']; ?>
] || PERIODO:[<?php echo $this->_tpl_vars['periodo']; ?>
] <br><br>
		    	      
		    	        
		    	        <a href="?go=home" class="btn btn-primary "><i class="icon-home icon-white"></i> Inicio</a>
		    	        <a href="../innet/fluid.php" class="btn btn-primary"><i class="icon-globe icon-white"></i> Intranet</a>
		    	        <a href="/buildingcontrol/salir.php" class="btn btn-primary "><i class="icon-off icon-white"></i> Salir</a>
		    	      
		    	   
						  <a href="#" onclick="AbrirObra()" return false;" class="btn btn-primary"><i class="icon-road icon-white"></i> Proyectos</a>
                    <div style="display: none; width: 560px !important; height:500px;" id="modalObra" class="modal">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h3 id="tText">Proyectos</h3>
                        </div>
                        <div class="modal-body" style="height:400px;">
                            <?php echo $this->_tpl_vars['obras_listado']; ?>

                        </div>
                	</div> 
		        
		    	</div>
			    <div class="span6">
			   		  <img src="<?php echo $this->_tpl_vars['copre_logo']; ?>
"  width="320" height="60" >
			    </div>
		    </div>
	    </div>
	    <div class="container-fluid">
			    <div class="row-fluid">
			    	<div class="span12"><?php echo $this->_tpl_vars['menu']; ?>
</div>
			    </div>
			    <div class="row-fluid">
			    	<div class="span12"><?php echo $this->_tpl_vars['contenido']; ?>
</div>
				 
			    </div>
	    </div>

<div  id="myModalAcept" class="modal hide fade"> 
            <div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
            </div><br>    
            <div class="modal-body">                
                	<div id="mantenedorBitacora"></div>   
                
	                          
            </div>
</div>
 <div id="alert"><center><br><br><span id="dialogo"></span></center></div>  






</body>
</html>
