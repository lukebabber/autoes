<?php
session_start();

if(isset($_SESSION["nombre"])){
   header("location:indexLogin.php"); 
}



?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="css/estilos.css">
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <title>Index</title>

</head>

<body>
	
	<header>
		<a href="#moto">Saltar a...</a>
		<!-- Logo -->
		<div id="logo">
			<a href="index.php"><img src="img/logo.png" alt="Logo"></a>	
		</div>

		<!-- navegacion -->
		<div id="nav">
			<a class="coches" href="">Coches</a>
			<a class="motos" href="">Motos</a>
		</div>
		
		<!-- Loguear y registrar -->
		<div id="logReg">
			<a class="registrar" href="registrar.php">Registrar</a> 
			<a class="login" href="login.php">Login</a> 
		</div>
	</header>
	
	<main>
		<!-- Zona coche -->
		<div id="coche">
			<!-- Zona mejor coche -->
			<div id="mejorCoche">
				<!-- Texto del mejor coche -->
				<div id="mejorCocheText">
					<h1>Costes de funcionamiento de un Jaguar I-PACE</h1>
					<p>Ningún coche eléctrico es barato en comparación con los coches convencionales 
						de un tamaño similar, pero el Jaguar I-Pace no lo es en absoluto. Incluso si 
						se tiene en cuenta la contribución del Gobierno a la subvención para coches 
						enchufables, los precios siguen empezando en torno a las 60.000 libras y suben 
						bastante a medida que se avanza en la gama. El rival más obvio en espíritu 
						(el Polestar 2) parece un poco más asequible en comparación, pero, del mismo 
						modo, rápidamente se vuelve caro con algunas opciones y el Jaguar está a la par 
						de los SUV eléctricos de primera calidad de Audi y Mercedes. Aun así, cargar el 
						coche es obviamente mucho más barato que llenarlo de gasolina o diésel, y la 
						conducción eléctrica también te reporta todo tipo de exenciones e incentivos 
						fiscales, lo que significa que los conductores de empresa podrían conseguir 
						grandes ahorros en prestaciones en especie mensuales que lo hacen más viable de 
						lo que se podría pensar.</p>
				</div>
				<!-- Imagen del mejor coche -->
				<div id="mejorCocheIamge">
					<img src="img/jaguar.PNG" alt="Jaguar">
				</div>
			</div>
			<!-- Coches populares -->
			<div id="coches">
				<form>
					<fieldset>
						<legend>Marcas populares</legend>
						<ul>
							<li>BMV</li>
							<li>Jeep</li>
							<li>Stellantis</li>
							<li>Volswagen</li>
							<li>Hyundai</li>
						</ul>
						<ul>
							<li>Nissan</li>
							<li>Subaru</li>
							<li>Lexus</li>
							<li>Mitsubishi</li>
							<li>Toyota</li>
						</ul>
						<ul>
							<li>Mercedes</li>
							<li>Honda</li>
							<li>Audi</li>
							<li>Cadillac</li>
							<li>Jaguar</li>
							
						</ul>
					</fieldset>
					<input hidden type="submit" value="Submit"><br>
				</form>
			</div>
		</div>
		<!-- Zona moto -->
		<div id="moto">
			<!-- Zona del mejor moto -->
			<div id="mejorMoto">
				<!-- Texto del mejor moto -->
				<div id="mejorMotoText">
					<h1>BENELLI IMPERIALE 400</h1>
					<p>Al reservar esta moto nuestros expertos mecánicos la inspeccionarán mediante un proceso de 80 
						puntos entre los cuales se encuentran: motor, sistema eléctrico, transmisión, chasis y sistema 
						de frenado.Posteriormente revisarán los elementos necesarios para que la recibas en perfectas 
						condiciones y con 1 año de garantía, extensible a dos si así lo quieres.Para pagar tu moto 
						podrás entregarnos tu moto antigua como parte del pago, financiarla en cómodos plazos o pagar 
						al contado.</p>
				</div>
				<!-- Imagen del mejor moto -->
				<div id="mejorMotoIamge">
					<img src="img/moto.PNG" alt="Jaguar">
				</div>
			</div>
			<!-- Motos populares -->
			<div id="motos">
				<form>
					<fieldset>
						<legend>Marcas populares</legend>
						<ul>
							<li>Kawasaki</li>
							<li>Suzuki</li>
							<li>Indian Motorcycle</li>
							<li>Bajaj Auto</li>
							<li>Evoke Motorcycles</li>
						</ul>
						<ul>
							<li>Ducati</li>
							<li>Aprilia</li>
							<li>KTM</li>
							<li>Hero MotoCorp</li>
							<li>Boss Hoss Cycles</li>
						</ul>
						<ul>
							<li>BMW</li>
							<li>Benelli</li>
							<li>Bimota</li>
							<li>Indian</li>
							<li>Moto Guzzi</li>
							
						</ul>
					</fieldset>
					<input hidden type="submit" value="Submit"><br>
				</form>
			</div>
		</div>
	</main>
	
	<footer id="footer">
		<!-- Sitios del pie de pagina -->
		<div id="sites">
			<ul>
				<li><h1>Herramientas de compra</h1></li>
				<li><a href="">Buscar un vehículo</a></li>
				<li><a href="">Conseguir seguro</a></li>
				<li><a href="">Opiniones</a></li>
				<li><a href="">Guía</a></li>
			</ul>

			<ul>
				<li><h1>Para distribuidores</h1></li>
				<li><a href="">Anúnciate con nosotros</a></li>
				<li><a href="js/clases/index.html">Descubrir nuestro sitio</a></li>
				<li><a href="">Iniciar sesión</a></li>
			</ul>

			<ul>
				<li><h1>Sobre nosotros</h1></li>
				<li><a href="">Contactar con nosotros</a></li>
				<li><a href="">Nuestro blog</a></li>
				<li><a href="">Comprar desde casa</a></li>
				<li><a href="">Carreras</a></li>
				<li><a href="">Sobre autos.es</a></li>
			</ul>
		</div>
		<!-- Terminos -->
		<div id="terms">
			<p>autos.es</p>
			<p id="tiempo"></p>
		</div>
		
	</footer>
	
	<script src="js/app2.js">
		
		
	</script>

</body>
</html>