<!-- Icon (in fixed position) to scroll to top of page -->
<a id="to_top" href="javascript:;" onclick="window.scrollTo(0, 0)">
    <img src="images/graphics/to_top_80.png" width="40" height="40"
         alt="Scroll to TOP of page" title="Scroll to TOP of page">
</a>


<?php
/* 
	For LIFE 123
 */
 
function fixed_header()
{
	$fixed_header = "<div class='navmenu-header'>
						<span style='font-weight:bold'><a href='/' title='Life123 home'>Life123</a></span>
						<a style='margin-left:250px' href='#'>^TOP</a> 
					</div>";

	echo $fixed_header;
}



function title()
{
	$site_title = "<div class='title'>Life123 : Open-Source Engine for Quantitative Reactomics<br><span style='font-size:16px'>Dynamical Modeling of Biological Systems &nbsp; &diamondsuit; &nbsp; Python Libraries &nbsp; &diamondsuit; &nbsp; In-Silico Experiments</span></div>
";

	echo $site_title;
}



function menu($selected)
// Output the HTML to implement a menu.  Note: this is called by the individual webpages, with an argument specifying their name
{
	$entries = array(	'Home' => '/', 
						'QUICK-START' => '/one_click_live_demo',
                        'Download' => '/install',
						'Technology' => '/technology',
						'Experiments' => '/experiments',
						'Guide' => '/guide',
						'Visualization' => '/visualization',
						'Diffusion' => '/diffusion',
						'Reactions' => '/reactions',
						'Membranes' => '/membranes',
                        'History' => '/history',
                        'About' => '/about',
						'Contact / Participate' => '/participate'					
	);


	// Start the wrapper DIV and SPAN
	echo "<div class='header-nav'>   
    		<span class='fancy'>";
	
	
	// The menu entries
	foreach ($entries As $name => $url)
		if ($name == $selected)   // As registered on each individual webpage
			echo "<span class='menu-item selected'>$name</span>";
		else
			echo "<span class='menu-item'><a href='$url'>$name</a></span>";
	
	// Outside link
	//echo "<a class='btn' href='https://www.linkedin.com/in/julian-%F0%9F%A7%AC-west-059997185/' target='_blank'>Contact</a>";
	
	// End the wrapper
	echo "   </span>               
		  </div>";
}
?>