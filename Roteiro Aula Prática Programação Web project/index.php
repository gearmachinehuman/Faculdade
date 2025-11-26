<?php include('layouts/header.php'); ?>
<body class='container mt-4'>
<h1>Descubra seu Signo</h1>
<form id='signo-form' method='POST' action='show_zodiac_sign.php' class='mt-3'>
<div class='mb-3'>
<label class='form-label'>Data de nascimento</label>
<input type='date' name='data_nascimento' class='form-control' required>
</div>
<button class='btn btn-primary'>Enviar</button>
</form>
</body>
</html>
