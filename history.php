<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet" type="text/css" href="common.css">

</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('History');
?>



<div class='page'>

<h2>Version History</h2>

<p style="font-size:18px">
* <a href='https://github.com/BrainAnnex/life123' target="_blank"><b>GitHub Repository</b></a> 
<span style="margin-left:70px">* <a href="/one_click_live_demo" ><b>1-click live demo: try out the latest version!</b></a>
</span>
 </p>


 <br><br>


<table border="1" cellpadding="1" cellspacing="1">
	<tbody>

		<tr>
			<td style="width:110px">
			<p><strong>Date</strong></p>

			<p><em><span style="color:gray">(MOST RECENT at top)</span></em></p>
			</td>
            
			<td style="width:730px"><strong>New Additions &amp; Bug Fixes</strong><br>
			<br>
			<em>(all <a href='https://github.com/BrainAnnex/life123' target="_blank">main branch</a> unless otherwise specified)</em></td>
		</tr>
        

<!-- 
		<tr>
			<td valign="top">
                IN-PROGRESS / UPCOMING
                <br><strong>"dev" branch</strong>
			</td>

			<td> 
                
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
            </td>    
                              
        </tr>
-->




<!--  -----------  TEMPLATE (copy-and-paste below) -----------------

 		<tr>
			<td valign="top">
                <p>July 13, 2026</p>
                <p style="font-weight:bold; color:brown">1.0 Release Candidate 8</p>
			</td>

			<td> 
            	<span style="background-color: yellow; font-weight: bold">Upgrade in progress.  THIS SECTION IS BEING EDITED</span><br> 
                
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                	<li>TBA
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>TBA
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>TBA
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>TBA
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>TBA
                </ul>
                
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>TBA
                </ul>
 
                
                <p><br><strong>DEPLOYMENT</strong></p>
                <ul>
                	<li>TBA
                </ul>
                            
                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>TBA
                </ul>
                                                                    
			</td>                      
        </tr>

-->


		<!-- INSERT NEW ENTRIES JUST BELOW THIS: -->


		<tr>
			<td valign="top">
                <p>July 13, 2026</p>
                <p style="font-weight:bold; color:brown">1.0 Release Candidate 8</p>
			</td>

			<td> 
                
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                	<li>Early phase-in of centralized module for managing units of measurement
                    <li>Expansion of class <code>RandomReactionNetwork</code>, to generate and manage random networks of reactions 
                    that are thermodynamically possible, and biologically plausible : now, plausible kinetic parameters can be generated as well
                    <li>Introduced routine use of &lt;IFrame&gt; tags in notebooks, to incorporate interactive front ends 
                    (such as graphs of reaction networks) inside the notebooks 
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>Expanded experiment <code>reactions_single_compartment/random_networks_1</code><br>
                    <li>New experiment <code>reactions_single_compartment/species_data</code><br>
                    <li>Updated several experiment, including <code>reactions_single_compartment/cascade_2_a</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Overhaul of the class <code>ThermoDynamics</code>
                    <li>Complete redesign of the former class <code>ChemData</code>, 
                    now replaced by <code>SpeciesRegistry</code> and <code>Species</code>
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>

                    <li><b>ReactionRegistry</b> :<br>
                    - Renamed <code>get_chem_data()</code> to <code>get_species_data()</code><br>
                    - Tweaked <code>get_reactions_participating_in()</code><br>
                    - Ditched methods <code>get_reactant_species()</code> and <code>get_product_species()</code><br>


                    <li><b>ReactionCommon</b> :<br>
                    - Units of measurement are now shown in listings created by <code>reaction_details()</code><br>
                    - More of the subclass methods are now listed under the parent class <code>ReactionCommon</code> (to provide an "interface" declaration)<br>

                    <li><b>Various `Reaction` classes</b> :<br>
                    - <code>ReactionSynthesis.extract_product_labels()</code> and <code>ReactionDecomposition.extract_product_labels()</code> now drop any repeated value<br>
                    - Completed implementation of "exact" option in the methods <code>step_simulation()</code> 
                    for the classes <code>ReactionSynthesis</code> and <code>ReactionDecomposition</code><br>


                	<li><b>ThermoDynamics</b> :<br>
                    - Overhaul of the class <code>ThermoDynamics</code><br>
                    - Standardized units of measurement<br>
                    - Early phase-in of optional measurement units for the arguments of the class methods<br>
                    - Renamed several methods to be more descriptive/consistent<br>
                    - New method <code>relative_population_states()</code><br>


                    <li><b>ReactionKinetics</b> :<br>
                    - General re-organization<br> 
                    - Moved the method <code>compute_reaction_quotient()</code> to this class <br> 



                    <li><b>RandomReactionNetwork</b> :<br>
                    - Implemented the computation of random (but plausible) kinetic parameters<br> 
                    - New methods: <code>forward_activation_gibbs_energy_normal(), forward_activation_gibbs_energy_BEP(), 
                      rate_constant_from_activation_gibbs_energy()</code><br> 
                    - Added argument `thermodynamic_ruggedness` to class constructor<br> 
                    - Renamed <code>get_reactions()</code> to <code>get_reaction_data()</code><br>  


                    <li><b>UniformCompartment</b> :<br>
                    - Renamed <code>get_chem_data()</code> to <code>get_species_data()</code><br>
                    - Added new argument `add_colors` to <code>plot_history()</code>, and renamed argument `chemicals` to `species`<br> 


                    <li><b>units.py</b> :<br>
                    - Early implementation<br> 


                    <li><b>MacroMolecules</b> :<br>
                    - Major changes to this class - now separated from the old class <code>ChemData</code><br> 
                    - Corresponding changes to macromolecule-related methods of the class <code>UniformCompartment</code>


                    <li><b>ChemData</b> :<br>
                    - DROPPED this class and all its ancestor classes. 
                    Now replaced by <code>SpeciesRegistry</code> and <code>Species</code>


                    <li>NEW CLASS <b>SpeciesRegistry</b> and NEW DATA CLASS <b>Species</b>:<br>
                    - This replaces - and is an overhaul and expansion of - the earlier class <code>ChemData</code>
                </ul>

                           
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Expanded routine use of &lt;IFrame&gt; tags in notebooks, 
                    to incorporate interactive Vue/Cytoscape.js netowork graphs inside the notebooks 
                </ul>
                
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Expanded the <a href="/guide">User Guide</a>, and in particular started using "Hello World" boxed examples 
                    for the various modules
                </ul>
 
 
                 <p><br><strong>PRESENTATION </strong></p>
                <ul>
                	<li>Talk about Life123 given at the 34th conference on
                    "Intelligent Systems for Molecular Biology (ISMB)", Washington DC, 
                    in July 2026, <br>
                    on the topic <b>"An Open-Source Platform for Quantitative Interactomics"</b> :
                    <br><br>
                    <img src="images/Conference-Banner.ISMB.2026-Julian-West.png" style="border:2px solid gray; width: 750px">
                    <br><br>
                </ul>


                                                                    
			</td>                      
        </tr>





 		<tr>
			<td valign="top">
                <p>Mar. 21, 2026</p>
                <p style="font-weight:bold">1.0 Release Candidate 7</p>
			</td>

			<td>                 
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                    <li>New class <code>RandomReactionNetwork</code>, to generate and manage random networks of reactions 
                    that are thermodynamically possible, and biologically plausible
                    <li>Simulations of 1D reaction-diffusion in conjunction with passive transport across membranes
                    <li>Numerous enhancenents to visualization
                    <li>Complete reorganization of the various Reaction classes; introduced exact analytical solutions to several of them
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                    <li>New 1D reaction-diffusion experiment: <code>reaction_diffusion\membranes_racing_condition_2</code><br>
                    <li>New experiments <code>reactions_single_compartment\stoichiometric_compatibility_1</code>
                    and <code>reactions_single_compartment\random_networks_1</code><br>
                    <li>Expanded experiment <code>1D\diffusion\localized_transient</code><br>
                    <li>Revised, and brought to conform to the latest software version, several experiments.  In particular, 
                    <code>1D\diffusion\low_pass_2</code> and <code>1D\reaction_diffusion\membranes_racing_condition_1</code><br>
                    as well as: <code>reactions_single_compartment\cascade_1, enzyme_2_a, react_1_a, react_2_a, react_2_b, react_2_c, react_2_d, 
                    react_3_a, react_3_b, react_4, state_space_1</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                    <li>Changed python minimum requirement to version 3.10              	
                </ul>


                <p><br><strong>BUG FIXES</strong></p>
                <ul>
                	<li>Bugfix to <code>Diffusion1D.max_time_step()</code> to deal with zero values for diffusion rate constants<br>        
                    <li>Bugfix to <code>ReactionKinetics.compute_equilibrium_conc_first_order()</code><br>
                    <li>Bugfix to <code>PlotlyHelper.combine_plots()</code> to cover scenarios with multiple plot traces<br>
                </ul>


                <p><br><strong>SUPPORTING LIBRARIES</strong> (except visualization-related)</p>             

                <ul>

                    <li><b>BioSim1D</b> (and related classes) :<br>
                    New <code>System1D</code> methods: <code>set_compartment_uniform_concentration(), show_permeability(),
                    bin_to_system_coord(), system_to_bin_coord()</code><br>
                    Dropped argument `mean`, and added new argument `center_bin`,
                    to  <code>System1D.inject_bell_curve()</code><br>
                    New <code>Membranes1D</code> method <code>get_compartment()</code><br>
                    

                    <li><b>UniformCompartment</b> :<br>
                    Reorganization of the class: 
                    renamed the object variable `reactions` to `reaction_data`; 
                    added argument `exact` to the class constructor<br>
                    New methods: <code>set_preset(), set_exact_mode(), react_to_equilibrium()</code><br>  
                    Fix to <code>find_equilibrium_conc()</code>, 
                    to make use of the new reaction-specific functions by the same name<br>
                    Restructured method <code>single_compartment_react()</code> 
                    using the new helper method <code>_single_compartment_react_main_loop()</code><br>
                    Renamed argument `name` of <code>get_chem_conc()</code> to `label`<br>
                    Renamed argument `species` of <code>get_conc_dict()</code> to `chem_labels`<br>                  
                    Renamed arguments in <code>specify_steps()</code>, and added a default<br>
                    Method <code>single_compartment_react()</code> now returns a python dictionary<br>
                    

                    <li><b>ReactionRegistry</b> :<br>
                    Split off the class <code>ReactionRegistry</code> into a separate file, "reaction_registry.py"<br> 
                    Made optional the argument `chem_data` in class instantiation<br>
                    Overhaul the class, to drop support for orders of reactions in generic reactions, 
                    and to drop support of general catalysts outside of enzymatic reactions<br>
                    New methods: <code>get_reactions_participating_in(), add_elementary_reaction(), get_all_reactions(),
                    get_reactant_species(), get_product_species()</code><br>                   
                    Change to <code>register_reaction()</code> : undeclared reaction <i>intermediates</i>
                    are now given an estimated diffusion rate constant<br> 
            

                    <li><b>Various `Reaction` classes</b> :<br>
                    Overhaul in "reactions.py" of the 7 classes used for the various subtypes of reactions;   
                    in particular, renamed class <code>ReactionOneStep</code> to <code>ReactionElementary</code><br>
                    Added method <code>extract_intermediates()</code> 
                    to classes <code>ReactionOneStep</code> and <code>ReactionEnzyme</code><br>
                    Added family of methods <code>find_equilibrium_conc()</code> to classes <code>ReactionSynthesis, 
                    ReactionDecomposition</code> and <code>ReactionGeneric</code><br>
                    Renamed <code>ReactionCommon.extract_species_name()</code> to <code>extract_chem_label()</code><br>
                    Dropped method <code>ReactionElementary.find_equilibrium_conc()</code><br>
                    Removed the copy of <code>_parse_reaction_term()</code> in class <code>ReactionGeneric</code><br>
                    Added argument `exact` to all the various <code>step_simulation()</code> methods in "reactions.py"<br>               
                    Changes in the argument names and return variable in several methods, 
                    such as <code>exact_advance_unimolecular_reversible()</code> : only one value is now returned. 
                    Adapted "reactions.py" to those changes in argument names and return values<br>                   
                    Added support for exact solutions to <code>ReactionUnimolecular.step_simulation()</code><br>
                    The method <code>ReactionSynthesis.step_simulation()</code> now can handle exact solutions for reversible reactions<br>
                    Enhancement to <code>ReactionDecomposition.describe()</code><br>
                    
                             
                    <li><b>ReactionKinetics</b> :<br>
                    Turned all methods from being "classmethod" to "staticmethod"<br>
                    New methods: <code>exact_advance_unimolecular_irreversible(), exact_advance_unimolecular_reversible(), 
                    compute_rate_elementary(), compute_rate_pseudo_elementary(),
                    exact_advance_synthesis_reversible(), half_time_unimolecular_irreversible(),
                    half_time_relaxation_unimolecular_reversible(), relaxation_time_unimolecular_reversible(),
                    half_time_to_equilibrium_irreversible_synthesis(), find_equilibrium_conc(),
                    exact_advance_synthesis_irreversible()</code><br>
                    Tentatively introduced experimental method <code>approx_solution_synthesis_rxn_ALT()</code><br>
                    
                    Dropped methods: <code>solve_exactly(), exact_solution_unimolecular_irreversible(), 
                    exact_solution_unimolecular_reversible(), exact_solution_synthesis_rxn(),
                    dropped compute_reaction_rate()</code><br>

                    Renamed <code>find_equilibrium_conc()</code> to <code>compute_equilibrium_conc()</code>, 
                    and streamlined the computations<br>
                    Renamed <code>compute_rate_pseudo_elementary</code>()
                    to <code>compute_rate_mass_action_kinetics()</code><br>

 
                    <li><b>ThermoDynamics</b> :<br>
                    New method <code>extract_thermodynamic_data()</code><br>
                    Enhancement to <code>compute_reaction_quotient()</code><br>
                    Moved <code>compute_reaction_quotient()</code> from class <code>ReactionKinetics</code> to class <code>ThermoDynamics</code><br>


                    <li><b>ChemData and parent classes</b> :<br>
                    Changes to <code>ChemData</code> constructor, to allow None for diffusion rate constants; 
                    also, added argument `n_chems`<br>  
                    New method <code>ChemCore.name_exists()</code><br>
                    Added argument `skip_duplicates` to <code>ChemCore.add_chemical()</code><br>
                    Renamed argument `name` to `chem_label` in <code>Diffusion.get_diffusion_rate()</code><br>                
                    Moved method <code>ChemCore.all_chemicals()</code> to class <code>ChemData</code>, and added features<br> 


                    <li><b>RandomReactionNetwork</b> :<br>
                    Early implementation of this new class<br> 


                    <li><b>Numerical</b> :<br>
                    Changed this class to being static 
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong> (across various python libraries and Vue.js front-end modules)</p>
                <ul>
                	<li>New class <code>DisplayNetwork</code>
 
                    <li>Switched plotting of networks to using the new Vue component <code>vue-cytoscape-5</code>, 
                    and from employing the deprecated class <code>GraphicLog</code> to the new <code>DisplayNetwork</code>

                    <li>New methods <code>ChemCode.set_color()</code> and <code>assign_colors()</code>
                    <li>Phased out <code>ChemCore.get_registered_colors()</code> in favor of <code>assign_colors()</code>

                    <li>Automatic color registration for chemicals with no associated plot colors
                    <li>Tweaks to <code>ReactionRegistry.plot_reaction_network()</code>; 
                    UX enhancements to <code>prepare_graph_network()</code> 

                    <li>Added argument `legend_show_all_traces` to <code>PlotlyHelper.combine_plots()</code>;
                    enhancements, and several new arguments, to <code>plot_pandas()</code>

                    <li>New argument `smoothed` to <code>System1D.visualize_system()</code>

                    <li>Phased in using IFrame tags in notebooks, to display interactive graph plots inside the notebooks        
                </ul>
                
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                    <li>UX improvements in the tag-by-filter on the <a href="/experiments">experiments</a> page
                	<li>A second source (mirror server) is now provided for all the rendered notebooks in the 
                    <a href="/experiments">experiments</a> page
                </ul>
                                                                    
			</td>                      
        </tr>





		<tr>
			<td valign="top">
                <p>Sep. 4, 2025</p>
                <p style="font-weight:bold">1.0 Release Candidate 6</p>
                <br><br>
                <i>(RC5 not released)</i>
			</td>


			<td>                                 
                <p><strong>PRESENTATION / DOCUMENTATION</strong></p>
                <ul>
                	<li>Talk about Life123 given at the 
                    <b>"Aging & Gerontology 2025" conference</b> in San Francisco</a>,<br>
                    on the topic <b>"Dynamical Modeling as a Precision Tools for Longevity Science"</b> :
                    <br><br>
                    <img src="images/Aging-Gerontology-2025.jpg" style="border:2px solid gray">
                    <br><br>

                    <li><a href="https://julianspolymathexplorations.blogspot.com/2025/09/quantitative-reactomics-open-source-platform.html"
   target="_blank">Blog entry</a> based on the talks given at the above conference and the previous one

                    <li>Improvements in the UX of the filter selector in the <a href="/experiments">Experiments page</a>

                    <li>A locally-hosted version of the "NB Viewer" web app (to render archived Jupyter notebooks), as a replacement for the 
                    website <code>nbviewer.org</code>, which is periodically afflicted by overloads

                    <li>Expansion and re-organization of the <a href="/">home page</a>
                </ul>
              


            	<p><br><br><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                    <li>Native support for enzymatic reactions
                    <li>Major restructuring of the class <code>BioSim1D</code>
                    <li>Early implementation of membranes in 2D
                </ul>



                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                    <li>New 1D diffusion experiments: <code>diffusion\localized_transient, diffusion\membrane_gradient_diffusion_1</code><br>
                    <li>New 1D reaction-diffusion experiments: <code>reaction_diffusion\transient_getting_mopped_up, 
                    reaction_diffusion\membranes_racing_condition_1</code><br>
                    <li>New experiment <code>reactions_single_compartment\enzyme_1_a_technical</code><br>
                    <li>Overhauled experiment <code>reactions_single_compartment\enzyme_1_a</code><br>
                    <li>Updated experiments <code>reactions_single_compartment\react_2_a, react_2_d</code><br>
                    <li>Tweaks to experiment <code>1D\diffusion\diffusion_3</code><br>
                    <li>Updated numerous 1D experiments
                </ul>



               	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Dropped dependencies on the <code>neoaccess</code> and <code>neo4j</code> libraries
                </ul>



                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	              
                    <li><b>BioSim1D</b> (and derived classes) :<br>
                    Split into multiple parts: a base (parent) class <code>System1D</code>, which <code>BioSim1D</code> now extends.  
                    Some of the methods got moved into new separate classes: <code>Membranes1D</code> and <code>Diffusion1D</code><br>
                    New methods: <code>get_system_time(), total_chem_mass(), snapshot_system()</code><br>
                    Simplification to <code>reaction_step()</code><br>
                    <code>visualize_system()</code> now also shows membranes, if present<br>
                    Added optional argument `reaction` to class constructor<br>
                    Added argument `max_points` to <code>plot_history_single_bin()</code><br>
                    Added argument `plot_bg_color` to <code>visualize_system()</code><br>
                    Added arguments `max_amplitude` and `clip` to <code>inject_bell_curve()</code>, and introduced alternate argument name `center` for `mean`<br>
                    Added arguments `show_status` and `fraction_max_step` to <code>diffuse()</code> ; `time_step` now returned in status<br>
                    Added arguments `fraction_max_step` and `show_status` to <code>react_diffuse()</code><br>
                    <code>plot_history_single_bin()</code> now also accepts lists as argument `title_prefix`<br>
                    Renamed argument `species_label` to `chem_label` in <code>bin_concentration()</code><br> 
                    Dropped argument `snapshots` from <code>react()</code><br>       
                    Bugfixes to <code>describe_state()</code>, when membranes are involved<br>


                    <li><b>UniformCompartment</b> :<br>
                    New methods <code>reaction_step_common_fixed_step(), _fetch_concs_for_rnx()</code><br>
                    Taken out the inner loop of <code>_reaction_elemental_step()</code> into separate method <code>_inner_reaction_loop()</code><br>
                    Dropped methods <code>compute_all_reaction_rates(), _reaction_elemental_step_SINGLE_REACTION()</code><br>
                    Dropped argument `verbose` from <code>is_in_equilibrium()</code><br>
                    Dropped argument `rxn_index` from <code>_inner_reaction_loop()</code><br>
                    Better exception handling in <code>reaction_step_common_fixed_step()</code><br>
                    Changes to <code>single_compartment_react()</code> : reactions with <i>fixed</i> time steps no longer attempt to reduce step size<br>
                    Enhanced <code>ExcessiveTimeStepHard</code> Exception details<br>
                    In <code>_inner_reaction_loop()</code> and other functions, replaced `increment_vector_single_rxn` with `increment_dict_single_rxn`<br>
                    The validation check for negative concentrations is now done by the calling function <code>_reaction_elemental_step()</code><br>
                    Relocated `temperature` as an object variable of the class; added `temp` argument to class constructor<br>
                    


                    <li><b>Diffusion</b> :<br>
                    New method <code>get_max_diffusion_rate()</code><br>
                    Renamed argument `label` to `chem_label` in <code>set_diffusion_rate()</code><br>
                    

                    <li><b>Various Reaction classes</b> :<br>
                    New classes <code>ReactionCommon, ReactionElementary,
                    ReactionUnimolecular, ReactionSynthesis, ReactionDecomposition</code><br>
                    Changes to classes <code>ReactionGeneric</code> and <code>ReactionEnz</code> (now renamed <code>ReactionEnzyme</code>), 
                    to make use of the new classes above<br>
                    Introduced <code>ReactionEnzyme</code> as a reaction_type<br>
                    New method <code>add_reaction_from_object()</code><br>
                    Renamed method <code>extract_reactant_names()</code> to <code>extract_reactant_labels()</code>, and other similar changes<br>
                    Added argument `sort_by_index` to <code>labels_of_active_chemicals()</code><br>
                    Dropped argument `exclude_enzyme` from methods <code>extract_reactant_names(), extract_product_names() and extract_chemicals_in_reaction()</code><br>
                    

                    <li><b>ReactionKinetics</b> :<br>
                    New method <code>compute_reaction_rate_elementary()</code><br>
                    New method <code>compute_reaction_quotient()</code> in this class, and a series of <code>reaction_quotient()</code> methods
                     for each of the various specific reaction classes<br>
                    Renamed <code>compute_reaction_rate_elementary()</code> to <code>compute_reaction_rate_first_order()</code><br>        
                    Added support for irreversible reactions to <code>compute_reaction_rate()</code><br>
                    Changes to <code>_inner_reaction_loop()</code> and <code>_reaction_elemental_step()</code>,
                    to use `conc_dict ` instead of `conc_array` and `name_mapping`<br>
                    

                    <li><b>History</b> :<br>
                    Added argument `downsize` to <code>HistoryBinConcentration.bin_history()</code> ;<br>
                    massive efficiency improvement to that function<br>
                    Bugfix to <code>_diagnose_history_problem()</code>


                    <li><b>Diagnostics</b> :<br>
                    Adjustments to <code>save_rxn_data()</code> from recent changes<br>
                    Support for multiple reaction rates: in <code>Diagnostics.save_rxn_data() , ReactionEnzyme.step_simulation()</code> 
                    and <code>UniformCompartment.capture_rate_snapshot()</code>


                    <li>Early implementation of new classes <code>System2D</code> and <code>Membranes2D</code>
                </ul> 



                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Added argument `modify` to <code>PlotlyHelper.combine_plots()</code>
                    <li>New method <code>assemble_title()</code>
                </ul>

            </td>                  
        </tr>




 		<tr>
			<td valign="top">
                <p>May 31, 2025</p>
                <p style="font-weight:bold">1.0 Release Candidate 4</p>
                <br><br>
                <i>(RC3 not released)</i>
			</td>

			<td>              
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                    <li>Overhaul of implementation of membranes in 1D, including their visualization
                    <li>Simulation of passive transport across membranes in 1D
                	<li>Visualization: stacks of heatmaps in 1D (one per chemical)
                    <li>Substantial improvement of name consistency for functions and arguments
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>New 1D experiments:  <code>diffusion\diffusion_3,
                    diffusion\membranes_1, diffusion\membranes_2, diffusion\membranes_3,  reaction_diffusion\rd_2</code>
                    <li>New experiment: <code>visualization\plotly_helper\heatmap_stack_1D</code>
                    <li>Updated 1D experiments: <code>diffusion\overly_large_single_timesteps,
                   diffusion\diffusion_1 , diffusion\diffusion_2, 1D\reaction_diffusion\rd_1</code>
                    <li>Update to experiment <code>reactions_single_compartment\react_1_a</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>All recently-added classes are now included in <code>__init__.py</code><br>   
                    <li>Upgraded the version of several external libraries: jupyterlab, jupytext, plotly, numpy, scipy, pandas, jsonschema <br>     
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	              
                    <li><b>BioSim1D</b> :<br>
                    Introduction of passive membrane transport to <code>_diffuse_step_single_chem_3_1_stencil()</code><br>
                    New methods: <code>membranes_list(), membrane_on_left(), membrane_on_right(), set_permeability(), change_permeability(), chem_quantity()</code><br>
                    Obsoleted and eliminated the old membrane implementation (several methods affected)<br> 
                    Overhauled methods <code>set_membranes()</code> and <code>system_heatmaps()</code><br>
                    The <code>increment_vector</code> array is now passed as argument to the various "_diffuse_step_single_chem_" methods<br>
                    Cleanup and simplifications in <code>diffuse_step()</code><br>
                    Change in return value of <code>diffuse()</code><br>                    
                    New arguments: `vertical_lines_to_add` added to <code>plot_history_single_bin()</code>, `caption` to <code>enable_history()</code>, 
                    `include_captions` to <code>get_bin_history()</code>, `show` to <code>visualize_system()</code>, `title_prefix` to <code>plot_history_single_bin()</code><br>
                    Renamed argument `species_name` to `chem_name` in <code>inject_gradient()</code><br>
                    NAME CONSISTENCY: Renamed arguments `species_name` to `chem_label` , and `species_index` to `chem_index`  
                    in numerous class methods

                    <li><b>ChemData</b> and related classes:<br>
                    Change in ChemData's instantiation: default chemical names are auto-generated when chemical names not provided<br>
                    Renamed <code>ChemData.assert_valid_species_index()</code> to <code>assert_valid_chem_index()</code><br>
                    Renamed argument `species_index` to `chem_index` in <code>ChemCore.get_label()</code><br>
                    Renamed argument `species_index` to `chem_index` in <code>Diffusion.get_diffusion_rate()</code>

                    <li><b>Numerical</b> :<br>
                    Modifications to <code>gradient_order4()</code>, to conform to new Numpy version

                    <li><b>History</b> :<br>
                    New method <code>is_enabled()</code>
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>New method <code>PlotlyHelper.heatmap_stack_1D()</code><br>
                    <li>Added argument `log_y` to <code>PlotlyHelper.plot_pandas()</code> and argument `layout_index` to <code>combine_plots()</code>
                </ul>
                
                                              
                <p><br><strong>PRESENTATION / DOCUMENTATION</strong></p>
                <ul>
                	<li>New video: <a href="https://www.youtube.com/watch?v=TBdN8s1-_OI" target="_blank">&ldquo;Deeper-Dive Overview of Life123 : Quantitative Reactomics&rdquo;</a>
                    
                    <li>Talk about Life123 given at the <b>"Bio-IT World 2025" conference</b> in Boston :<br><br>  
                    <img src="images/BioIT World 2025.png" style="border:2px solid gray"></a>
                </ul>
 
                
                <p><br><strong>DEPLOYMENT</strong></p>
                <ul>
                	<li>Added "pyproject.toml" to the repo
                </ul>
                            
                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix to <code>BioSim1D.system_heatmap()</code>
                </ul>
                                                                    
			</td>                      
        </tr>





 		<tr>
			<td valign="top">
                <p>Jan. 25, 2025</p>
                <p><b>1.0 Release Candidate 2</b></p>
			</td>

			<td> 
                
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                	<li>Support for reaction-diffusion in 2D
                    <li>Extensive expansion of 2D experiments
                    <li>Visualization: new heatmaps for 2D systems, and improved/simplified heatmaps in 1D
                    <li>Streamlined support for capture and visualization of bin concentration history in 1D and 2D
                    <li>Support for associating colors to individual chemicals, and automatically using those registered colors in visualizations
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                    <li>New 2D experiments: <code>2D/diffusion/diffusion_2a, 2D/diffusion/diffusion_2b,  2D/reaction_diffusion/rd_1</code>
                    <li>New 1D experiment: <code>1D/diffusion/diffusion_2</code>
                	<li>Extensive simplification and extension of experiments <code>2D/diffusion/diffusion_1, 1D/reaction_diffusion/rd_1</code>
                    <li>Additional work on experiment <code>reactions_single_compartment/enzyme_3</code>
                    <li>Updated experiments in "reactions_single_compartment": <code>enzyme_1_a,  enzyme_1_b, enzyme_1_c, up_regulate_1</code>
                    <li>Updated 1D experiments: <code>1D/reaction/reaction_1, 1D/reaction/reaction_8, 1D/diffusion/diffusion_1</code>
                    <li>Updated all 2D experiments with the new instantiation arguments of the class <code>BioSim2D</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Deprecated the old implementation of 1-D membranes
                    <li>Introduced a new History module to simplify/streamline history keeping in bin simulations in 1D and 2D, as well as in UniformCompartment simulations
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                    <li><b>BioSim1D</b> :<br>  
                    Changes to class constructor: argument "nbins" is now required<br> 
                    Introduced use of new History module<br> 
                    Added history keeping for reaction-diffusion in 1D<br>
                    New methods: <code>get_reaction_handler(), get_chem_data(), reaction_in_equilibrium(), get_reactions(), selected_concentrations(), enable_history(), capture_snapshot(), get_bin_history(), plot_history_single_bin(), system_snapshot_arr(), check_mass_conservation(), heatmap_single_chem()</code><br> 
                    Added argument "chem_label" to <code>inject_conc_to_bin()</code>, and renamed argument "species_index" to "chem_index"<br> 
                    Added argument "smoothed" to <code>plot_history_single_bin()</code><br>
                    Renamed argument "caption" to "title_prefix" in <code>visualize_system()</code><br> 
                    Renamed argument "species_index" to "chem_index" in <code>inject_conc_to_bin()</code><br> 
                    Enhancements to method <code>describe_state()</code><br>  
                    Changes to color handling in <code>visualize_system()</code> and <code>system_heatmap()</code>. Added support for pre-assigned colors in <code>line_plot()</code><br> 
                    Registered chemical colors are now respected in <code>visualize_system()</code> and in <code>plot_history_single_bin()</code><br> 
                    Expanded <code>heatmap_single_chem()</code>, now renamed <code>system_heatmap()</code>; ditched the old version of <code>system_heatmap()</code><br> 
                    More validation in various class methods<br> 
                    Deprecated the old implementation of 1-D membranes
                    
                                        

                    <br><br>
                    <li><b>BioSim2D</b> :<br>
                    Introduced support for reaction-diffusion<br>
                    Changes to class constructor: argument "nbins" is now required<br> 
                    Introduced use of new History module<br> 
                    Added history keeping for reactions and reaction-diffusion in 2D<br> 
                    New methods: <code>get_reactions(), assert_valid_bin(), selected_concentrations(), get_system_time(), capture_snapshot(), react_diffuse(), 
                    system_snapshot_array(), check_mass_conservation(), heatmap_single_chem(), heatmap(), system_heatmaps(), plot_history_single_bin()</code><br> 
                    Method <code>heatmap()</code> renamed <code>heatmap_single_chem_greyscale()</code><br> 
                    Dropped unused argument "snapshots" from <code>react()</code><br> 
                    Change in arguments to <code>set_bin_conc()</code> and <code>set_bin_conc_all_species()</code><br>
                    Renamed argument of <code>enable_history()</code> from "labels" to "chem_labels"<br>    
                    Added argument "smoothed" to <code>plot_history_single_bin()</code><br> 
                    In <code>system_snapshot()</code>, argument "species_index" renamed to "chem_index", and added argument "chem_label"<br> 
                    In <code>set_bin_conc()</code>, added argument "chem_label", and dropped "species_index"<br>
                    Changes to <code>system_snapshot_array()</code>, renamed <code>system_snapshot_arr_xy()</code>; in particular, transposing the matrix to obtain a Cartesian grid<br>
                    Changes to <code>selected_concentrations()</code>  
                    More validation, and a default "title" argument value, to <code>plot_history_single_bin()</code><br>
                    Bugfix to <code>heatmap_single_chem()</code><br>            
                    Support for registered colors in <code>plot_history_single_bin()</code> and in <code>system_heatmaps()</code><br>
                    Added bin-number validations across the class
                                              
                    

                    <br><br>
                    <li><b>PlotlyHelper</b> :<br>
                    Relocated the color-related method <code>get_default_colors()</code> to the new class "Colors"<br>
                    Added argument "smoothed" to <code>plot_pandas()</code><br>
                    New methods: <code>heatmap_grid(), _optimal_subplot_grid_size()</code>

                    <br><br>
                    <li><b>Colors</b> :<br>
                    New class "Colors"; all color-related methods, including some formerly in the class "PlotlyHelper" are being located here<br>
                    Renamed <code>get_default_colors()</code> to <code>assign_default_colors()</code><br>
                    New methods: <code>get_named_colors_mapping(), to_rgb(), lighten_color(), assign_default_heatmap_colors()</code>


                    <br><br>
                    <li><b>ChemData (ChemCore)</b> :<br>
                    New methods: <code>get_registered_colors(), get_color_mapping_by_label(), get_color_mapping_by_index(), get_all_colors()</code>


                    <br><br>
                    <li><b>History</b> :<br>
                    New class "History" and its 3 derived (children) classes: "HistoryBinConcentration", "HistoryReactionRate" and "HistoryUniformConcentration"<br>
                    Step-count values are now saved in the histories


                    <br><br>
                    <li><b>UniformCompartment</b> :<br>
                    This class now uses the new "History" module to save the <i>rate</i> history<br>
                    New methods: <code>enable_history(), capture_rate_snapshot(), capture_conc_snapshot()</code><br>
                    Dropped argument "snapshots" of <code>single_compartment_react()</code><br>
                    Dropped the method <code>add_snapshot()</code><br>
                    Completely re-implemented the method <code>add_rate_to_conc_history()</code>


                    <br><br>
                    <li><b>Diagnostics</b> :<br>
                    Ditched method <code>get_system_history_with_rxn_rates()</code><br>
                    Several bugfixes in class Diagnostics

                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                    <li>Introduced 2D heatmaps, with a "Cartesian" view (y-axis pointing up)
                    <li>Added argument "cartesian" to various methods of class "BioSim2D": <code>system_snapshot(), describe_state(), heatmap_single_chem_greyscale(), heatmap_single_chem(), system_heatmaps()</code>
                    <li>Added argument "cartesian" to <code>PlotlyHelper.heatmap_grid()</code>
                    <li>Improved/simplified heatmaps in 1D 
                    <li>Streamlined visualization of bin concentration history in 1D and 2D 

                </ul>
                


                <p><br><strong>DEPLOYMENT</strong></p>
                <ul>
                	<li>Added file "experiments\2D\reaction_diffusion\set_path.py"
                </ul>



                <p><br><strong>BUG FIX</strong></p>
                <ul>
                    <li>Corrections to <code>BioSim2D.heatmap_single_chem()</code>
                    <li>Several bugfixes in class Diagnostics
                	<li>Corrections to "environment.yml" (used for deployment to mybinder.org)
                </ul>
                                                                    
			</td>                      
        </tr>






 		<tr>
			<td valign="top">
                <p>Dec. 16, 2024</p>
                <p><b>1.0 Release Candidate 1</b></p>
			</td>

			<td>            
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                	<li>Added support for attaching plotting colors to chemicals (primarily affecting classes "ChemData" and "Reactions")
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                    <li>Split and expanded experiment "enzyme_2" into "enzyme_2_a" and "enzyme_2_b"
                    <li>Enhancenents and simplification to "enzyme_4"
                	<li>Re-classified the 1D version of "state_space_1"          
                    <li>Updated several older experiments to the new library version
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Separated the "AllReactions" class out of the "ChemData" class, renamed it "Reactions" and moved it to the file reaction.py
                    <li>Renamed the file reaction.py to reactions.py
                    <li>Renamed the class "Reaction" (singular) to "ReactionGeneric"
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                    <li><b>UniformCompartment</b> :<br>  
                    Added new argument, "reactions", to the class constructor <br> 
                    Added 2 methods <code>get_reactions()</code> and <code>get_single_reaction()</code>  

                    <br><br>
                    <li><b>ChemData</b> :<br>
                    Overhauled the class constructor, and added arguments "labels" and "plot_colors"<br> 
                    Dropped method <code>init_chemical_data()</code><br> 
                    Added more accepted data types to <code>assert_valid_diffusion()</code>

                    <br><br>
                    <li><b>Reactions</b> :<br>
                    Renamed <code>names_of_active_chemicals()</code> to <code>labels_of_active_chemicals()</code> 

                    <br><br>
                    <li><b>BioSim1D</b> :<br>   
                    In method <code>bin_concentration()</code> renamed argument "species_name" to "species_label"<br> 
                    Simplifications to class constructor; renamed argument "reactions" to "reaction_handler"

                    <br><br>
                    <li><b>BioSim2D</b> :<br> 
                    Simplifications to class constructor; renamed argument "reactions" to "reaction_handler"             
                </ul>

                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Enhancements to <code>PlotlyHelper.plot_pandas()</code>, to deal with missing individual curve colors
                    <li>New method <code>ChemCore.get_plot_color()</code>
                    <li><code>ChemCore.all_chemicals()</code> now also includes column of assigned plot colors
                    <li>Changes to <code>UniformCompartment.plot_history()</code>

                </ul>
                
                                                                    
			</td>                      
        </tr>





 		<tr>
			<td valign="top">
                <p>Nov. 18, 2024</p>
                <p><b>1.0 Release Candidate 0</b></p>
			</td>

			<td> 
            	<p><b>HIGHLIGHTS / CORE / NEW FEATURES</b></p>
                
                <ul>
                	<li>Optional automatic export of reaction data (system state) to a CSV log file
                    <li>Enhanced support for enzymatic reactions
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>Expanded experiment <code>reactions_single_compartment/react_2</code>, and renamed it <code>react_1_a</code>
                    <li>New experiments <code>react_1_b</code>, <code>react_1_c</code>, <code>enzyme_2</code> and <code>enzyme_3</code>
                    <li>Revised experiments <code>cascade_2_a, cascade_2_b, cascade_2_c, react_2_a, react_2_b, react_2_c, react_2_d, mystery_reaction_1</code>
                    <li>Updated several experiment to the latest libraries version
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Reaction rates are now "first-class citizens", stored alongside historical concentration data,
                    rather then being relegated to being part of diagnostic data<br>
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li><b>UniformCompartment</b> :<br>
                    Added argument "enable_diagnostics" to class constructor<br>
                    Various enhancements to <code>single_compartment_react()</code>: better status reporting; added argument "report_interval",
                    and dropped obsolete argument "reaction_duration"; reaction rates are now automatically stored<br>
                    New methods <code>start_csv_log(), add_rate_to_conc_history()</code> and <code>get_rate_history()</code><br>
                    Enhancements to <code>set_conc()</code><br>
                    Changes to <code>add_snapshot()</code>

                    <br><br>
                    <li><b>ReactionKinetics</b> :<br>
                    Expanded method <code>estimate_rate_constants_simple()</code>

                    <br><br>
                    <li><b>Reaction</b> :<br>
                    Changed name of rate-constant arguments in class constructor

                    <br><br>
                    <li><b>Diagnostics</b> :<br>
                    New method <code>get_system_history_with_rxn_rates()</code><br>
                    Added argument "caption" to <code>save_diagnostic_conc_data()</code>

                    <br><br>
                    <li>Renamed class "MovieTabular" to "CollectionTabular", "MovieArray" to "CollectionArray", and  "MovieGeneral" to "Collection"

                    <br><br>
                    <li><b>CollectionTabular</b> :<br>
                    New method <code>update_last_snapshot()</code><br>
                    New argument "return_copy" to <code>get_dataframe()</code><br>
                    Enhancements to method <code>store()</code>

                    <br><br>
                    <li>New class "<b>ReactionEnz</b>"
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>New method <code>PlotlyHelper.combine_in_vertical_grid()</code><br>
                    <li>Tweaks to <code>plot_pandas()</code>, including additional values allowed in argument "vertical_lines_to_add"              
                    <li>Tweaks to <code>UniformCompartment.plot_history()</code>                  
                </ul>
                

                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>New <a href="https://www.youtube.com/watch?v=FOhQgPZaEsA" target="_blank">3-min intro video</a> (what is Life123, and how to use it)
                    <li>Revamped Life123's <a href="/">home page</a> 
                    <li>Updated the <a href="/install">Download/Install page</a>
                </ul>

                                                       
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix to <code>UniformCompartment.single_compartment_react()</code>
                </ul>
                                                                    
			</td>                      
        </tr>


        <tr>
            <td colspan="2" valign="bottom">
                <br><br><br><br><span style="color: brown; font-weight: bold; font-size: 28px"><i>Beta versions:</i></span>
            </td>
        </tr>

 		<tr>
			<td valign="top">
                <p>Oct. 11, 2024</p>
                <p><b>1.0 Beta 39</b></p>
			</td>

			<td> 
            
            	<p><b>CORE / NEW FEATURES</b></p>
                
                <ul>
                	<li>Added support for <i>irreversible</i> reactions : changes to classes <code>UniformCompartment</code> and <code>Reaction</code>
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>New experiments <code>reactions_single_compartment/enzyme_1</code> and <code>react_2_d</code>
                    <li>Renamed experiments <code>enzyme_1</code>, <code>enzyme_2</code>, <code>enzyme_3</code> to, respectively, <code>enzyme_hypothetical_1</code>, <code>enzyme_hypothetical_2</code>, <code>enzyme_hypothetical_3</code>
                    <li>Updated several experiments to this new library version
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>"labels", rather than "names" now index chemicals; by default, "labels" are equal to the given "names"
                    <li>Renamed class <code>ReactionDynamics</code> to <code>ReactionKinetics</code>, and renamed file "reaction_dynamics.py" to "reaction_kinetics.py"
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                    <li><b>UniformCompartment</b> :<br>
                    Changed the defaults for the argument "snapshots" in <code>single_compartment_react()</code><br>
                    Obsoleted <code>set_diagnostics()</code>

                    <br><br>
                    <li><b>ReactionKinetics</b> :<br>
                    New method <code>exact_solution_unimolecular_irreversible()</code><br>
                    Moved method <code>UniformCompartment.estimate_rate_constants_simple()</code> and <code>estimate_rate_constants_association()</code> to the class <code>ReactionKinetics</code>; also moved <code>compute_reaction_rate()</code>, and added 2 arguments to it<br>
                    Renamed <code>exact_solution_combination_rxn()</code> to <code>exact_solution_synthesis_rxn()</code> , and <code>._exact_solution()</code> to <code>exact_solution_unimolecular_reversible()</code>

                    <br><br>
                    <li><b>ChemCore</b> :<br>
                    New method <code>get_name_mapping()</code><br>
                    Numerous changes to use "labels", rather than "names", to index chemicals

                    <br><br>
                	<li><b>Diagnostics</b> :<br>
                    Added "aborted" column to the individual-reaction diagnostic dataframes<br>
                    New method <code>get_rxn_rates()</code><br>
                    Renamed <code>get_diagnostic_decisions_data()</code> to <code>get_decisions_data()</code>, 
                    and <code>get_diagnostic_rxn_data()</code> to <code>get_rxn_data()</code>
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                    <li>New argument, "range_y" added to <code>UniformCompartment.plot_history()</code> 
                        and to <code>PlotlyHelper.plot_pandas()</code>; renamed some args in <code>plot_history()</code>
                	<li>Renamed some args in <code>PlotlyHelper.plot_curves()</code>
                    <li>Renamed some args in <code>plot_pandas()</code>; and added "x_label" argument
                    <li>New method <code>MovieTabular.set_field_last_snapshot()</code>
                </ul>
                
                                                  
                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix in <code>PlotlyHelper.plot_curves()</code>
                </ul>


                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Added interactivity of tag selection on the <a href="/experiments">Experiments page</a>
                </ul> 



                                                                    
			</td>                      
        </tr>



 		<tr>
			<td valign="top">
                <p>Sept. 8, 2024</p>
                <p><b>Beta 38</b></p>
			</td>

			<td>                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>Updated experiments <code>reactions_single_compartment/react_2_b</code>
                    <li>Completed new experiment <code>react_3_b</code>
                    <li>Expanded experiment <code>react_2_c</code>
                    <li>New experiment <code>mystery_reaction_2.py</code>
                    <li>Simplified experiment <code>mystery_reaction_1</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Renamed class "ReactionDynamics" to "VariableTimeSteps"
                    <li>New class "ReactionDynamics"
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                    <li><b>UniformCompartment</b> :
                    <br>New methods <code>get_chem_data()</code> and <code>estimate_rate_constants_association()</code>
                    <br>The argument "columns" of <code>get_history()</code> is also allowed to be a string
                    <br>Renamed <code>compute_reaction_delta_rate()</code> to <code>compute_reaction_rate()</code>

                    <br><br>
                    <li><b>ReactionDynamics</b> :
                    <br>New methods <code>approx_solution_combination_rxn()</code> and <code>exact_solution_combination_rxn()</code>
                    <br>Moved <code>method solve_exactly()</code> from class "UniformCompartment" to "ReactionDynamics"
                    <br>Absorbed the class "Heuristics" into "ReactionDynamics"
                    <br>Tweaks to <code>._exact_solution()</code>

                    <br><br>
                    <li><b>Numerical</b> :
                    <br>New methods <code>two_vector_least_square()</code> and <code>simple_least_square()</code>
                    
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Relocated method <code>UniformCompartment.plot_data()</code> as <code>PlotlyHelper.plot_pandas()</code>                  
                    <li>Added argument "legend_header" <code>to plot_data()</code>
                </ul>
                                                      
                                                                    
			</td>                      
        </tr>




 		<tr>
			<td valign="top">
                <p>July 25, 2024</p>
                <p><b>Beta 37</b></p>
			</td>

			<td> 
                                                                             
                <br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                    <li>Expanded experiments <code>react_2_a</code> and <code>react_2_b</code>
                    <li>Updated experiments <code>react_1, react_2_c</code> and <code>enzyme_4</code>
                    <li>Simplified the export of logs with the library <code>ipynbname</code>
                	<li>Started introducing notebook tips about dealing with failed python imports
                </ul>


              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                    <li>Reaction rates are now saved alongside other diagnostic data
                    <li>Diagnostics-related parts of class <code>UniformCompartment</code> moved to a separate class, <code>Diagnostics</code>, in "diagnostics.py"
                	<li>Chemicals passed to <code>add_reaction()</code>, in various modules, no longer have to be pre-registered
                    <li>Added new function <code>check_version()</code> to file "__init__.py"
                </ul>


                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                    <li><b>ReactionDynamics</b> :
                    <br>Renamed class <code>RxnDynamics</code> to <code>ReactionDynamics</code>, and moved it into a separate file, "reaction_dynamics.py";
                    <br>moved into it several object variables and methods from the class <code>UniformCompartment</code>
                    <br>Ditched un-necessary fields formerly stored in the diagnostic history of individual reactions

                    <br><br>
                    <li><b>UniformCompartment</b> :
                	<br>Tweaks to <code>plot_history()</code>
                    <br>Changes to <code>compute_all_reaction_rates()</code>, formerly named <code>compute_all_reaction_deltas()</code>
                    <br>Renamed <code>set_diagnostics()</code> to <code>enable_diagnostics()</code>

                    <br><br>
                    <li><b>AllReactions</b> :
                    <br>New method <code>get_chemicals_indexes_in_reaction()</code>
                </ul>

                <p><br><strong>VISUALIZATION</strong></p> 
                <ul>
                	<li>New method <code>UniformCompartment.plot_data()</code>
                </ul>

                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Expansion and restructuring of the <a href="/reactions">Reactions page</a>
                    <li>Started added categorization tags to the notebooks listed in the <a href="/experiments">Experiments page</a>
                    <li>Fixed broken repository links in the <a href="/guide">Guide</a> (from the major project restructuring of the previous release)
                </ul> 

                <p><br><strong>DEPLOYMENT</strong></p>
                <ul>
                	<li>Set version <code>jsonschema==4.17.3</code> in requirements.txt
                    <li>Upgraded version of the <code>neoaccess</code> library to 4.4.1
                    <li>Dropped requirements for libraries <code>ipywidgets</code> and <code>jupyter-dash</code>
                    <li>Tweaks to "quick.bat", the batch file to start JupyterLab
                </ul>

            </td>                   
        </tr>




 		<tr>
			<td valign="top">
                <p>June 23, 2024</p>
                <p><b>Beta 36</b></p>
                <br><br>
                <i>(Beta 34 and 35 not released)</i>
			</td>

			<td> 
                
            	<p><b>CORE / NEW FEATURES</b></p>
                
                <ul>
                	<li><span style="background-color:#ffff00">Life123 is now available from the standard PyPI release : &nbsp;  <code>pip install life123</code></span>
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>Updated all experiments, to reflect the new import names
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Major overhaul of file structure, readied for PyPI release
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Ditched obsolete class "ReactionDynamics" and obsolete method <code>UniformCompartment.curve_intersection()</code>
                    
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Ditched <code>matplotlib</code> and a test notebook using it.  (Note: <code>plotly</code> has long been used instead.)
                </ul>
 
                
                <p><br><strong>DEPLOYMENT</strong></p>
                <ul>
                	<li>Faulty releases Beta34 and 35 were withdrawn (PyPI release is the same for 35 and 36)
                </ul>


                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Overhauled the  <a href="/one_click_live_demo">QUICK START / 1-click</a> page and the <a href="/install">DOWNLOAD</a> page
                </ul>

                                                                    
			</td>                      
        </tr>




 		<tr>
			<td valign="top">
                <p>June 15, 2024</p>
                <p><strong>Beta 33</strong></p>
			</td>

			<td> 
             	<p><strong>CORE / NEW FEATURES</strong></p>
                
                <ul>
                	<li>Improved management of <b>variable time steps for networks of reactions</b>, 
                    employing new norms (measures of change/imminent onset of instability), more presets, and better integration of the norm values
                </ul>
                
                
                <p><br><b>EXPERIMENTS</b>  (listing of <a href="/experiments">all experiments</a>)</p>              

                <ul>
                	<li>Updated a large number of experiments, to reflect all code changes
                    <li>Variable-timestep presets are now used in all experiments that previously set individual low-level parameters
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                    <li>Renamed class <code>ReactionDynamics</code> to <code>UniformCompartment</code>
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             
                <ul>
                    <li><b>UniformCompartment</b> <i>(formerly named ReactionDynamics)</i> :<br><br>
                    Taken out several methods, and moved them to new separate static class, "RxnDynamics"<br><br>
                    New methods <code>update_thresholds()</code> and <code>delete_thresholds()</code><br><br>
                    For variable time steps, added several new presets and two new norms (measures of change), <code>norm_C</code> and <code>norm_D</code><br><br>
                    Previous system state at t<sub>n-1</sub> is now kept, and used by the new norms<br><br>
                    Norm usage is now stored and displayed<br><br>
                    Changes in the return value of <code>adjust_timestep()</code>, and other enhancements<br><br>
                    Absorbed the "error_abort_step_factor" class property into the "step_factors" dict class property<br><br>
                    In <code>single_compartment_react()</code>, argument name change from "reaction_duration" to "duration", and 
                    changed argument "explain_variable_steps" from Boolean to pair (start-end time)<br><br>
                    Tweaks to output when using argument "explain_variable_steps"<br><br>
                    Replaced the method <code>curve_intersection()</code> with the new <code>curve_intersect()</code><br><br>                 
                    Tweaks to <code>plot_history()</code><br><br>
                    Ditched obsolete <code>criterion_fast_reaction()</code><br><br>
                </ul>

                <ul>
                    <li><b>AllReactions:</b><br><br>
                	New method <code>number_of_active_chemicals()</code><br><br>
                </ul>
             
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Major expansion to the website's <a href="/">home page</a>
                </ul>
 
                                                       
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix, and additional validation, in <code>set_thresholds()</code>
                </ul>
                                                                    
			</td>                      
        </tr>




 		<tr>
			<td valign="top">
                <p>May 31, 2024</p>
                <p><strong>Beta 32</strong></p>
			</td>

			<td>               
            	<p><strong>CORE / NEW FEATURES</strong></p>
                
                <ul>
                	<li>Implementation of additional termination criteria for reaction simulations
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong>  (listing of <a href="https://life123.science/experiments">all experiments</a>)</p>             

                <ul>
                    <li>New experiment <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/enzyme_4.ipynb" target="_blank"><code>reactions_single_compartment/enzyme_4</code></a>
                	<li>Enhancements and corrections to experiment <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/enzyme_3.ipynb" target="_blank"><code>enzyme_3</code></a>
                    <li>Revisions to experiments <code>reactions_single_compartment/up_regulate_1</code>, <code>cascade_1, react_2_c</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Added file <code>src/__init__.py</code>
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                    <li><b>ReactionDynamics</b><br><br>
                    Added argument "preset" in class constructor; deprecated argument "shared"<br><br>
                    Added arguments "max_steps" and "stop" to <code>single_compartment_react()</code>; 
                    renamed argument "reaction_duration" to "duration"<br><br>
                    Added new "slower" preset to <code>use_adaptive_preset()</code><br><br>
                    Changes to <code>set_conc()</code><br><br>
                    Small correction to <code>display_thresholds()</code><br><br>
                    Streamlined method <code>curve_intersection()</code>, now renamed <code>curve_intersect()</code><br><br>
                    New argument "verbose" to <code>is_in_equilibrium()</code> ; tweaks to <code>reaction_in_equilibrium()</code><br><br>
                </ul>

                <ul>
                    <li><b>ChemData:</b><br><br>
                    Light re-organization<br><br>
                    Enforcement of unique chemical names<br><br>
                    New method <code>name_exists()</code><br><br>
                    Added argument "name" to <code>Diffusion.get_diffusion_rate()</code><br><br>
                    Renamed argument "diffusion_rate" to "diff_rate" in <code>add_chemical_with_diffusion()</code><br><br>
                    New methods <code>AllReactions.inactivate_reaction(), active_reaction_indices(), indexes_of_active_chemicals()</code><br><br>
                    Added argument "include_inactive" to <code>number_of_reactions()</code><br><br>
                </ul>
                
                <ul>
                    <li><b>Reaction:</b><br><br>
                    Major change in internal data structure: chemical names now used instead of their indices;
                    the "AllReactions" class is no longer passed during object instantiation<br><br>
                    New methods <code>extract_reactant_names()</code> and <code>extract_product_names()</code><br><br>
                    Enhancement to <code>reaction_quotient()</code><br><br>
                </ul>    

                <ul>
                    <li><b>Numerical:</b><br><br>
                    Extended <code>curve_intersect_interpolate()</code><br><br>
                    New method <code>reach_threshold()</code><br><br>
                    Overhauled the implementation of <code>curve_intersect_interpolate()</code>, now <code>renamed curve_intersect()</code>
                </ul>


                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Updated the affected Reference Guides
                    <li>Misc. enhancements and problem fixes on the website
                </ul>


                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix to <code>AllReactions.clear_reactions_data()</code>
                    <li>Bugfix to <code>ReactionDynamics.plot_history()</code>
                </ul>
                                                                    
			</td>                      
        </tr>




 		<tr>
			<td valign="top">
                <p>May 7, 2024</p>
                <p><strong>Beta 31</strong></p>
			</td>

			<td> 
               
            	<p><strong>CORE / NEW FEATURES</strong></p>
                
                <ul>
                	<li>Improved visualization of networks of reactions (details below).  Development has been shared with sister project <a href="https://BrainAnnex.org" target="_blank">BrainAnnex.org</a>
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>Updated all experiments affected by the changes
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>General re-organization
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Added <code>utilities\comparisons.py</code>
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Enhanced visualization of networks of reactions, using Vue component <code>vue_cytoscape_2</code>
                    <li>New class <code>PyGraphVisual</code>
                    <li>New method <code>HtmlLog.export_plot_Vue_unpack_args()</code>
                    <li>New argument "unpack" to <code>GraphicLog.export_plot()</code>
                    <li>New method <code>ReactionDynamics.plot_reaction_network()</code>
                    <li>Changes to <code>ChemData.prepare_graph_network()</code>
                </ul>
            
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Article <a href="https://julianspolymathexplorations.blogspot.com/2024/03/visualization-graph-database-cytoscape.html" target="_blank">Visualization of Graph Databases Using Cytoscape.js</a> &nbsp; (also broadly applicable to visualizing networks of reactions)
                </ul>

                                       
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>In network visualizations, corrected issue of some reactions parameters being incorrectly shown on nodes of graph structure, when they should have appeared on edges
                    <li>Corrected relative paths in <code>src\modules\visualization\graphic_log.py</code>
                </ul>



                <br><b>EXAMPLE</b>. &nbsp; <i>From experiment 
                <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cycles_1.ipynb" target="_blank">A cycle of reactions</a> <b>(CLICK ON IMAGE BELOW FOR INTERACTIVE VERSION)</b>:</i><br><br>
 				<a href="https://brainannex.github.io/life123/experiments/reactions_single_compartment/cycles_1.log.htm" target="_blank"><img src='images/promos/network_of_reactions.jpg' width="700" title='CLICK ON IMAGE FOR INTERACTIVE VERSION : Network Visualization in release Beta 31' alt='CLICK ON IMAGE FOR INTERACTIVE VERSION : Network Visualization in release Beta 31'></a>


			</td>                      
        </tr>




 		<tr>
			<td valign="top">
                <p>Dec. 9, 2023</p>
                <p><strong>Beta 30.1</strong></p>
			</td>

			<td>                
            	<p><strong>CORE / NEW FEATURES</strong></p>
                
                <ul>
                	<li>Streamlined and simplified the programming interface
                    <li>Added more data-analysis tools
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                    <li>New experiments, in folder "reactions_single_compartment/" :
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/enzyme_3.ipynb" target="_blank"><code>enzyme_3</code></a>,
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cascade_2_a.ipynb" target="_blank"><code>cascade_2_a</code></a>,
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cascade_2_b.ipynb" target="_blank"><code>cascade_2_b</code></a>,
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cascade_2_c.ipynb" target="_blank"><code>cascade_2_c</code></a>, 
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/mystery_reaction_1.ipynb" target="_blank"><code>mystery_reaction_1</code></a>
                    (listing of <a href="https://life123.science/experiments">all experiments</a>)

                	<li>Re-structured experiments: 
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/react_1.ipynb" target="_blank"><code>react_1</code></a>, 
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/react_2_a.ipynb" target="_blank"><code>react_2_a</code></a>,
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/react_2_b.ipynb" target="_blank"><code>react_2_b</code></a>,
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/react_2_c.ipynb" target="_blank"><code>react_2_c</code></a>

                    <li>Updated all the other single-compartment experiments, to reflect several changes in various libraries
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                    <li>For single-compartment reactions, the new default is <i>variable adaptive time steps</i>
                    <li>Changed default reaction orders to the stoichiometry coefficients
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                    <li><b>ReactionDynamics:</b><br><br>
                    New methods <code>estimate_rate_constants(), find_equilibrium_conc(), solve_exactly(),
                    number_of_reactions(), add_reaction(), describe_reactions(), prepare_graph_network(), 
                    show_adaptive_parameters(), use_adaptive_preset()</code><br><br>
                    Added "columns" argument <code>to get_history()</code><br><br>
                    Simplified <code>reaction_in_equilibrium()</code>; added handling of pathological cases<br><br>
                    Improvements to <code>stoichiometry_checker()</code> ; dropped argument "suppress_warning"<br><br>
                    Enhancements to <code>set_single_conc()</code><br><br>
                	Added arguments "names" and "shared" to the class constructor<br><br>
                    Cleanup of obsolete code; adjustments to some default values<br><br>

                    <li><b>Reaction:</b><br><br>
                    New methods <code>extract_equilibrium_constant(), reaction_quotient()</code><br><br>

                    <li><b>ChemData:</b><br><br>
                    Change in value returned by <code>add_reaction()</code><br><br>

                    <li><b>Numerical:</b><br><br> 
                    New methods <code>gradient_uneven_grid(), _finite_diff_weights()</code><br><br>
                    Tweaks to <code>_compute_gradient()</code> , now renamed <code>_compute_derivative()</code>
                    
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                    <li>New class "PlotlyHelper", with methods <code>get_default_colors(), plot_curves(), combine_plots()</code>; 
                    <li>Using this new class, streamlined <code>ReactionDynamics.plot_curves()</code>, and renamed it <code>plot_history()</code>; added arguments "show" and "ylabel", and dropped "suppress"
                </ul>
                
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Added section on <i>"Exact Solution of the 1st Order Reaction A <=> B"</i> to the <a href="/reactions">Reactions page</a>
                    <li>Updated all the Reference Guides, and overhauled their graphic appearance (especially their Tables of Contents navigation)
                    <li>Improved layout and navigation in the <a href="/experiments">Experiments</a> page
                </ul>

                                                                    
			</td>                      
        </tr>




 		<tr>
			<td valign="top">
                <p>Nov. 4, 2023</p>
                <p><strong>Beta 29</strong></p>
			</td>

			<td>                
            	<p><strong>CORE / NEW FEATURES</strong></p>
                
                <ul>
                	<li>Expanded support for enzymes
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiment, in folder "reactions_single_compartment/" : 
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/enzyme_2.ipynb" target="_blank"><code>enzyme_2</code></a> 
                    (listing of <a href="https://life123.science/experiments">all experiments</a>)
                </ul>

                                                 
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Split off the class <code>ThermoDynamics</code> from "reactions.py" into its own file, "thermodynamics.py"
                    <li>Tighten check for identical reaction sides when instantiating class <code>Reaction</code>
                    <li>Expanded the data now returned by <code>Reaction.extract_rxn_properties()</code>
                    <li>Added object property "active_enzymes" to class <code>ChemCore</code>; updated <code>add_reaction()</code> accordingly,
                    <li>The class <code>ChemData</code> now also accepts a string as "name" argument, in case of a single chemical
                    <li>New method <code>ChemCore.all_chemicals()</code> 
                    <li>Tweaks to <code>ChemCore.get_all_names()</code> and <code>add_chemical_species()</code> 
                    <li>Renamed <code>ReactionDynamics.set_chem_conc()</code> to <code>set_single_conc()</code> 
                </ul>
                
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Enhancement to <code>ReactionDynamics.plot_curves()</code>
                </ul>
                
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Moved the Version History to a separate <a href="https://life123.science/history">new page</a>
                    <li>Reorganized the <a href="https://life123.science">home page</a>
                </ul>
                                                                    
			</td>                      
        </tr>





 		<tr>
			<td valign="top">
                <p>July 14, 2023</p>
                <p><strong>Beta 28.2</strong></p>
			</td>

			<td> 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Early support for <b>macro-molecules</b> : binding affinities (dissociation constants) and fractional occupancy based on ligand concentration
                    <li>Methods for macromolecule data struncture: <code>Macromolecules.add_macromolecules(), get_macromolecules(), 
                    set_binding_site_affinity(), get_binding_site_affinity(), get_binding_sites(), get_binding_sites_and_ligands(), 
                    get_ligand_name(), show_binding_affinities(), reset_macromolecule(), clear_macromolecules()</code>                
					<li>Methods for macromolecule dynamic simulation: <code>ReactionDynamics.set_macromolecules(), set_occupancy(), get_occupancy(), update_occupancy(), 
                    sigmoid(), logistic()</code> 
					<li>New data class <code>ChemicalAffinity</code>
                    <li>Added object variables <code>ReactionDynamics.macro_system_state</code> and <code>macro_system</code>
					<li>Exteded the method <code>describe_state()</code>, to cover macromolecules
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiment, in folder "reactions_single_compartment/" : 
                    <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/macromolecules_1.ipynb" target="_blank"><code>macromolecules_1</code></a> 
                    (listing of <a href="https://life123.science/experiments">all experiments</a>)
                    <li>Updated all the other experiments, to reflect the change in the location of the <code>ChemData</code> library
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>New method <code>ReactionDynamics.get_chem_conc()</code>
                    <li>Renamed constructor argument, and object variable, from "reaction_data" to "chem_data", in class <code>ReactionDynamics</code>
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Renamed "reactions/reaction_data.py" to "chemicals/chem_data.py"
                    <li>Dropped argument "n_species" from instantiation of class <code>ChemData</code>
                	<li>Split off from the class <code>ChemData</code> the new classes <code>ChemCore, Diffusion, AllReactions, Macromolecules</code>
                    <li>Diffusion data is now internally stored differently &ndash; and separately from other molecular data
					<li>Dropped the object property <code>ChemData.n_species</code> and the method <code>_internal_reactions_data()</code>
                	<li>New method <code>MovieTabular.clear_dataframe()</code>
                    <li>Updated version of the <code>NeoAccess</code> library to 4.3.1
                </ul>
                                          

                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>New argument "range_x" to <code>ReactionDynamics.plot_curves()</code>; tweaks to default colors
                </ul>
                    
                         
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Updated and expanded the <a href="/guide">User's Guide</a> and the <a href="/reactions">Reactions</a> page
                </ul>
                
                                                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix in method <code>ReactionDynamics.set_conc()</code>
                </ul>
                            
                            
                <br><b>EXAMPLE</b>. &nbsp; <i>From experiment 
                <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/macromolecules_1.ipynb" target="_blank">macromolecules_1</a>:</i><br><br>
 				<img src='images/promos/macromolecules_1.png' title='Release Beta 28.2' alt='Release Beta 28.2'> 
                                                                                                                         
			</td>                      
        </tr>



 		<tr>
			<td valign="top">
                <p>June 4, 2023</p>
                <p><strong>Beta 27</strong></p>
			</td>

			<td>               
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Support for <b>enzymes</b>, including data structure, detection, reporting, and efficient computing
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New <a href="https://life123.science/experiments">experiments</a> (all in folder "reactions_single_compartment/") : 
                    <code>enzyme_1</code> and <code>state_space_1</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Changes to the class <code>ReactionDynamics</code>, for increased modularity, in the context of the 
                    new class <code>Reaction</code>					
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Split the class <code>ReactionData</code> into <code>ChemData</code> and <code>Reaction</code>, 
                    and more pytests
                    <li>Renamed some arguments in <code>ChemData.add_reaction()</code>
                    <li>Tweaks to <code>ChemData.multiple_reactions_describe()</code> and <code>Reaction.describe()</code>
                </ul>
                

                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>New argument, "title_prefix", in method <code>ReactionDynamics.plot_curves()</code>
                </ul>
                
                                       
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Small bugfix in method <code>ReactionDynamics.single_compartment_react()</code>
                </ul>

                                                                                   
			</td>                      
        </tr>


 		<tr>
			<td valign="top">
                <p>May 31, 2023</p>
                <p><strong>Beta 26.3</strong></p>
			</td>

			<td>                 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Substantial refinement, polishing and expansion of the <b>automated, adaptive variable time steps</b> introduced in the previous release
                    <li>Eliminated the deprecated earlier approach of "dynamic substeps" (first introduced in Beta 18)
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>Updated, verified - and revised as needed - <i>all</i> of the experiments
                    <li>Moved 4 single-compartment reaction experiments to a new "archived" subfolder
                    <li>Renamed experiment <code>substeps_2</code> to <code>variable_steps_2</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>The automated, adaptive step-size decisions are now guided by <i>multiple</i> norms (measures)
                    <li>Added a new norm based on the max relative concentration changes
                	<li>Major code reorganization and cleanup in the <code>ReactionDynamics</code> class.
                	<li>Streamlined and expanded the diagnostic data, and its methods
                    <li>Simplifications to the <code>set_path.py</code> script, and to all the notebooks that use it
                    <li>Reorganization of class <code>ReactionData</code>
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Early introduction of the Neo4j graph database, by means of the <code>NeoAccess</code> library 
                    from the sister open-source project <a href='https://BrainAnnex.org' target="_blank">BrainAnnex.org</a>
                    <li>Added several new lookup options to <code>MovieTabular.get_dataframe()</code>
                    <li>Upgraded <code>jupyterlab</code> version to 3.4.8
        			<li>Changes to environment.yml, to install the needed Neo4j libraries
                </ul>
                
                                                                        
                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix in <code>ReactionDynamics.reaction_step_common()</code>
                    <li>Bugfix in timestep change in case of "soft aborts" (automated re-try)
                </ul>
                                                                    
			</td>                      
        </tr>


 		<tr>
			<td valign="top">
                <p>Mar. 6, 2023</p>
                <p><strong>Beta 25</strong></p>
			</td>

			<td>                 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Introduced the option of <b>automated, adaptive variable time steps</b>, including supporting methods 
                    such as <code>step_determiner_1()</code> (implemented in class <code>ReactionDynamics</code>)
                	<li>Deprecated the earlier approach of "dynamic substeps" (introduced in Beta 18); they will be eliminated in the next beta release
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New <a href="https://life123.science/experiments">experiments</a> (all in folder "reactions_single_compartment/") : 
                    	<code>up_regulate_3, variable_steps_1, substeps_1, substeps_2</code>
                    <li>Small additions to experiment <code>negative_concentrations_1</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>More diagnostics in case of steps aborted because leading to overly large concentration changes, or to negative concentrations 
                    <li>New methods <code>get_diagnostic_rxn_data(), get_diagnostic_conc_data(), get_diagnostic_delta_data(), _delta_conc_dict()</code>
					<li>Added `silent` argument to <code>ReactionDynamics.explain_time_advance()</code>; step sizes are now returned as well
                    <li>The values produced by the function <code>diagnostic_delta_conc_data</code> are now saved during the run, rather than re-computed
                    <li>New object attribute <code>ReactionDynamics.diagnostic_delta_conc_data</code> 
                	<li>Renamed object attribute <code>ReactionDynamics.diagnostic_data</code> to <code>diagnostic_rxn_data</code>
                    <li>Arguments `variable_steps` and `n_steps` no longer both allowed in <code>ReactionDynamics.single_compartment_react()</code>
                    <li>Additional pytests
                </ul>
                          
                       
  
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>New method <code>plot_step_sizes()</code>  
                	<li>Tweaks to <code>plot_curves()</code>, including new `show_intervals` argument               
                </ul>
                
                                              
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Vastly expanded the <a href="https://life123.science/guide">User's Guide</a>
                </ul>
                          
                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Small bugfix to <code>single_compartment_react()</code> 
                </ul>


                <br><b>EXAMPLE</b>. &nbsp; <i>From experiment 
                <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/variable_steps_1.ipynb" target="_blank">variable_steps_1</a>:</i><br><br>
 				<img src='images/promos/Variable_steps.png' width=800 title='Release Beta 25' alt='Release Beta 25'> 
                                                                    
			</td>                      
        </tr>





 		<tr>
			<td valign="top">
                <p>Feb. 11, 2023</p>
                <p><strong>Beta 24</strong></p>
			</td>

			<td> 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li><b>A more thorough check for - and automatic remediation of - concentrations values dipping into negative values</b>
                </ul>
                           
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New <a href="https://life123.science/experiments">experiments</a> <code>reactions_single_compartment/up_regulate_2 , large_time_steps_2</code> and <code>negative_concentrations_1</code>
                </ul>
                
              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Expanded output in <code>ReactionDynamics.explain_time_advance()</code>
                	<li>Change in default values for arg "snapshot" in <code>ReactionDynamics.set_conc()</code> and <code>set_chem_conc()</code>                  
                    <li>New experimental method <code>_reaction_elemental_step_SINGLE_REACTION()</code>
                    <li>Removed method <code>explain_time_advance_OLD()</code>
                </ul>
                                               
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Dropped support for (confusing!) chemical indices in <code>ReactionData.add_reaction()</code>
                </ul>

                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Added new section about "Numerical Instability" on the <a href="https://life123.science/reactions">reactions page</a>
                    <li>Updated section on "Adaptive Variable Time Sub-steps" on that same page
                </ul>
                                                                                                                                              
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix in <code>ReactionDynamics._explain_time_advance_helper()</code>
                </ul>
                                                                   
			</td>                      
        </tr>



 		<tr>
			<td valign="top">
                <p>Feb. 5, 2023</p>
                <p><strong>Beta 23</strong></p>
			</td>

			<td> 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li><b>Major change in folder structure</b>: all the core code and libraries 
                    (exclusive of experiments and pytests) moved under top-level folder <code>src</code>
                </ul>
                
                                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiment <code>reactions_single_compartment/impossible_1</code>
                    <li>Updated several experiments in <code>reaction_single_compartment</code> to utilize 
                    newer functions such as <code>plot_curves()</code> and <code>get_diagnostic_data()</code>, 
                    and to change argument name in <code>single_compartment_react()</code>  from "fast_threshold" to "rel_fast_threshold"
                </ul>


              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>In <code>ReactionDynamics.single_compartment_react()</code>, reactions get 
                    reset to "fast" whenever the threshold (of what makes a reaction be regarded as fast) is lowered
                    <li>New method <code>set_rxn_speed_all_fast()</code>
               		<li>Added new argument to <code>get_diagnostic_data()</code> and to <code>get_diagnostic_data()</code>                  
                    <li>Tweak to <code>stoichiometry_checker_entire_run()</code>
                    <li>In several methods in class <code>ReactionDynamics</code>, 
                    renamed argument "fast_threshold" to "rel_fast_threshold", and "dynamic_steps" to "dynamic_substeps" 
                    <li>Renamed <code>reaction_step_NEW()</code> to <code>_reaction_elemental_step()</code>, 
                    and <code>advance_variable_time_steps()</code> to <code>_advance_variable_substeps()</code>
                    <li>Correction in status returned from <code>single_compartment_react()</code>
                    <li>Added edge cases and pytests to <code>explain_time_advance()</code>
                </ul>
                
                
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Additional argument "Delta_G" to <code>ReactionData.add_reaction()</code>
                </ul>     


                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>New argument to <code>ReactionDynamics.plot_curves()</code>
                </ul>
                                           
			</td>
            
        </tr>



 		<tr>
			<td valign="top">
                <p>Jan. 30, 2023</p>
                <p><strong>Beta 22</strong></p>
			</td>

			<td> 
                
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Automatic throttling down of time-step size, as needed, to catch and immediately remedy errors from negative concentrations
                    arising from excessive time steps (including pytests)
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiments: <code>reactions_single_compartment/up_regulate_1</code> 
                        and <code>reactions_single_compartment/large_time_steps_1</code>
                	<li>Corrections &amp; enhancements to experiments <code>reactions_single_compartment/cycles_1, down_regulate_1</code>
                    <li>Small corrections/tweaks to experiments 
                    <code>reactions_single_compartment/down_regulate_2 , 1D/reaction/down_regulation_1 , 1D/reaction/up_regulation_1</code>
                </ul>
                
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Improvements, including better precision, to <code>ReactionDynamics.curve_intersection()</code>
                    <li>Added features to <code>ReactionDynamics.get_history()</code>
                    <li>Improved status reporting of <code>single_compartment_react()</code>
                    <li>New function <code>save_diagnostic_data()</code>
                    <li>Consolidated the 2 overlapping functions <code>reaction_step_FIXED_RESOLUTION()</code> and 
                    	<code>reaction_step_VARIABLE_RESOLUTION()</code> into <code>reaction_step_NEW()</code>
                    <li>Introduced <i>custom</i> Exception <code>ExcessiveTimeStep</code> in class <code>ReactionDynamics</code>; 
                    used it in <code>reaction_step_orchestrator()</code>, to catch and automatically remedy such errors
                </ul>
                
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>New functions <code>Numerical.segment_intersect(), line_intersect(), curve_intersect_interpolate()</code>
                </ul>
                
 
                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix, and simplifications, in <code>ReactionDynamics.explain_time_advance()</code>
                </ul>
                                                                    
			</td>                      
        </tr>




 		<tr>
			<td valign="top">
                <p>Jan. 24, 2023</p>
                <p><strong>Beta 21</strong></p>
			</td>

			<td> 
                
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Major change in the criterion of tagging a reaction as "fast", implemented in the new function <code>criterion_fast_reaction()</code>. 
                    This new approach has led to much-better results.
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiments: <code>cycles_1</code> and <code>reactions_single_compartment/down_regulate_2</code>
                    <li>Tweaks to experiments <code>react_2, react_3</code>, and <code>react_4</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>New functions <code>ReactionDynamics.curve_intersection()</code> and <code>set_chem_conc()</code>
                    <li>Expanded reaction diagnostic data, and new function <code>explain_time_advance()</code> to utilize it
                    <li>Reaction speeds are reset whenever concentrations are altered                 
					<li>New argument "abs_fast_threshold" to <code>single_compartment_react()</code>
                    <li>Added "t_start" and "t_end" arguments to <code>get_history()</code>
                    <li>Added argument "stop_time" to <code>single_compartment_react()</code>
                    <li>Added argument "species_name" to <code>set_chem_conc()</code>
                    <li>Now allowing <i>dict</i> argument to <code>set_conc()</code>                					
                    <li>Change to return value of <code>is_in_equilibrium()</code>                   
					<li>Tweaks to <code>examine_increment_array(), get_conc_dict()</code> and <code>reaction_in_equilibrium()</code>
                </ul>
                          
                       
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>New functions <code>Numerical.deep_flatten()</code> and <code>compare_results()</code>                
                    <li>Renamed <code>ReactionData.assert_valid_index()</code> to <code>assert_valid_species_index()</code>
                    <li>Tweaks to <code>assert_valid_rxn_index()</code> and to <code>get_reaction()</code>
                    <li>Added argument "tail" to <code>MovieTabular.get()</code>
                </ul>
                
 
                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>New function <code>ReactionDynamics.plot_curves()</code>
                </ul>
                
                                        
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>New website <a href="/install">page on "Downloading/Installing"</a> (expanded from what used to be in the README file in the repo)
                </ul>

                    
                            
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix and pytests for <code>ReactionData.get_chemicals_in_reaction()</code>
                </ul>
                                                                                
			</td>
                                    
        </tr>



 		<tr>
			<td valign="top">
                <p>Jan. 16, 2023</p>
                <p><strong>Beta 20</strong></p>
			</td>

			<td>                 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Major refinement in the handling of the variable substeps for the time resolution of the reactions
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiment <code>reactions_single_compartment/down_regulate_1</code>
                    <li>Renamed experiment <code>react_5</code> to <code>cascade_1</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>New function <code>ReactionDynamics.advance_variable_time_steps()</code>
                	<li>Enhancements to function <code>reaction_step_VARIABLE_RESOLUTION()</code>
                	<li>Replaced function <code>examine_increment()</code> with a new approach, implemented in 
                    <code>examine_increment_array()</code>
                    <li>Streamlined the function <code>reaction_step_orchestrator()</code>
                    <li>The "tolerance" argument of <code>is_in_equilibrium()</code> changed from absolute to relative                 
                </ul>
                
               
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>New function <code>ReactionData.get_chemicals_in_reaction()</code>
                    <li>Tweaks to <code>describe_reactions()</code> and its helper functions
                	<li>Removed the deprecated class <code>Movie</code>               
                </ul>
                
                        
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>New section and diagram on "Adaptive variable time substeps" added to the <a href="/experiments">Experiments</a> page
                </ul>
 
                                      
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix to <code>ReactionData.add_chemical()</code> and to <code>ReactionDynamics._explain_reactions_helper()</code> 
                </ul>
 
 
                <br><b>EXAMPLE</b>. &nbsp; <i>From experiment 
                <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/down_regulate_1.ipynb" target="_blank">down_regulate_1</a>:</i><br><br>
 				<img src='images/promos/Beta20.png' width=800 title='Release Beta 20' alt='Release Beta 20'> 
                                                                    
			</td>                      
        </tr>







 		<tr>
			<td valign="top">
                <p>Jan. 9, 2023</p>
                <p><strong>Beta 19</strong></p>
			</td>

			<td> 
                
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Deeper scrutiny (and optional debug mode) of time substeps for reactions
                    <li>Extensive <b>additional diagnostic information for adaptive time substeps</b>               
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiments: <code>reactions_single_compartment/react_3, react_4, react_5</code>
                    <li>Expanded experiment <code>1D/reaction/reaction1</code>
                    <li>Small enhancements to experiments <code>1D/reaction/reaction_4</code>
                    <li>Tweak to experiment <code>1D/reaction/reaction_7</code>
                    <li>Update most experiments of the <code>1D/reaction_reaction_x</code> types, to save more results in the histories and plots
                    <li>Small additions, utilizing <code>stoichiometry_checker()</code>, to experiments <code>1D/reaction/reaction_6</code> and <code>1D/reaction/reaction_7</code>
                </ul>
                

              	<p><br><strong>MAIN INFRASTRUCTURE</strong></p>
                
                <ul>
                    <li>New methods added to the <code>ReactionDynamics</code> class:<br>
                        <code>stoichiometry_checker(), clear_reactions(), 
                        diagnose_variable_time_steps(),  get_historical_concentrations(),
                        stoichiometry_checker_from_deltas(), stoichiometry_checker_entire_run(), delta_names(),
                        explain_reactions(), examine_run()</code>
					<li>Efficiency improvements to <code>single_reaction_step()</code> : more detailed optional debugging output,
                		and split into 2 versions, for fixed time resolutions and for time substeps                	
                    <li>Change in argument name from "total_duration" to "reaction_duration" in <code>single_compartment_react()</code>,
						and from "delta_time" to "delta_time_full" in <code>reaction_step_orchestrator()</code>
					<li>Split <code>examine_increment()</code> into 2 functions; adjust pytests accordingly
                    <li>Introduction of the <code>self.diagnostics</code> attribute in the class <code>ReactionDynamics</code>; misc. enhancements to diagnostics options
                    <li>Generalized <code>is_in_equilibrium()</code> to multiple reactions, and used it in all the <i>"react_X"</i> series of experiments
                    <li>Tweaks to <code>compute_all_reaction_deltas()</code>, and needed adjustments to pytests and to calling code
                    <li>Changed the <code>ReactionDynamics.diagnostic_data</code> attribute to be a Python dictionary, with an entry per reaction.              	
                	<li>Switched the class <code>ReactionDynamics</code> to use a "verbose_list" attribute 
                    	in lieu of the earlier "debug_code" and "debug" attributes
                    <li>New pytests for adaptive time substeps in reactions
                    <li>A few more validations across various functions in the class <code>ReactionDynamics</code>
                    
                    <li>Renamed <code>BioSim1D.save_snapshot()</code> to <code>add_snapshot()</code>
                </ul>
                
                
                <p><br><strong>SUPPORTING LIBRARIES</strong></p>             

                <ul>
                	<li>Tweaks to <code>ReactionData.describe_reactions()</code>
                	<li>Additional validations in <code>add_reaction()</code>, with pytests
                    <li>Deprecated and completely phased out the class <code>Movie</code>
                </ul>
                
                                  
                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>2 bugfixes in class <code>ReactionDynamics</code>
                	<li>Fixed bug in 2 pytests
                </ul>


                <br><b>EXAMPLE</b>. &nbsp; <i>From experiment 
                <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cascade_1.ipynb" target="_blank">cascade_1</a>:</i><br><br>
 				<img src='images/cascade_1.png' width=800 title='Release Beta 19' alt='Release Beta 19'> 
                                                                    
			</td>                      
        </tr>




 		<tr>
			<td valign="top" valign="top">
                <p>Dec. 21, 2022</p>
                <p><strong>Beta 18</strong></p>
			</td>

			<td>                 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li><b>Adaptive variable time substeps for reactions</b> (implemented in class <code>ReactionDynamics</code>)
                    <li>Substantially expanded and revised the class <code>ReactionDynamics</code>, including data structure management, data snapshots, 
                    display of thermodynamic quantities, and estimation of reaction speeds. Pytests
                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiment <code>reactions_single_compartment/react_2</code>, to demonstrate adaptive variable time substeps for reactions
                	<li>Expanded experiment <code>reactions_single_compartment/react_1</code>
                </ul>
                

                <p><br><strong>LIBRARIES</strong></p>             

                <ul>
                	<li>2 new classes: <code>MovieGeneral</code> and <code>MovieTabular</code>, plus tweaks to <code>MovieArray</code>, with pytests
                	<li>Dropped the deprecated libraries <code>Reactions</code> and <code>Chemicals</code>
                </ul>
                
                        
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Major expansion of the <a href="/reactions">section on reactions</a>
                </ul>
                                                                    
			</td>                      
        </tr>





 		<tr>
			<td valign="top">
                <p>Nov. 28, 2022</p>
                <p><strong>Beta 17</strong></p>
			</td>

			<td> 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>Elevated <b>"single-compartment reactions"</b> to top-tier module, alongside simulations in 1D, 2D and 3D.
                </ul>
                
                 
                <p><br><strong>LIBRARIES</strong></p>             

                <ul>
                    <li>Merged the classes <code>Reactions</code> and <code>Chemicals</code> (now both deprecated.) 
                    Their merger was split into 2 new classes: <code>ReactionData</code> (to managed the data structures for the chemicals and the reactions) 
                    and <code>ReactionDynamics</code> (to simulate the dynamics of reactions)<br>
                    Pytests for the new classes.
					<li>Expanded the <code>ReactionData</code> class to <b>manage thermodynamic data</b> (Enthalpy, Entropy, Gibbs free energy)
                    <li>New method <code>ReactionDynamics.single_compartment_react()</code>
                    <li>New methods <code>ReactionData.missing_diffusion_rate()</code> and <code>set_diffusion_rate()</code>
                </ul>             
                
              	<p><br><strong>INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Extensive changes throughout, to deal with the restructuring of the libraries described above
                </ul>
                                      
 
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>Updated all experiments, as needed by the restructuring of the libraries described above
                    <li>New experiment directory "reactions_single_compartment"
                    <li>New experiment <code>reactions_single_compartment/react_1</code>
                </ul>


                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>New <a href="/guide">user's guide</a>
                </ul>
                                                                                                   
			</td>                      
        </tr>




		<tr>
			<td valign="top">
                <p>Oct. 17, 2022</p>
                <p><strong>Beta 16</strong></p>
			</td>

			<td>
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li><b>Introduced diffusion in 2D</b>. New <i>BioSim2D</i> methods: <code>diffuse(), diffuse_step(), diffuse_step_single_species(), convolution_5_point_stencil(), system_snapshot(), system_size(), describe_state(), lookup_species()
                    inject_conc_to_bin(), set_species_conc()</code>, with pytests.                         
                    <li>New <i>BioSim1D</i> methods: <code>inject_gradient(), inject_bell_curve(), system_size()</code>, with pytests                   
                    
                </ul>

                <p><br><strong>LIBRARIES</strong></p>             

                <ul>
                	<li>New method <code>Numerical.expand_matrix_boundary()</code>, with pytests
                </ul>
                
              	<p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New 2D experiment: <code>2D/diffusion/diffusion_1</code>
                    <li>New 1D experiments: <code>1D/diffusion/diffusion_along_gradient_1, 1D/diffusion/diffusion_along_gradient_2</code>
                    <li>Updated experiment <code>1D/diffusion/gradient_1</code>
                </ul>
                
             	</ul>

                <p><br><strong>VISUALIZATION</strong></p>
                <ul>
                	<li>Visualization for 2D system states, using <i>plotly</i>
                	<li>New method <code>BioSim1D.visualize_system()</code>
                </ul>
 
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Started a <a href="https://www.youtube.com/channel/UC7fm6cp8_0I6jf5rbYWzQXA" target="_blank">YouTube channel for Life123</a>
                    <li><span style="background-color:#ffff00">Created 8-min <a href="https://youtu.be/TCvQUKPVimE" target="_blank">intro video to Life123</a></span>
                </ul>
                               
              	<p><br><strong>INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Split off pytests for diffusion in 1D into a separate file: <code>test_biosim_1d_diffusion.py</code>
                </ul>
			</td>                      
        </tr>
        
        
        

 		<tr>
			<td valign="top">
                <p>Oct. 7, 2022</p>
                <p><strong>Beta 15</strong></p>
			</td>

			<td> 
            	<p><strong>CORE</strong></p>
                
                <ul>
                	<li>New methods <code>BioSim1D.diffuse_step_single_species_5_1_stencils()</code>, 
                     and <code>double_spacial_resolution_linear()</code>, with pytests              
                    <li><code>BioSim1D.diffuse()</code>, and related methods, now accept an "algorithm" argument
                    <li>Added argument "copy" to <code>BioSim1D.lookup_species()</code>
                  	<li>Generalized <code>BioSim1D.is_excessive()</code> and <code>max_time_step()</code>, to allow for arbitrary <code>delta_x</code>
                    <li>Updated the class <code>BioSim2D</code> to conform to changes recently made to <code>BioSim1D</code>: 
                    both classes are now designed to be instantiated                                     
                    <li>Re-organization of the methods of <code>BioSim1D</code> class; moved <code>compare_states()</code> to class <code>Numerical</code>
                                     
                    <li>Ditched <code>self.verbose</code> from <code>BioSim1D</code>
                </ul>
                                     
                <p><br><strong>LIBRARIES</strong></p>             

                <ul>
                	<li>New class <code>Numerical</code>, 
                    with methods <code>gradient_order4_1d(), gradient_order4()</code>, and <code>compare_vectors()</code>, with pytests
                	<li>New class <code>MovieArray</code> with 2 methods and pytests
                </ul>
                                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New trio of experiments: <code>1D/diffusion/validate_diffusion_1</code>, <code>_2</code>, and <code>_3</code>
                	<li>Expanded the experiment <code>1D/diffusion/overly_large_single_timestep</code> 
                    <li>Updated the experiment <code>1D/diffusion/spacial_resolution_1</code>
                    <li>Brought the experiment <code>2D/reaction/reaction_1</code> up-to-date with recent changes, and fixed a bug
                </ul>
                
             	<p><br><strong>INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>More pytests for <code>BioSim1D.diffuse_step_single_species()</code> and for <code>diffuse()</code> 
                </ul>
                                
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Expanded the section on <a href="https://life123.science/diffusion">Diffusion in 2-D</a>
                    <li>Added 3 diagrams to the site's home page
                </ul>
                                                                    
			</td>                      
        </tr>
        
        
                
 
 		<tr>
			<td valign="top">
                <p>Sep. 14, 2022</p>
                <p><strong>Beta 14.1</strong></p>
			</td>

			<td>
            	<p><strong>INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Incorporated <i>delta_x</i> (grid spacing) into 1D diffusion computations 
                    <li>Converted class <code>BioSim1D</code> from static to instantiated<br>
                    (refactored all notebooks and pytests)
                    <li>Add method <code>BioSim1D.frequency_analysis()</code>, with pytests, to provide frequency-component analysis with <b>Discrete Fourier Transforms</b>
                    <li>Add <i>SciPy</i> to the project requirements
                    <li>New method <code>BioSim1D.inject_sine_conc()</code>, with pytests
                    <li>New methods <code>BioSim1D.save_system(), restore_system(), compare_states()</code>
                    <li>The various <code>BioSim1D</code> methods that change spatial resolution, now update the system state
                    <li>Added new argument to <code>BioSim1D.set_species_conc()</code> ; slight tweaks to other methods that set concentrations
                    <li>Renamed method <code>Movie.append()</code> to <code>store()</code>
					

                </ul>
                
                
                <p><br><strong>EXPERIMENTS</strong></p>             

                <ul>
                	<li>New experiments <code>1D/diffusion/low_pass_1</code> and <code>1D/diffusion/low_pass_2</code>
                    <li>New experiment <code>1D/diffusion/spacial_resolution_1</code>
                    <li>Added <i>plotly</i> heatmaps to experiment <code>1D/diffusion/gradient_1</code>
                </ul>
                
                
                <p><br><strong>DOCUMENTATION</strong></p>
                <ul>
                	<li>Added the first part of "Diffusion in 2-D" to the <a href="https://life123.science/diffusion">diffusion page</a>
                </ul>


                <p><br><strong>BUG FIX</strong></p>
                <ul>
                	<li>Bugfix in <code>BioSim1D.inject_conc_to_bin()</code>
                </ul>
                
                                                                
			</td>                      
        </tr>
        
            
            
            
               
		<tr>
			<td valign="top">
                <p>Aug. 31, 2022</p>
                <p><strong>Beta 13</strong></p>
			</td>

			<td>        
             	<p><strong>INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li><b>Extended support for membranes in 1D</b>, including expanded data structure in class <code>BioSim1D</code>,
                    and expansion of several methods for data management, visualization and reactions: 
                    <code>set_membranes(), show_membranes(), describe_state(), set_bin_conc(), set_uniform_concentration(), lookup_species(), bin_concentration(),
                    react(), reaction_step()</code>
                 	<br>New methods:  <code>uses_membranes() and bins_with_membranes()</code>
                 
                 	<li>Implemented <code>system_length</code> and mapping bin numbers to x-coordinats in class <code>BioSim1D</code>, 
                    incl. class variable <code>global_Dx</code> , and new methods <code>set_dimensions() and x_coord()</code>

					<li>New utility methods: <code>assert_valid_bin_number(), reset_system()</code>
                    
                    <li>Changed name of argument in <code>BioSim1D.set_bin_conc()</code> and <code>inject_conc_to_bin()</code> from "bin" to "bin_address"; 
                    refactored all notebooks
                    
                    <li>Changed default of "zero_clip" argument in <code>inject_conc_to_bin()</code>
                 
					<li>More pytests, and general reorganization of them
                </ul>   
                
 
 
                <p><br><strong>EXPERIMENTS</strong></p>
    
                <ul>
                	<li>New experiment <code>1D/reaction/membrane_1</code>
                    <li>Added <i>plotly</i> heatmap to experiment <code>1D/diffusion/diffusion_1</code>
                    <li>Simplified experiment <code>1D/diffusion/reach_equilibrium_1</code>
                </ul>  
                
                               
                <p><br><strong>DOCUMENTATION</strong></p>
    
                <ul>
                    <li>Added a page about <a href="https://life123.science/membranes">membranes</a>
                </ul>                
                            
			</td>
                        
        </tr>
        
        
		<tr>
			<td valign="top">
			<p>Aug. 22, 2022</p>
			<p><strong>Beta 12</strong></p>
			</td>
            
            <td>  
            	             
            	<p><strong>INFRASTRUCTURE</strong></p>
                
                <ul>
                	<li>Implementation of reactions in 2D.<br>
                    Added several methods to class <code>BioSim2D</code>, and pytests, for management of data structure, and for reactions
                    <li>Major re-organization, to take out of <code>BioSim1D</code> any reaction-related methods also applicable to higher dimensions;
                    relocated several to <code>Reactions</code>
                    <li>Added "(state) snapshots" feature to <code>BioSim1D.react()</code>
					<li><code>Reactions</code> class: new methods <code>is_in_equilibrium()</code> and <code>define_series()</code>
                    <li>Early implementation of methods for the data structure to be used to model <b>membranes</b>
                    <li>Parallel tweaks to the constructors of <code>BioSim1D</code> and <code>BioSim2D</code>
					<li>Renamed argument `time_duration` of <code>BioSim1D.diffuse()</code> to `total_duration`
                    <li>New method <code>Chemicals.assert_valid_index()</code> ; simplifications to <code>BioSim1D</code> using it<br>
                    Tweak to <code>Chemicals.get_index()</code>; added extra validation and pytests for the class</code>
                </ul>
                

            	<p><br><strong>EXPERIMENTS</strong></p>
                
                <ul>
                	<li>First 2-D experiment: <code>2D/reaction/reaction_1</code>
                	<li>New <a href="https://life123.science/experiments">experiments</a>: 
                    <code>1D/reaction_diffusion/state_space_1</code>, <code>1D/reaction/up_regulation_1</code>, <code>1D/reaction/down_regulation_1</code>
                    <li>Renamed the experiment folders from <code>life_1D</code> to <code>1D</code>, to avoid confusion with the location of 
                    the simulation libraries. Likewise for <code>life_2D</code> 
                    <li>Streamlined most experiments by using the new method <code>Reactions.is_in_equilibrium()</code>
                    <li>Simplifications and additional visualizations to experiment <code>1D/diffusion/diffusion_1</code>
                </ul>
                
                                
              	<p><br><strong>VISUALIZATION</strong></p>
                
                <ul>
                	<li>Expanded the class <code>GraphicLog</code> to allow use of graphic libraries stored remotely,
                    to avoid a JupyterLab bug preventing the correct display of HTML log files with links to locally-stored files (typically .CSS and .JS),
                    when using the "Open in New Browser Tab" feature in JupyterLab.<br>
					Changed all experiments to use remote linked files in the HTML log files they create
                    <li>Broader use of <code>plotly</code> (only <code>plotly EXPRESS</code> had been used thus far)
                </ul>
            </td>
        </tr>
        
        
		<tr>
			<td valign="top">
			<p>Aug. 13, 2022</p>
			<p><strong>Beta 11.3</strong></p>
			</td>
            
			<td>           
                <p><strong>INFRASTRUCTURE</strong></p>
    
                <ul>
                    <li>Introduced wide support for SYSTEM TIME throughout <code>BioSim1D</code>
                    <li>New methods to facilitate creation and use of snapshots of the state of the systems,
                    incl. <code>system_snapshot()</code>, <code>bin_snapshot()</code>, <code>show_system_snapshot()</code>,
                    <code>save_snapshot()</code> and <code>get_history()</code>     
                     
                    <li>Added "tabular" option to <code>Movie</code> class.  Incorporated <code>Movie</code> object in <code>BioSim1D</code> class
                    
                    <li>In class <code>Reactions</code>, added argument to <code>describe_reactions()</code>
                    
                    <li>Added new argument to <code>BioSim1D.set_uniform_concentration()</code>
                    
                    <li>Started using <b>Jupytext</b>: added it to <code>requirements.txt</code> , and added config file <code>jupytext.toml</code> .
                      All notebooks are now linked to <code>.py</code> files by the same name.  
                      This is useful to refactor notebooks upon changes in the underlying code libraries 
                      (<a href='https://github.com/BrainAnnex/life123/discussions/18' target="_blank">discussion</a>)
                </ul>
                
 
                <p><br><strong>EXPERIMENTS</strong></p>
    
                <ul>
                    <li>New <a href="https://life123.science/experiments">experiment</a>: <code>diffusion/gradient_1</code>
                    <li>Added extra visualization with <code>plotly</code> to most existing experiments
                    <li>Revised, added comments, and simplified most existing experiments, in particular to take advantage of the new support for SYSTEM TIME
                </ul>
 
 
                <p><br><strong>VISUALIZATION</strong></p>
    
                <ul>
                	<li>Added the visualization libraries <code>plotly</code> and <code>matplotlib</code> to the standard setup,
                    and provided support for <code>plotly</code>.
                    <li>Added support for arbitrary color mapping to <code>vue_curves_4</code>, incl. new method <code>pale_version()</code>
                    <li>Added argument `color_mapping` to <code>BioSim1D.line_plot()</code>
                    <li>Changes to <code>vue_cytoscape_1</code> and <code>HtmlLog.export_plot_Vue()</code> to allow multiple network plots on same page
                </ul>
 

                <p><br><strong>DEPLOYMENT</strong></p>
    
                <ul>
                    <li>For compatibility with optional deployment to mybinder.org, added
                    file <code>environment.yml</code>, to specify <b>Python version 3.8</b> and other requirements
                    (<a href='https://life123.science/my-binder.htm' target="_blank">details</a>)
                </ul>

             
                <p><br><strong>DOCUMENTATION</strong></p>
    
                <ul>
                    <li>Substantially expanded the <a href="https://life123.science/participate">Participate!</a> page
                    <li>Started numerous new threads in the <a href="https://github.com/BrainAnnex/life123/discussions" target="_blank">micro-blogging/discussions</a> page
                	<li>Updated the <a href="https://life123.science/experiments">experiments page</a> with the new additions
                    <li>Expanded the <a href="https://life123.science/visualization">visualization</a> page, to cover the extensive new use of <code>plotly</code>
                </ul>
            </td>
        </tr>
            
            
		<tr>
			<td valign="top">
			<p>July 13, 2022</p>

			<p><strong>Beta 10</strong></p>
			</td>
            
			<td>
			<p><strong>VISUALIZATION</strong></p>

			<ul>
				<li>New Vue/D3 component&nbsp; <code>vue_cytoscape_1</code> (with tests), for visualizing networks (&quot;directed graphs&quot;), with re-positionable and clickable nodes.&nbsp; Based on the open-source <a href="https://js.cytoscape.org" target="_blank">cytoscape.js</a> library.</li>
			</ul>

			

			<p><br><strong>EXPERIMENTS</strong></p>

			<ul>
				<li>Added network visualizations to several notebooks.</li>
				<li>
				<p>Changed standard name suffix of log files, from &quot;.htm&quot; to &quot;.log.htm&quot;, across all notebooks.</p>
				</li>
			</ul>


			<p><br><strong>INFRASTRUCTURE</strong></p>

			<ul>
				<li>
				<p>Changed&nbsp; <code>HtmlLog.config()</code>&nbsp; and&nbsp; <code>GraphicLog.config()</code>, to accept multiple JavaScript files, to incorporate links to the cytoscape.js library.</p>
				</li>
				<li>
				<p>Enhancements, incl. new methods, to class&nbsp; <code>Reactions</code>; in particular, to generate visualization data</p>
				</li>
				<li>
				<p>Added methods&nbsp; <code>number_of_chemicals()</code> and&nbsp; <code>get_diffusion_rate()</code> to class <code>Chemicals</code>.</p>
				</li>
				<li>
				<p>Changed file naming conventions in <code>experiments/visualization/logs_with_Vue_component_tests</code></p>
				</li>
				<li>
				<p>Added and updated pytests</p>
				</li>
			</ul>

			<p><br><strong>DOCUMENTATION</strong></p>

			<ul>
				<li>Updated the <a href="https://life123.science/visualization">Visualization</a> and the <a href="https://life123.science/experiments">Experiments</a> pags.&nbsp; 
                Expanded the <a href="https://life123.science/participate">Participate!</a> page, including switching to a Vue-based component to generate boxes about project needs</li>
			</ul>
			</td>
		</tr>
        
        
        
		<tr>
			<td valign="top">
			<p>July 6, 2022</p>

			<p><strong>Beta 9.1</strong></p>
			</td>
			<td>
			<p><strong>VISUALIZATION</strong></p>

			<ul>
				<li>New Vue/D3 component&nbsp; <code>vue_curves_4</code> (with tests), for plotting multiple curves, with legend and interactive controls</li>
				<li>
				<p>Tweak to <code>GraphicLog.export_plot()</code></p>
				</li>
				<li>Small simplification to class <code>HtmlLog</code><br>
				&nbsp;</li>
			</ul>

			<p><strong>EXPERIMENTS</strong></p>

			<ul>
				<li><a href="https://github.com/BrainAnnex/life123/blob/main/experiments/life_1D/reaction_diffusion/rd_1.ipynb" target="_blank">reaction_diffusion/rd_1.ipynb</a> now also incorporates the new graphic module <code>vue_curves_4</code>
                </li>
				<li><p>Light updates to several other experiments</p></li>
			</ul>

			<p><br>
			<strong>INFRASTRUCTURE</strong></p>

			<ul>
				<li><strong>Switched to python 3.8</strong></li>
				<li><p>New method <code>BioSim1D.line_plot()</code>, to provide support for the new graphic module <code>vue_curves_4</code></p></li>
				<li><p>Cleanup and various enhancement to class <code>Chemicals</code>, plus pytests for most of its methods</p></li>
				<li><p>Tweaks to <code>BioSim1D.describe_state()</code>, and corresponding adjustments to affected notebooks</p></li>
                <li><p>Tests on the use of the <code>multiprocessing</code> library (not yet included in main repository)</p></li>
			</ul>

			
			<p><br><strong>DOCUMENTATION</strong></p>

			<ul>
				<li><span style="background-color:#ffff00">A LIVE VERSION of the graphics (incl. interactive controls) from all experiments</span> that have them, 
                is now available on the <a href="https://life123.science/experiments"><strong>Experiments page</strong></a>
                </li>
				<li><p>Substantially expanded the website&#39;s <a href="https://life123.science/visualization">Visualization page</a></p>
                </li>
				<li><p>Added guidelines for software contributions to the <a href="https://life123.science/participate">Participate page</a></p>
                </li>
				<li><p>Updated the <a href="https://julianspolymathexplorations.blogspot.com/2022/03/life123-systems-biology-modeling.html" target="_blank">original project&#39;s &quot;manifesto&quot;</a></p>
                </li>
			</ul>
			</td>
		</tr>

        
        
		<tr>
			<td valign="top">
			<p>June 13, 2022</p>

			<p><strong>Beta 8.2</strong></p>
			</td>
            
			<td>
			<p><strong>DEPLOYMENT</strong></p>

			<ul>
				<li><span style="background-color:#ffff00">Life123 can now be </span>
                <a href="https://mybinder.org/v2/gh/BrainAnnex/life123/main" target="_blank"><span style="background-color:#ffff00">TRIED LIVE at Binder, with 1 click!</span></a>&nbsp; 
                (akin to Google&#39;s Colab: short-term runs on a hosted JupyterLab environment)<br>
				<li>Introduced several utilities, and made corresponding changes to all notebooks, to work on Binder.<br>
				In particular, forked and modified the notebook utility library&nbsp; <code>ipynbname</code> , and also changed all notebooks to utilize the new&nbsp; <code>set_path.py</code>&nbsp; utility</li>
			</ul>

			<p>&nbsp;</p>

			<p><strong>INFRASTRUCTURE</strong></p>

			<ul>
				<li>New class&nbsp; <code>Movies</code> , to organize snapshots of system data for combined visualization</li>
			</ul>

			<p>&nbsp;</p>

			<p><strong>DOCUMENTATION</strong></p>

			<ul>
				<li>Documented the newly-available Binder hosting environment</li>
			</ul>
			</td>
		</tr>


		<tr>
			<td valign="top">
			<p>June 4, 2022</p>

			<p><strong>Beta 7</strong></p>
			</td>
			<td>
			<p><strong>EXPERIMENTS</strong></p>

			<ul>
				<li>All experiments with heatmap plots now expanded to also show results as line charts (and interpolating curves) with the new graphic module&nbsp; <code>vue_curves_3</code><br>
				&nbsp;</li>
				<li>Reorganization of 1D diffusion experiments</li>
			</ul>

			<p><strong>VISUALIZATION</strong></p>

			<ul>
				<li>New Vue/D3 component&nbsp; <code>vue_curves_3</code> , with tests<br>
				&nbsp;</li>
				<li>Simplified the combined use of&nbsp; <code>HtmlLog</code>&nbsp; and Vue components with new class&nbsp; <code>GraphicLog</code><br>
				&nbsp;</li>
				<li>In class&nbsp; <code>BioSim1D</code>, the method&nbsp; <code>single_species_heatmap()</code>&nbsp; now makes use of the new&nbsp; <code>GraphicLog</code> class.&nbsp;&nbsp; Fixes to allow coexistence of multiple plots.&nbsp; Added method&nbsp; <code>single_species_line_plot()</code><br>
				&nbsp;</li>
				<li>Reorganization of visualization files, and streamlining of naming convention<br>
				&nbsp;</li>
				<li>New methods for horizontal axes added to library <strong>SVGhelper</strong> (now in version <strong>1.2</strong>)</li>
			</ul>

			<p><strong>INFRASTRUCTURE</strong></p>

			<ul>
				<li>New utility file&nbsp; <code>get_notebook_info.py</code> , to extract notebook names at runtime<br>
				&nbsp;</li>
				<li>Tweaks to error messages in class&nbsp; <code>HtmlLog</code><br>
				&nbsp;</li>
				<li>Prepared the website for future interface with a <a href="https://brainannex.org" target="_blank">BrainAnnex</a>-based content management system</li>
			</ul>

			<p><strong>DOCUMENTATION</strong></p>

			<ul>
				<li>Greatly expanded website sections on &quot;Visualization&quot; and &quot;Experiments&quot;, including summaries of all experiments<br>
				&nbsp;</li>
				<li>Expanded README</li>
			</ul>
			</td>
		</tr>

        
		<tr>
			<td valign="top">
			<p>May 13, 2022</p>

			<p><strong>Beta 6</strong></p>
			</td>
			<td>
			<p><strong>EXPERIMENTS</strong></p>

			<ul>
				<li>Revised all applicable notebooks to make use of the improved graphic component <code>heatmap-11</code> (with range slider and value tooltips)<br>
				&nbsp;</li>
				<li>Simplified all applicable notebooks by making use of the recently-added method <code>BioSim1D.single_species_heatmap()</code></li>
			</ul>

			<p><strong>VISUALIZATION</strong></p>

			<ul>
				<li>New Vue/D3 components: <code>heatmap-10</code>, <code>heatmap-11</code> and <code>curves-1</code><br>
				&nbsp;</li>
				<li>Expansion and enhancements to library <strong>SVGhelper</strong> (now in version <strong>1.1</strong>)<br>
				&nbsp;</li>
				<li>Reorganization of tests for visualization components</li>
			</ul>

			<p><strong>LIBRARIES</strong></p>

			<ul>
				<li>Simplification of the data handover from Python to Vue.js in <strong>HtmlLog</strong> (to log graphical elements)</li>
			</ul>

			<p><strong>DOCUMENTATION</strong></p>

			<ul>
				<li>New website section on &quot;<a href="https://life123.science/participate">How to participate</a>&quot;</li>
			</ul>
			</td>
		</tr>
        
        
		<tr>
			<td valign="top">
			<p>Apr. 30, 2022</p>

			<p><strong>Beta 5</strong></p>
			</td>
			<td>
			<p><strong>INFRASTRUCTURE</strong></p>

			<ul>
				<li>Converted all the remaining Python files for the&nbsp;experiments into Jupyter Notebooks<br>
				&nbsp;</li>
				<li>Re-oriented from the classic Jupyter Notebooks to JupyterLab.&nbsp; New batch file: <code>quick.bat</code> to start JupyterLab<br>
				&nbsp;</li>
				<li>New utility/testing notebooks: &quot;diagnostics&quot; and &quot;html_display_test&quot;</li>
			</ul>

			<p><strong>BUGFIXES</strong></p>

			<ul>
				<li>Bugfixes to the early experiments</li>
				<br>
				<li>Restored the linear scale for heatmaps in the Vue component <code>heatmap9.js</code></li>
			</ul>

			<p><strong>LIBRARIES</strong></p>

			<ul>
				<li>Enhancements to <strong>HtmlLog</strong>; in particular, to operate with JupyterLab notebooks</li>
			</ul>

			<p><strong>CORE</strong></p>

			<ul>
				<li>Tweaks to the <strong>BioSim1D </strong>and <strong>Reactions </strong>classes</li>
			</ul>
			</td>
		</tr>

               
		<tr>
			<td>
			<p>Apr. 17, 2022</p>

			<p><strong>Beta 4</strong></p>
			</td>
			<td>
			<ul>
				<li>Much-expanded support and documentation for Jupyter Notebooks (used for the experiments); in particular, a major new &quot;<strong>How to Run&quot; </strong>section in the README, a <code>quickstart.bat</code> file, and a diagnostic script.<br>
				&nbsp;</li>
				<li>Continued conversion of the Python files for the&nbsp;experiments into Jupyter Notebooks</li>
			</ul>
			</td>
		</tr>        
               
		<tr>
			<td>
			<p>Apr. 8, 2022</p>

			<p><strong>Beta 3</strong></p>
			</td>
			<td>
			<ul>
				<li>New methods to increase/decrease spatial resolution (1D)</li> 
				<li>
				<p>New methods <code>replace_system()</code>, in 1D, and <code>initialize_system()</code>, in 3D</p>
				</li>
				<li>
				<p>Introduction of Jupyter Notebooks for the experiments</p>
				</li>
				<li>
				<p>General re-organization</p>
				</li>
			</ul>
			</td>
		</tr>
        
		<tr>
			<td>
			<p>Mar. 15, 2022</p>

			<p><strong>Beta 2</strong></p>
			</td>
			<td>
			<ul>
				<li>Introduced combined reaction-diffusion in 1D<br>
				&nbsp;</li>
				<li>Both the diffusion and reaction steps are now non-destructive on the system data, and buffer the &quot;Delta concentrations&quot;<br>
				&nbsp;</li>
				<li>Early development for a new class dealing with &quot;heuristics&quot; for deciding accuracy parameters</li>
			</ul>
			</td>
		</tr>
		<tr>
			<td>
			<p>Mar. 14, 2022</p>

			<p><strong>Beta 1</strong></p>
			</td>
			<td>
			<p style="margin-left:40px"><strong>Initial public release</strong></p>
			</td>
		</tr>



        <tr>
            <td colspan="2" valign="bottom">
                <br><br><br><br><span style="color: brown; font-weight: bold; font-size: 28px"><i>Alpha versions:</i></span>
            </td>
        </tr>



		<tr>
			<td>
			<p>
            Dec. 2021 -<br>
			Mar. 2022
            </p>

			<p><strong>Alpha (late)</strong></p>
			</td>
			<td>
			<ul>
				<li>Early draft of data structure for systems in 1-, 2- and 3-D<br><br>
				<li>Diffusion and reactions in 1-D, with testing and heatmap visualization<br><br>
				<li>A module for HTML logs, integrated with Vue/D3 visualization
			</ul>
			</td>
		</tr>
		<tr>
			<td>
			<p>Spring 2020</p>

			<p><strong>Alpha (early)</strong></p>
			</td>
			<td>
			<p style="margin-left:40px">Early prototypes</p>
			</td>
		</tr>
	</tbody>
</table>





<br><br>

</div> 	<!-- class='page' -->

</body>
</html>