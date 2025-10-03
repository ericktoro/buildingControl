<?php /* Smarty version 2.6.18, created on 2013-07-20 16:33:21
         compiled from Ventanas.tpl */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<!--[if IE]><link rel="stylesheet" href="<?php echo $this->_tpl_vars['paginacion_alin_css']; ?>
" type="text/css" /><!--><!---->

<link href="<?php echo $this->_tpl_vars['estilo_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['estilo_tabla']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['validacion_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['default_ventanas_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['estilo_ventanas_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['calendario_css']; ?>
" rel="stylesheet" type="text/css" />
<link href="<?php echo $this->_tpl_vars['jquery_ui_css']; ?>
" rel="stylesheet" type="text/css" />
<link href="<?php echo $this->_tpl_vars['jquery_bootstrap_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['jquery_bootstrap_min_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />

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


<?php echo '
<script type="text/javascript" charset="ISO-8859-1">
var $j = jQuery.noConflict();
    
   $j(document).ready(function()
    {       
      $j(\'#start_date\').datepicker(
      { dateFormat: \'yy-mm-dd\',
        minDate: \'-2Y\',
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
	   $j("#demo img[title]").tooltip();
	   
	   $j("#demo :input").tooltip({
			position: "bottom right",
			events: {
					input: \'mouseover, mouseout\',
					checkbox: \'mouseover, mouseout\',
					date: \'mouseover, mouseout\'
			}

		});
	   
  }); 
  
  

</script>'; ?>

</head>
<body <?php echo $this->_tpl_vars['script_body']; ?>
><?php echo $this->_tpl_vars['contenido']; ?>
<?php echo $this->_tpl_vars['objeto_validacion']; ?>
 

</body>
</html>