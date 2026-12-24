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

menu('Technology');
?>



<div class='page'>

<h1>Technology Stack</h1>


<br>
<img src="images/Life123-architecture.png" width="60%">


<br><br><br>
<a href='https://github.com/BrainAnnex/life123' target="_blank" style="font-size:24px">Software repository</a>

<a href="https://julianspolymathexplorations.blogspot.com/2025/09/quantitative-reactomics-open-source-platform.html"
   target="_blank" style="margin-left:80px; font-weight:bold">Technical Overview</a>

<a href="/one_click_live_demo" style="margin-left:80px; font-weight:bold">Try it out live!</a>

<br><br>

<br>
<div class='rounded-box'>

    <i>Currently used:</i>
    <ul>
        <li>Python
        <li>NumPy
        <li>SciPy (for Fourier Transforms)
        <li><a href='/visualization'>Visualizations</a> with plotly, D3.js, Vue.js and Cytoscape.js
        <li>JupyterLab &ndash; just for the <a href="https://life123.science/experiments">experiments</a> (NOT for the software libraries)
        <li>Unit testing with PyTest
        <li>Python-based ODE and PDE solvers (forward Euler method)
    </ul>

    <br>
    <i>Upcoming (imminent):</i>
    <ul>
        <li>Neo4j Graph database (see sister project <a href="https://BrainAnnex.org" target="_blank">BrainAnnex.org</a>)
        <li>Alternate ODE solvers
    </ul>

    <br>
    <i>Upcoming (expected):</i>
    <ul>
        <li>Finite-Element PDE solvers (<a href="https://github.com/BrainAnnex/life123/discussions/30" target="_blank">discussion</a>)
        <li>GPU acceleration
        <li>Multiple CPU cores
        <li>Perhaps Dask for parallel processing
        <li>TensorFlow machine learning
    </ul>
    
    <br>
    <i>Upcoming (experimental/hypothetical):</i>
    <ul>
        <li><a href='https://julianspolymathexplorations.blogspot.com/2021/09/photonic-computers-machine-learning.html' target="_blank">
    Photonic-computers based GPU's</a>
    </ul>

</div> 	<!-- class='rounded-box' -->



<br><br>



</div> 	<!-- class='page' -->

</body>
</html>