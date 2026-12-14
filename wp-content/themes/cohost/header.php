<?php
$adminEmail = 'LittleBookStays@gmail.com'; 
$adminPhone = '620-678-9482';


$keywords1 = $alt = 'Airbnb Property Management North Carolina';
$keywords2 = 'Vacation Rental Property Management North Carolina';
$keywords3 = 'Airbnb Property Management Haywood, NC';
$keywords4 = 'Vacation Rental Property Management Haywood, NC';

$menuHost = '<ul>
    <li><a href="/#banner" class="scrolly">Home</a></li>
    <li><a href="/#cohost" class="scrolly">About Us</a></li>
    <li><a href="/#services" class="scrolly">Services</a></li>
    <li><a href="/blog" class="scrolly">Blog</a></li>
    <li><a href="#contact" class="scrolly">Contact</a></li>
    <li class="lbs-search-item">
        <button type="button" class="lbs-search-toggle" aria-label="Search the blog" aria-expanded="false"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><line x1="15.5" y1="15.5" x2="21" y2="21"/></svg></button>
        <form class="lbs-search-form" role="search" action="/" method="get">
            <input type="search" name="s" placeholder="Search the blog..." aria-label="Search the blog">
            <input type="hidden" name="post_type" value="post">
        </form>
    </li>
</ul>';


$threeDotsMenu = '<form class="lbs-search-mobile" role="search" action="/" method="get">
	<input type="search" name="s" placeholder="Search the blog..." aria-label="Search the blog">
	<input type="hidden" name="post_type" value="post">
</form>
<ul class="actions stacked">
	<li><a href="/" class="button primary fit scrolly">For Hosts</a></li>
	<li><a href="/#services" class="button fit scrolly">Cohost Services</a></li>
	<li><a href="/blog/" class="button primary fit scrolly">Blog</a></li>
	<li><a href="#contact" class="button fit scrolly">Contact</a></li>
</ul>';


$path = basename($_SERVER['REQUEST_URI'], '?' . $_SERVER['QUERY_STRING']);

if($path == 'guests') 
    $mainMenu = $menuGuest;
else 
    $mainMenu = $menuHost;

$theme_uri = get_template_directory_uri().'/';


function showDesc () {
	echo "We are a boutique vacation rental company that specializes in airbnb property managment in PA and NC. Contact us to find out about our property management or cohosting services.";
} 

function showTitle () {
	echo 'Little Book Stays | Airbnb Property Management | STR Property Management'; 
}


?>
<!DOCTYPE HTML>
<html>
	<head> 
		<?php /* Title is now printed by wp_head() (WordPress + Yoast). The homepage keeps its old title via a filter in functions.php. */ ?>
       
		<?php if ( ! is_singular() ) : // Posts and pages get their description from Yoast ?>
		<meta name="description" content="<?php showDesc(); ?>" />
		<?php endif; ?>

        <meta name="keywords" content="<?=$keywords1 ?>, <?=$keywords2 ?>, <?=$keywords3 ?>, <?=$keywords4 ?>" />

		<link rel="icon" href="/favicon.ico" type="image/x-icon"/>

		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <meta name="google-site-verification" content="rckWAcSQLBeEmidxTf4S-4X_UTvRVvTX-Q83atJ28lw" />
        
		<link rel="stylesheet" href="<?=$theme_uri?>assets/css/main.css?v=<?=filemtime(get_template_directory() . '/assets/css/main.css')?>" /> 
		<link rel="stylesheet" href="<?=$theme_uri?>assets/css/blog.css?v=<?=filemtime(get_template_directory() . '/assets/css/blog.css')?>" /> 
		<noscript><link rel="stylesheet" href="<?=$theme_uri?>assets/css/noscript.css" /></noscript>
    
		<!-- Google Analytics (GA4) -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-MXEEHW7X7X"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-MXEEHW7X7X');
		</script>

		<!-- Google Adsense -->	
		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8088341606592761"
    	crossorigin="anonymous"></script>  
	 	<!-- Google Adsense -->	

		<!-- Umami traffic -->
		<script defer src="https://cloud.umami.is/script.js" data-website-id="f18f684a-ac1d-4d3f-9afe-b71fc65da1c2"></script>


		<?php wp_head(); ?>
	</head>
	<body <?php body_class('is-preload'); ?>>
        
		<!-- Wrapper -->
			<div id="wrapper"> 

				<!-- Header -->
				<header id="header" class="alt">
					<a href="./" class="logo"><strong>Little Book</strong><span>Stays</span></a>

					<nav class="navbar">
						<div class="navbar-links">
							<?=$mainMenu; ?>
						</div>
					</nav>
					<nav>
						<a href="#menu">Menu</a>
					</nav>
				</header>

				<!-- Menu -->
				<nav id="menu">
					<?php echo $threeDotsMenu ?>
				</nav>