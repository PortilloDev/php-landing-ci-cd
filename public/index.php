<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Example;

$example = new Example();
$name = isset($_GET['name']) && $_GET['name'] !== '' ? htmlspecialchars($_GET['name']) : 'Iván';
$greeting = $example->welcome($name);
?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Landing — Proyecto</title>
	<meta name="description" content="Página de aterrizaje simple para el proyecto PHP">
	<style>
		:root{--bg:#f7fafc;--card:#ffffff;--accent:#0ea5a4;--muted:#6b7280}
		*{box-sizing:border-box}
		body{margin:0;font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:var(--bg);color:#0f172a}
		.container{max-width:1100px;margin:40px auto;padding:24px}
		header{display:flex;align-items:center;justify-content:space-between}
		.logo{font-weight:700;color:var(--accent);font-size:1.25rem}
		.hero{background:linear-gradient(180deg,rgba(14,165,164,0.08),transparent);padding:48px;border-radius:12px;margin-top:20px}
		.hero h1{margin:0 0 12px;font-size:2rem}
		.hero p{margin:0 0 20px;color:var(--muted)}
		.cta{display:inline-block;background:var(--accent);color:#fff;padding:12px 18px;border-radius:8px;text-decoration:none}
		.features{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-top:20px}
		.card{background:var(--card);padding:18px;border-radius:10px;box-shadow:0 6px 18px rgba(12,15,21,0.06)}
		footer{margin-top:28px;color:var(--muted);font-size:0.9rem;text-align:center}
		@media (max-width:520px){.hero h1{font-size:1.5rem}}
	</style>
</head>
<body>
	<div class="container">
		<header>
			<div class="logo">Proyecto PHP</div>
			<nav aria-label="main">
				<a href="#features" style="color:var(--muted);text-decoration:none;margin-right:12px">Características</a>
				<a href="#contact" style="color:var(--muted);text-decoration:none">Contacto</a>
			</nav>
		</header>

		<main class="hero" role="main">
			<h1><?php echo $greeting; ?></h1>
			<p>Bienvenido a la landing de ejemplo. Esta página está generada desde <strong>public/index.php</strong> y utiliza la clase <em>Example</em>.</p>
			<p>
				<a class="cta" href="#contact">Comenzar</a>
			</p>
			<div class="features" id="features">
				<div class="card">
					<h3>Rápido</h3>
					<p style="color:var(--muted);margin:8px 0 0">Lista de inicio rápida y ligera para tu proyecto PHP.</p>
				</div>
				<div class="card">
					<h3>Sencillo</h3>
					<p style="color:var(--muted);margin:8px 0 0">Código claro y fácil de entender para personalizar.</p>
				</div>
				<div class="card">
					<h3>Extensible</h3>
					<p style="color:var(--muted);margin:8px 0 0">Integra componentes y paquetes de Composer sin complicaciones.</p>
				</div>
			</div>
		</main>

		<section id="contact" style="margin-top:20px">
			<div class="card">
				<h3>Contacto</h3>
				<p style="color:var(--muted)">Si quieres ver la página con otro nombre, añade <code>?name=TuNombre</code> en la URL.</p>
			</div>
		</section>

		<footer>
			&copy; <?php echo date('Y'); ?> Proyecto PHP — Hecho con ❤️
		</footer>
	</div>
</body>
</html>