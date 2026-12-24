<!DOCTYPE html>
<html>
<head>
    <title>Reactions</title>
    <link rel="stylesheet" type="text/css" href="common.css">
    <link rel="stylesheet" type="text/css" href="docs/docs.css">

    <script type="text/javascript" async
    src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.1/MathJax.js?config=TeX-AMS_HTML">
    </script>
</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('Reactions');
?>





<div class='main-sidebar-left'>

    <br><a href='#Modules' style='font-weight:bold; font-size:18px'>Modules</a><br>
    <br><a href='#Background' style='font-weight:bold; font-size:18px'>General Background and Terminology : Reactions and Stoichiometry</a><br>
    <br><a href='#Numerical_Methods' style='font-weight:bold; font-size:18px'>Numerical Methods</a><br>
    <br><a href='#Macromolecules' style='font-weight:bold; font-size:18px'>Macromolecules</a><br>
    <br>
</div>    <!-- sidebar-left -->




<div class='scroll-canvas'>



<a name='Modules'></a>
<h2>Modules</h2>

<a href="https://brainannex.github.io/life123/experiments/1D/reaction/reaction_8.log.htm" target="_blank" title="click for interactive version" alt="click for interactive version">
<img src="images/Reactions.png" style="float:right">
</a>


<p><b>Visualization</b></p>
<p>
Reactions are visualized with the open-source library cytoscape.js (example 
of <a href="https://brainannex.github.io/life123/experiments/1D/reaction/reaction_8.log.htm" target="_blank">interactive version</a>; 
more can be found under <a href="/experiments">Experiments</a>.)
</p>



<br>
<p><b>Data Structure</b></p>
<p>
The classes <code>ChemData</code>, <code>ReactionRegistry</code> and 
all the various individual reaction classes (such as <code>ReactionSynthesis</code> or <code>ReactionEnzyme</code>)
store the data about all applicable reactions,
including stoichiometry, reaction rates, reaction orders, thermodynamic data, and macromolecule data.  
They also provide methods to set and view those values.  
</p>

<p>
Specialized knowledge is stored in classes such as <code>ThermoDynamics</code>.
</p>

<p>
Details in the <a href="/guide">Guide</a>.
</p>

<p>
At a later date, graph databases (the foundation of our sister open-source 
project <a href="https://BrainAnnex.org" target="_blank">BrainAnnex.org</a>) will be utilized. 
For now, a simpler in-memory data structure is being used.
</p>



<br>
<p><b>Computations</b></p> 
<p>
For single-compartment reactions, the users generally interact with the methods of the classes 
<code>UniformCompartment</code>.
<br><br>
Specialized support classes include <code>ReactionKinetics</code>, <code>VariableTimeSteps</code>, 
and <code>Numerical</code>.  Details in the <a href="/guide">Guide</a>.
</p>

<p>
Classes dealing with the spatial element, namely <code>BioSim1D</code>, <code>BioSim2D</code> and <code>BioSim3D</code>, create ad-hoc compartments for the reactions 
&ndash; typically (but not necessarily) corresponding to their bins.
</p>



<br><br>






<!------------------------------------------------------------------------------------------------------------------------------------------->
<a name='Background'></a>
<h2>General Background and Terminology : Reactions and Stoichiometry</h2>

<p>
    Recommeded readings: 
    <ul>
        <li><b>KINETICS</b>
        <li>Intro - <a href="https://vallance.chem.ox.ac.uk/pdfs/KineticsLectureNotes.pdf" target="_blank">Reaction Kinetics</a>, by Claire Vallance
        <li>Solid foundational - "Fundamentals of Enzyme Kinetics", by Athel Cornish-Bowden, 4th Edition (2012)
        <li>More advanced/thorough - "Analysis of Enzyme Reaction Kinetics", by F. Xavier Malcata<br><br>
        
        <li><b>THERMODYNAMICS</b>
        
        <li>Solid foundational - "Essential Classical Thermodynamics", by Ulf Gedde (2020)
        <li>More advanced/thorough - "Chemical Kinetics, Stochastic Processes, and Irreversible Thermodynamics", by Moises Santillan (2014)
    </ul>
    <br>
    For an ongoing discussion about books (and links to them), see our <a href="https://github.com/BrainAnnex/life123/discussions/92">blog entry</a
</p>
<br><br>


<h3>Terminology</h3>

<p>Consider a generic chemical reaction such as:</p>

<p>&nbsp;<span class="math-tex" style="font-size:24px">\(\require{\mhchem} \ce{aA +bB &lt;=&gt;[k_F][k_R] cC + dD}\)</span></p>

<p>where <em>A, B, C, D</em> are chemical species, while <em>a, b, c, d</em> are integers (the stoichiometry coefficients.)&nbsp; <em>k<sub>F</sub></em> and <em>k<sub>R</sub> </em>are, respectively, the <em>forward </em>and <em>reverse</em> rate <strong>constants</strong>, as detailed below.&nbsp;</p>

<p><em>A</em> and <em>B</em> are generally referred as the <strong>reactants</strong>, while <em>C</em> and <em>D</em> are the <strong>products of the reaction</strong>.&nbsp; However, to be noted that the reaction goes in both directions at the same time &ndash; 
imagine two adjacent rooms, where some people go from one to the other, while others go in the opposite direction.</p>

<p>As customary, we&#39;ll use square brackets, as in&nbsp; <span class="math-tex">\([A]\)</span> , etc, to indicate the concentrations.&nbsp; Generally, those are functions of time, <span class="math-tex">\([A](t)\)</span> , but we&#39;ll often omit the <span class="math-tex">\((t)\)</span></p>

<p>If the concentrations change with time, the reactants as well as the reaction products must <i>change in lockstep</i> 
 to satisfy the stoichiometry (i.e. maintain the relative balances.)
 </p>


<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><strong>EXAMPLE</strong></div>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px">The initial system contains the following numbers of molecules:<br>
A: 100 , B: 300 , C: 50 ,&nbsp; D: 200<br>
and the reaction is &nbsp; <code>2 A + 4 B &lt;-&gt; 3 C + 2 D</code>&nbsp;&nbsp; (i.e. with coefficients a = 2, b = 4, c = 3, d = 2)</div>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px">Lets say that 2 molecules of A react with 4 molecules of B,
 and as a result they transform into 3 molecules of C and 2 of D.<br>
The net effect will be:<br>
&Delta;A = -2&nbsp; ;&nbsp; &Delta;B = -4&nbsp; ; &Delta;C = 3&nbsp; ;&nbsp; &Delta;D = 2<br><br>
This corresponds to &quot;<b>1 unit of reaction</b>&quot;.&nbsp; A larger reaction could be double, triple, etc, the amounts &ndash; but 
they all need to <i>change in lockstep</i>:<br><br>
<span class="math-tex">\(- \Delta A/a = - \Delta B/b = \Delta C/c = \Delta D/d\)</span><br>
<br>
The flip in the signs indicates that some chemicals are produced while others are consumed.&nbsp; In the
 <i>forward</i> reaction, <em>A</em> and <em>B</em> are consumed, while <em>C</em> and D are produced; in the <i>reverse</i> reaction, it&#39;s the other way &#39;round.
<br><br>
The ratio <span class="math-tex">\(\Delta C/c\)</span> (the concentration of a product that is formed in a unit of time, adjusted for its stoichiometry coefficient) is called <b>reaction rate</b>, also known as <b>reaction velocity</b>.
 
</div>


<br><br>

<b>Switching from Discrete to Continuous</b>

<br>


<p>Upon shifting our attention to large numbers of molecules in a liquid solution, 
one typically starts using real number and concentrations; for example, at time t<sub>0</sub>,&nbsp; [A](t<sub>0</sub>) = 12.425 billion molecules per liter.</p>

<p>Using primes to indicate the time derivatives (i.e. <i>instantaneous</i> rate of change) of the Concentrations functions, and omitting the (t) parts, the above example generalizes to:</p>

<p><span class="math-tex" style="font-size:20px">\(- \ {1 \over a} [A]' = - \ {1 \over b} [B]' = \ {1 \over c} [C]' = \ {1 \over d} [D]' \)</span></p>

<p>
    The expressions with the [A] and [B] concentrations indicate the rate of change of the <i>reactants</i>; 
    the expressions with the [C] and [D] concentrations indicate the rate of change of the <i>reaction products</i>.
    <br><br>
    Again, <span class="math-tex" style="font-size:20px">\( \ {1 \over c} [C]' \)</span> is defined as the <b>reaction rate</b>.
</p>

 


<!------------------------------------------------------------------------------------------------------------------------------------------->



<br><br>

<a name='Numerical_Methods'></a>
<h2>Numerical Methods</h2>
<p>
<b><span style="background-color:#FFFFCC">Don't worry &ndash; Life123 hides the details "under the hood"!  
This section is for those interested in the numerical methods...</span></b>
</p>

<p>
To solve the ordinary differential equations for the chemical reactions, 
as well as for reactions coupled to diffusion or to membrane crossing,
the simple and intuitive <a href='https://en.wikipedia.org/wiki/Euler_method' target="_blank">forward Euler</a> 
method is being used at present.  Grids of variable spacing (for variable time resolution) are also implemented with various heuristics.
</p>

<p>
At a later date, this approach will be complemented by the use of open-source libraries for solving ode's and pde's by various methods, 
and in particular using "implicit" methods for dealing with stiff systems of differential equations.  
Stochastic methods will be consider for low-concentration scenarios, for example involving macromolecule binding.
</p>   
 

<br>
 



<!--------------------------------------------------------------------------->


<h3>Exact Solution of Some Elementary Reactions</h3>

<p>An exact analytical solution is available in some scenarios; in the 
module <a href="/docs/reaction_kinetics.htm">ReactionKinetics</a>, you will find the functions 
<code>exact_advance_unimolecular_irreversible(), exact_advance_unimolecular_reversible(), 
exact_advance_synthesis_irreversible(), exact_advance_synthesis_reversible()</code> (some are being added, and the names 
being changed, as part of the upcoming release "1.0.0rc7")
</p>

<p>
Here, we'll work out one of the simplest example &ndash; the unimolecular reversible reaction:</p>

<p><span class="math-tex" style="font-size:24px">\(\require{\mhchem} \ce{A &lt;=&gt;[k_F][k_R] B}\)</span></p>

<p>We&#39;ll write the concentrations of the reactant A and the product B, as a function of time, as <code>A(t)</code> and <code>B(t)</code>.&nbsp;</p>

<p>From the stochiometry, we can see that for every molecule consumed of A, one molecule of B is produced ‐ and vice versa.&nbsp;&nbsp; Therefore :&nbsp;&nbsp; <code>A(t) + B(t) = TOT</code> , for some constant TOT.&nbsp; That&#39;s equation 1, below.</p>

<p>If the reaction is elementary (occurring in a single step), or can modeled as such, the net rate of production of B is its production rate (which is proportional to the concentration of A and to the forward rate constant k<sub>F</sub>) , minus its consumption rate (i.e reverse reaction, which is proportional to the concentration of B and to the reverse rate constant k<sub>R</sub>).&nbsp; That goes into equation 2.</p>

<p>Finally, we need to specify some initial condition; for example that at time 0, the concentration of A is some value A<sub>0</sub> .&nbsp; That gives us equation 3.</p>

<p><span class="math-tex" style="font-size:22px">\(\begin{cases} &amp; A(t) + B(t) = TOT &amp;&amp; (1) \\ \\ &amp; B\ '(t) = k_F \ A(t) - k_R \ B(t) &amp;&amp; (2) \\ \\ &amp; A(0) = A_0 &amp;&amp; (3) \\ \end{cases}\)</span></p>

<p>&nbsp;</p>

<p>Note that there&#39;s no need to specify an equation for the rate of change <code>A&#39;(t)</code> , because it follows from (2) and (1) :</p>

<p><span class="math-tex" style="font-size:18px">\( A\ '(t) = {d\over dt} A(t) = {d\over dt} [TOT- B(t)] = - B\ '(t) = k_R \ B(t) - k_F \ A(t) \)</span></p>

<p>As expected, A is produced from B based on the reverse rate constant k<sub>R</sub>, and is consumed based on the forward rate constant k<sub>F</sub></p>

<p>Also note that at time t=0 :&nbsp;</p>

<p><span class="math-tex" style="font-size:18px">\(A(0) + B(0) = TOT \quad , i.e. \quad A_0 + B_0 = TOT\)</span>&nbsp; ,&nbsp; where we&#39;re definining B<sub>0</sub> = B(0)</p>

<p>&nbsp;</p>

<p>The system of equations (1) thru (3) has the following exact, analytical solutions for A(t) and B(t) :</p>

<p><span class="math-tex" style="font-size:24px">\(A(t) = [A_0 - {k_R \over k_F+k_R}TOT]\ \color{blue}{e^{-(k_F+k_R)t}} + {kR \over k_F+k_R} TOT\)</span><br>
<br>
<span class="math-tex" style="font-size:24px">\(B(t) = [{k_R \over k_F+k_R}TOT - A_0 ]\ \color{blue}{e^{-(k_F+k_R)t}} + {kF \over k_F+k_R} TOT\)</span></p>

<p>we&#39;re emphasizing in blue the identical exponential part.&nbsp; Everything else is just constants.</p>

<p>Notice that at equilibrium, as t -&gt; &infin; , the exponentials go to zero, and A(t) approaches <code>kR * TOT /(kF + kR)</code> , while B(t) approaches <code>kF * TOT /(kF + kR)</code>.&nbsp; The ratio B(t)/A(t) at equilibrium is&nbsp; <code>kF /kR</code> , which is the reaction&#39;s equilibrium constant, as expected.</p>

<p>&nbsp;</p>

<p>The above equations may be explored in Mathematica with:</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>A[t_] = (A0 - (kR TOT) / (kF + kR)) Exp[-(kF + kR) t] + kR TOT / (kF + kR)</tt><br>
<tt>B[t_] = ((kR TOT) / (kF + kR) - A0) Exp[-(kF + kR) t] + kF TOT / (kF + kR)</tt></div>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>Simplify[A[t] + B[t]]</tt><br>
<span style="color:#808080"><em>produces:&nbsp; TOT&nbsp;&nbsp;&nbsp; (satisfying equation 1)</em></span></div>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>Simplify[D[B[t], t] - kF * A[t] + kR * B[t]]</tt><br>
<span style="color:#808080"><em>produces: 0&nbsp;&nbsp; (satisfying equation 2)</em></span></div>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>A[0]</tt><br>
<span style="color:#808080"><em>produces: A0&nbsp;&nbsp;&nbsp; (satisfying equation 3)</em></span></div>

<p>Note that the system of equations (1) thru (3)&nbsp; may be solved symbolically in Mathematica with:</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>DSolve[{A[t] + B[t] == TOT,<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; D[B[t], t] == kF A[t] - kR B[t],<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; A[0] == A0},<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {A[t], B[t]},<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; t]</tt></div>

<p>(with some algebraic rearranging, the answers given by Mathematica can be shown to be equivalent to the more concise form we gave above.)</p>


<br>
<!--------------------------------------------------------------------------->
<div>

</div>




<br>
<!------------------------------------------------------------------------------------------------------------------------------------------->

<div>

<h3>Numerical Instability</h3>

<p>Numerical instability is a bane of solving ODE&#39;s! One advantage of dealing with variables that represent chemical concentrations, is that they must be always be non-negative. This constraint can be utilized to help detect instability: chemical concentrations assuming negative values may be used as an <em>instability warning</em> - not enough to catch all instances of instability, but helpful nonetheless.</p>

<p><strong>3 scenarios</strong> may be distinguished.&nbsp; Illustrative examples are shown; &quot;Delta_1&quot; and &quot;Delta_2&quot; 
are the changes to the concentration of a particular chemical, arising, respectively, from two separate reactions.</p>

<table border="1" cellpadding="1" cellspacing="1" style="height:293px; width:901px">
	<thead>
		<tr>
			<th scope="row" style="width: 98px;">&nbsp;</th>
			<th scope="col" style="width: 334px;">Description</th>
			<th scope="col" style="width: 77px;">
			<p>Initial conc.</p>

			<p>(of some chemical)</p>
			</th>
			<th scope="col" style="width: 69px;">Delta_1 (caused by reaction 1)</th>
			<th scope="col" style="width: 78px;">Delta_2 (caused by reaction 2)</th>
			<th scope="col" style="width: 31px;">Final conc.</th>
			<th scope="col" style="width: 210px;">Notes</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<th scope="row" style="width: 98px;">scenario 1</th>
			<td style="width:334px">A reaction causes a dip (of any chemical concentration) into the negative, and the combined other reactions fail to remedy it</td>
			<td style="width: 77px;">20</td>
			<td style="width: 69px;">-30</td>
			<td style="width: 78px;">+5</td>
			<td style="width: 31px;">-5</td>
			<td style="width: 210px;">&nbsp;</td>
		</tr>
		<tr>
			<th scope="row" style="width: 98px;">scenario 2</th>
			<td style="width:334px">A reaction causes a dip into the negative, and the combined other reactions counterbalance it enough to remedy it (return to positive)</td>
			<td style="width: 77px;">20</td>
			<td style="width: 69px;">-30</td>
			<td style="width: 78px;">+30</td>
			<td style="width: 31px;">20</td>
			<td style="width: 210px;">though &quot;counterbalanced&quot;, this is still regarded as a sign of numerical instability</td>
		</tr>
		<tr>
			<th scope="row" style="width: 98px;">scenario 3</th>
			<td style="width:334px">Scenario 3 : No single reaction causes any negative concentration, but - combined - they do</td>
			<td style="width: 77px;">20</td>
			<td style="width: 69px;">-15</td>
			<td style="width: 78px;">-15</td>
			<td style="width: 31px;">-10</td>
			<td style="width: 210px;">&nbsp;</td>
		</tr>
	</tbody>
</table>

<p>&nbsp;</p>
</div>

<img src='images/negative_concentrations_1.png' width=500 title='Release Beta 24' alt='Release Beta 24' style="margin-right:10px; float: left">


<div style="">
<p><strong>Detection and Automated Correction of Some Instability</strong></p>

<p>At present, Life123 uses negative concentrations, plus multiple heuristics, as a proxy for numerical instability.&nbsp; 
This appears to catch &quot;the worst offenders&quot;, but not all cases, of instability.</p>

<p>Whenever an individual reaction - or group of reactions - causes any chemical concentration to go negative (under any of the 3 scenarios above), 
a python exception of custom type <code>ExcessiveTimeStep</code> (defined in class <code>ReactionDynamics</code>) is raised.</p>

<p>That exception gets caught in the method <code>ReactionDynamics.reaction_step_orchestrator()</code> - which results in the following:</p>


<ol style="display: inline-block">
	<li>the (partial) execution of the last step gets discarded</li>
	<li>the step size gets reduced by a given amount (which the user may modify)</li>
	<li>the run (simulation of reactions) automatically resumes from the previous time</li>
</ol>



<br>

<p>The detection and automatic correction of negative concentration values is showcased in the experiment
<a href="http://155.248.202.124:8080/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/archived/negative_concentrations_1.ipynb" target="_blank">negative_concentrations_1</a>
</p>
 
</div>


<div  style='clear:left'>
</div>




<!------------------------------------------------------------------------------------------------------------------------------------------->

<br><br>




<a name='Macromolecules'></a>
<h2>Macromolecules</h2>

<p>
Version Beta 28 introduced early initial support for macromolecules.
</p>

<p>
Occupancy of binding sites on a macromolecule, as a function of Ligand Concentration, can now be modeled. 
(For example, Transcription Factors binding to DNA.)<br><br><i>Example:</i>
</p>
<img src='images/promos/macromolecules_1.png'>

 
<p>
In upcoming versions, the fractional occupancy values will regulate the rates of reactions catalyzed by the macromolecules...
</p>

<p>
Examples of usage may be found under <a href="/experiments">Experiments</a> (in the "Single-compartment Reactions" section.)
</p>





<br><br>







</div> 	<!-- class='scroll-canvas' -->

</body>
</html>