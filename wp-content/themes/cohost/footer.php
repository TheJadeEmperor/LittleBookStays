

				<section id="upsell">
					<div class="inner">
					
						<p><span class="image left"><img src="<?=$theme_uri?>images/superhost1.jpg" alt="<?=$alt?>" width="unset" /></span>Below, you can contact us by phone or email about our rentals, co-hosting service, or property management services. Once again, thank you for the opportunity to do business in the future!</p>

						<section style="clear: both;"></section>

					</div>
				</section>

				<!-- Contact -->
					<section id="contact">
						<div class="inner">
							<section style="display: flex; flex-direction: column; justify-content: center;">

<!-- Calendly inline widget begin -->
<!-- data-resize makes the widget only as tall as its content, so it can be centered next to Email / Phone / Blog -->
<div class="calendly-inline-widget" data-url="https://calendly.com/littlebookstays" data-resize="true" style="min-width:320px;height:700px;"></div>
<script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
<!-- Calendly inline widget end -->

							</section>
							<section class="split">
								<p>&nbsp;</p>
								<section>
									<div class="contact-method">
										
										<span class="icon solid alt fa-envelope"></span>
										<h3>Email</h3>
										<a href="mailto:<?=$adminEmail?>"><?=$adminEmail ?> </a>
									</div>
								</section>
								<section>
									<div class="contact-method">
										<span class="icon solid alt fa-phone"></span>
										<h3>Phone</h3> 
										<span><?=$adminPhone ?></span>
									</div>
								</section>
								<section> 
									<div class="contact-method">
										<span class="icon solid alt fa-blog"></span>
										
										<h3>Blog</h3>
										<span><a target="_BLANK" href="./blog/">Click here to read our blog</a></span>
									</div>
								</section>
							</section>
						</div>
					</section>

					<!-- Footer -->
					<footer id="footer">
						<div class="inner">
							<ul class="icons">
								<li><a target="_BLANK" href="mailto:<?=$adminEmail?>" class="icon solid alt fa-envelope"><span class="label">Email</span></a></li>
								
								<li><a target="_BLANK" href="./blog/" class="icon brands alt fa-blogger" ><span class="label">Blog</span></a></li>
							
								<li><a target="_BLANK" href="tel:<?=$adminPhone ?>" class="icon solid alt fa-phone"><span class="label">Phone</span></a></li> 
							</ul> 
       
							<ul class="icons">
								<li>Little Book Stays &copy; <?=date('Y')?> </li>
								<li>Design: <a target="_BLANK" href="https://benjaminlouie.com" target="_BLANK">BL Web Solutions</a></li>
								<li><a href="/privacy/">Privacy Policy</a></li>
								<li><a href="/terms/">Terms</a></li>
							</ul>

						</div>
					</footer>
			</div>

			<!-- Scripts -->
			<script src="<?=$theme_uri?>assets/js/jquery.min.js"></script>
			<script src="<?=$theme_uri?>assets/js/jquery.scrolly.min.js"></script>
			<script src="<?=$theme_uri?>assets/js/jquery.scrollex.min.js"></script>
			<script src="<?=$theme_uri?>assets/js/browser.min.js"></script>
			<script src="<?=$theme_uri?>assets/js/breakpoints.min.js"></script>
			<script src="<?=$theme_uri?>assets/js/util.js"></script>
			<script src="<?=$theme_uri?>assets/js/main.js"></script>
			<script src="<?=$theme_uri?>assets/js/mouse.js"></script>

			<!-- Blog search: magnifying glass opens the search field -->
			<script>
			(function () {
				var item = document.querySelector('.lbs-search-item');
				if (!item) return;
				var toggle = item.querySelector('.lbs-search-toggle');
				var input = item.querySelector('input[name="s"]');
				function setOpen(open) {
					item.classList.toggle('open', open);
					toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
					if (open) input.focus();
				}
				toggle.addEventListener('click', function (e) {
					e.preventDefault();
					setOpen(!item.classList.contains('open'));
				});
				document.addEventListener('click', function (e) {
					if (!item.contains(e.target)) setOpen(false);
				});
				document.addEventListener('keydown', function (e) {
					if (e.key === 'Escape') setOpen(false);
				});
			})();
			</script>

		<?php wp_footer(); ?>
	</body>
</html>