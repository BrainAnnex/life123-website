<!DOCTYPE html>

<html>

<head>

<title>Diffusion - Life123</title>

<link rel="stylesheet" type="text/css" href="common.css">

<script type="text/javascript" async
  src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.1/MathJax.js?config=TeX-AMS_HTML">
</script>

</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('Diffusion');
?>
 


<div class='page'>

<p style="font-size:18px"><a href="https://github.com/BrainAnnex/life123/discussions" target="_blank">Additional Discussions</a></p>
<br>


<div>
<p>In <strong>1-D</strong>, the concentration C of <em>a particular chemical species</em> can be expressed as a function of 2 variables, the linear position and the time:</p>

<p style="text-align:center">&nbsp;<span class="math-tex" style="font-size:20px">\(C(x, t)\)</span></p>
</div>

<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

<h2>The Software</h2>

<div>
<p>The method&nbsp; <tt><strong>BioSim1D.diffuse_step</strong>(time_step)</tt> 
performs a single diffusion step, for a single chemical species.</p>
<p>The position is discretized over <tt>n_bins</tt> points</p>
<p><a href="https://github.com/BrainAnnex/life123/blob/main/life_1D/bio_sim_1d.py" target="_blank">Repository file</a>.</p>
</div>



<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

<div id='diffusion_eqn'>
<h2>The diffusion equation</h2>

<p>The rate of change with time of the concentration function is given by:</p>

<p style="text-align:center"><span class="math-tex" style="font-size:20px">\({\partial \over \partial t} C(x, t) = D {\partial^2 \over \partial x^2} C(x,t)\)</span></p>

<p>provided that the <strong>Diffusion coefficient D</strong> is a constant.&nbsp; That&#39;s often assumed, but not always the case; for example, an argument can be made that it has <em>some dependency on the concentration</em> (see for example this <a href="https://iopscience.iop.org/article/10.1088/0031-8949/70/2-3/008" target="_blank">paper</a>.)&nbsp; 
In a later phase, we&#39;ll explore modeling variations in the diffusion coefficient, but for now we&#39;ll assume it to be constant.
</p>


<p><strong>Plain-English intuition:</strong></p>

<p>If the concentration is the same everywhere in space, then the right-hand side becomes zero... and there&#39;s no change in time: the system has equilibrated.</p>

<p>If the concentration has a constant gradient throughout space (imagine the slope of a sand dune), then the first derivative (rate of change) with respect to position is constant... and therefore the second derivative (change of the change) is zero.&nbsp; Again, no change in time.&nbsp; Imagine the sand dune in equilibrium: at points on the dune, sand falls in from above - and falls out to below at the same rate.&nbsp; (At the boundaries, special intervention must be applied - such as constant infusion at the high end and constant drain at the low end.)</p>

<p>So, all said and done, the equation says that rate of change with time depends on how changeable the gradient throughout space is.</p>

</div>


<div class='sidenote'>
<img src='images/life preserver_150.jpg' style="float:left; padding-right:5px" title="The '3Blue1Brown' YouTube channel to the rescue!">
Want to follow the math, but not feeling in your element? 
Check out these
<b>brilliant short videos</b>, with clear explanations and immensely helpful animations: a YouTube channel 
with 4 million subscribers, well deserved!<br>
<a href='https://www.youtube.com/watch?v=ly4S0oi3Yz8' target="_blank">&ldquo;But what is a partial differential equation?&rdquo;</a><br>
<a href='https://www.youtube.com/watch?v=ToIXSwZ1pJU' target="_blank">&ldquo;Solving the heat equation&rdquo;</a> &nbsp; (note: same form as the diffusion equation)<br>
</div>


<div id='boundary'>
<h3>Boundary Conditions</h3>

<p>We&#39;ll use the following 2 <strong>boundary conditions</strong>:</p>

<p>&nbsp;</p>

<p>1.&nbsp; We specify the initial concentrations at each position, at time 0 (essentially, an &quot;initial condition&quot;):</p>

<p style="margin-left:35px"><span class="math-tex" style="font-size:16px">\(C(x_i, 0) = C_0(x_i)\)</span></p>

<p>&nbsp;</p>

<p>2. No diffusion (flux) at the end bins, into the outside.&nbsp; The container is considered &quot;sealed.&quot;&nbsp; A class variable&nbsp;&nbsp; <code>BioSim1D.sealed</code>&nbsp; is by default True, with the expectation that later similations will explore scenarios where the container is not sealed.&nbsp; In the hypothetical space outside the boundary of the system, the concentrations remain fixed to the value of the edge bin.</p>

<p>If&nbsp; x<sub>L</sub> and x<sub>R</sub> are, respectively, the leftmost and righmost coordinates of our system, we&#39;ll require:</p>

<p><br>
&nbsp; &nbsp; &nbsp; <span class="math-tex" style="font-size:16px">\(C(x, t) = C(x_L, t)\)</span> for any x &lt; x<sub>L</sub> and any t<br>
and</p>

<p>&nbsp; &nbsp; &nbsp; <span class="math-tex" style="font-size:16px">\(C(x, t) = C(x_R, t)\)</span>&nbsp; for any x &gt; x<sub>R</sub> and any t</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px">An alternate second boundary condition that we might explore later on, is to specify a specific fixed concentration (possibly, slowly varying in time) outside of our system; i.e. imagine it &quot;immersed in a bath&quot; of fixed concentration.&nbsp; The Diffusion coefficient for flux into/out of the &quot;container&quot; might be different than the value in the bulk medium; i.e. semi-permeable membranes at the boundary.</div>

</div>





<div id='discretize'>
<h3>Discretize</h3>

<p>We&#39;ll discretize C(x, t) as&nbsp; <span class="math-tex" style="font-size:16px">\(C(x_i, t_\mu)\)</span>&nbsp; , where x<sub>i </sub>and t<sub>&mu;</sub> are discrete values for position and time, respectively.</p>

<p>The current simulation, as done by the class <span style="color:#000000"><strong>BioSim1D</strong>, makes use of a set of <strong>&quot;bins&quot;</strong> (discrete x-positions), numbered in the range from 0 to (</span><code>n_bins</code>-1), inclusive.</p>

<p>We use the term &quot;bin&quot; rather than &quot;cell&quot; to avoid confusion with modeling of biological cells.</p>

<p>And we&#39;re using a Greek letter as an index to discrete time, to avoid confusion with the spacial index.&nbsp; 
As a mnemonic, t<sub>&mu;&nbsp; </sub>, &quot;<span class="code_emphasis"><strong>t</strong></span> sub <span class="code_emphasis"><strong>m</strong></span>u&quot; spells &quot;time&quot;.</p>

</div>











<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

<h2>The Math</h2>


<div id="math">

<div style="background:#eeeeee;border:1px solid #cccccc;padding:5px 10px;">IMPORTANT: the following is for general background.&nbsp; Life123 will soon switch to existing libraries that also handle variable meshes (bin sizes.)</div>

<p>The following is the basis for the computations in the method <tt><span style="color:#000000"><strong>BioSim1D</strong></span><strong>.<span style="color:#000000">diffuse_step</span></strong></tt>&nbsp;</p>

<p>&nbsp;</p>

<p>The most straightforward approach is to use <a href="https://en.wikipedia.org/wiki/Finite_difference#Multivariate_finite_differences" target="_blank">multivariate finite differences</a> to approximate the partial derivatives.</p>

<p>In the 1-D diffusion equation, we&#39;ll use the <a href="https://en.wikipedia.org/wiki/Finite_difference#Basic_types" target="_blank"><em>forward </em>difference</a> to approximate the time derivative, and the <em>central </em>difference to approximate the 2<sup>nd</sup> spacial derivative (this approach is known as the <em>&quot;3+1 stencil&quot;</em> or <em>&quot;Explicit Forward-Time Centered Space&quot;</em>):</p>

<p><span class="math-tex" style="font-size:20px">\({\partial \over \partial t} C(x, t) \approx { C(x \ ,\ t + \Delta t) - C(x \ , \ t ) \over {\Delta t} }\)</span></p>

<p>and</p>

<p><span class="math-tex" style="font-size:20px">\({\partial^2 \over \partial x^2} C(x,t) \approx {C(x+\Delta x\ , \ t) - 2 \ C(x,\ t) + C(x-\Delta x\ ,\ t) \over (\Delta x)^2}\)</span></p>

<p>&nbsp;</p>

<p>Substituting the above in the 1-D diffusion equation&nbsp; <span class="math-tex" style="font-size:16px">\({\partial \over \partial t} C(x, t) = D {\partial^2 \over \partial x^2} C(x,t)\)</span>&nbsp; , and switching to discretized values:</p>

<p>&nbsp;</p>

<p><span class="math-tex" style="font-size:20px">\({ C(x_i \ ,\ t_{\mu+1}) - C(x_i \ , \ t_\mu ) \over {\Delta t} } = D [ {C(x_{i+1} , \ t_\mu) - 2 \ C(x_i,\ t_\mu) + C(x_{i-1} ,\ t_\mu) \over (\Delta x)^2}]\)</span></p>

<p>i.e.</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><span class="math-tex" style="font-size:24px">\(\begin{align} C(x_i \ ,\ t_{\mu+1}) =\ &amp;C(x_i \ , \ t_\mu ) \\ &amp;+ D \ {\Delta t \over (\Delta x)^2 } \ [ C(x_{i+1} , \ t_\mu) - 2 \ C(x_i,\ t_\mu) + C(x_{i-1} ,\ t_\mu)] \end{align}\)</span></div>

<p>&nbsp;</p>

<p>Given the knowledge of the values of the concentration <strong>C</strong> at time t<sub>&mu;</sub> , at the 3 positions x<sub>i-1</sub> , x<sub>i</sub> and x<sub>i+1</sub> , the above equation lets us compute the value of C at the next time step t<sub>&mu;+1</sub> , at the position x<sub>i</sub></p>

<p><strong>The Software:</strong> the above equation is implemented in the <code>diffuse_step_single_species</code> method of the class BioSim1D.&nbsp; 
<a href="https://github.com/BrainAnnex/life123/blob/main/life_1D/bio_sim_1d.py" target="_blank">Reposity file</a>.&nbsp; 
(Future releases will explore more efficient implementations, including parallelized computations.)</p>

<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

<div class='sidenote'>

<img src='images/life preserver_150.jpg' style="float:left; padding-right:5px" title="The Intuition Behind">

<p><strong>The Intuition Behind the Equation : advance 1 step in time</strong></p>

<p>For any given bin, the above equation permits the computation of the concentration of a particular chemical species at time t<sub>&mu;+1</sub> if we know it at time&nbsp; t<sub>&mu;</sub></p>

<p>The new concentration is the old value, plus <em>a corrective term</em> (the one starting with D)</p>

<p>Why does the concentration change?&nbsp; Well, because of an influx in or out from the neighboring bins (x<sub>i-1</sub> to the left and x<sub>i+1</sub> to the right).</p>

<p>The part in square brackets can be regard as the sum of 2 terms; in simplified notation:&nbsp; [C(right) - C]&nbsp; + [C(left) - C]&nbsp;&nbsp;&nbsp; The 1st one is the influx from the right, while the 2nd one is the influx from the left.&nbsp; That&#39;s where the -2C arises from.&nbsp; The &quot;influxes&quot; depend on the concentration imbalance, and of course may be negative if the original bin has higher concentrations that its neighbors.</p>

<p>If you imagine the concentration values as money, the middle bin receives (possibly negative) deposits from its left and right neighbors; adding those up will give the new &quot;bank balance.&quot;</p>

<p>The D factor is the Diffusion rate; the higher, the more change per unit time.</p>

<p>Likewise, if &Delta;t is larger, i.e. we consider a longer time span, more change will occur.</p>

<p>The (&Delta;x)<sup>2</sup> in the denominator may be the least intuitive part...&nbsp; What happens if the bins get smaller, i.e. a smaller &Delta;x ?&nbsp; That means they&#39;re packed more closely. &nbsp; For starters, the concentration gradient become steeper (more change per unit distance.)&nbsp; On top of that, the diffusing molecules have less distance to travel to spread across to the next bin.&nbsp; Hence, the more rapid change - on both counts - of the concentration values.&nbsp; Close-by regions simply mix up much better!</p>


</div>

<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->




<div>
<p><strong>Boundary conditions:</strong></p>

<p>All the concentration values at t=0 are assumed known: that&#39;s our initial setup.&nbsp; From that, we can compute the values at all later times, step by step.</p>

<p>But what do we do when i=0 or i=MAX<sub>i</sub> , i.e. when we&#39;re at the edges of the system, and there is no x<sub>i-1</sub> nor x<sub>i+1</sub> ?</p>

<p>Conceptually, we can imagine an extra bin to the left of the leftmost bin, with the <em>same </em>concentration; and, likewise, an extra bin to the right of the righmost one, again with the same concentration.&nbsp; Because of the identical concentrations, there&#39;s be no flux of the chemical.&nbsp; That is, nothing &quot;leaking&quot; in or out of the container, as specified by our 2nd boundary condition.</p>

<p>Therefore, when <strong>i=0</strong>, the term &nbsp;<span class="math-tex" style="font-size:16px">\([ C(x_{i+1} , \ t_\mu) - 2 \ C(x_i,\ t_\mu) + C(x_{i-1} ,\ t_\mu)]\)</span>&nbsp; becomes <span class="math-tex" style="font-size:16px">\([ C(x_1 , \ t_\mu) - 2 \ C(x_0,\ t_\mu) + C(x_0 ,\ t_\mu)]\)</span> , i.e. <span class="math-tex" style="font-size:16px">\([ C(x_1 , \ t_\mu) - \ C(x_0,\ t_\mu) ]\)</span></p>

<p>Similarly, when <strong>i=MAX<sub>i</sub></strong>, the term &nbsp;<span class="math-tex" style="font-size:16px">\([ C(x_{i+1} , \ t_\mu) - 2 \ C(x_i,\ t_\mu) + C(x_{i-1} ,\ t_\mu)]\)</span>&nbsp; becomes <span class="math-tex" style="font-size:16px">\([ C(x_{MAXi} , \ t_\mu) - 2 \ C(x_{MAXi},\ t_\mu) + C(x_{{MAXi}-1} ,\ t_\mu) ]\)</span> , i.e. <span class="math-tex" style="font-size:16px">\([ - \ C(x_{MAXi},\ t_\mu) + C(x_{{MAXi}-1} ,\ t_\mu) ]\)</span></p>

</div>



<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->


<br>
<div>
<p><strong>Stability:</strong></p>

<p>The above approach can lead to instability in the computed results if &Delta;t is too large relative to &Delta;x.&nbsp; The <em>Von Neumann stability analysis</em> shows possible instability when:</p>

<p><span class="math-tex" style="font-size:16px">\(\Delta t &gt; {(\Delta x)^2 \over 2 D}\)</span></p>

<p>For reasons discussed in the experiment <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/1D/diffusion/overly_large_single_timesteps.ipynb" target="_blank">1D/diffusion/overly_large_single_timestep</a>, we&#39;ll be using a slightly more strict ceiling on the value of &Delta;t.</p>
</div>


<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->


<br><br>


<div>
<h2>Diffusion in 2-D</h2>

<p>In <strong>multiple dimentions</strong>, the concentration C of <em>a particular chemical species</em> can be expressed as a function of 2 variables; but, this time, the linear position of the 1-dimensional case gets replaced with the position vector <strong>r</strong> :</p>

<p style="text-align:center">&nbsp;<span class="math-tex" style="font-size:20px">\(C(\mathbf{r} , t)\)</span></p>

<p>In 2-D, <strong>r</strong> = (x, y).</p>

<p>The value of the function C is a scalar (a single number), just like in 1-D.&nbsp; To keep in mind that, as usual, C is for <em>a particular chemical species</em>.&nbsp; So, there&#39;s really a family of functions C<sub>i</sub> , for each of the chemical species.&nbsp; We&#39;re just considering one of them.</p>

<p>The rate of change with time of the concentration function is given by:</p>

<p style="text-align:center"><span class="math-tex" style="font-size:20px">\({\partial \over \partial t} C(\mathbf{r}, t) = D \ \nabla ^2C(\mathbf{r},t)\)</span></p>

<p>again, assuming for now that the <strong>Diffusion coefficient D</strong> is a constant.&nbsp; &nabla;<sup>2</sup> is the Laplace operator.</p>

<p>In 2-D, using a less terse notation:</p>

<p style="text-align:center"><span class="math-tex" style="font-size:22px">\({\partial \over \partial t} C(\mathbf{r}, t) = D [ {\partial^2 \over \partial x^2}(\mathbf{r},t) + {\partial^2 \over \partial y^2}(\mathbf{r},t) ]\)</span></p>

<p>Note that the right-hand side, just like the left-hand side, is a scalar function of x, y and t; for any given values of x, y and t, it will evaluate to a number.</p>
</div>


<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->


<div>
<h3>Discretize</h3>

<p>We&#39;ll discretize C(<strong>r</strong>, t) as&nbsp; <span class="math-tex" style="font-size:16px">\(C(x_i, y_j, t_\mu)\)</span>&nbsp; , where x<sub>i </sub>, y<sub>j </sub>and t<sub>&mu;</sub> are discrete values for position and time.</p>

<p>The current simulation, handled by the class <span style="color:#000000"><strong>BioSim2D</strong>, makes use of a set of <strong>&quot;bins&quot;</strong> (discrete x-positions and y-positions), numbered in the range from 0 to (</span><code>n_bins_x</code> - 1) and <span style="color:#000000">(</span><code>n_bins_y</code> - 1), inclusive.</p>

<p>We use the term &quot;bin&quot; rather than &quot;cell&quot; to avoid confusion with modeling of biological cells.</p>

<p>And we&#39;re using a Greek letter as an index for the discrete time, to avoid confusion with the spacial indices.&nbsp; As a mnemonic, t<sub>&mu;&nbsp; </sub>, &quot;<span class="code_emphasis"><strong>t</strong></span> sub <span class="code_emphasis"><strong>m</strong></span>u&quot; spells &quot;<strong>t</strong>i<strong>m</strong>e&quot;.</p>

</div>



<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->


<div>

<h3>The Math</h3>

<p>The following is the basis for the computations to be released at a later date in an early version of the method <tt><span style="color:#000000"><strong>BioSim2D</strong></span><strong>.<span style="color:#000000">diffuse_step</span></strong></tt>&nbsp;</p>

<p>As mentioned before, Life123 will later move to existing open-source libraries.</p>

<p>&nbsp;</p>

<p>The most straightforward approach is to use <a href="https://en.wikipedia.org/wiki/Finite_difference#Multivariate_finite_differences" target="_blank">multivariate finite differences</a> to approximate the partial derivatives.</p>

<p>In the 2-D diffusion equation, we&#39;ll use the <a href="https://en.wikipedia.org/wiki/Finite_difference#Basic_types" target="_blank"><em>forward </em>difference</a> to approximate the time derivative, and the <em>central </em>difference to approximate the 2<sup>nd</sup> spacial derivatives:</p>

<p>&nbsp;</p>

<p><span class="math-tex" style="font-size:20px">\({\partial \over \partial t} C(x,y, t) \approx { C(x \ , \ y,\ t + \Delta t) - C(x, \ y \ , \ t ) \over {\Delta t} }\)</span></p>

<p>and</p>

<p><span class="math-tex" style="font-size:20px">\({\partial^2 \over \partial x^2} C(x,y, t) \approx {C(x+\Delta x\ , \ y, \ t) - 2 \ C(x,\ y,\ t) + C(x-\Delta x\ ,\ y, \ t) \over (\Delta x)^2}\)</span></p>

<p><span class="math-tex" style="font-size:20px">\({\partial^2 \over \partial y^2} C(x,y, t) \approx {C(x, \ y+\Delta y\ , \ t) - 2 \ C(x, \ y,\ t) + C(x, \ y-\Delta y\ ,\ t) \over (\Delta y)^2}\)</span></p>

<p>&nbsp;</p>

<p>Substituting the above in the 2-D diffusion equation, and switching to discretized values:</p>

<p>&nbsp;</p>

<p><span class="math-tex" style="font-size:20px">\({ C(x_i \ ,\ y_j \ , \ t_{\mu+1}) - \ C(x_i \ \ ,\ y_j \ , \ t_\mu ) \over {\Delta t} } = D \left[ {C(x_{i+1} ,\ y_j \ , \ t_\mu) - 2 \ C(x_i ,\ y_j \ , \ t_\mu) + C(x_{i-1} ,\ y_j \ , \ t_\mu) \over (\Delta x)^2} + {C(\ x_i \ , \ y_{j+1} , \ t_\mu) - 2 \ C(x_i ,\ y_j \ , \ t_\mu) + C( x_i \ , \ y_{j-1} ,\ t_\mu) \over (\Delta y)^2} \right]\)</span></p>

<p>&nbsp;</p>

<p>i.e.</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><span class="math-tex" style="font-size:24px">\(\begin{align} C(x_i \ , \ y_j \ , \ t_{\mu+1}) =\ &amp;C(x_i \ , \ y_j \ , \ t_{\mu}) \\ + D \ \Delta t &amp; \ [ {C(x_{i+1} ,\ y_j \ , \ t_\mu) - 2 \ C(x_i ,\ y_j \ , \ t_\mu) + C(x_{i-1} ,\ y_j \ , \ t_\mu) \over (\Delta x)^2} \\ &amp;+ {C(x_i \ , \ y_{j+1} , \ t_\mu) - 2 \ C(x_i ,\ y_j \ , \ t_\mu) + C( x_i \ , \ y_{j-1} ,\ t_\mu) \over (\Delta y)^2} ] \end{align}\)</span></div>

<p>&nbsp;</p>

<p>If &Delta;x = &Delta;y (which we&#39;ll call &Delta;s, where s stands for &quot;spacial&quot;), the above simplifies to:</p>

<p><span class="math-tex" style="font-size:24px">\(\begin{align} C(x_i \ , \ y_j \ , \ t_{\mu+1}) =\ &amp;C(x_i \ , \ y_j \ , \ t_{\mu}) \\ 
+ D { \ \Delta t  \over (\Delta s)^2  } &amp; \ 

[ C(x_{i+1} ,\ y_j \ , \ t_\mu)  + C(x_{i-1} ,\ y_j \ , \ t_\mu) 

\\ &amp;+ C(x_i \ , \ y_{j+1} , \ t_\mu)  + C( x_i \ , \ y_{j-1} ,\ t_\mu)  - 4 \ C(x_i ,\ y_j \ , \ t_\mu)   ] \end{align}\)</span></p>

<p>&nbsp;</p>

<p>Given the knowledge of the values of the concentration <strong>C</strong> at time t<sub>&mu;</sub> , at the positions (x<sub>i</sub>, y<sub>j</sub>) , (x<sub>i-1</sub>, y<sub>j</sub>) , (x<sub>i+1</sub>, y<sub>j</sub>), (x<sub>i</sub>, y<sub>j-1</sub>), (x<sub>i</sub>, y<sub>j+1</sub>) , the above equation lets us compute the value of C at the next time step t<sub>&mu;+1</sub> , at the position (x<sub>i</sub> , y<sub>j</sub>)</p>

<p>Note: the above is a <strong>coarse approximation</strong> that weighs in the concentration at (x<sub>i</sub>, y<sub>j</sub>), and at its neighbors to the left, right, top and bottom - but not at any diagonal positions.&nbsp; This is called a <strong>5-point stencil</strong>.</p>

<p>&nbsp;</p>

<p><strong>The Software:</strong> the above equation is implemented in the <code>diffuse_step_single_species</code> method of the class <code>BioSim2D</code>.&nbsp;&nbsp; (Future releases will explore more accurate and efficient implementations; in particular, switching to existing open-source libraries.)</p>
</div>



<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->



<div>

<h3>Better Approximations</h3>

<p>The last formula, inside the large square brackets, combines 5 terms:&nbsp; -<strong>4</strong> times the concentration at the point of interest (x<sub>i</sub>, y<sub>i</sub>), plus the concentrations of its neighbors to the left, right, top and bottom.</p>

<p>That can be expressed more concisely as a convolution with the matrix:</p>

<p><span class="math-tex" style="font-size:20px">\(\mathbf{L}_{xy}^2 = \begin{pmatrix} 0 &amp; 1 &amp; 0 \\ 1 &amp; -4 &amp; 1 \\ 0 &amp; 1&amp; 0 \end{pmatrix}\)</span></p>

<p>where <strong>L</strong> stands for the Discrete Laplacian.&nbsp;</p>

<p>The above notation makes is easier to see the <strong>5-point stencil</strong>.</p>

</div>


<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

<img src="images/5 vs 9-point stencils.png">

<div>

<p>We&#39;re assuming for now that &Delta;x = &Delta;y, and we&#39;re calling that quantity &Delta;s.</p>

<p>A finer approximation will use the diagonal elements, too, i.e. all 9 values - and hence called a <strong>9-point stencil</strong>.&nbsp; Its coefficients are:</p>

<p><span class="math-tex" style="font-size:20px">\(\mathbf{L}_{xy}^2 = {1 \over 6} \begin{pmatrix} 1 &amp; 4 &amp; 1 \\ 4 &amp; -20 &amp; 4 \\ 1 &amp; 4 &amp; 1 \end{pmatrix}\)</span></p>

<p>The above approximation is more accurate, though still of second order with respect to &Delta;s.</p>

<p><a href="https://arxiv.org/pdf/1109.1027.pdf" target="_blank">More info</a></p>


</div>


</div> 	<!-- class='page' -->

</body>
</html>