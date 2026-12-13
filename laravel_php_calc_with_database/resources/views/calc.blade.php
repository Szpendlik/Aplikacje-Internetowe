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
		.msg-status {
			margin-bottom: 1.5em;
			padding: 0.9em 1.2em;
			border-radius: 6px;
			background: rgba(52, 152, 219, 0.2);
			border: 1px solid #3498db;
			color: #ffffff;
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
		.recent-box {
			margin-top: 2em;
			padding-top: 1.2em;
			border-top: 1px solid rgba(255, 255, 255, 0.15);
		}
		.recent-box h3 {
			font-size: 0.95em;
			letter-spacing: 0.1em;
			margin-bottom: 0.8em;
		}
		.btn-inline-delete {
			padding: 0 0.7em !important;
			height: 2em !important;
			line-height: 2em !important;
			font-size: 0.75em !important;
		}
		.stats-grid {
			display: flex;
			gap: 1em;
			flex-wrap: wrap;
			margin-bottom: 1.5em;
		}
		.stat-card {
			flex: 1;
			min-width: 180px;
			padding: 0.9em 1.1em;
			border-radius: 6px;
			background: rgba(255, 255, 255, 0.05);
			border: 1px solid rgba(255, 255, 255, 0.15);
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
						Zalogowano jako: <strong>{{ $user->name }}</strong> ({{ $user->login }})
						<span class="user-badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-user' }}">
							<i class="fas {{ $user->isAdmin() ? 'fa-user-shield' : 'fa-user' }}"></i> {{ $role }}
						</span>
					</p>
				</div>
			</div>
			<nav>
				<ul>
					<li><a href="#calc">Kalkulator</a></li>
					<li><a href="#history">Historia ({{ $calculations->count() }})</a></li>
					<li>
						<a href="{{ route('logout') }}" style="color: #ff7675;"
						   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
							Wyloguj
						</a>
					</li>
				</ul>
			</nav>
		</header>

		<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
			@csrf
		</form>

		<!-- Main -->
		<div id="main">

			<!-- Calculator Article -->
			<article id="calc">
				<h2 class="major">Przelicznik prędkości</h2>

				@if ($user->isAdmin())
					<p style="color: #2ecc71; font-size: 0.9em;"><i class="fas fa-shield-alt"></i> <strong>Tryb Administratora:</strong> Masz pełny dostęp do wszystkich jednostek (w tym węzłów <code>kn</code> oraz <code>km/s</code>). Twoje obliczenia zapisują się w bazie SQLite.</p>
				@else
					<p style="color: #f39c12; font-size: 0.9em;"><i class="fas fa-exclamation-circle"></i> <strong>Tryb Użytkownika:</strong> Dostęp do jednostek standardowych. Jednostki specjalne (węzły <code>kn</code> oraz <code>km/s</code>) są zastrzeżone dla Administratora. Twoje obliczenia zapisują się w bazie SQLite.</p>
				@endif

				<form method="post" action="{{ route('calc.calculate') }}">
					@csrf

					<div class="fields">
						<div class="field">
							<label for="id_val">Wartość prędkości:</label>
							<input type="text" name="value" id="id_val" value="{{ old('value') }}" placeholder="Wpisz liczbę, np. 120" />
						</div>

						<div class="field half">
							<label for="id_from">Z jednostki:</label>
							@php
								$selectedFrom = old('unit_from', 'kmh');
							@endphp
							<select id="id_from" name="unit_from">
								<option value="kmh" {{ $selectedFrom === 'kmh' ? 'selected' : '' }}>km/h (kilometry na godzinę)</option>
								<option value="ms"  {{ $selectedFrom === 'ms' ? 'selected' : '' }}>m/s (metry na sekundę)</option>
								<option value="mph" {{ $selectedFrom === 'mph' ? 'selected' : '' }}>mph (mile na godzinę)</option>
								<option value="fts" {{ $selectedFrom === 'fts' ? 'selected' : '' }}>ft/s (stopy na sekundę)</option>
								<option value="kn"  {{ $selectedFrom === 'kn' ? 'selected' : '' }}>kn / węzły {{ !$user->isAdmin() ? '[tylko Admin]' : '' }}</option>
								<option value="kms" {{ $selectedFrom === 'kms' ? 'selected' : '' }}>km/s - kosmiczna {{ !$user->isAdmin() ? '[tylko Admin]' : '' }}</option>
							</select>
						</div>

						<div class="field half">
							<label for="id_to">Na jednostkę:</label>
							@php
								$selectedTo = old('unit_to', 'ms');
							@endphp
							<select id="id_to" name="unit_to">
								<option value="ms"  {{ $selectedTo === 'ms' ? 'selected' : '' }}>m/s (metry na sekundę)</option>
								<option value="kmh" {{ $selectedTo === 'kmh' ? 'selected' : '' }}>km/h (kilometry na godzinę)</option>
								<option value="mph" {{ $selectedTo === 'mph' ? 'selected' : '' }}>mph (mile na godzinę)</option>
								<option value="fts" {{ $selectedTo === 'fts' ? 'selected' : '' }}>ft/s (stopy na sekundę)</option>
								<option value="kn"  {{ $selectedTo === 'kn' ? 'selected' : '' }}>kn / węzły {{ !$user->isAdmin() ? '[tylko Admin]' : '' }}</option>
								<option value="kms" {{ $selectedTo === 'kms' ? 'selected' : '' }}>km/s - kosmiczna {{ !$user->isAdmin() ? '[tylko Admin]' : '' }}</option>
							</select>
						</div>
					</div>

					<ul class="actions" style="margin-top: 1.5em;">
						<li><input type="submit" value="Przelicz i zapisz" class="primary" /></li>
						<li><input type="reset" value="Wyczyść" /></li>
						<li><a href="#history" class="button">Historia ({{ $calculations->count() }})</a></li>
					</ul>
				</form>

				@if (session('result'))
					<div class="msg-result">
						<h4><i class="fas fa-check-circle"></i> Wynik obliczeń (zapisano w bazie):</h4>
						<p>{{ session('result') }}</p>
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

				@if ($calculations->isNotEmpty())
					<div class="recent-box">
						<h3><i class="fas fa-database"></i> Ostatnie działania w bazie</h3>
						<div class="table-wrapper">
							<table>
								<thead>
									<tr>
										@if ($user->isAdmin())
											<th>Osoba</th>
										@endif
										<th>Działanie</th>
										<th>Data</th>
									</tr>
								</thead>
								<tbody>
									@foreach ($calculations->take(5) as $calc)
										<tr>
											@if ($user->isAdmin())
												<td>
													<span class="user-badge {{ $calc->user->isAdmin() ? 'badge-admin' : 'badge-user' }}">
														{{ $calc->user->login }}
													</span>
												</td>
											@endif
											<td><strong>{{ $calc->formatted_result }}</strong></td>
											<td>{{ $calc->created_at->format('d.m.Y H:i:s') }}</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					</div>
				@endif
			</article>

			<!-- History Article -->
			<article id="history">
				<h2 class="major">Historia działań</h2>

				@if (session('status'))
					<div class="msg-status">
						<i class="fas fa-info-circle"></i> {{ session('status') }}
					</div>
				@endif

				@if ($user->isAdmin() && $usersStats->isNotEmpty())
					<p style="font-size: 0.9em; color: #2ecc71;">
						<i class="fas fa-users"></i> Jako <strong>Administrator</strong> widzisz statystyki osób z bazy oraz wszystkie wykonane działania:
					</p>
					<div class="stats-grid">
						@foreach ($usersStats as $statUser)
							<div class="stat-card">
								<span class="user-badge {{ $statUser->isAdmin() ? 'badge-admin' : 'badge-user' }}">
									{{ $statUser->login }} ({{ $statUser->role }})
								</span>
								<p style="margin: 0.5em 0 0 0; font-size: 0.9em;">
									Liczba działań: <strong>{{ $statUser->calculations_count }}</strong>
								</p>
							</div>
						@endforeach
					</div>
				@else
					<p style="font-size: 0.9em;">
						Lista zapisanych obliczeń dla konta <strong>{{ $user->login }}</strong>:
					</p>
				@endif

				@if ($calculations->isEmpty())
					<p style="opacity: 0.8;">Brak zapisanych działań w bazie danych. Wykonaj pierwsze przeliczenie w kalkulatorze!</p>
				@else
					<div class="table-wrapper">
						<table>
							<thead>
								<tr>
									<th>#</th>
									@if ($user->isAdmin())
										<th>Osoba</th>
									@endif
									<th>Działanie / Wynik</th>
									<th>Data</th>
									<th>Akcja</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($calculations as $calc)
									<tr>
										<td>{{ $calc->id }}</td>
										@if ($user->isAdmin())
											<td>
												<span class="user-badge {{ $calc->user->isAdmin() ? 'badge-admin' : 'badge-user' }}">
													{{ $calc->user->login }}
												</span>
											</td>
										@endif
										<td><strong>{{ $calc->formatted_result }}</strong></td>
										<td>{{ $calc->created_at->format('d.m.Y H:i:s') }}</td>
										<td>
											<form method="post" action="{{ route('calc.destroy', $calc) }}" style="margin: 0;">
												@csrf
												@method('DELETE')
												<button type="submit" class="button btn-inline-delete">Usuń</button>
											</form>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>

					<form method="post" action="{{ route('calc.clear') }}" style="margin-top: 1em;">
						@csrf
						@method('DELETE')
						<ul class="actions">
							<li><a href="#calc" class="button primary">Powrót do kalkulatora</a></li>
							<li><button type="submit" class="button" onclick="return confirm('Czy na pewno chcesz wyczyścić historię działań?')">Wyczyść historię</button></li>
						</ul>
					</form>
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
