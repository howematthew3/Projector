
<meta charset="utf-8" >
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" type="text/css" href="css/style.css"/>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script defer src="https://jsdelivr.net"></script>

<!-- 2. Initialization script inside the <head> -->
<script>
	// "load" waits for absolutely everything (including out-of-bounds HTML) to render
	window.addEventListener('load', function() {
		const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
		const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
	});
</script>

<title>Projector</title>
<?php
	include "header.php";
?>
<body>
		<?php
		//Start music
   	 	$pythonPath = 'C:/Users/howem/anaconda3/python.exe'; //poiint this to your python exe
    	$scrptPath = __DIR__ . '/musicComm.py';
    	$cmd= "\"$pythonPath\" \"$scrptPath\"";
		shell_exec($cmd);
			//include "header.php";
			include "login.php";
			//include "footer.php";
		?>	
</body>

