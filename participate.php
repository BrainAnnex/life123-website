<!DOCTYPE html>

<html>

<head>
	<link rel="stylesheet" type="text/css" href="common.css">
    <link rel="stylesheet" type="text/css" href="vue_components/participate_box.css">

    <script src="Vue2/vue2.js"></script>   <!-- Vue.js (version 2) -->
</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('Contact / Participate');		# The argument MUST match one of the entries inside 
?>



<div class='page'>


<h2>Contact</h2>
Contact Life123's <a href='https://www.linkedin.com/in/julian-%F0%9F%A7%AC-west-059997185/' target='_blank'>lead author</a>, 
or post on the <a href="https://github.com/BrainAnnex/life123/discussions" target="_blank">Micro-blogging and Discussions</a> page.




<h2>HOW TO PARTICIPATE</h2>

<p style="font-size:22px"><a href="https://github.com/BrainAnnex/life123/discussions" target="_blank">Micro-blogging and Discussions</a></p>


<img style="float:right" src='images/systems_biology_warrior.png' width=500 align='right' style='margin-right: 50px'>

<p>This is an open call to researchers, academicians, computer scientists, students, colleagues in the pharmaceutical industry, doctors, philanthropists, members of the public.</p>

<p>For example, in the <a href="https://julianspolymathexplorations.blogspot.com/2019/02/anti-aging-research-science-not-hype.html" target="_blank">Longevity-Science</a> community, which I&#39;ve been active in - and at times working in - for a number of years, <strong>I hear a lot of <em>&quot;how can I help?&quot;</em>&nbsp; Well, here&#39;s a way!</strong></p>

<p>Do you have specific skills, such as those detailed in the next section?</p>

<p>Or do you have access to:</p>

<ul class="tight-list">
	<li>Computing resources - such as your own gaming PC, or your company&#39;s computing (if you&#39;re authorized)</li>
	<li>Funds for research projects, philanthropy or investments</li>
	<li>Ways to spread the word (social media, etc)</li>
</ul>

<p>We need you in all of the above scenarios, and more!&nbsp; Help us design, implement, test, refine and run the simulations and the platform to scale.</p>

<p>&nbsp;</p>
<p>&nbsp;</p>

<div class="large-rounded-box" style="padding:20px">
    To paraphrase former president J. F. Kennedy's famous speech about going to the Moon:
    <br><br>
    We choose to purse quantitative dynamical modeling of complex biological systems not because they are easy, but because they are hard;  
    because that challenge is one that we are willing to accept, one we are unwilling to postpone, and one we intend to win!
</div>


<p style="margin-top:35px">
This project went public in March 2022 (<a href='https://julianspolymathexplorations.blogspot.com/2022/03/life123-systems-biology-modeling.html' target="_blank">announcement</a>), 
and has been scaling up ever since.<br>
</p>

<p>
We expect to start a Discord channel and other outreach at a later date. &nbsp; 
For now, blogging and all discussion will take place <a href="https://github.com/BrainAnnex/life123/discussions" target="_blank">here</a> &ndash; or 
contact Life123's <a href='https://www.linkedin.com/in/julian-%F0%9F%A7%AC-west-059997185/' target='_blank'>lead author</a>.
</p>

<p>
To see how the project is shaping up, and its status as of <?=date('F Y')?>, please check the <a href="/history">History page</a>.
</p>

<p>
Life123 has an open-source <a href="https://BrainAnnex.org" target="_blank">sister project</a> focused on graph databases and knowledge graphs.
</p>

<p>
Thanks, and welcome to the community!
</p>



<h2>Project Needs</h2>

<p style="font-size:22px"><a href="https://github.com/BrainAnnex/life123/discussions" target="_blank">Micro-blogging and Discussions</a></p>


<div id="vue-root-1">   <!-- Container for VUE COMPONENTS : the ROOT of the components below -->

	<vue-participate-box  v-for="need in all_needs" 
    	v-bind:top_need="need.top_need"
    	v-bind:category="need.category"
    	v-bind:roles="need.roles"
    >
    </vue-experiment-summary>  

</div>	<!--  ~~~~~~~~~~~~~~~~~~~~~  END of Vue root-1 element  ~~~~~~~~~~~~~~~~~~~~~  -->


<br>
<b>The above is a ROUGH, INCOMPLETE listing.</b>  Please use the 
<a href="https://github.com/BrainAnnex/life123/discussions" target="_blank">Discussions page</a>, or the CONTACT link at the top, to introduce yourself...
<br>



<h2>Special Instructions for Software Developers</h2>

If your contribution involves software, we recommend the following process:

<ul>
<li>Do all your work in a personal fork of <a href='https://github.com/BrainAnnex/life123' target="_blank">the original repository</a>
<li>Rebase rather than merge (it's a cleaner approach).  <a href="https://github.com/edx/edx-platform/wiki/How-to-Rebase-a-Pull-Request" target="_blank">Tutorial on Rebase</a>
<li>Create a branch (with a useful name) for your contribution
<li>Include unit tests, using Pytest, if appropriate
<li>Abundantly comment your code.  Please always bear in mind the 2 audiences: the computer executing it... AND the humans laboring to understand and maintain it!
</ul>

<p>
We can't guarantee that we'll accept pull requests, and may ask you to make some changes before they go in.  
</p>

<p>
<b>It's generally best to check with us first, about what you have in mind.</b>
</p>


</div> 	<!-- class='page' -->



<!-- Vue-related code (and other JS).  This must appear AFTER the Vue-containing elements.
     Using type="module" because it contains imports! 
  -->
  
<script src="vue_components/participate_box.js"></script>


<script>
// Instantiation must come after the component definition
new Vue({
    el: '#vue-root-1',

    delimiters: ['[[', ']]'] ,  // Changing delimiters: requesting double SQUARE brackets, to avoid interfering with Flask

    data: {     // Global data for the whole page (Vue root element)
		//url_base: "https://github.com/BrainAnnex/life123/blob/main/experiments/life_1D/",
		
        all_needs: [	
			{
				top_need: true,
				category: "Simulations / Scientific Computing",
				roles: [
					{	
						skills: "Finite Element Method (to solve PDE's), and software for it",
					 	description: `Help select and utilize existing Finite-Element software for computing diffusion in 1D, 2D and 3D (solving Partial Differential Equations),<br>
						especially in the context of non-square meshes, to deal with diffusion across membranes.  
						<a href='https://github.com/BrainAnnex/life123/discussions/30' target='_blank'>Discussion</a>`
					}												
				]
			}
			,
			
			
			{
				top_need: true,
				category: "Data visualization <a href='/visualization' target='_blank'>(details)</a>",
				roles: [
					{	
						skills: "Plotly",
					 	description: "Help enhance/create existing and upcoming <i>plotly</i> visualization."
					},
					{	
						skills: "Chemisty or Chemical Engineering or Biology",
					 	description: "Try out the existing <a href='/experiments' target='_blank'>experiments</a>, or some of your own, and suggest needed improvements/expansion to the existing visualization tools."
					}										
				]
			}
			,
					


			{
				top_need: true,
				category: "User Experience (UX)",
				roles: [
					{	
						skills: "Chemistry or Chemical Engineering",
					 	description: `Perform <a href='/experiments' target='_blank'>experiments</a> with the existing software and determine the ease of use of the current libraries.<br>
							Communicate with the software developers on how to make the existing software more intuitive and user-friendly.`
					},
					{	
						skills: "Graphic Design / Website Design",
					 	description: `Help with esthetic or functional improvements to this website.`
					}											
				]
			}
			,
			
			

			{
				top_need: true,
				category: "Validation / Quality Control",
				roles: [
					{	
						skills: "Chemistry or Chemical Engineering",
					 	description: `Research the chemical literature for published experimental results, and investigate the correctness of the computed results.`
					},
					{	
						skills: "Python and PyTest (DevOps)",
					 	description: `Develop new pytests for the Python code, and expand current ones.`
					}					
				]
			}
			,
				
						
						
			{
				top_need: true,
				category: "High-Performance Computing",
				roles: [
					{	
						skills: "Python multiprocessing",
					 	description: "Help develop a multi-core version of all the computationally-intensive parts."
					},
					
					{	
						skills: "GPU processing / CUDA programming",
					 	description: "Help develop a GPU-assisted version of all the computationally-intensive parts."
					}					
				]
			}
			,

					
			
			{
				top_need: true,
				category: "Outreach",
				roles: [
					{	
						skills: "Technical writing and/or video production",
					 	description: "Be involved in some or all of the aspects of creating a series of short videos to illustrate the project."
					},	
					{	
						skills: "Biology or Chemistry, with a flair for explaining",
					 	description: "Prepare tutorials and guides."
					},				
					{	
						skills: "Social media expertise",
					 	description: "Post to, and maintain, social media accounts.  Engage with the community."
					}				
				]
			}
			,
			
			
						
			{
				top_need: false,
				category: "Simulations / Scientific Computing",
				roles: [
					{	
						skills: "Numerical Analysis, ODE's",
					 	description: `Expand current functions for computing reaction dynamics (solving Ordinary Differential Equations).<br>
						Explore alternatives, including existing software libraries.<br>
						Look into error estimates, and possible heuristics about the tradeoff between precision and run times (in particular, heuristics for changing the time resolution).<br>
						Bring in awareness about efficiency, and portions that could be run in parallel.`
					},
					{	
						skills: "Numerical Analysis, PDE's",
					 	description: `Expand current functions for computing diffusion in 1D, 2D and 3D (solving Partial Differential Equations).<br>
						Explore alternatives, including existing software libraries.<br>
						Investigate best ways of dealing with diffusion rates that vary, both spacially and temporally, as a result of the presence of membranes (compartments) that drift around and change over time.<br>
						Look into error estimates, and possible heuristics about the tradeoff between precision and run times (in particular, heuristics for changing the time and spacial resolutions).<br>						
						Bring in awareness about efficiency, and portions that could be run in parallel.`
					},	
					{	
						skills: "Numerical Analysis, Software Development",
					 	description: `Scrutinize the modules that bring  together the software for reaction dynamics and that for computing diffusion,<br>
						with a keen eye on efficiency, and portions that could be run in parallel.<br>
						Expand/improve the API to make powerful and convenient reaction/diffusion functions available to the users.`
					}													
				]
			}
			,
			
				
						

			{
				top_need: false,
				category: "Research",
				roles: [
					{	
						skills: "Chemistry or Chemical Engineering",
					 	description: `Explore how the parameters of the computations could be relaxed to reduce the computational costs without overly affecting the precision of results;
							and in particular develop an intuition &ndash; and set of heuristics &ndash; that could be coded into software &ndash; 
							on how to best handle parameters such as spatial and temporal resolution, 
							so as to avoid excessive computational cost for a particular desired precision in the results.`
					},
					{	
						skills: "Mathematics / Dynamical Systems",
					 	description: `Explore the behavior, stability, attractors and chaotic modalities of the various diffusion/reaction systems in the presence of compartments and macromolecules,<br>
						from existing or ad-hoc new <a href='/experiments' target='_blank'>experiments</a>.<br>
						Investigate emergent computing capabilities (broadly defined) in the dynamic systems.  
						<a href="https://github.com/BrainAnnex/life123/discussions/20" target="_blank">Micro-blog and discussion thread on the subject</a>`
					},
					{	
						skills: "Machine Learning (TensorFlow or other platform)",
					 	description: `Working in conjunction with biologists, explore introducing parameters to the simulations in the <a href='/experiments' target='_blank'>experiments</a>;<br>
						then define a Gain Function based on some desireable/interesting behavior (phenotype) for the system to exhibit,<br>
						and use a Machine Learning platform (TensorFlow encouraged) to explore that parameter space.<br>
						In the case of more biologically-realistic simulations, parameters to tweak may typically include poorly known values for diffusion and reaction coefficients,<br>
						as well as values for initial concentrations.`
					},
					{	
						skills: "Systems Biology",
					 	description: `Explore existing software, and contrast/compare with Life123.<br>
						Discover strengths to emulate and weaknesses to avoid.<br>
						Evaluate open-source solutions that could be incorporated`
					}													
				]
			}
			,			
			
	
			
			{
				top_need: false,
				category: "Data visualization <a href='/visualization' target='_blank'>(details)</a>",
				roles: [
					{	
						skills: "D3 libraries and Vue.js front end for interactivity",
					 	description: "Help enhance/create Vue components using D3 libraries."
					},
					
					{	
						skills: "Graphic design/UX",
					 	description: "Help create or polish the conceptual designs for the existing visualizations and their interactive controls."
					}									
				]
			}
			,				
			
			

			{
				top_need: false,
				category: "Operations",
				roles: [
					{	
						skills: "People skills, and basic biology and/or programming",
					 	description: "Volunteer coordinator.  Help new volunteers get oriented and acquainted with current needs."
					}					
				]
			}
			,
			
			
			
			
			{
				top_need: false,
				category: "Funding",
				roles: [
					{	
						skills: "People skills, networking, and basic science",
					 	description: `Engage with the community, individuals, companies and foundations, for permission to use some of their computing resource,<br>
						or alternatively get donations to cover computational costs.`
					},	
					{	
						skills: "Grant writing",
					 	description: `Locate suitable government or private organizations, and investigate applying for applicable grants.`
					},
					{	
						skills: "Legal",
					 	description: `Explore issues in forming a non-profit corporation... and possibly assist in forming it.`
					},								
					{	
						skills: "Fund-raising",
					 	description: `Implement fund-raising strategies with the early goal to turn unpaid internship into paid ones.<br>
							At a later stage, raise funds to: 1) create a core group of paid staff; 2) cover computational charges and equipment.`
					}					
				]
			}			
		]
    },


    // ---------------------  METHODS  ----------------------

    methods:  {

    } // METHODS

});
</script>

</body>
</html>