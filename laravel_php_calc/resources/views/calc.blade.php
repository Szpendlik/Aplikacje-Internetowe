<!DOCTYPE HTML>
<html lang="pl">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
	<title>Kalkulator Prędkości - Ochrona Dostępu</title>
	<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
	<noscript><link rel="stylesheet" href="{{ asset('assets/css/noscript.css') }}" /></noscript>
	<style>
		select option {
			background-color: #1b1f22;
			color: #ffffff;
		}
		.msg-result {
			margin-top: 1.5em;
			padding: 1.2em 1.5em;
			border-radius: 6px;
			background: rgba(46, 204, 113, 0.2);
			border: 1px solid #2ecc71;
		}
		.msg-result h4 {
			color: #2ecc71;
			margin-bottom: 0.3em;
			font-size: 1em;
			letter-spacing: 0.1em;
			text-transform: uppercase;
		}
		.msg-result p {
			font-size: 1.25em;
			font-weight: 600;
			margin-bottom: 0;
			color: #ffffff;
		}
		.msg-error {
			margin-top: 1.5em;
			padding: 1.2em 1.5em;
			border-radius: 6px;
			background: rgba(235, 77, 75, 0.2);
			border: 1px solid #eb4d4b;
		}
		.msg-error h4 {
			color: #ff7675;
			margin-bottom: 0.5em;
			font-size: 1em;
			letter-spacing: 0.1em;
			text-transform: uppercase;
		}
		.msg-error ul {
			margin-bottom: 0;
			padding-left: 1.2em;
		}
		.user-badge {
			display: inline-block;
			padding: 0.2em 0.8em;
			border-radius: 4px;
			font-weight: bold;
			text-transform: uppercase;
			font-size: 0.85em;
			letter-spacing: 0.1em;
		}
		.badge-admin {
			background: rgba(46, 204, 113, 0.3);
			color: #2ecc71;
			border: 1px solid #2ecc71;
		}
		.badge-user {
			background: rgba(52, 152, 219, 0.3);
			color: #3498db;
			border: 1px solid #3498db;
		}
	</style>
</head>
<body class="is-preload">

	<div id="wrapper">

		<!-- Header -->
		<header id="header">
			<div class="logo">
				<span class="icon fa-tachometer-alt"></span>
			</div>
			<div class="content">
				<div class="inner">
					<h1>Kalkulator Prędkości</h1>
					<p>
						Zalogowano jako: 
						<span class="user-badge {{ ($role === 'admin') ? 'badge-admin' : 'badge-user' }}">
							<i class="fas {{ ($role === 'admin') ? 'fa-user-shield' : 'fa-user' }}"></i> {{ $role }}
						</span>
					</p>
				</div>
			</div>
			<nav>
				<ul>
					<li><a href="#calc">Kalkulator</a></li>
					<li><a href="{{ route('logout') }}" style="color: #ff7675;">Wyloguj</a></li>
				</ul>
			</nav>
		</header>

		<!-- Main -->
		<div id="main">

			<!-- Calculator Article -->
			<article id="calc">
				<h2 class="major">Przelicznik prędkości</h2>
				
				@if ($role === 'admin')
					<p style="color: #2ecc71; font-size: 0.9em;"><i class="fas fa-shield-alt"></i> <strong>Tryb Administratora:</strong> Masz pełny dostęp do wszystkich jednostek (w tym węzłów <code>kn</code> oraz <code>km/s</code>).</p>
				@else
					<p style="color: #f39c12; font-size: 0.9em;"><i class="fas fa-exclamation-circle"></i> <strong>Tryb Użytkownika:</strong> Dostęp do jednostek standardowych. Jednostki specjalne (węzły <code>kn</code> oraz <code>km/s</code>) są zastrzeżone dla Administratora.</p>
				@endif

				<form method="post" action="{{ route('calc.calculate') }}#calc">
					@csrf

					<div class="fields">
						<div class="field">
							<label for="id_val">Wartość prędkości:</label>
							<input type="text" name="value" id="id_val" value="{{ old('value', $value ?? '') }}" placeholder="Wpisz liczbę, np. 120" />
						</div>

						<div class="field half">
							<label for="id_from">Z jednostki:</label>
							@php
								$selectedFrom = old('unit_from', $unit_from ?? 'kmh');
							@endphp
							<select id="id_from" name="unit_from">
								<option value="kmh" {{ $selectedFrom === 'kmh' ? 'selected' : '' }}>km/h (kilometry na godzinę)</option>
								<option value="ms"  {{ $selectedFrom === 'ms' ? 'selected' : '' }}>m/s (metry na sekundę)</option>
								<option value="mph" {{ $selectedFrom === 'mph' ? 'selected' : '' }}>mph (mile na godzinę)</option>
								<option value="fts" {{ $selectedFrom === 'fts' ? 'selected' : '' }}>ft/s (stopy na sekundę)</option>
								<option value="kn"  {{ $selectedFrom === 'kn' ? 'selected' : '' }}>kn / węzły {{ $role !== 'admin' ? '[tylko Admin]' : '' }}</option>
								<option value="kms" {{ $selectedFrom === 'kms' ? 'selected' : '' }}>km/s - kosmiczna {{ $role !== 'admin' ? '[tylko Admin]' : '' }}</option>
							</select>
						</div>

						<div class="field half">
							<label for="id_to">Na jednostkę:</label>
							@php
								$selectedTo = old('unit_to', $unit_to ?? 'ms');
							@endphp
							<select id="id_to" name="unit_to">
								<option value="ms"  {{ $selectedTo === 'ms' ? 'selected' : '' }}>m/s (metry na sekundę)</option>
								<option value="kmh" {{ $selectedTo === 'kmh' ? 'selected' : '' }}>km/h (kilometry na godzinę)</option>
								<option value="mph" {{ $selectedTo === 'mph' ? 'selected' : '' }}>mph (mile na godzinę)</option>
								<option value="fts" {{ $selectedTo === 'fts' ? 'selected' : '' }}>ft/s (stopy na sekundę)</option>
								<option value="kn"  {{ $selectedTo === 'kn' ? 'selected' : '' }}>kn / węzły {{ $role !== 'admin' ? '[tylko Admin]' : '' }}</option>
								<option value="kms" {{ $selectedTo === 'kms' ? 'selected' : '' }}>km/s - kosmiczna {{ $role !== 'admin' ? '[tylko Admin]' : '' }}</option>
							</select>
						</div>
					</div>

					<ul class="actions" style="margin-top: 1.5em;">
						<li><input type="submit" value="Przelicz" class="primary" /></li>
						<li><input type="reset" value="Wyczyść" /></li>
					</ul>
				</form>

				@if (isset($result))
					<div class="msg-result">
						<h4><i class="fas fa-check-circle"></i> Wynik obliczeń:</h4>
						<p>{{ $result }}</p>
					</div>
				@endif

				@if ($errors->any())
					<div class="msg-error">
						<h4><i class="fas fa-exclamation-triangle"></i> Wystąpiły błędy:</h4>
						<ul>
							@foreach ($errors->all() as $msg)
								<li>{{ $msg }}</li>
							@endforeach
						</ul>
					</div>
				@endif
			</article>

		</div>

		<!-- Footer -->
		<footer id="footer">
			<p class="copyright">&copy; Kalkulator Prędkości. Szablon: <a href="https://html5up.net" target="_blank" rel="noopener noreferrer">HTML5 UP</a> (Dimension).</p>
		</footer>

	</div>

	<!-- Background -->
	<div id="bg"></div>

	<!-- Scripts -->
	<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
	<script src="{{ asset('assets/js/browser.min.js') }}"></script>
	<script src="{{ asset('assets/js/breakpoints.min.js') }}"></script>
	<script src="{{ asset('assets/js/util.js') }}"></script>
	<script src="{{ asset('assets/js/main.js') }}"></script>
	<script>
		// Automatyczne otwarcie modala kalkulatora, jeśli nie wybrano innego artykułu
		if (!window.location.hash || window.location.hash === '#') {
			window.location.hash = '#calc';
		}
	</script>

</body>
</html>
