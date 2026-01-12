<footer class="tmf-footer" role="contentinfo">
	<div class="tmf-inner">
		<div class="tmf-brand">
			<img src="{{ asset('image/logo.png') }}" alt="Toonga">
			<div class="tmf-brand-text">
				<div class="tmf-brand-name">Toonga</div>
				<div class="tmf-brand-tagline">Marketplace</div>
			</div>
		</div>

		<p class="tmf-desc">Shop smarter, earn cashback and miles on every purchase.</p>

		<div class="tmf-grid">
			<div class="tmf-section">
				<div class="tmf-title">Quick Links</div>
				<div class="tmf-links">
					<a href="/" class="tmf-link"><i class="fas fa-home"></i><span>Home</span></a>
					<a href="/reels" class="tmf-link"><i class="fas fa-martini-glass"></i><span>Nightlife</span></a>
					<a href="{{ route('cart.index') }}" class="tmf-link"><i class="fas fa-shopping-cart"></i><span>Cart</span></a>
					@auth
						<a href="/account" class="tmf-link"><i class="fas fa-user"></i><span>Account</span></a>
					@else
						<a href="/login" class="tmf-link"><i class="fas fa-sign-in-alt"></i><span>Sign In</span></a>
					@endauth
				</div>
			</div>

			<div class="tmf-section">
				<div class="tmf-title">Information</div>
				<div class="tmf-links">
					<a href="{{ route('legal') }}" class="tmf-link"><i class="fas fa-scale-balanced"></i><span>Legal</span></a>
					<a href="{{ route('privacy') }}" class="tmf-link"><i class="fas fa-user-shield"></i><span>Privacy Policy</span></a>
					<a href="{{ route('terms') }}" class="tmf-link"><i class="fas fa-file-signature"></i><span>Terms of Service</span></a>
					<a href="{{ route('cookies') }}" class="tmf-link"><i class="fas fa-cookie-bite"></i><span>Cookie Policy</span></a>
					<a href="{{ route('data.deletion') }}" class="tmf-link"><i class="fas fa-trash"></i><span>Request Data Deletion</span></a>
				</div>
			</div>

			<div class="tmf-section tmf-section--full">
				<div class="tmf-title">Support</div>
				<div class="tmf-links">
					<a href="{{ route('support') }}" class="tmf-link"><i class="fas fa-life-ring"></i><span>Support</span></a>
					<a href="{{ route('about') }}" class="tmf-link"><i class="fas fa-circle-info"></i><span>About Us</span></a>
					<a href="{{ route('contact') }}" class="tmf-link"><i class="fas fa-envelope"></i><span>Contact</span></a>
					<a href="{{ route('faq') }}" class="tmf-link"><i class="fas fa-circle-question"></i><span>FAQ</span></a>
				</div>
			</div>
		</div>

		<div class="tmf-bottom">
			<p class="tmf-copy">&copy; {{ date('Y') }} Toonga. All rights reserved.</p>
			<div class="tmf-inline">
				<a href="{{ route('legal') }}" class="tmf-inline-link">Legal</a>
				<a href="{{ route('privacy') }}" class="tmf-inline-link">Privacy Policy</a>
				<a href="{{ route('terms') }}" class="tmf-inline-link">Terms of Service</a>
				<a href="{{ route('cookies') }}" class="tmf-inline-link">Cookie Policy</a>
				<a href="{{ route('data.deletion') }}" class="tmf-inline-link">Request Data Deletion</a>
				<a href="{{ route('support') }}" class="tmf-inline-link">Support</a>
				<a href="{{ route('about') }}" class="tmf-inline-link">About Us</a>
				<a href="{{ route('contact') }}" class="tmf-inline-link">Contact</a>
				<a href="{{ route('faq') }}" class="tmf-inline-link">FAQ</a>
			</div>
		</div>
	</div>
</footer>
