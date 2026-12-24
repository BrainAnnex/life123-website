<!DOCTYPE html>

<html>

<head>
    <title>Experiments - Life123</title>
	<link rel="stylesheet" type="text/css" href="common.css">
    <link rel="stylesheet" type="text/css" href="vue_components/experiment_overview.css">

    <script src="Vue2/vue2.js"></script>   <!-- Vue.js (version 2) -->
</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('Experiments');
?>



<div class='page'>


<p style="margin-top:15px">
&bull;  <b>DOWNLOAD Jupyter experiment notebooks directly from the <a href='https://github.com/BrainAnnex/life123/tree/main/experiments' target="_blank">GitHub repo</a></b>
</p>


<div class="large-rounded-box" style="margin: auto; margin-bottom:25px; padding-left:10px">

<p>
PLEASE NOTE: <br>
if browsing the Jupyter notebooks on the repo, thru Github rendering</a>, 
be aware that <b>the <i>Plotly</i> visualizations won't show on GitHub!</b> 
To see them, you can use the links that we provide on this page, which make use of a special converter to correctly render the <i>plotly</i> graphics inside the notebooks,
or you can <a href="/one_click_live_demo">run the notebooks</a> on
your own computer or on a hosted environment.
<br><br>
<b>Getting "max rate exceeded" or broken links</b> when trying to view the notebooks?  Try the "alternate source" links next to the experiment names.

<br>
<p style="color:brown">
<b>Want to actually RUN the experiments below?</b> <a href="/one_click_live_demo">Quick-start page</a>
</p>

</div>







<br>

<div id="vue-root-1">   <!-- Container for VUE COMPONENTS : the ROOT of the components below -->


<p>
    <b>FILTER by available tags</b> 
    <span style="color:gray">(select one or multiple ones; click again to de-select. <b>Experiments with the selected tags will appear circled in yellow below</b>)</span> :<br><br>

    <i>Selected:</i> [[highlighted]]
    <table style="margin-left: 15px">
        <tr>
            <td><button @click="toggle_tag('quick-start')" v-bind:class="{'highlight': highlighted.includes('quick-start') }">quick-start</button></td>
            <td style="color:gray; margin-left:20px">a good place to start for first-time users.  Also consider the 'basic' filter</td>
        </tr>
        <tr>
            <td><button @click="toggle_tag('basic')" v-bind:class="{'highlight': highlighted.includes('basic') }">basic</button></td>
            <td style="color:gray; margin-left:20px">recommended for new users; get familiarized with available features, demonstrated on simple systems. See also the 'quick-start' filter</td>
        </tr>
        <tr>
            <td><button @click="toggle_tag('chemistry')" v-bind:class="{'highlight': highlighted.includes('chemistry') }">chemistry</button></td>
            <td style="color:gray; margin-left:20px">focus on some aspects of chemistry, such as thermodynamics, kinetics, etc</td>
        </tr>
        <tr>
            <td><button @click="toggle_tag('enzymes')" v-bind:class="{'highlight': highlighted.includes('enzymes') }">enzymes</button></td>
            <td style="color:gray; margin-left:20px">focus on enzymes</td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('macromolecules')" v-bind:class="{'highlight': highlighted.includes('macromolecules') }">macromolecules</button></td>
            <td style="color:gray; margin-left:20px">focus on large molecules</td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('membranes 1D')" v-bind:class="{'highlight': highlighted.includes('membranes 1D') }">membranes 1D</button></td>
            <td style="color:gray; margin-left:20px"></td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('numerical')" v-bind:class="{'highlight': highlighted.includes('numerical') }">numerical</button></td>
            <td style="color:gray; margin-left:20px">focus on numerical analysis: approximations, errors, etc</td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('under-the-hood')" v-bind:class="{'highlight': highlighted.includes('under-the-hood') }">under-the-hood</button></td>
            <td style="color:gray; margin-left:20px">insight into the inner working of the software</td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('uniform compartment')" v-bind:class="{'highlight': highlighted.includes('uniform compartment') }">uniform compartment</button></td>
            <td style="color:gray; margin-left:20px">reactions in a single compartment, without any spatial modeling; in particular, no diffusion</td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('diffusion 1D')" v-bind:class="{'highlight': highlighted.includes('diffusion 1D') }">diffusion 1D</button></td>
            <td style="color:gray; margin-left:20px"></td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('reactions 1D')" v-bind:class="{'highlight': highlighted.includes('reactions 1D') }">reactions 1D</button></td>
            <td style="color:gray; margin-left:20px"></td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('diffusion 2D')" v-bind:class="{'highlight': highlighted.includes('diffusion 2D') }">diffusion 2D</button></td>
            <td style="color:gray; margin-left:20px"></td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('reactions 2D')" v-bind:class="{'highlight': highlighted.includes('reactions 2D') }">reactions 2D</button></td>
            <td style="color:gray; margin-left:20px"></td>
        </tr>

        <tr>
            <td><button @click="toggle_tag('visualization')" v-bind:class="{'highlight': highlighted.includes('visualization') }">visualization</button></td>
            <td style="color:gray; margin-left:20px">exploration of visualization modules</td>
        </tr>

    </table>

</p>



<p style="font-size:28px; font-weight:bold; margin-top:50px; margin-bottom:30px">
    <a href="#single_compartment_reactions" style="margin-left:40px">Uniform (single) compartment Reactions</a> <br><br>
    <a href="#reaction_diffusion_1D" style="margin-left:40px">Reaction/Diffusion in 1D</a> 
    <a href="#reaction_diffusion_2D" style="margin-left:40px">In 2D</a> 
    <a href="#reaction_diffusion_3D" style="margin-left:40px">In 3D</a><br><br>
    <a href="#visualization" style="margin-left:40px">Visualization/General modules</a>
</p>




<a name="single_compartment_reactions"></a>
<h3 class="experiment">Uniform (single) compartment Reactions</h3>
	<span style="color:gray"><i>These are reactions in a single compartment, without any spatial modeling (in particular, no diffusion)</i></span><br><br>

	<b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/reactions_single_compartment' target="_blank">Experiments:</a></b><br><br>

	<vue-experiment-overview  v-for="experiment in single_compartment" 
        v-bind:experiment_data="experiment"
        url_base="reactions_single_compartment"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>




    
<br><br>
<a name="reaction_diffusion_1D"></a>
<h3 class="experiment">1D</h3>

    <b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/1D/reaction_diffusion' target="_blank">1-D Reactions with Diffusion:</a></b><br><br>

	<vue-experiment-overview  v-for="experiment in all_reaction_diffusion" 
        v-bind:experiment_data="experiment"
        url_base="1D/reaction_diffusion"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>  
    
    
    
	<br><br>
	<b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/1D/diffusion' target="_blank">1-D Diffusion (no reactions):</a></b><br><br>

	<vue-experiment-overview  v-for="experiment in all_diffusion" 
        v-bind:experiment_data="experiment"
        url_base="1D/diffusion"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>
    


    <br><br>
    <b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/1D/reaction' target="_blank">1-D Reactions (without diffusion):</a></b><br><br>
    
	<vue-experiment-overview  v-for="experiment in all_reactions" 
        v-bind:experiment_data="experiment"
        url_base="1D/reaction"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>    
    






<br><br>
<a name="reaction_diffusion_2D"></a>
<h3 class="experiment">2D</h3>

    <b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/2D/reaction_diffusion' target="_blank">2-D Reactions with Diffusion:</a></b><br><br>

	<vue-experiment-overview  v-for="experiment in all_reaction_diffusion_2D" 
        v-bind:experiment_data="experiment"
        url_base="2D/reaction_diffusion"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>  
    

    <br><br>
	<b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/2D/diffusion' target="_blank">2-D Diffusion (no reactions):</a></b><br><br>

	<vue-experiment-overview  v-for="experiment in all_diffusion_2D" 
    	v-bind:experiment_data="experiment"
        url_base="2D/diffusion"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>
    
    
    <br><br>
    <b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/2D/reaction' target="_blank">2-D Reactions (without diffusion):</a></b><br><br>
    
	<vue-experiment-overview  v-for="experiment in all_reactions_2D" 
        v-bind:experiment_data="experiment"
        url_base="2D/reaction"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>  
    
    
    




<br><br>
<a name="reaction_diffusion_3D"></a>
<h3 class="experiment">3D</h3>
<i>coming soon...</i>




<br><br>
<a name="visualization"></a>
<h3 class="experiment">Visualization/General modules</h3>

    <b><a href='https://github.com/BrainAnnex/life123/tree/main/experiments/visualization/plotly_helper' target="_blank">PlotlyHelper:</a></b><br><br>

	<vue-experiment-overview  v-for="experiment in all_visualization" 
        v-bind:experiment_data="experiment"
        url_base="visualization/plotly_helper"
        v-bind:highlighted="highlighted"
    >
    </vue-experiment-overview>  
    
    

</div>	<!--  ~~~~~~~~~~~~~~~~~~~~~  END of Vue root-1 element  ~~~~~~~~~~~~~~~~~~~~~  -->





<br><br><br>
<b>NOTE:</b> experiment notebooks may also be browsed directly <a href='https://github.com/BrainAnnex/life123/tree/main/experiments' target="_blank">from the repo, thru Github rendering</a>, 
but be aware that none of the visualizations show up there.
We recommend that you use the links provided by us, above; they make use of a locally-hosted version of to correctly render the <i>plotly</i> graphics inside the notebooks.
<br><br>
<b>Getting "max rate exceeded" or broken links</b> when trying to view the notebooks?  Try the "alternate source" links next to the experiment names. 
<br><br>

<p>
<b>Want to actually RUN the experiments above?</b> <a href="/one_click_live_demo">Quick-start page</a>
</p>
<br><br>

</div> 	<!-- class='page' -->




<!-- Vue-related code (and other JS).  This must appear AFTER the Vue-containing elements.
     Using type="module" because it contains imports! 
  -->

<script src="vue_components/experiment_overview.js"></script>



<script>
// Instantiation must come after the component definition
new Vue({
    el: '#vue-root-1',

    delimiters: ['[[', ']]'] ,  // Changing delimiters: requesting double SQUARE brackets, to avoid interfering with Flask

    data: {     // Global data for the whole page (Vue root element)

        highlighted: [],



		// -------------    UNIFORM-COMPARTMENT    -------------
		
		single_compartment: [

			{
				filename: "cascade_1",
				title: "2 COUPLED reactions of different speeds, forming a 'cascade': A <-> B (fast) and B <-> C (slow)",
				description: "The concentration of the intermediate product B manifests 1 oscillation (transient 'overshoot').<br>\
                Adaptive variable time resolution is used, with extensive diagnostics,<br>\
and finally compared to a new run using fixed time intervals, with the same initial data",
				log: true,
                tags: ["chemistry", "under-the-hood", "numerical", "uniform compartment"]
			}
			,

			{
				filename: "cascade_2_a",
				title: "A complex (multistep) reaction `A <-> C` derived from 2 coupled elementary reactions: `A <-> B` and `B <-> C`",
				description: "We are given the time evolution of the complex reaction,  \
and want to determine whether it can be modeled as an elementary reaction",
				log: false,
                tags: ["numerical", "chemistry", "uniform compartment"]
			}
			,

			{
				filename: "cascade_2_b",
				title: "A complex (multistep) reaction `A <-> C` derived from 2 coupled elementary reactions: A <-> B  (slow) and `B <-> C` (fast)",
				description: "A repeat of experiment `cascade_2_a`, with more DISSIMILAR elementary reactions",
				log: false,
                tags: ["uniform compartment"]
			}
			,

			{
				filename: "cascade_2_c",
				title: "A complex (multistep) reaction `A <-> C` derived from 2 coupled elementary reactions: A <-> B (fast) and `B <-> C` (slow)",
				description: "A repeat of experiment `cascade_2_b`, but with the fast/slow elementary reactions in reverse order",
				log: false,
                tags: ["uniform compartment"]
			}
			,


            /*
			{
				filename: "cycles_1",
				title: "A cycle of reactions A <-> B <-> C <-> A",
				description: "The 'closing' of the above cycle (the 'return' parth from C to A) is coupled with an 'energy donor' reaction: C + E_High <-> A + E_Low<br>\
				where E_High and E_Low are, respectively, the high- and low- energy molecules that drive the cycle (e.g., think of ATP/ADP)",
				log: true,
                tags: ["uniform compartment"]
			}
			,
            */


								
			{
				filename: "down_regulate_1",
				title: "A <-> B , downregulated by the 'shunt' (coupled reaction) A <-> S",
				description: "Contrasting Kinetic advantage (downregulation in early phase) vs. Thermodynamic advantage (long-term downregulation)",
				log: true,
                tags: ["uniform compartment"]
			}
			,
			{
				filename: "down_regulate_2",
				title: "'A' down-regulates 'B' , by being the *limiting reagent* in reaction A + 2 B <-> Y (mostly forward)",
				description: "1st-order kinetics.<br>If [A] is low and [B] is high, then [B] remains high. If [A] goes high, [B] goes low. However, at that point, A can no longer bring B up to any substantial extent",
				log: true,
                tags: ["uniform compartment"]
			}
			,



			{
				filename: "enzyme_1_a",
				title: "Enzyme Kinetics : accurate numerical solution compared to the Michaelis-Menten model approximation and to the alternative Morrison model",
				description: "Enzymatic reaction `E + S <-> ES -> E + P` , using real-life kinetic parameters.<br>Scenario with SMALL amount of Enzyme, relative to the initial Substrate concentration.",
				log: true,
                tags: ["uniform compartment", "numerical", "enzymes"]
			}
			,


			{
				filename: "enzyme_1_a_technical",
				title: "An under-the-hood look at how the enzymatic reaction is internally modeled with 2 coupled elementary reactions: \
                        E + S <-> ES (reversible), and ES -> E + P (irreversible).",
				description: "This is a re-visit of the first part of experiment `enzyme_1_a`",
				log: true,
                tags: [ "uniform compartment", "chemistry", "numerical", "enzymes", "technical"]
			}
			,




			{
				filename: "enzyme_1_b",
				title: "Same as experiment `enzyme_1_a`, but with much-larger amounts of Enzyme",
				description: "Two Coupled Reactions: E + S <-> ES, and ES -> E + P , using real-life kinetic parameters.<br>Scenario with MEDIUM amount of Enzyme",
				log: false,
                tags: ["uniform compartment", "chemistry", "numerical", "enzymes"]
			}
			,

			{
				filename: "enzyme_1_c",
				title: "Same as experiment `enzyme_1_a`, but with a lavish amount of Enzyme",
				description: "Two Coupled Reactions: E + S <-> ES, and ES -> E + P , using real-life kinetic parameters.<br>Scenario with LARGE amount of Enzyme",
				log: false,
                tags: ["uniform compartment", "chemistry", "numerical", "enzymes"]
			}
			,



			{
				filename: "enzyme_2_a",
				title: "What to do if the only known kinetic parameters are `kM` and `kcat`?",
				description: "Our model: `E + S <-> ES` (kinetic parameters k1_forward and k1_reverse), and  `ES -> E + P`  (k2_forward)<br>\
What values are compatible with the given `kM` and `kcat`?",
				log: false,
                tags: ["uniform compartment", "chemistry", "numerical", "enzymes"]
			}
			,

			{
				filename: "enzyme_2_b",
				title: "Under/Over-estimating `k1_forward` if just given `kM` and `kcat`",
				description: "Our model: `E + S <-> ES` (kinetic parameters k1_forward and k1_reverse), and  `ES -> E + P`  (k2_forward)",
				log: false,
                tags: ["uniform compartment", "chemistry", "numerical", "enzymes"]
			}
			,

			{
				filename: "enzyme_3",
				title: "Accurate numerical solution - compared to the *Michaelis-Menten* model approximation and to the alternative *Morrison* model",
				description: "Two Coupled Reactions: E + S <-> ES, and ES -> E + P , with k1_reverse << k2_forward",
				log: false,
                tags: ["uniform compartment", "chemistry", "numerical", "enzymes"]
			}
			,

			{
				filename: "enzyme_4",
				title: "Enzyme Kinetics in a NON Michaelis-Menten modality",
				description: "3 Coupled Reactions: S <-> P , E + S <-> ES, and ES <-> E + P<br>\
Re-run from same initial concentrations of S ('Substrate') and P ('Product'), for various concentations of the enzyme `E`: from zero to very large",
				log: true,
                tags: ["uniform compartment", "chemistry", "enzymes"]
			}
			,



			{
				filename: "impossible_1",
				title: "A physically-impossible cascade of reactions A <-> B <-> C <-> A , mostly in the forward directions",
				description: "PART 1 : explore the dynamics of this physically-impossible system<br>\
				PART 2 : restore the law of physics by letting C <-> A adjust its kinetics based on the correct energy difference",
				log: true,
                tags: ["uniform compartment"]
			}
			,


			{
				filename: "macromolecules_1",
				title: "Macromolecules : Binding Affinity and Fractional Occupancy",
				description: "",
				log: false,
                tags: ["uniform compartment", "macromolecules"]
			}
			,
			


			{
				filename: "mystery_reaction_1",
				title: "`A <-> B` reaction whose rate constants are to be estimated \
from a given time evolution of [A] and [B]",
				description: "Values given on a variable-time grid",
				log: false,
                tags: ["numerical", "uniform compartment"]
			}
			,




			{
				filename: "random_networks_1",
				title: "Random Reaction Networks",
				description: "Early implementation of random networks of reactions that are thermodynamically possible, and biologically plausible",
				log: true,
                tags: ["uniform compartment"]
			}
			,



			{
				filename: "react_1_a",
				title: "A minimalist demonstration for the unimolecular elementary reaction `A <-> B`",
				description: "with 1st-order kinetics in both directions, taken to equilibrium.  No frills!",
				log: false,
                tags: ["quick-start", "uniform compartment"]
			}
			,

			{
				filename: "react_1_b",
				title: "File storage of system history, and stop-restart of simulation, for  reaction `A <-> B`",
				description: "Same as experiment `react_1_a`, but with CSV file storage of system history, and reaction stop-restart.<br>\
                    <a href='https://brainannex.github.io/life123/experiments/reactions_single_compartment/react_1_b_system_log.csv' target='_blank'>CSV Log file</a>",
				log: false,
                tags: ["basic", "uniform compartment"]
			}
			,



			{
				filename: "react_2_a",
				title: "`A <-> B` unimolecular reaction, with 1st-order kinetics, taken to equilibrium",
				description: "Fixed-timestep simulation, with analysis of reaction rates",
				log: true,
                tags: ["basic", "uniform compartment"]
			}
			,

			{
				filename: "react_2_b",
				title: "Adaptive time steps (variable time resolution) for reaction `A <-> B`",
				description: "Same as the experiment 'react_2_a' , but with adaptive variable time substeps.  Investigation of diagnostic tools",
				log: true,
                tags: ["basic", "under-the-hood", "uniform compartment"]
			}
			,

			{
				filename: "react_2_c",
				title: "Reaction `A <-> B` : comparison of 1) adaptive variable time steps, 2) fixed time steps, 3) exact solution",
				description: "Continuation of the experiments `react_2_a` (fixed time steps) <br>\
                and  `react_2_b` (adaptive variable time steps)",
				log: false,
                tags: ["numerical", "uniform compartment"]
			}
			,

			{
				filename: "react_2_d",
				title: "IRREVERSIBLE unimolecular reaction A -> B, with 1st-order kinetics",
				description: "Adaptive variable time steps compared with exact analytical solution",
				log: false,
                tags: [ "uniform compartment", "numerical", "quick-start", "basic", "under-the-hood"]
			}
			,

			{
				filename: "react_3_a",
				title: "Reversible Synthesis elementary reaction `A + B <-> C`, taken to equilibrium",
				description: "Exploration of debugging and diagnostics options",
				log: true,
                tags: ["uniform compartment", "under-the-hood"]
			}
			,

			{
				filename: "react_3_b",
				title: "Reversible Synthesis elementary reaction `A + B <-> C`, taken to equilibrium",
				description: "Comparison of 2 approximate solutions and exact solutions ",
				log: false,
                tags: ["uniform compartment", "numerical"]
			}


			,
			{
				filename: "react_4",
				title: "Association/Dissociation reaction `2A <-> C`, with 2nd-order kinetics for A, and 1-st order for C",
				description: "Taken to equilibrium.  (Adaptive variable time resolution is used)",
				log: true,
                tags: ["basic", "under-the-hood", "uniform compartment"]
			}

			,




            {
				filename: "species_data",
				title: "A demo/tutorial on the data structure for Species and SpeciesRegistry",
                description: "'Species' is very broadly defined to be a molecule or larger entity that the simulator acts on",
				log: false,
                tags: ["quick-start", "basic"]
			},




			{
				filename: "state_space_1",
				title: "`A <-> 3B` reaction, taken to equilibrium.  \
						Examine State Space trajectory, using [A] and [B] as state variables",
				description: "",
				log: true,
                tags: ["uniform compartment"]
			}

			,



 			{
				filename: "stoichiometric_compatibility_1",
				title: "Stoichiometric Compatibility Class in reaction network `A -> 2 B` and `2 B -> A`",
				description: "From different starting conditions, we explore that the trajectories in phase space follow 1-dimensional paths",
				log: false,
                tags: ["uniform compartment"]
			}

			,



			{
				filename: "up_regulate_1",
				title: "`A` up-regulates `B` , by being *the limiting reagent* in the reaction `A + X <-> 2B` (mostly forward), where `X` is plentiful",
				description: "If [A] is low, [B] remains low, too.  Then, if [A] goes high, then so does [B].  However, at that point, A can no longer bring B down to any substantial extent",
				log: true,
                tags: ["uniform compartment"]
			}
			,			
			{
				filename: "up_regulate_2",
				title: "`U` (\"Up-regulator\") up-regulates `X` , by sharing a reaction product `D` (\"Drain\") across 2 separate reactions:  `U <-> 2 D` and `X <-> D` (both mostly forward)",
				description: "Invoking Le Chatelier's principle, it can be seen that, starting from equilibrium, when [U] goes up, so does [D]; and when [D] goes up, so does [X]; conversely, when [U] goes down, so does [D]; and when [D] goes down, so does [X]",
				log: true,
                tags: ["uniform compartment"]
			}
			,	
			{
				filename: "up_regulate_3",
				title: "`U` (\"Up-regulator\") up-regulates `X` , by sharing an upstream reagent `S` (\"Source\") across 2 separate reactions:  `2 S <-> U` and `S <-> X` (both mostly forward)",
				description: "This experiment is a counterpart of experiment `up_regulate_2`, with \"upstream\" rather than \"downstream\" reactions.",
				log: true,
                tags: ["uniform compartment"]
			}
			,



			{
				filename: "variable_steps_1",
				title: "Exploration of variable time steps in the simulation of the coupled reactions `2 S <-> U` and `S <-> X` ",
				description:  "Both mostly forward.  1st-order kinetics.  Based on the reactions and initial conditions of the experiment `up_regulate_3`",
				log: true,
                tags: ["uniform compartment"]
			}
			,

 			{
				filename: "variable_steps_2",
				title: "A repeat of experiment 'variable_steps_1'",
				description:  "But with fixed time steps: a lot of tiny steps - as a proxy for the 'exact value'",
				log: true,
                tags: ["uniform compartment"]
			}
			,

			{
				filename: "variable_steps_3",
				title: "Another repeat of experiment 'variable_steps_1'",
				description:  "But with an enzyme, and extra chemicals not involved in the reactions.<br>\
Validation that the adaptive variable time steps aren't affected",
				log: false,
                tags: ["uniform compartment", "under-the-hood"]
			}



			





            /*
			{
				filename: "archived/large_time_steps_1",
				title: "Based on experiment `cycles_1` : a cycle of reactions `A <-> B <-> C <-> A` and `C + E_High <-> A + E_Low`",
				description:  "RUN 1 - Large time steps - at the edge of pushing some concentrations into negative values.<br>\
				RUN 2 - Add option of using 1/2 substeps as needed : the raggedness and instabilities are now eliminated.<br>\
				ARCHIVED EXPERIMENT that depends on an old version of Life123, for demonstration purposes",
				log: true,
                tags: ["archived", "uniform compartment"]
			}	
			,
			{
				filename: "archived/large_time_steps_2",
				title: "From finer to coarser resolution in advancing the two coupled reactions: `2 S <-> U` and `S <-> X`",
				description:  "for an accurate longer run of the same reactions (with the same initial conditions), see the experiment 'up_regulate_3'<br>\
				ARCHIVED EXPERIMENT that depends on an old version of Life123, for demonstration purposes",
				log: true,
                tags: ["archived", "uniform compartment"]
			}
			,
			{
				filename: "archived/negative_concentrations_1",
				title: "Tour of Life123's process of automatic detection - and stepsize reduction - in case any concentration goes negative",
				description:  "Case study of two coupled reactions: `2 S <-> U` and `S <-> X`<br>\
				ARCHIVED EXPERIMENT that depends on Life123 <i>code changes</i> for demonstration purposes",
				log: false,
                tags: ["archived", "uniform compartment"]
			}
            ,
			{
				filename: "archived/substeps_1",
				title: "Exploration of numerical errors in the implementation of substeps, for the simulation of the coupled reactions `2 S <-> U` and `S <-> X`",
				description:  "Same as `variable_steps_1`, but with substeps.<br>\
				ARCHIVED EXPERIMENT that depends on an old version of Life123, for demonstration purposes",
				log: true,
                tags: ["archived", "numerical", "uniform compartment"]
			}
            */
				
							
		],
		
		

		// -----------------------------------------    2D    -----------------------------------------


		all_reaction_diffusion_2D: [
    			{
				filename: "rd_1",
				title: "Reaction-Diffusion in 2-D :  `A + B <-> C`, taken to equilibrium",
				description: "`A` and `B` are initially spatially separated to the opposite ends of the system;<br>\
                but as soon as they diffuse into each other, they start the reactionn, until an equilibrium is reached in both diffusion and reactions",
				log: false,
                tags: ["reactions 2D", "diffusion 2D", "quick-start"]
			}
        ],



		all_diffusion_2D: [
			{
				filename: "diffusion_1",
				title: "Diffusion of 1 chemical in 2D. An initial concentration pulse moving towards equilibrium",
				description: "The system is followed to diffusive equilibrium.<br>\
<br>\
(Note: this is the 2D counterpart of the 1D experiment by the same name)",
				log: false,
                tags: ["diffusion 2D", "quick-start"]
			}

            ,

			{
				filename: "diffusion_2_a",
				title: "Diffusion of 2 chemicals in 2D, in a very symmetric system",
				description: "Initial identical concentration pulses (starting at almost-opposite ends of the system), <br>\
                    diffusing towards equilibrium with identical rate coefficients.<br>\
                    Symmetry and mass conservation is observed throughout.",
				log: false,
                tags: ["diffusion 2D", "basic"]
			}
            ,

			{
				filename: "diffusion_2_b",
				title: "Identical to experiment `diffusion_2_a` EXCEPT for some extra rows of bins at the top of the system",
				description: "The extra bins on one side break the previously-perfect symmetry of the 2 chemicals",
				log: false,
                tags: ["diffusion 2D", "basic"]
			}

		],
		


		all_reactions_2D: [
			{
				filename: "reaction_1",
				title: "A <-> B reaction, with 1st-order kinetics in both directions, taken to equilibrium",
				description: "Diffusion not done",
				log: true,
                tags: ["reactions 2D"]
			}
		]
        
        ,
		



		// -----------------------------------------    VISUALIZATION    -----------------------------------------


		all_visualization: [
    		{
				filename: "heatmap_stack_1D",
				title: "Tests and showcase of `PlotlyHelper.heatmap_stack_1D()`",
				log: false,
                tags: ["visualization"]
			}
        ],



		

		// -----------------------------------------    1D    -----------------------------------------

		all_reaction_diffusion: [



			{
				filename: "membranes_racing_condition_1",
				title: 'A transient concentration inside an organelle can "escape" from it by passive transport across the membranes, only it if diffuses quickly - before a reaction transforms it into a chemical unable to cross membranes',
				description: 'The "window of opportunity to escape" closes fast!',
				log: false,
                tags: ["reactions 1D", "diffusion 1D", "membranes 1D"]
			},

			{
				filename: "membranes_racing_condition_2",
				title: 'If not diffusing fast enough thru a compartment, a membrane-crossing species gets converted by an enzyme into a form that cannot cross membranes - thus trapped inside',
				description: 'A racing condition between diffusion and reaction',
				log: false,
                tags: ["reactions 1D", "diffusion 1D", "membranes 1D"]
			},


			{
				filename: "rd_1",
				title: "Reactions A + B <-> C, with 1st-order kinetics for each species, taken to equilibrium",
				description: "`A` and `B` are initially spatially separated to the opposite ends of the system;<br>\
                    but as soon as they diffuse into each other, they start the reaction, until an equilibrium is reached in both diffusion and reactions.",
				log: false,
                tags: ["reactions 1D", "diffusion 1D", "quick-start"]
			},


    		{
				filename: "rd_2",
				title: "\"Crossing the border in disguise\" : a chemical crosses a membrane impermeable to it",
				description: "by first undergoing a reaction converting it into a different chemical, to which the membrane is permeable,<br>\
                and then re-constituting the first chemical outside of the membrane, thru the reverse reaction.",
				log: false,
                tags: ["reactions 1D", "diffusion 1D", "membranes 1D"]
			}

            ,

            {
				filename: "transient_getting_mopped_up",
				title: "A strong, localized transient concentration gets mopped up by a fast chemical reaction before it has a chance to diffuse far",
				description: "A sizable transient injection of a chemical `A` near one end of the system, normally diffuses to the opposite end...   But if it reacts on a faster timescale, virtually none of it will make it to the far end.<br>\
                    It's a *racing condition* between the rate of diffusion of `A`, and the rate at which it's consumed by the plentiful `B` in the reaction `A + B <-> C`",
				log: false,
                tags: ["reactions 1D", "diffusion 1D"]
			},
		],









        all_diffusion: [

			{
				filename: "diffusion_1",
				title: "Diffusion of 1 chemical in 1D",
				description: "An initial concentration pulse (near the left edge of the system) diffusing out towards equilibrium.",
				log: false,
                tags: ["diffusion 1D", "quick-start"]
			}
			,			

			{
				filename: "diffusion_2",
				title: "Diffusion of 2 chemicals in 1D",
				description: "Two symmetric initial concentration pulses (near the opposite edges of the system) diffusing out towards equilibrium, with identical diffusion rates.<br>\
                    Symmetry is observed throughout.",
				log: false,
                tags: ["diffusion 1D", "basic"]
			}
			,

			{
				filename: "diffusion_3",
				title: "Transient separation of 2 chemicals in 1D, due to their different diffusion rates",
				description: "Starting with identical concentrations in one of the bins, they initially separate - until they eventually attain identical concentrations at equilibrium",
				log: false,
                tags: ["diffusion 1D", "basic"]
			}
			,



			{
				filename: "diffusion_along_gradient_1",
				title: "Diffusion of a bell-shaped initial concentration along an initial gradient",
				description: 'A single chemical, whose initial concentration is a mix of a bell shape and a gradient.<br>\
				<br>\
Contrary to perhaps an intuition of a "pile sliding down a sand dune as a unit", the concentration peak remains in place, and simply spreads out from there',
				log: false,
                tags: ["diffusion 1D"]
			}
			,		
			{
				filename: "diffusion_along_gradient_2",
				title: "Diffusion of a bell-shaped initial concentration along an persistent gradient",
				description: "Similar to the experiment <i>diffusion_along_gradient_1</i>, but now the gradient is NOT an initial condition; rather, it's a persistent dynamic condition (explored in experiment gradient_1).<br>\
<br>\
The one-chemical system starts out with a uniform concentration. The persistent concentration gradient is attained by continuosly injecting and draining, at opposite ends.<br>\
<br>\
After a stable gradient is established, a one-time injection is performed, to add a bell-shape concentration near one end of the system, on the \"uphill\" side of the gradient.<br>\
<br>\
Just as seen in the case of diffusion_along_gradient_1, the concentration peak remains in place, and simply spreads out from there",
				log: false,
                tags: ["diffusion 1D"]
			}
			,			


			{
				filename: "gradient_1",
				title: "Attaining a Concentration Gradient by continuosly injecting and draining, at opposite ends",
				description: "The system starts out with a uniform concentration.<br>\
				Then identical concentrations are repeatedly <i>injected to the left</i> and <i>drained from the right</i>",
				log: false,
                tags: ["diffusion 1D"]
			}
			,


			{
				filename: "localized_transient",
				title: "A strong, localized transient concentration becomes irrelevant with distance",
                description: "Diffusion of a narrow, bell-shaped, initial concentration of a single chemical.<br>\
				              With increasing distance from the initial location of the transient signal, hardly any change with time is detected as the system goes to equilibrium",
				log: false,
                tags: ["diffusion 1D"]
			}
			,	

			{
				filename: "low_pass_1",
				title: "High Frequencies in the concentration get smoothed out first",
				description: 'Ultimately, the only frequency passing thru is zero! (i.e., uniform concentration at equilibrium.)<br>\
					We explore how an initial concentration with 3 different sinusoidal frequencies fares in the course of a diffusion to equilibrium',
				log: false,
                tags: ["diffusion 1D"]
			}
			,		
			{
				filename: "low_pass_2",
				title: "The attenuation over time of a single-frequency in the initial concentration",
				description: "The initial system state is a sine wave of frequency 2 (i.e. 2 cycles across the system's length).<br>\
				Afterward, the process is restarted and repeated with a frequency 5 times larger",
				log: false,
                tags: ["diffusion 1D"]
			}
			,	


			{
				filename: "membrane_gradient_diffusion_1",
				title: "Diffusion of a single chemical gradient, in the presence of membranes in its path (passive transport)",
                description: "Three scenarios:<br>\
                1) no membranes  ; 2) membranes with permeability equal to that chemical's diffusion rate ; 3) membranes with much smaller permeability",
				log: false,
                tags: ["membranes 1D", "diffusion 1D", "basic"]
			}
			,



			{
				filename: "membranes_1",
				title: "Membranes in 1D : Data Structure",
                description: "Data Structure and Visualization of Membranes in 1D.<br>\
                No simulations done here",
				log: false,
                tags: ["quick-start", "basic", "membranes 1D"]
			}
			,

			{
				filename: "membranes_2",
				title: "Membranes in 1D : Diffusion and Passive Transport across Membranes",
                description: "Simple scenarios with 1 chemical",
				log: false,
                tags: ["diffusion 1D", "basic", "membranes 1D", "quick-start", "under-the-hood"]
			}
			,

			{
				filename: "membranes_3",
				title: "Membranes, with selective permeability, separate 2 previously fully-mixed chemicals",
                description: "The membranes are permeable to one of the chemicals, and impermeable to the other one",
				log: false,
                tags: ["diffusion 1D", "basic", "membranes 1D"]
			}
			,



			{
				filename: "overly_large_single_timesteps",
				title: "THE DANGER OF EXCESSIVELY LARGE SINGLE TIME STEPS IN DIFFUSION",
				description: "\
-> When the time step is (0.5 / diffusion rate), a 2-bin system equilibrates in a single step, and some 3-bin systems can over-shoot equilibrium!<br>\
-> When the time step is (0.33333 / diffusion rate), some 3-bin systems equilibrate in a single step<br>\
So, (0.33333 / diffusion rate) is a - rather lax - upper bound for sensible single time steps!<br>\
The <b>\"Von Neumann stability analysis\"</b>, which provides a slighly looser max value of time steps, is also discussed",
                log: false,
                tags: ["diffusion 1D", "under-the-hood"]
			}
			,



			{
				filename: "reach_equilibrium_1",
				title: "Exploring reaching equilibrium, first on a shorter timescale and then a longer one (but both with identical time steps)",
				description: 'The system starts out with a "concentration pulse" in bin 2 (the 3rd bin from the left) - i.e. that bin is initially the only one with a non-zero concentration of the only chemical species.<br> \
Notice the diffusing pulse "bouncing" off the left wall after total time 30.<br>\
Then the system is left undisturbed, and followed to equilibrium',
                log: false,
                tags: ["diffusion 1D", "basic"]
			}
			,
			{
				filename: "reach_equilibrium_2",
				title: "Exploring reaching equilibrium",
				description: 'The system starts out with a pulse in bins near the left and the right endpoints.',
				log: false,
                tags: ["diffusion 1D", "basic"]
			}
			,			



			{
				filename: "spatial_resolution_1",
				title: "Exploring the change of delta_x (spatial resolution) in diffusion accuracy",
				description: 'From the same initial setup, diffusion is carried out over a fixed time span,<br>\
						at different spatial resolutions - and then the respective results are compared',
				log: false,
                tags: ["diffusion 1D", "under-the-hood"]
			}
			,	
			{
				filename: "time_resolution",
				title: "Exploring effect of Time Resolution on accuracy",
				description: "In the examples below, the time advance always remains constant, but the number of steps used to arrive there vary",
				log: false,
                tags: ["diffusion 1D", "under-the-hood"]
			}
			,


			{
				filename: "validate_diffusion_1",
				title: "Carry out a few single indivual steps of diffusion, and directly verify that the values satisfy the diffusion equation",
				description: 'In this "PART 1", we\'ll be looking at a tiny system with just 10 bins, to easily inspect the numbers directly.<br> \
We\'ll use concentrations initialized to an upward-shifted sine wave with 1 cycle over the length system',
				log: false,
                tags: ["diffusion 1D", "under-the-hood"]
			}
			,
			{
				filename: "validate_diffusion_2",
				title: "Carry out a few single indivual steps of diffusion, and directly verify that the values satisfy the diffusion equation",
				description: 'In this "PART 2", we quickly repeat all the steps discussed at length in part1, but using a much-finer resolution.<br> \
				This time, we\'ll start with slightly more complex initial concentrations built from 2 superposed sine waves.<br> \
				<br> \
				We\'ll also explore the effects of:<br> \
				-Spatial resolution ("delta x")<br> \
				-Temporal resolution ("delta t")<br> \
				-Alternate methods of estimating numerical derivatives',
				log: false,
                tags: ["diffusion 1D", "under-the-hood"]
			}
			,
			{
				filename: "validate_diffusion_3",
				title: "Carry out a few single indivual steps of diffusion, and directly verify that the values satisfy the diffusion equation",
				description: 'In this "PART 3", we perform all the steps done in part2, with an even finer resolution, and more complex initial concentrations, repeated for 2 different diffusion algorithms.',
				log: false,
                tags: ["diffusion 1D", "under-the-hood"]
			}				
		],
		

		
		all_reactions: [
			{
				filename: "down_regulation_1",
				title: "'A' down-regulates 'B' , by being the *limiting reagent* in reaction A + 2 B <-> Y (mostly forward)",
				log: true,
                tags: ["reactions 1D"]
			}
			,
			{
				filename: "up_regulation_1",
				title: "'A' up-regulates 'B' , by being *the limiting reagent* in reaction A + X <-> 2B (mostly forward), where X is plentiful",
				log: true,
                tags: ["reactions 1D"]
			}			
			,	
			{
				filename: "reaction_1",
				title: "A <-> B reaction between 2 species with initial uniform concentrations, with 1st-order kinetics in both directions, taken to equilibrium",
				description: "See also the experiment 'reactions_single_compartment/react_1'",
				log: false,
                tags: ["reactions 1D", "quick-start"]
			}
			,
			{
				filename: "reaction_2",
				title: "One-bin A <-> 3B reaction, with 1st-order kinetics in both directions, taken to equilibrium",
				log: true,
                tags: ["reactions 1D", "basic"]
			}
			,
			{
				filename: "reaction_3",
				title: "One-bin 2A <-> 3B reaction, with 1st-order kinetics in both directions, taken to equilibrium",
				log: true,
                tags: ["reactions 1D", "basic"]
			}
			,
			{
				filename: "reaction_4",
				title: "One-bin A + B <-> C, with 1st-order kinetics for each species, taken to equilibrium",
				description: "See also the experiment 'reactions_single_compartment/react_3'",
				log: true,
                tags: ["reactions 1D", "basic"]
			}
			,
			{
				filename: "reaction_5",
				title: "One-bin A <-> 2C + D, with 1st-order kinetics for each species, taken to equilibrium",
				log: true,
                tags: ["reactions 1D", "basic"]
			}
			,
			{
				filename: "reaction_6",
				title: "One-bin 2A + 5B <-> 4C + 3D, with 1st-order kinetics for each species, taken to equilibrium",
				log: true,
                tags: ["reactions 1D", "under-the-hood"]
			}
			,
			{
				filename: "reaction_7",
				title: "One-bin 2A <-> B reaction, COMPARING 1st-order and 2nd-order kinetics in forward direction; reverse direction 1-st order",
				description: "See also the experiment 'reactions_single_compartment/react_4'",
				log: true,
                tags: ["reactions 1D", "under-the-hood"]
			}
			,
			{
				filename: "reaction_8",
				title: "Two COUPLED reactions: A + B <-> C and C + D <-> E , with 1st-order kinetics for each species, taken to equilibrium",
				log: true,
                tags: ["reactions 1D"]
			}
            ,

			{
				filename: "state_space_1",
				title: "Examine State Space trajectory, for one-bin A <-> 3B reaction",
				description: "[A] and [B] are used as state variables.<br>\
							Based on '1D/reaction/reaction_2'<br>\
							This is the 1D version of the single-compartment reaction by the same name",
				log: true,
                tags: ["reactions 1D"]
			}

		]
    },





    // ----------------------------  METHODS  -----------------------------

    methods:  {
        toggle_tag(tag_name) 
        /* Toggle the presence of the speficied tag name from the array of highlighted tags (array `this.highlighted`) */
        {
            // Try to locate the given tag in the array of highlighted tags (array `this.highlighted`)
            let index = this.highlighted.indexOf(tag_name); 

            
            if (index == -1)
                // If the string was not found (index is -1), add it to the array
                this.highlighted.push(tag_name);
            else    
                // Since it was found, remove it from the array
                this.highlighted.splice(index, 1);
        }

    } // METHODS

});
</script>



</body>
</html>