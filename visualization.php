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

menu('Visualization');
?>



<div class='page'>

<h2>1) Routine visualizations</h2>
<p>
<b>Routine visualizations</b> are done with <code>plotly</code>, inside the notebooks in JupyterLab.
<br>
<code>plotly</code> is fairly easy to use, provides good interactive controls, and appears to play nice with JupyterLab.
<br>
<code>plotly</code> is JavaScript-based, and uses D3 libraries, but it can be used from within JupyterLab 
purely by means of <i>Python</i> function calls.
</p>

<p>
The <code>plotly</code> visualizations seem to work fine both locally,
as well as on the <a href='https://life123.science/my-binder.htm' target="_blank">mybinder.org</a> hosting environment.
</p>

<p>
<code>matplotlib</code> is also installed (but not used) for those preferring it.
</p>


<h2>2) Ad-hoc/specialized visualizations</h2>
<p>
<b>Ad-hoc/specialized visualizations</b> are done with <code>D3.js</code> and <code>Vue.js</code>.  The reasoning behind that, is explained in 
<a href='https://julianspolymathexplorations.blogspot.com/2022/01/D3-plus-Vue-visualization-UI.html' target="_blank">this article</a>.
<br>
In addition, <code>Cytoscape.js</code> is used for network diagrams ("directed graphs")
</p>

<p>
A series of <b>Vue components</b> provide the various types of needed functionality, 
typically based on ad-hoc/specialized needs, and interactive controls.
</p>

<p>
End users running experiments, as well as python programmers involved in the simulation software,
 may be happy to hear that they <b>don't need to directly interact with JavaScript</b>!
</p>

<p>
All Vue/D3/Cytoscape visualizations are sent to the (HTML) <b>log file</b> created by the various experiments &ndash; generally, 
a file with the same name stem as the JupyterLab notebook with the experiment, and located in the same folder.  Such files
can be opened with any brower; they will turn into a page on a new browser tab.<br>
(Note: a bug in JupyterLab currently prevents would would have been the convenient <i>"Open in New Browser Tab"</i>
 feature from within JupyterLab.)
</p>

<p>
The "heavy lifting" (e.g. in terms of coordinate transformations) is done, as much as possible, by using existing D3 libraries; 
when not possible, the
in-house library <a href="https://github.com/BrainAnnex/life123/tree/main/modules/SVG_helper" target="_blank">SVG Helper</a> is used, typically to
supplement D3 libraries.
</p>



<h2>List of Available Vue components</h2>

(<a href='https://github.com/BrainAnnex/life123/tree/main/modules/visualization/vue_components' target="_blank">Repository</a>)

<p>
The following Vue components are matched to the current needs of the current <a href="/experiments" target="_blank">experiments</a>,
for ad-hoc/specialized visualizations.
</p>

<p>
They typically <b>supplement</b> visualizations done with <code>plotly</code> inside the notebooks.
</p>


<p>
Click on the thumbnail images for LIVE versions of tests utilizing the same component (images may differ.)
</p>

<p>
<i>(_n, below, is an integer indicating the version number)</i>
</p>


<p><b>vue_curves_n</b>.  Line charts and interpolating functions in 1D, with a chooser for the interpolating function.
<br><a href="https://brainannex.github.io/life123/modules/visualization/vue_components/vue_curves_3_test.htm" target="_blank">
<img src="images/resized/vue_curves_3.PNG" title="vue_curves_3 CLICK FOR A LIVE VERSION"></a>

<a href="https://brainannex.github.io/life123/modules/visualization/vue_components/vue_curves_4_test.htm" target="_blank">
<img src="images/resized/vue_curves_4.PNG" title="vue_curves_4 CLICK FOR A LIVE VERSION"></a>
</p>

<br>
<p><b>vue_heatmap_n</b>.  A heatmap in 2D, with tool tips and a slider control.
<br><a href="https://brainannex.github.io/life123/modules/visualization/vue_components/vue_heatmap_11_test.htm" target="_blank">
<img src="images/resized/vue_heatmap_11.PNG" title="vue_heatmap_11 CLICK FOR A LIVE VERSION"></a>
</p>

<br>
<p><b>vue_cytoscape_n</b>.  A visualization of network diagrams ("directed graphs"), based on the cytoscape.js library, with re-positionable and clickable nodes.<br>
<span style="color:#666; font-style:italic">CLICK ON IMAGE FOR LIVE VERSION:</span><br>
<a href="https://brainannex.github.io/life123/experiments/reactions_single_compartment/cycles_1.log.htm" target="_blank">
<img src="images/resized/vue_cytoscape_1.PNG" title="vue_cytoscape_1 CLICK FOR A LIVE VERSION"></a>
</p>


<br>


<h2>How to use Vue components for visualization (for DATA SCIENTISTS and END USERS)</h2>

<p>
If you run experiments in the JupyterLab notebooks,
you'll generally use functions provided by the various modules.  
Those functions will do all the work of assembling the needed data, and passing it to the graph modules.
</p>

<p>
The interactive plots will be found in the output log of your run: a file (typically with the same name stem as the notebook, and in the same folder) 
that can be opened with any browser.
</p>



<h2>How to use Vue components for visualization (for Python CODE DEVELOPERS)</h2>

<p>
The parameters of the Vue components are currently best explained inside  
<a href='https://github.com/BrainAnnex/life123/tree/main/modules/visualization/vue_components' target="_blank">the components' .js files</a>.
</p>

Python developers will generally interact with the graphic components 
by means of the <a href='https://github.com/BrainAnnex/life123/tree/main/modules/html_log' target="_blank">Python library `HtmlLog`</a>;
you'll be using the same parameters &ndash; just with Python-appropriate values 
(e.g. "True" with capital T, instead of the "true", with lower case, that is used in JavaScript.)  
That library exports the given Python data into a format readable by the JavaScript visualization components, and creates a "live" HTML log file that 
can be opened with a browser, and contains the output collected during the run of the experiment, <b>including the graphics and interactive controls for them</b>.
</p>


The files with the Vue components for visualization are found in the `modules/visualization/vue_components` directory 
(<a href='https://github.com/BrainAnnex/life123/tree/main/modules/visualization/vue_components' target="_blank">in the repository</a>). 
Components usually come as <b>triplets of files</b>: <code>.js</code>, <code>.css</code> and <code>_test.htm</code>
<br>
The <code>_test.htm</code> files are just for testing. Sometimes, a <code>_debug.js</code> version exists; those can generally be ignored
<br>
Typically, there are 
multiple versions of each component; generally, the one with the highest number is the one in recommended current use.
<p>





<h2>How to create/modify/test Vue components for visualization</h2>



<div class='rounded-box'>

<b>Guidelines for <i>Vue/D3/SVG developers</i></b>: <br><br>

<p>
<b>Background</b>:<br>
You'll need knowledge of Vue.js (version 2), as well as at least general acquaintance with D3 libraries and SVG, as well as 
(if applicable) the Cytoscape.js library. 
Please refer to this in 
<a href='https://julianspolymathexplorations.blogspot.com/2022/01/D3-plus-Vue-visualization-UI.html' target="_blank">this article 
about the synergistic interplay of Vue and D3.</a><br>
</p>

<p>
<b>Typical work flow</b>: 
<ol>

<li>develop or expand a Vue component (.js file) and its .css counterpart. For the components, use names such as "vue_heatmap_11".  
<a href="https://github.com/BrainAnnex/life123/tree/main/modules/visualization/vue_components" target="_blank">Directory of 
current Vue components</a>

<li>as much as possible, use existing D3 libraries; when not possible, use or expand the
in-house library <a href="https://github.com/BrainAnnex/life123/tree/main/modules/SVG_helper" target="_blank">SVG Helper</a>

<li>demonstrate functionality with a self-standing <code>XYZ_test.htm</code> file

</ol>

</p>

<p>
(Note: we use the "template literals" format for Vue components, which is very readable and <i>requires no file compilation</i>.  
It's discussed, in the context of various alternatives, in this excellent article: 
<a href="https://vuejsdevelopers.com/2017/03/24/vue-js-component-templates/" target="_blank">7 Ways to Define a Component Template in Vue.js</a>)
</p>

<p>
Recommended protocol: duplicate, and change the name, of the 3 files, <code>.js</code>, <code>.css</code> and <code>_test.htm</code>,
for the component you want to edit &ndash; or for the one most similar to the new component you want to develop.<br>
</p>

<p>
<b>Final Result</b>:<br>
At the end of your development, you should have a Vue graphic component that can be demonstrated in its <code>XYZ_test.htm</code> file.
</p>

</div>



<br><br>

<div class='rounded-box'>
<b>Guidelines for <i>Python developers</i></b> to create test files for existing graphic modules: <br><br>

<p>
<b>Background</b>:<br>
"Vue components" are graphic modules that can be invoked from python files by means of 
the <a href='https://github.com/BrainAnnex/life123/tree/main/modules/html_log' target="_blank">Python library `HtmlLog`</a>. 
That library permits the creation of "HTML logs" (<code>.htm</code> files) that can be opened with any browser, and can embed the graphic element(s) 
and text sent to the log in the run of a python file.
</p>

<p>
<b>Typical work flow</b>: 

<ol>
<li>Identify the <code>_test.htm</code> file that was used by the creator of the Vue component (graphical module), for the component of interest.
<a href="https://github.com/BrainAnnex/life123/tree/main/modules/visualization/vue_components" target="_blank">Location of those files</a>.

<li>Test an existing visualization component by creating a Python file, under 
`<a href="https://github.com/BrainAnnex/life123/tree/main/experiments/visualization/logs_with_Vue_component_tests/" target="_blank">experiments/visualization/logs_with_Vue_component_tests`</a><br>

<li>Use names such as "vue_heatmap_11.py" to indicate a Python test based on the visualization module "vue_heatmap_11"<br>

<li>Duplicate an existing python file in that folder, and use it as a template.  Note that the files make use of the convenient
<a href='https://github.com/BrainAnnex/life123/tree/main/modules/html_log' target="_blank">Python library `HtmlLog`</a><br>

<li>Change the values of the <code>COMPONENT_NAME</code> variable at the top, where it says &nbsp; <code># CHANGE AS NEEDED</code>

<li>Further below in the python file, in the definition of the <code>all_data</code> dictionary, change the data for the plot.  
Use arbitrary data hardwired in the python file; refer to the appropriate <code>_test.htm</code> for examples of data names and values.

<li>Run the python file and verify that the HTML log is created with the corresponding <code>.log.htm</code> name; in the above example, "vue_heatmap_11.log.htm" 
(note: if using PyCharm, or perhaps other IDE's, you may need to refresh the view of the Project files.)

<li>Open that log file with a browser, 
and inspect the correctness of the embedded graphic element(s), often also containing interactive controls. 

<li>Troubleshooting: in case of a missing or incorrect display of the graphic element(s),
press F12 on your browser, to view the JavaScript console.  Also, view the page source of the HTML file with the log, and verify that all CSS and Javascript links work.
<br>Compare your log file with the original <code>_test.htm</code> file that accompanied the Vue component,
in the <a href="https://github.com/BrainAnnex/life123/tree/main/modules/visualization/vue_components" target="_blank">directory of 
Vue components</a>.  Your log file ought to largely re-create that HTML file, with some differences in paths of embedded file names.

</ol>
</p>

<p>
<b>Final Result</b>:<br>
At the end of your development, you should have a Python file that, when run, creates an HTML file with a name such as <code>XYZ.log.htm</code> ;
that log file, when opened in a brower, should correctly display the graphic element(s).<br>
GOAL: Users running experiments in Jupyterlab notebooks will be able to refer to the python test files, in case their graphics don't show up as expected.
</p>

</div>




<h2>Get Involved!</h2>

<div class='rounded-box'>
<b>Improve and expand the existing visualizations</b><br>
<hr>
Skill set: <i>D3 libraries and Vue.js front end for interactivity</i><br>
Help enhance/create Vue components using D3 libraries.
<hr>
Skill set: <i>Graphic design/UX</i><br>
Help create or polish the conceptual designs.
<hr>
Skill set: <i>Chemisty/Biology</i><br>
Try out the existing <a href='/experiments'>experiments</a>, or some of your own, and
suggest needed improvements/expansion to the existing visualization tools.
</div>


</div> 	<!-- class='page' -->


</body>
</html>