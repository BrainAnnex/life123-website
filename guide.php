<!DOCTYPE html>

<html>

<head>
	<title>Guide - Life123</title>
	<link rel="stylesheet" type="text/css" href="common.css">
    <link rel="stylesheet" type="text/css" href="docs/docs.css">
</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('Guide');
?>



<div class='page'>

<h1>User Guide</h1>

<p>
<b>A basic knowledge of Python (and, optionally, of Jupyter Notebooks) is all that is required to run "in-silico experiments" (simulations) with Life123</b> !
</p>

<div style="margin-top:30px">
    <iframe width="683" height="498" src="https://www.youtube.com/embed/FOhQgPZaEsA?si=6FpIs7TVLfRMEPWS" title="What is Life123 - and how to use it!" 
        frameborder="1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen 
            style='margin: 0 auto; display:block'>
    </iframe>
</div>

<p style="margin-top:35px; border: 1px solid gray; padding: 10px; background-color:#EEE">
    <span style="font-weight:bold; font-size:22px">
    Ready for a slightly-deeper intro dive? &nbsp; <a href="https://www.youtube.com/watch?v=TBdN8s1-_OI" target="_blank">video</a> &nbsp;&nbsp; 
    <a href="https://julianspolymathexplorations.blogspot.com/2025/09/quantitative-reactomics-open-source-platform.html" target="_blank">text</a>
    </span>

    <br><br>
    NOTE: for examples of usage and tutorials, see the <a href="/experiments">Experiments</a>.
    <br><br>
    The <a href="https://github.com/BrainAnnex/life123/tree/main/tests" target="_blank">unit tests of the various python functions</a> can also be of help.
    For the JavaScript modules, see the <a href="/visualization">Visualization</a> section.

    <br><br>

    <span style="background-color: yellow"><b>How to get started using these libraries</b></span>: see our <a href="/one_click_live_demo">quick start</a> page!
    <br><br>
    <a href="https://github.com/BrainAnnex/life123" target="_blank" style="font-size:18px">Software REPOSITORY</a>
</p>


<br><br>

<img src="images/Life123-architecture.png" width="40%">


<p style="margin-top:55px">
<i>The following libraries (python classes) are being used:</i>
</p>



<h1 style="color:brown">CORE CLASSES (Simulations)</h1>


<h3>BioSim1D</h3>
<pre>
1D simulations of diffusion and reactions,
including passive transport across membranes.
</pre>
<div class="resources">
    <a href="docs/bio_sim_1D.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/bio_sim_1d.py" target="_blank">Source code</a>
</div>


<br>
<h3>BioSim2D</h3>
<pre>
2D simulations of diffusion and reactions.
Early implementation of membranes.
</pre>
<div class="resources">
    <a href="docs/bio_sim_2D.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/bio_sim_2d.py" target="_blank">Source code</a>
</div>


<br>
<h3>BioSim3</h3>
<pre>
3D simulations of diffusion and reactions (early implementation)
</pre>
<div class="resources">
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/bio_sim_3d.py" target="_blank">Source code</a>
</div>


<br>
<h3 style="color:gray">ChemData</h3>
<pre style="color:gray">
THIS CLASS HAS BEEN OBSOLETED BY "SpeciesRegistry" and "Species", below.

The parent classes "ChemCore" and "Diffusion" have similarly been obsoleted.  The other parent class, "Macromolecules" is now separate.

<a href="docs/chem_data.htm">OLD Reference Guide</a>
</pre>



<h3>SpeciesRegistry and Species</h3>
<pre>
    These classes replace the now-obsolete class "ChemData"

    "Species" is adata class.  "SpeciesRegistry" manages all species, as well as any diffusion data.  

    The class "Macromolecules" (early implementation) is also hosted in the same file.

    USAGE EXAMPLE:
        my_species = Species(
            id="metK",
            categories=["protein", "enzyme"],
            molecular_weight=43000,
            ec_number="2.5.1.6",
            metadata={"compartment": "cytosol"}
        )
</pre>
<div class="resources">
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/species_registry.py" target="_blank">Source code</a>
</div>


<!--
<div class="hello-world">
<img src="/images/graphics/hello_world_128_14729180.png" style="float: left; margin-right: 5px">
<h2>Minimalist example</h2>
<div style="clear: both"></div>
<pre style="">
    from life123 import ChemData

    chem_data = ChemData(names=["Name 1", "Name 2"],
                         labels=["L1", "L2"],
                         diffusion_rates=[10, 20],
                         plot_colors=["red", "blue"])   # Object of chemical data

    chem_data.get_diffusion_rate(chem_label="L2")       # Will return 20
</pre>
We instantiated an object to store various information about all the chemical species in our system.<br> 
This object is now ready to be passed to various other modules.
</div>

<div class="resources">
    <a href="docs/chem_data.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/chem_data.py" target="_blank">Source code</a>
</div>
-->




<br>
<h3>Numerical</h3>
<pre>
Assorted, general numerical methods
</pre>
<div class="resources">
    <a href="docs/numerical.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/numerical.py" target="_blank">Source code</a>
</div>



<br>
<h3>RandomReactionNetwork</h3>
<pre>
Generate and manage random networks of reactions that are thermodynamically possible,
and biologically plausible.
</pre>
<div class="resources">
    <a href="docs/random_reaction_network.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/random_reactions.py" target="_blank">Source code</a>
</div>





<br>
<h3>Reactions - Various Subtypes</h3>
<pre>
7 classes: 
    ReactionCommon, ReactionOneStep, 
    ReactionUnimolecular, ReactionSynthesis, ReactionDecomposition, 
    ReactionEnzyme, ReactionGeneric 

The objects from those classes are managed by the class ReactionRegistry.
</pre>
<div class="resources">
    <a href="docs/reaction_subtypes.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/reactions.py" target="_blank">Source code</a>
</div>




<br>
<h3>ReactionRegistry</h3>
<pre>
Manage the reaction-specific classes,
such as ReactionUnimolecular, ReactionSynthesis, ReactionDecomposition, ReactionGeneric, ReactionEnzyme, etc.

(this class was formerly called "Reactions")
</pre>
<div class="resources">
    <a href="docs/reaction_registry.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/reactions.py" target="_blank">Source code</a>
</div>



<br>
<h3>ReactionKinetics / VariableTimeSteps</h3>
<pre>
2 classes:

    1) Static methods about reactions kinetics
    2) Methods for managing variable time steps during reactions
</pre>
<div class="resources">
    <a href="docs/reaction_kinetics.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/reaction_kinetics.py" target="_blank">Source code</a>
</div>



<br>
<h3>ThermoDynamics</h3>
<pre>
    Manage the Thermodynamics aspects of reactions:
    changes in Gibbs Free Energy, Enthalpy, Entropy - and how
    they relate to equilibrium constant, at a given temperature.

    This class does NOT get instantiated.

    UNITS internally used (same as the DEFAULT units for the function calls):
        Temperature:    degree K
        Energy:         kJ              <- NOTE the divergence from SI units, for familiarity of convention
        Molar energy:   kJ/mol
        Molar entropy:  Joules/(mol·K)  <- NOTE : Joules, NOT kJ, for the entropy!

    USING ALTERNATE UNITS:
        We're *beginning* to phase in the units.py module.
        Some - but not yet all - functions now accept arguments such as temp=(25, C)

    ENTITIES:
            "K"       (equilibrium constant - from thermodynamic data)
            "delta_H" (change in Enthalpy: Enthalpy of Products - Enthalpy of Reactants)
            "delta_S" (change in Entropy)
            "delta_G" (change in Gibbs Free Energy)

            No correction is made for the temperature dependency of delta_H
</pre>

<div class="hello-world">
<img src="/images/graphics/hello_world_128_14729180.png" style="float: left; margin-right: 5px">
<h2>Minimalist example</h2>
<div style="clear: both"></div>
<pre>
    from life123 import ThermoDynamics

    result = ThermoDynamics.extract_thermodynamic_data(temp=100, delta_H=0.5, delta_S=-3)

    # Will return {'K': 0.38205953171118767, 'delta_H': 0.5, 'delta_S': -3, 'delta_G': 0.8}
    # Note that temp is in degree Kelvin, delta_H and delta_G are in kJ/mol, while delta_S is in Joules/(mol·K)
</pre>
</div>

<div class="resources">
    <a href="docs/thermodynamics.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/thermodynamics.py" target="_blank">Source code</a>
</div>



<br>
<h3>UniformCompartment</h3>
<pre>
Used to simulate the dynamics of reactions (in a single compartment)
</pre>
<div class="resources">
    <a href="docs/uniform_compartment.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/uniform_compartment.py" target="_blank">Source code</a>
</div>




<br><br><br><br>
<h1 style="color:brown">VISUALIZATION LIBRARIES</h1>


<h3>Colors</h3>
<pre>
For color-related matters
</pre>
<div class="resources">
    <a href="docs/colors.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/visualization/colors.py" target="_blank">Source code</a>
</div>


<br>
<h3>PlotlyHelper</h3>
<pre>
To assist in the use of the plotly library
</pre>
<div class="resources">
    <a href="docs/plotly_helper.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/visualization/plotly_helper.py" target="_blank">Source code</a>
</div>


<br>
<h3>PyGraphVisual</h3>
<pre>
Facilitate data preparation for graph visualization using the Cytoscape.js library.

The development of this library is shared with the sister project <a href="https://brainannex.org" target="_blank">BrainAnnex.org</a>
</pre>
<div class="resources">
    <a href="docs/pygraph_visual.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/visualization/py_graph_visual.py" target="_blank">Source code</a>
</div>




<br><br><br><br>
<h1 style="color:brown">LOGGING LIBRARIES</h1>

<h3>GraphicLog</h3>
<pre>
To simplify use of HtmlLog and Vue components from within this project
</pre>
<div class="resources">
    <a href="docs/graphic_log.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/visualization/graphic_log.py" target="_blank">Source code</a>
</div>


<h3>HtmlLog</h3>
<pre>
An HTML logger to file, plus optional plain-text printing to standard output
</pre>
<div class="resources">
    <a href="docs/html_log.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/html_log.py" target="_blank">Source code</a>
</div>




<br><br><br><br>
<h1 style="color:brown">LIBRARIES for DATA COLLECTION and DIAGNOSTICS</h1>



<h3>CollectionTabular</h3>
<pre>
A "tabular collection" is a Pandas dataframe
built up from a sequence of "snapshots" of data that's in  the form of a python dictionary
(representing a list of values and their corresponding names),
such as the state of the system or of parts thereof.

Each data "snapshots" is taken at different times,
or results from varying some parameter.

Each snapshot - incl. its parameter values and optional captions -
will constitute a "row" in a tabular format

MAIN DATA STRUCTURE for "tabular" collections:
    A Pandas dataframe
</pre>
<div class="resources">
    <a href="docs/collections.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/collections.py" target="_blank">Source code</a>
</div>


<br>
<h3>CollectionArray</h3>
<pre>
Use this structure if your "snapshots" (data to add to the cumulative collection) are Numpy arrays,
of any dimension - but always retaining that same dimension.

Usually, the snapshots will be dump of the entire system state, or parts thereof, but could be anything.
Typically, each snapshot is taken at a different time (for example, to create a history), but could also
be the result of varying some parameter(s)

DATA STRUCTURE:
    A Numpy array of 1 dimension larger than that of the snapshots

    EXAMPLE: if the snapshots are the 1-d numpy arrays [1., 2., 3.] and [10., 20., 30.]
                    then the internal structure will be the matrix
                    [[1., 2., 3.],
                     [10., 20., 30.]]
</pre>
<div class="resources">
    <a href="docs/collections.htm#CollectionArray">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/collections.py" target="_blank">Source code</a>
</div>


<br>
<h3>Collection</h3>
<pre>
A "Collection" is a list of snapshots of any values that the user wants to preserve,
such as the state of the entire system, or of parts thereof,
either taken at different times,
or resulting from varying some parameter(s)

This class accept data in arbitrary formats

MAIN DATA STRUCTURE:
    A list of triplets.
    Each triplet is of the form (parameter value, caption, snapshot_data)
        1) The "parameter" is typically time, but could be anything.
           (a descriptive meaning of this parameter is stored in the object attribute "parameter_name")
        2) "snapshot_data" can be anything of interest, typically a clone of some data element.
        3) "caption" is just a string with an optional label.

    If the "parameter" is time, it's assumed to be in increasing order

    EXAMPLE:
        [
            (0., DATA_STRUCTURE_1, "Initial state"),
            (8., DATA_STRUCTURE_2, "State immediately after injection of 2nd reagent")
        ]
</pre>
<div class="resources">
    <a href="docs/collections.htm#Collection">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/collections.py" target="_blank">Source code</a>
</div>


<br>
<h3>Diagnostics</h3>
<pre>
For the management of reaction diagnostic data
</pre>
<div class="resources">
    <a href="docs/diagnostics.htm">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/diagnostics.py" target="_blank">Source code</a>
</div>



<br>
<h3>HistoryBinConcentration</h3>
<pre>
For the management of historical data for bin concentrations
</pre>
<div class="resources">
    <a href="docs/history.htm#HistoryBinConcentration">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/history.py" target="_blank">Source code</a>
</div>

<br>
<h3>HistoryReactionRate</h3>
<pre>
For the management of historical reaction-rate data for Uniform Compartments
</pre>
<div class="resources">
    <a href="docs/history.htm#HistoryReactionRate">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/history.py" target="_blank">Source code</a>
</div>

<br>
<h3>HistoryUniformConcentration</h3>
<pre>
For the management of historical concentration data for Uniform Compartments
</pre>
<div class="resources">
    <a href="docs/history.htm#HistoryUniformConcentration">Reference Guide</a><br><br>
    <a href="https://github.com/BrainAnnex/life123/blob/main/life123/history.py" target="_blank">Source code</a>
</div>




<br><br><br><br>

</div> 	<!-- class='page' -->

</body>
</html>