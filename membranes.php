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

menu('Membranes');
?>



<div class='page'>

<h2>Membranes</h2>
<p><a href="https://github.com/BrainAnnex/life123/discussions/27" target="_blank">Discussion Thread</a></p>

<img src="images/Lipid_Bilayer_With_Various_Components.jpg">
(<a href="https://en.wikipedia.org/wiki/Biological_membrane" target="_blank">image source</a>)

<p>
The modeling of <b>biological membranes</b> has been a high priority of Life123 since its inception... and their early implementation
began with the Beta 12 release.  The recent Beta 13 rolled out a full implementation of the data structure in 1D, 
designed to be biologically relevant and extendable to 2D and 3D, plus functions for data management, visualization and reactions.<br>
Diffusion across membranes (passive transport) is expected to be implemented in Beta 14.
</p>

<p>
Many of the existing functions to read/modify bin concentrations, have been extended to make allowance for the possible presence of membranes in some bins.<br>
Early visualization functions are included in Beta 13... while full <i>plotly</i> visualization is expected to start in Beta 14.
</p>

<p>
One guiding criterion to model membranes is the great disparity between the <b>puny thickness</b> of biological membranes (around 4-5 nm) 
vs. the overwhelmingly larger size of cells (diameters around 0.1 to 5 &micro;m for prokaryotes and some 10-100 &micro;m for eukaryotes.)
<br>
We're talking about ratios (of membrane thickness to cell diameter) of some 1:20 to 1:25,000!
<br>
A handy source of typical biological values can be found on <a href="http://book.bionumbers.org/what-is-the-thickness-of-the-cell-membrane/" target="_blank">this site.</a>
</p>

<p>
The initial modeling of membranes in Life123 will <i>tentatively</i> be as follows:

<ul>

<li>"Membranes", as a term used in Life123, refers to the entire lipid bilayer, and any molecules embedded in it

<li>In keeping with Life123's guiding principles, no attempt will be made to attain detailed modeling of the biophysics of the membranes;
rather, the goal is for a light/relatively minimalist model that still gives adequate guidance on the evolution of the dynamical system (diffusion, reactions,
mechanical effects, etc.)

<li>Membranes are much thinner than bins. In the (rather) unlikely event that the spacial resolution of the bins is so fine as being thinner than membranes,
spacial resolution is meant to be adjustable in Life123 &ndash; and it will be made large enough around membranes

<li>At most 1 membrane per bin.  In the event of 2 membranes in close proximity, the spacial resolution of the bins can simply be improved, 
as to keep them in separate bins.

<li>If multiple membranes find themselves in the same bin, they are consired to be <i>fused</i>.

<li>Every chemical species will have a special "diffusion rate" (absorption and desorption thru membranes), to model passive transport &ndash; and, for now,
the same for all membranes

<li>Active transport by means of reactions with trans-membrane molecules will be modeled in later iterations, probably starting with the modeling
of macro-molecules (with multiple binding sites) around Beta 15.

<li>Membranes divide cells in exactly 2 (generally unequal) parts, referred to as "Cis-side" and "Trans-side" of the membrane.  This will hold in both 1D, 2D and 3D.
The terms "cis" and "trans" refer to the relative position with respect to the coordinate origin of the system.<br>
(For historical reasons, in the software, "Cis" is sometimes referred to as "the regular side", while "trans" as "the other side" or "B side".)

<li>The relative sizes of the "cis" and "trans" sides are recorded, and are used to estimate distances for "diffusion" processes across membranes.

<li>In 1-D, the membranes are assumed not to touch any edge; in 2-D, they touch exactly 2 edges; in 3-D, they touch 3 or 4 faces.

<li>At present, the membranes are in fixed positions and don't vary with time; future iterations will probably simulate drift, invagination, fusion, etc.

<li>"Compartments" are not actively modeled, at least for now.  Compartments are taken to be an <i>emergent property</i> of regions sorrounded by membranes (or 
"sandwiched" by them, in the case of 1-D)

</ul>
<img src="images/Membranes1D.png"><br>
<img src="images/Membranes2D.png">
</p>

<h3>
Details of the data structure
</h3>

<p>
In 1-D, in the absence of membranes, the concentrations of each of the chemical species in each of the bins is a 2-dimensional NumPy array (matrix) of floating-point numbers, 
of dimensions (<code>n_species</code> x <code>n_bins</code>).  That's stored in the <code>BioSim1D</code> class variable <code>system</code>.
</p>

<p>
At least for now, starting with the Beta 13 release, that same matrix is used for the concentrations values in membrane-free bins, as well as for the "cis" sides
of bins with membranes.<br> 
The "trans" sides use their own  2-dimensional NumPy array, currently named <code>system_B</code>; that will generally be a <i>sparse</i> matrix.<br> 
This early implementation is tentative and subject to change.  However, the API will largely or entirely protect higher-level code, as well as the end user, from
the underlying data structure details.
</p>

</div> 	<!-- class='page' -->

</body>
</html>