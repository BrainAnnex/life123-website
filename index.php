<!DOCTYPE html>

<html>

<head>

	<title>Life123 - Open-Source Engine for Quantitative Reactomics (Dynamical Modeling in Systems Biology)</title>
	<link rel="stylesheet" type="text/css" href="common.css">

	<script src="https://unpkg.com/vue@2.6.12/dist/vue.min.js"></script>
	<script>
		Vue.config.devtools = true 
	</script>

</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('Home');
?>



<div class='page'>



<div class="large-rounded-box" style="margin: auto; margin-bottom:25px">

    <img src="images/Quantitative Modeling.png" width="300px" style="float:right; margin-right:10px; margin-left:10px; margin-top:15px">

    <p style="font-size:22px; margin-left:15px"><b>A PLATFORM for SYSTEMS BIOLOGY</b> (Dynamical Modeling)</p>

    <ul class="fancy-list" style="margin-left:80px">
    
        <li>A Python library for simulations and visualization <span style="color:#888">("pip install life123")</span>  <a href='https://github.com/BrainAnnex/life123' target="_blank"  style="margin-left:40px">Software repository</a>
        
        <li>In-Silico Experiments : Jupyter Notebooks utilizing that library can be viewed on the <a href="https://life123.science/experiments"><strong>Experiments page</strong></a>
    
        <li>Can be <span style="background-color:#FFFF99; font-weight:bold"><a href="/one_click_live_demo">TRIED LIVE, with 1 click!</a></span>
        
    </ul>

</div>






<!-- **********  CAROUSEL:

    Images are defined in the #vue-root element

    `speed` refers to length of cross-fade: 10000 = approx 3 sec
	`interval` refers to time period of the slideshow: 1000 = approx 1 sec
-->
<div id="vue-root" style="border: 1px solid #DDD">
	<slider animation="fade" v-model="testv" v-bind:speed="500" v-bind:interval="5500" height="500px">
		<slider-item
			v-for="(i, index) in list"
			:key="index"
			@click="advance_slide"
			:style="i"
		>
						
			<img height="440"  v-bind:src="list[index].image" style="display: block;  margin: auto; margin-top:12px; max-width:90%"
			 title="HOVER mouse to pause advance; CLICK to manually advance" alt="HOVER mouse to pause advance; CLICK to manually advance">
		
		</slider-item>
	</slider>
</div>





<table style="margin: auto; margin-top:45px">
    <tr>
        <td style="border:0; padding-bottom:80px" colspan="2">
            <iframe width="683" height="498" src="https://www.youtube.com/embed/FOhQgPZaEsA?si=6FpIs7TVLfRMEPWS" title="What is Life123 - and how to use it!" 
                frameborder="1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen 
                 style='margin: 0 auto; display:block'>
            </iframe>
            <span style="color:#666666; font-style:italic; font-weight:bold">Get started in just 3 minutes!</span>
    	</td>        
    </tr>

    <tr>
        <td style="border:0" colspan="2">
            <iframe width="843" height="473" src="https://www.youtube.com/embed/TBdN8s1-_OI?si=UgAXr_GU12v6oAlg" title="Deeper-Dive Overview of Life123" 
                frameborder="1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen 
                style='margin: 0 auto; display:block'>
            </iframe>
            <span style="color:#666666; font-style:italic; font-weight:bold">Deeper-Dive Overview of Life123</span>
            <br><br>
            <a href="https://julianspolymathexplorations.blogspot.com/2025/09/quantitative-reactomics-open-source-platform.html"
                target="_blank" style="margin-left:5px; font-weight:bold; font-size:28px">Blog entry version of the above video</a>
    	</td>        
    </tr>

    <tr colspan=2>
        <td valign="top" style="padding-top:25px; border:0">&nbsp;</td>     
    </tr>

    <tr style="">
        <td valign="top" style="border:0"><img src="images/0, 1, 2, 3D.svg"></td>     
        <td valign="top" style="border:0"><img src="images/Life123 guiding principles.svg"></td>
    </tr>

    <tr colspan=2>
        <td valign="top" style="padding-top:25px; border:0">&nbsp;</td>     
    </tr>

    <tr>
    	<td valign="center" style="border:0"><img src="images/Reactomics.svg"></td>
        <td valign="center" style="border:0"><img src="images/Is NOT.svg"></td>
    </tr>
</table>




<p style="margin-top:100px">
    <b span style="color:brown; font-size:24px">Life123: A PLATFORM for SYSTEMS BIOLOGY</b>
</p>

<div class='rounded-box' style="color:#333; padding-top:20px">
    A growing set of tools to wrestle the complications of numerical solutions to complex dynamical systems, 
    such as <b>cycles and webs of biochemical reactions</b>, optionally with <b>macro-molecules, spatial components and diffusion</b> (plus, upcoming, <b>membranes</b>.)
    <br><br><br>
    ONLY 1/2 OF THE BATTLE, is to offer functionality to set up and simulate the system...
    <br><br>
    The OTHER 1/2 OF THE BATTLE is a battery of tools:
    
    <ul class="fancy-list">
        <li>to tame numerical instabilities 
        <li>to throttle up/down the computational effort
        <li>to visualize & analyze the results
        <li>to provide helpful diagnostics
        <li>to integrate high-performance computing
        <li>to provide an API that is simple, convenient &amp; intuitive
    </ul>
    <i>A collaboration of software engineering, data science, numerical methods, biochemistry & biology, among other fields</i>

    <br><br><br>
    Project's <a href='https://julianspolymathexplorations.blogspot.com/2025/09/quantitative-reactomics-open-source-platform.html' target="_blank">Overview and Vision</a>. 
    <span style="margin-left:50px">Project's <a href="https://life123.science/history">History</a></span>
</div>






<p class="headline" style="margin-top:90px">Conferences</p>

<p style="font-style: italic">
Talks invited to give about Life123:
</p>

<p>
    <a href="https://agingcongress.com/program-details.php?id=79" target="_blank">
        <img src="images/Aging-Gerontology-2025.jpg" style="border:2px solid gray">
    </a>
</p>

<p>
    <a href="https://www.scribd.com/document/938601450/Bio-IT-World-Expo-Brochure-2025" target="_blank">
        <img src="images/BioIT World 2025.png" style="border:2px solid gray">
    </a>
</p>

            



<p class="headline" style="margin-top:90px">Examples</p>

<br>
<i>From experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/macromolecules_1.ipynb" target="_blank">macromolecules_1</a>:</i><br><br>
 			<img src='images/promos/macromolecules_1.png' title='Release Beta 28.2' alt='Release Beta 28.2'> 

<br><br><br>

<!--
<i>From experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cycles_1.ipynb" target="_blank">A cycle of reactions</a>:</i><br><br>
 			<a href="https://brainannex.github.io/life123/experiments/reactions_single_compartment/cycles_1.log.htm" target="_blank"><img src='images/promos/network_of_reactions.jpg' width=800 title='CLICK ON IMAGE FOR INTERACTIVE VERSION : Network Visualization in release Beta 31' alt='CLICK ON IMAGE FOR INTERACTIVE VERSION : Network Visualization in release Beta 31'></a>

<br><br><br>

<i>From experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/variable_steps_1.ipynb" target="_blank">variable_steps_1</a>:</i><br><br>
 			<img src='images/promos/Variable_steps.png' width=800 title='Release Beta 25' alt='Release Beta 25'>

<br><br><br>               

<i>From ARCHIVED experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/archived/negative_concentrations_1.ipynb" target="_blank">negative_concentrations_1</a>:</i><br><br>
 			<img src='images/negative_concentrations_1.png' width=600 title='Release Beta 24' alt='Release Beta 24'> 

<br><br><br>

<i>From experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/impossible_1.ipynb" target="_blank">impossible_1</a>:</i><br><br>
 			<img src='images/impossible_1.png' width=800 title='Release Beta 23' alt='Release Beta 23'> 

<br><br><br>

<i>From experiment  
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cycles_1.ipynb" target="_blank">cycles_1</a>:</i><br><br>
            <img src='images/promos/Beta21.png' title='Release Beta 21' alt='Release Beta 21'> 

<br><br><br>

<i>From ARCHIVED experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/archived/large_time_steps_1.ipynb" target="_blank">large_time_steps_1</a>:</i><br><br>
 			<img src='images/large_time_steps_1.png' width=800 title='Release Beta 22' alt='Release Beta 22'>

<br><br><br>

<i>From experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/down_regulate_1.ipynb" target="_blank">down_regulate_1</a>:</i><br><br>
 			<img src='images/promos/Beta20.png' width=800 title='Release Beta 20' alt='Release Beta 20'> 

<br><br><br>

<i>From experiment 
            <a href="https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/cascade_1.ipynb" target="_blank">cascade_1</a>:</i><br><br>
 			<img src='images/cascade_1.png' width=800 title='Release Beta 19' alt='Release Beta 19'> 
-->



<br><br>

See a lot more examples from <a href="/experiments" style="font-size:22px; font-weight: bold">all the experiments</a>.

<a href="/history" style="font-size:22px; font-weight: bold; margin-left:50px;">Version History</a>




<br><br><br>

</div> 	<!-- class='page' -->



<script>
	new Vue({
        el: '#vue-root',
		
        data() {
          return {
            list: [
			],
            testv: 0,
          }
        },
		
		
        methods: {
			// Go to the next slide
			advance_slide() {
				if (this.testv == this.list.length -1)
					this.testv = 0;
				else
					this.testv += 1;		
			},
        },
		
		
        mounted() {
		  
          setTimeout(
            () =>
              (this.list = [
                {
                  backgroundColor: 'white',
                  width: '100%',
                  height: '100%',
				  image: 'images/Life123 guiding principles.svg'
                },

                {
                  backgroundColor: 'white',
				  image: 'images/Neglected-dynamical-modeling.png'
                },
                
                {
                  backgroundColor: 'white',
				  image: 'images/Virtual-cell.png'
                },

                {
                  backgroundColor: 'white',
				  image: 'images/Life123-features.png'
                },
                
                {
                  backgroundColor: 'white',
                  width: '100%',
                  height: '100%',
				  image: 'images/Quantitative Modeling.png'
                },
                {
                  backgroundColor: 'white',
                  width: '100%',
                  height: '100%',
				  image: 'images/0, 1, 2, 3D.svg'
                },
                {
                  backgroundColor: 'white',
                  width: '100%',
                  height: '100%',
				  image: 'images/Reactomics.svg'
                },
                {
                  backgroundColor: 'white',
                  width: '100%',
                  height: '100%',
				  image: 'images/Is NOT.svg'
                },
				
                {
                  backgroundColor: 'white',
                  width: '100%',
                  height: '100%',
				  image: 'images/promos/macromolecules_1.png'
                },
                {
                  backgroundColor: 'white',
				  image: 'images/Life123-architecture.png'
                },


                {
                  backgroundColor: 'white',
				  image: 'images/large_time_steps_1.png'
                },

                {
                  backgroundColor: 'white',
				  image: 'images/Life123-modularity.png'
                },

                {
                  backgroundColor: 'white',
				  image: 'images/promos/Beta21.png'
                },


                {
                  backgroundColor: 'white',
				  image: 'images/cascade_1.png'
                },

                
                {
                  backgroundColor: 'white',
                  width: '100%',
                  height: '100%',
				  image: 'images/promos/network_of_reactions.jpg'
                }		

                ,

                {
                  backgroundColor: 'white',
				  image: 'images/Life123-history.png'
                }		

              ]),
            1000,
          )
		  
        },
      })
    </script>
	
	
	
	
    <script>
	
		function throttle(fn, delay, mustRunDelay) {
		  var timer = null;
		  var t_start;
		  return function() {
			var context = this,
			  args = arguments,
			  t_curr = +new Date();
			clearTimeout(timer);
			if (!t_start) {
			  t_start = t_curr;
			}
			if (t_curr - t_start >= mustRunDelay) {
			  fn.apply(context, args);
			  t_start = t_curr;
			} else {
			  timer = setTimeout(function () {
				fn.apply(context, args);
			  }, delay);
			}
		  }
		}

		function debounce(fn, blockTime) {
		  var debounce = false;

		  return function() {
			if (debounce) { return }
			debounce = true;
			fn.apply(this, arguments);
			setTimeout(function () { return (debounce = false); }, blockTime);
		  }
		}



		/* AlloyFinger v0.1.15
		 * By dntzhang
		 * Github: https://github.com/AlloyTeam/AlloyFinger
		 */

		function getLen(v) {
		  return Math.sqrt(v.x * v.x + v.y * v.y)
		}

		function dot(v1, v2) {
		  return v1.x * v2.x + v1.y * v2.y
		}

		function getAngle(v1, v2) {
		  var mr = getLen(v1) * getLen(v2);
		  if (mr === 0) { return 0 }
		  var r = dot(v1, v2) / mr;
		  if (r > 1) { r = 1; }
		  return Math.acos(r)
		}

		function cross(v1, v2) {
		  return v1.x * v2.y - v2.x * v1.y
		}

		function getRotateAngle(v1, v2) {
		  var angle = getAngle(v1, v2);
		  if (cross(v1, v2) > 0) {
			angle *= -1;
		  }

		  return (angle * 180) / Math.PI
		}

		var HandlerAdmin = function(el) {
		  this.handlers = [];
		  this.el = el;
		};

		HandlerAdmin.prototype.add = function(handler) {
		  this.handlers.push(handler);
		};

		HandlerAdmin.prototype.del = function(handler) {
		  if (!handler) { this.handlers = []; }

		  for (var i = this.handlers.length; i >= 0; i--) {
			if (this.handlers[i] === handler) {
			  this.handlers.splice(i, 1);
			}
		  }
		};

		HandlerAdmin.prototype.dispatch = function() {
		  var arguments$1 = arguments;

		  for (var i = 0, len = this.handlers.length; i < len; i++) {
			var handler = this.handlers[i];
			if (typeof handler === 'function') { handler.apply(this.el, arguments$1); }
		  }
		};

		function wrapFunc(el, handler) {
		  var handlerAdmin = new HandlerAdmin(el);
		  handlerAdmin.add(handler);

		  return handlerAdmin
		}

		var AlloyFinger = function(el, option) {
		  this.element = typeof el == 'string' ? document.querySelector(el) : el;

		  this.start = this.start.bind(this);
		  this.move = this.move.bind(this);
		  this.end = this.end.bind(this);
		  this.cancel = this.cancel.bind(this);
		  this.element.addEventListener('touchstart', this.start, false);
		  this.element.addEventListener('touchmove', this.move, false);
		  this.element.addEventListener('touchend', this.end, false);
		  this.element.addEventListener('touchcancel', this.cancel, false);

		  this.preV = { x: null, y: null };
		  this.pinchStartLen = null;
		  this.zoom = 1;
		  this.isDoubleTap = false;

		  var noop = function() {};

		  this.rotate = wrapFunc(this.element, option.rotate || noop);
		  this.touchStart = wrapFunc(this.element, option.touchStart || noop);
		  this.multipointStart = wrapFunc(this.element, option.multipointStart || noop);
		  this.multipointEnd = wrapFunc(this.element, option.multipointEnd || noop);
		  this.pinch = wrapFunc(this.element, option.pinch || noop);
		  this.swipe = wrapFunc(this.element, option.swipe || noop);
		  this.tap = wrapFunc(this.element, option.tap || noop);
		  this.doubleTap = wrapFunc(this.element, option.doubleTap || noop);
		  this.longTap = wrapFunc(this.element, option.longTap || noop);
		  this.singleTap = wrapFunc(this.element, option.singleTap || noop);
		  this.pressMove = wrapFunc(this.element, option.pressMove || noop);
		  this.twoFingerPressMove = wrapFunc(
			this.element,
			option.twoFingerPressMove || noop
		  );
		  this.touchMove = wrapFunc(this.element, option.touchMove || noop);
		  this.touchEnd = wrapFunc(this.element, option.touchEnd || noop);
		  this.touchCancel = wrapFunc(this.element, option.touchCancel || noop);

		  this._cancelAllHandler = this.cancelAll.bind(this);

		  window.addEventListener('scroll', this._cancelAllHandler);

		  this.delta = null;
		  this.last = null;
		  this.now = null;
		  this.tapTimeout = null;
		  this.singleTapTimeout = null;
		  this.longTapTimeout = null;
		  this.swipeTimeout = null;
		  this.x1 = this.x2 = this.y1 = this.y2 = null;
		  this.preTapPosition = { x: null, y: null };
		};

		AlloyFinger.prototype = {
		  start: function(evt) {
			if (!evt.touches) { return }
			this.now = Date.now();
			this.x1 = evt.touches[0].pageX;
			this.y1 = evt.touches[0].pageY;
			this.delta = this.now - (this.last || this.now);
			this.touchStart.dispatch(evt, this.element);
			if (this.preTapPosition.x !== null) {
			  this.isDoubleTap =
				this.delta > 0 &&
				this.delta <= 250 &&
				Math.abs(this.preTapPosition.x - this.x1) < 30 &&
				Math.abs(this.preTapPosition.y - this.y1) < 30;
			  if (this.isDoubleTap) { clearTimeout(this.singleTapTimeout); }
			}
			this.preTapPosition.x = this.x1;
			this.preTapPosition.y = this.y1;
			this.last = this.now;
			var preV = this.preV,
			  len = evt.touches.length;
			if (len > 1) {
			  this._cancelLongTap();
			  this._cancelSingleTap();
			  var v = {
				x: evt.touches[1].pageX - this.x1,
				y: evt.touches[1].pageY - this.y1,
			  };
			  preV.x = v.x;
			  preV.y = v.y;
			  this.pinchStartLen = getLen(preV);
			  this.multipointStart.dispatch(evt, this.element);
			}
			this._preventTap = false;
			this.longTapTimeout = setTimeout(
			  function() {
				this.longTap.dispatch(evt, this.element);
				this._preventTap = true;
			  }.bind(this),
			  750
			);
		  },
		  move: function(evt) {
			if (!evt.touches) { return }
			var preV = this.preV,
			  len = evt.touches.length,
			  currentX = evt.touches[0].pageX,
			  currentY = evt.touches[0].pageY;
			this.isDoubleTap = false;
			if (len > 1) {
			  var sCurrentX = evt.touches[1].pageX,
				sCurrentY = evt.touches[1].pageY;
			  var v = {
				x: evt.touches[1].pageX - currentX,
				y: evt.touches[1].pageY - currentY,
			  };

			  if (preV.x !== null) {
				if (this.pinchStartLen > 0) {
				  evt.zoom = getLen(v) / this.pinchStartLen;
				  this.pinch.dispatch(evt, this.element);
				}

				evt.angle = getRotateAngle(v, preV);
				this.rotate.dispatch(evt, this.element);
			  }
			  preV.x = v.x;
			  preV.y = v.y;

			  if (this.x2 !== null && this.sx2 !== null) {
				evt.deltaX = (currentX - this.x2 + sCurrentX - this.sx2) / 2;
				evt.deltaY = (currentY - this.y2 + sCurrentY - this.sy2) / 2;
			  } else {
				evt.deltaX = 0;
				evt.deltaY = 0;
			  }
			  this.twoFingerPressMove.dispatch(evt, this.element);

			  this.sx2 = sCurrentX;
			  this.sy2 = sCurrentY;
			} else {
			  if (this.x2 !== null) {
				evt.deltaX = currentX - this.x2;
				evt.deltaY = currentY - this.y2;

				//move，
				//tap
				var movedX = Math.abs(this.x1 - this.x2),
				  movedY = Math.abs(this.y1 - this.y2);

				if (movedX > 10 || movedY > 10) {
				  this._preventTap = true;
				}
			  } else {
				evt.deltaX = 0;
				evt.deltaY = 0;
			  }

			  this.pressMove.dispatch(evt, this.element);
			}

			this.touchMove.dispatch(evt, this.element);

			this._cancelLongTap();
			this.x2 = currentX;
			this.y2 = currentY;

			if (len > 1) {
			  evt.preventDefault();
			}
		  },
		  end: function(evt) {
			if (!evt.changedTouches) { return }
			this._cancelLongTap();
			var self = this;
			if (evt.touches.length < 2) {
			  this.multipointEnd.dispatch(evt, this.element);
			  this.sx2 = this.sy2 = null;
			}

			//swipe
			if (
			  (this.x2 && Math.abs(this.x1 - this.x2) > 30) ||
			  (this.y2 && Math.abs(this.y1 - this.y2) > 30)
			) {
			  evt.direction = this._swipeDirection(this.x1, this.x2, this.y1, this.y2);
			  this.swipeTimeout = setTimeout(function() {
				self.swipe.dispatch(evt, self.element);
			  }, 0);
			} else {
			  this.tapTimeout = setTimeout(function() {
				if (!self._preventTap) {
				  self.tap.dispatch(evt, self.element);
				}
				// trigger double tap immediately
				if (self.isDoubleTap) {
				  self.doubleTap.dispatch(evt, self.element);
				  self.isDoubleTap = false;
				}
			  }, 0);

			  if (!self.isDoubleTap) {
				self.singleTapTimeout = setTimeout(function() {
				  self.singleTap.dispatch(evt, self.element);
				}, 250);
			  }
			}

			this.touchEnd.dispatch(evt, this.element);

			this.preV.x = 0;
			this.preV.y = 0;
			this.zoom = 1;
			this.pinchStartLen = null;
			this.x1 = this.x2 = this.y1 = this.y2 = null;
		  },
		  cancelAll: function() {
			this._preventTap = true;
			clearTimeout(this.singleTapTimeout);
			clearTimeout(this.tapTimeout);
			clearTimeout(this.longTapTimeout);
			clearTimeout(this.swipeTimeout);
		  },
		  cancel: function(evt) {
			this.cancelAll();
			this.touchCancel.dispatch(evt, this.element);
		  },
		  _cancelLongTap: function() {
			clearTimeout(this.longTapTimeout);
		  },
		  _cancelSingleTap: function() {
			clearTimeout(this.singleTapTimeout);
		  },
		  _swipeDirection: function(x1, x2, y1, y2) {
			return Math.abs(x1 - x2) >= Math.abs(y1 - y2)
			  ? x1 - x2 > 0
				? 'Left'
				: 'Right'
			  : y1 - y2 > 0
			  ? 'Up'
			  : 'Down'
		  },

		  on: function(evt, handler) {
			if (this[evt]) {
			  this[evt].add(handler);
			}
		  },

		  off: function(evt, handler) {
			if (this[evt]) {
			  this[evt].del(handler);
			}
		  },

		  destroy: function() {
			if (this.singleTapTimeout) { clearTimeout(this.singleTapTimeout); }
			if (this.tapTimeout) { clearTimeout(this.tapTimeout); }
			if (this.longTapTimeout) { clearTimeout(this.longTapTimeout); }
			if (this.swipeTimeout) { clearTimeout(this.swipeTimeout); }

			this.element.removeEventListener('touchstart', this.start);
			this.element.removeEventListener('touchmove', this.move);
			this.element.removeEventListener('touchend', this.end);
			this.element.removeEventListener('touchcancel', this.cancel);

			this.rotate.del();
			this.touchStart.del();
			this.multipointStart.del();
			this.multipointEnd.del();
			this.pinch.del();
			this.swipe.del();
			this.tap.del();
			this.doubleTap.del();
			this.longTap.del();
			this.singleTap.del();
			this.pressMove.del();
			this.twoFingerPressMove.del();
			this.touchMove.del();
			this.touchEnd.del();
			this.touchCancel.del();

			this.preV = this.pinchStartLen = this.zoom = this.isDoubleTap = this.delta = this.last = this.now = this.tapTimeout = this.singleTapTimeout = this.longTapTimeout = this.swipeTimeout = this.x1 = this.x2 = this.y1 = this.y2 = this.preTapPosition = this.rotate = this.touchStart = this.multipointStart = this.multipointEnd = this.pinch = this.swipe = this.tap = this.doubleTap = this.longTap = this.singleTap = this.pressMove = this.touchMove = this.touchEnd = this.touchCancel = this.twoFingerPressMove = null;

			window.removeEventListener('scroll', this._cancelAllHandler);
			return null
		  },
		};





		// ***********************************  Vue COMPONENT 'Slider' ***********************************

		var script = {
		  name: 'Slider',
		  model: {
			prop: 'value',
			event: 'change',
		  },
		  props: {
			value: {
			  type: Number,
			  default: 0,
			},
			width: {
			  type: String,
			  default: 'auto',
			},
			height: {
			  type: String,
			  default: '300px',
			},
			touch: {
			  type: Boolean,
			  default: true,
			},
			animation: {
			  type: String,
			  default: 'normal',
			},
			autoplay: {
			  type: Boolean,
			  default: true,
			},
			stopOnHover: {
			  type: Boolean,
			  default: true,
			},
			interval: {
			  type: Number,
			  default: 10000,
			},
			speed: {
			  type: Number,
			  default: 500,
			},
			indicators: {
			  type: [String, Boolean],
			  default: 'center',
			},
			controlBtn: {
			  type: Boolean,
			  default: true,
			},
			beforePrevious: {
			  type: Function,
			  default: function () { return true; },
			},
			beforeNext: {
			  type: Function,
			  default: function () { return true; },
			},
		  },
		  data: function data() {
			return {
			  sliderItems: [],
			  currentIndex: 0,
			  timer: 0,
			  af: null,
			  isStopped: false,
			}
		  },

		  watch: {
			// FIXME: debounce
			value: function value(current) {
			  var step = current - this.currentIndex;

			  if (!step || current < 0 || current > this.sliderItems.length - 1) { return }

			  this.handleIndicator(step);
			},
		  },

		  created: function created() {
			this.init = throttle(this.init, 100);
			this.move = debounce(this.move, this.speed - 200);
			this.$on('slider:init', this.init);
		  },
		  
		  mounted: function mounted() {
			this.init();
			this.initTouchArea();
		  },
		  
		  // init when keep-alive
		  activated: function activated() {
			this.init();
			this.initTouchArea();
		  },
		  
		  beforeDestroy: function beforeDestroy() {
			this.timer && clearInterval(this.timer);
			this.af && this.af.destroy();
		  },
		  
		  deactivated: function deactivated() {
			this.timer && clearInterval(this.timer);
			this.af && this.af.destroy();
		  },


		  methods: {
			init: function init() {
			  this.sliderItems = this.$children.filter(function (child) {
				return child.$options.name === 'SliderItem'
			  });

			  if (this.sliderItems[this.value]) {
				this.currentIndex = this.value;
			  }

			  var currentItem = this.sliderItems[this.currentIndex];

			  if (!currentItem) { return }
			  currentItem.init();
			  this.auto();
			},
			
			initTouchArea: function initTouchArea() {
			  var this$1 = this;

			  if (this.af || !this.touch) { return }

			  var touchArea = this.$refs.touchArea;

			  this.af = new AlloyFinger(touchArea, {
				swipe: function (e) {
				  e.direction === 'Left' ? this$1.next() : this$1.prev();
				},
			  });
			},
			
			auto: function auto() {
			  var this$1 = this;

			  if (!this.autoplay || this.isStopped) { return }

			  if (this.timer) { clearInterval(this.timer); }
			  this.timer = setInterval(function () {
				this$1.move(1);
			  }, this.interval);
			},
			
			move: function move(step) {
			  if (!step || !this.canMove()) { return }

			  // direction: left: true, right: false
			  var direction = step > 0;
			  var nextIndex = this.getNextIndex(step);
			  var currentItem = this.sliderItems[this.currentIndex];
			  var nextItem = this.sliderItems[nextIndex];

			  currentItem.hide(direction);
			  nextItem.show(direction);
			  this.currentIndex = nextIndex;
			  this.$emit('change', nextIndex);
			},
			
			prev: function prev() {
			  if (!this.beforePrevious()) { return }

			  this.handleControlBtn('previous');
			},
			next: function next() {
			  if (!this.beforeNext()) { return }

			  this.handleControlBtn('next');
			},
			handleIndicator: function handleIndicator(step) {
			  if (!step || !this.canMove()) { return }

			  this.move(step);
			  this.auto();
			},
			/**
			 * @param direction 'previous' | 'next'
			 */
			handleControlBtn: function handleControlBtn(direction) {
			  if (!this.canMove()) { return }

			  var step = direction === 'next' ? 1 : -1;
			  var nextIndex = this.getNextIndex(step);

			  this.$emit(direction, {
				original: this.currentIndex,
				next: nextIndex,
			  });
			  this.move(step);
			  this.auto();
			},
			getNextIndex: function getNextIndex(step) {
			  var slidersLen = this.sliderItems.length;
			  if (!this.sliderItems[this.currentIndex]) {
				this.currentIndex = slidersLen - 1;
			  }
			  return (this.currentIndex + step + slidersLen) % slidersLen
			},
			canMove: function canMove() {
			  return this.sliderItems.length > 1
			},
			handleMouseenter: function handleMouseenter() {
			  if (this.autoplay) {
				this.isStopped = true;
				if (this.timer) { clearInterval(this.timer); }
			  }
			},
			handleMouseleave: function handleMouseleave() {
			  if (this.autoplay) {
				this.isStopped = false;
				this.auto();
			  }
			},
		  },
		};

		// ***********************************  END of Vue COMPONENT 'Slider'  ***********************************





		function normalizeComponent(template, style, script, scopeId, isFunctionalTemplate, moduleIdentifier
		/* server only */
		, shadowMode, createInjector, createInjectorSSR, createInjectorShadow) {
		  if (typeof shadowMode !== 'boolean') {
			createInjectorSSR = createInjector;
			createInjector = shadowMode;
			shadowMode = false;
		  } // Vue.extend constructor export interop.


		  var options = typeof script === 'function' ? script.options : script; // render functions

		  if (template && template.render) {
			options.render = template.render;
			options.staticRenderFns = template.staticRenderFns;
			options._compiled = true; // functional template

			if (isFunctionalTemplate) {
			  options.functional = true;
			}
		  } // scopedId


		  if (scopeId) {
			options._scopeId = scopeId;
		  }


		  var hook;

		  if (moduleIdentifier) {
			// server build
			hook = function hook(context) {
			  // 2.3 injection
			  context = context || // cached call
			  this.$vnode && this.$vnode.ssrContext || // stateful
			  this.parent && this.parent.$vnode && this.parent.$vnode.ssrContext; // functional
			  // 2.2 with runInNewContext: true

			  if (!context && typeof __VUE_SSR_CONTEXT__ !== 'undefined') {
				context = __VUE_SSR_CONTEXT__;
			  } // inject component styles


			  if (style) {
				style.call(this, createInjectorSSR(context));
			  } // register component module identifier for async chunk inference


			  if (context && context._registeredComponents) {
				context._registeredComponents.add(moduleIdentifier);
			  }
			}; // used by ssr in case component is cached and beforeCreate
			// never gets called


			options._ssrRegister = hook;
		  } else if (style) {
			hook = shadowMode ? function () {
			  style.call(this, createInjectorShadow(this.$root.$options.shadowRoot));
			} : function (context) {
			  style.call(this, createInjector(context));
			};
		  }

		  if (hook) {
			if (options.functional) {
			  // register for functional component in vue file
			  var originalRender = options.render;

			  options.render = function renderWithStyleInjection(h, context) {
				hook.call(context);
				return originalRender(h, context);
			  };
			} else {
			  // inject component registration as beforeCreate hook
			  var existing = options.beforeCreate;
			  options.beforeCreate = existing ? [].concat(existing, hook) : [hook];
			}
		  }

		  return script;
		}  // END  function normalizeComponent()
		
		

		var normalizeComponent_1 = normalizeComponent;

		var isOldIE = typeof navigator !== 'undefined' && /msie [6-9]\\b/.test(navigator.userAgent.toLowerCase());
		
		function createInjector(context) {
		  return function (id, style) {
			return addStyle(id, style);
		  };
		}
		var HEAD;
		var styles = {};


		function addStyle(id, css) {
		  var group = isOldIE ? css.media || 'default' : id;
		  var style = styles[group] || (styles[group] = {
			ids: new Set(),
			styles: []
		  });

		  if (!style.ids.has(id)) {
			style.ids.add(id);
			var code = css.source;

			if (css.map) {
			  // https://developer.chrome.com/devtools/docs/javascript-debugging
			  // this makes source maps inside style tags work properly in Chrome
			  code += '\n/*# sourceURL=' + css.map.sources[0] + ' */'; // http://stackoverflow.com/a/26603875

			  code += '\n/*# sourceMappingURL=data:application/json;base64,' + btoa(unescape(encodeURIComponent(JSON.stringify(css.map)))) + ' */';
			}

			if (!style.element) {
			  style.element = document.createElement('style');
			  style.element.type = 'text/css';
			  if (css.media) { style.element.setAttribute('media', css.media); }

			  if (HEAD === undefined) {
				HEAD = document.head || document.getElementsByTagName('head')[0];
			  }

			  HEAD.appendChild(style.element);
			}

			if ('styleSheet' in style.element) {
			  style.styles.push(code);
			  style.element.styleSheet.cssText = style.styles.filter(Boolean).join('\n');
			} else {
			  var index = style.ids.size - 1;
			  var textNode = document.createTextNode(code);
			  var nodes = style.element.childNodes;
			  if (nodes[index]) { style.element.removeChild(nodes[index]); }
			  if (nodes.length) { style.element.insertBefore(textNode, nodes[index]); }else { style.element.appendChild(textNode); }
			}
		  }
		}  // END function addStyle()
		
		

		var browser = createInjector;

		/* script */
		var __vue_script__ = script;

		/* template */
		var __vue_render__ = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('div',{staticClass:"slider",style:({ width: _vm.width, height: _vm.height }),on:{"mouseenter":_vm.handleMouseenter,"mouseleave":_vm.handleMouseleave}},[(!_vm.sliderItems.length)?_vm._t("loading",[_vm._m(0)]):_vm._e(),_vm._v(" "),_c('div',{ref:"touchArea",staticClass:"slider-items"},[_vm._t("default")],2),_vm._v(" "),(_vm.indicators)?_c('div',{class:("slider-indicators slider-indicators-" + _vm.indicators),on:{"click":function($event){$event.stopPropagation();}}},_vm._l((_vm.sliderItems.length),function(i){return _c('span',{key:i,staticClass:"slider-indicator-icon",class:{ 'slider-indicator-active': _vm.currentIndex === i - 1 },on:{"click":function($event){return _vm.handleIndicator(i - _vm.currentIndex - 1)}}})}),0):_vm._e(),_vm._v(" "),(_vm.controlBtn)?[_c('button',{staticClass:"slider-btn slider-btn-left",on:{"click":function($event){$event.stopPropagation();return _vm.prev($event)}}},[_c('i',{staticClass:"slider-icon slider-icon-left"})]),_vm._v(" "),_c('button',{staticClass:"slider-btn slider-btn-right",on:{"click":function($event){$event.stopPropagation();return _vm.next($event)}}},[_c('i',{staticClass:"slider-icon slider-icon-right"})])]:_vm._e()],2)};
		var __vue_staticRenderFns__ = [function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('div',{staticClass:"slider-loading"},[_c('div',{staticClass:"ball-pulse"},[_c('div'),_vm._v(" "),_c('div'),_vm._v(" "),_c('div')])])}];

		  /* style */
		  var __vue_inject_styles__ = function (inject) {
			if (!inject) { return }
			
			// NOTE: the CSS for the indicators (little balls) under the slider can be set in the next line
			inject("data-v-6ce668ac_0", { source: ".slider[data-v-6ce668ac]{position:relative;overflow:hidden}.slider-items[data-v-6ce668ac]{width:100%;height:100%}.slider-btn[data-v-6ce668ac]{position:absolute;top:0;z-index:999;height:100%;width:50px;border:none;background:rgba(0,0,0,.1);outline:0;transition:background .3s;cursor:pointer}.slider-btn:hover .slider-icon[data-v-6ce668ac]{border-color:#fff}.slider-btn-left[data-v-6ce668ac]{left:0;background:linear-gradient(90deg,rgba(0,0,0,.1),rgba(0,0,0,0))}.slider-btn-right[data-v-6ce668ac]{right:0;background:linear-gradient(-90deg,rgba(0,0,0,.1),rgba(0,0,0,0))}.slider-icon[data-v-6ce668ac]{display:inline-block;width:15px;height:15px;border-left:2px solid rgba(255,255,255,.6);border-bottom:2px solid rgba(255,255,255,.6);transition:border .2s}.slider-icon-left[data-v-6ce668ac]{transform:rotate(45deg)}.slider-icon-right[data-v-6ce668ac]{transform:rotate(-135deg)}.slider-indicators[data-v-6ce668ac]{position:absolute;bottom:20px;z-index:999}.slider-indicators-center[data-v-6ce668ac]{left:50%;transform:translateX(-50%)}.slider-indicators-left[data-v-6ce668ac]{left:6%}.slider-indicators-right[data-v-6ce668ac]{right:6%}.slider-indicator-icon[data-v-6ce668ac]{display:inline-block;width:10px;height:10px;margin:0 .1rem;cursor:pointer;border-radius:50%;background-color:rgba(0,0,0,.5)}.slider-indicator-active[data-v-6ce668ac]{background-color:rgba(255,100,100,0.8)}.slider-loading[data-v-6ce668ac]{position:absolute;top:0;left:0;z-index:99;width:100%;height:100%;background:rgba(0,0,0,.1);display:flex;justify-content:center;align-items:center}.ball-pulse>div[data-v-6ce668ac]:nth-child(1){animation:scale-data-v-6ce668ac .75s -.24s infinite cubic-bezier(.2,.68,.18,1.08)}.ball-pulse>div[data-v-6ce668ac]:nth-child(2){animation:scale-data-v-6ce668ac .75s -.12s infinite cubic-bezier(.2,.68,.18,1.08)}.ball-pulse>div[data-v-6ce668ac]:nth-child(3){animation:scale-data-v-6ce668ac .75s 0s infinite cubic-bezier(.2,.68,.18,1.08)}.ball-pulse>div[data-v-6ce668ac]{background-color:#fff;width:15px;height:15px;border-radius:100%;margin:2px;animation-fill-mode:both;display:inline-block}@-moz-keyframes scale-data-v-6ce668ac{0%{transform:scale(1);opacity:1}45%{transform:scale(.1);opacity:.7}80%{transform:scale(1);opacity:1}}@-webkit-keyframes scale-data-v-6ce668ac{0%{transform:scale(1);opacity:1}45%{transform:scale(.1);opacity:.7}80%{transform:scale(1);opacity:1}}@-o-keyframes scale-data-v-6ce668ac{0%{transform:scale(1);opacity:1}45%{transform:scale(.1);opacity:.7}80%{transform:scale(1);opacity:1}}@keyframes scale-data-v-6ce668ac{0%{transform:scale(1);opacity:1}45%{transform:scale(.1);opacity:.7}80%{transform:scale(1);opacity:1}}", map: undefined, media: undefined });

		  };
		  /* scoped */
		  var __vue_scope_id__ = "data-v-6ce668ac";
		  /* module identifier */
		  var __vue_module_identifier__ = undefined;
		  /* functional template */
		  var __vue_is_functional_template__ = false;
		  /* style inject SSR */
		  

		  
		  var Slider = normalizeComponent_1(
			{ render: __vue_render__, staticRenderFns: __vue_staticRenderFns__ },
			__vue_inject_styles__,
			__vue_script__,
			__vue_scope_id__,
			__vue_is_functional_template__,
			__vue_module_identifier__,
			browser,
			undefined
		  );

		//
		//
		//
		//
		//
		//
		//
		//
		//
		//
		//
		//
		//
		//
		//
		// ***********************************  Vue COMPONENT 'SliderItem' ***********************************

		var script$1 = {
		  name: 'SliderItem',
		  data: function data() {
			return {
			  display: false,
			  isInit: false,
			  initAnimation: false,
			  direction: false,
			  animation: 'normal',
			  speed: 500,
			  zIndex: 99,
			}
		  },

		  created: function created() {
			this.$parent.$emit('slider:init');
			this.speed = this.$parent.speed || 500;
			this.animation = this.$parent.animation || 'normal';
		  },

		  destroyed: function destroyed() {
			this.$parent.$emit('slider:init');
		  },

		  methods: {
			init: function init() {
			  var this$1 = this;

			  if (this.isInit) {
				return
			  }

			  this.isInit = true;
			  this.display = true;
			  this.initAnimation = true;
			  this.$nextTick(function () { return (this$1.initAnimation = false); });
			},
			// direction: left: true, right: false
			show: function show(direction) {
			  var this$1 = this;

			  this.zIndex = 99;
			  this.direction = direction;
			  this.$nextTick(function () { return (this$1.display = true); });
			},
			hide: function hide(direction) {
			  var this$1 = this;

			  this.zIndex = 98;
			  this.direction = direction;
			  this.$nextTick(function () { return (this$1.display = false); });
			},
		  },
		};
		
		
		// ***********************************  END of Vue COMPONENT 'SliderItem' ***********************************





		/* script */
		var __vue_script__$1 = script$1;

		/* template */
		var __vue_render__$1 = function () {var _vm=this;var _h=_vm.$createElement;var _c=_vm._self._c||_h;return _c('transition',{attrs:{"name":_vm.initAnimation ? '' : (_vm.animation + "-" + (_vm.direction ? 'left' : 'right'))}},[_c('div',_vm._g(_vm._b({directives:[{name:"show",rawName:"v-show",value:(_vm.display),expression:"display"}],staticClass:"slider-item",style:({ zIndex: _vm.zIndex, transition: ("all " + (_vm.speed / 1000) + "s") })},'div',_vm.$attrs,false),_vm.$listeners),[_vm._t("default")],2)])};
		var __vue_staticRenderFns__$1 = [];


		  /* style */
		  var __vue_inject_styles__$1 = function (inject) {
			if (!inject) { return }
			inject("data-v-31f46842_0", { source: ".slider-item[data-v-31f46842]{position:absolute;top:0;left:0;width:100%;height:100%}.normal-left-leave-to[data-v-31f46842],.normal-right-enter[data-v-31f46842]{transform:translateX(-100%)}.normal-left-enter[data-v-31f46842],.normal-right-leave-to[data-v-31f46842]{transform:translateX(100%)}.fade-left-enter[data-v-31f46842],.fade-left-leave-to[data-v-31f46842],.fade-right-enter[data-v-31f46842],.fade-right-leave-to[data-v-31f46842]{opacity:0}.fade-left-leave-to[data-v-31f46842],.fade-right-enter[data-v-31f46842]{transform:translateX(-10px)}.fade-left-enter[data-v-31f46842],.fade-right-leave-to[data-v-31f46842]{transform:translateX(10px)}", map: undefined, media: undefined });

		  };
		  /* scoped */
		  var __vue_scope_id__$1 = "data-v-31f46842";
		  /* module identifier */
		  var __vue_module_identifier__$1 = undefined;
		  /* functional template */
		  var __vue_is_functional_template__$1 = false;
		  /* style inject SSR */
		  

		  
		  var SliderItem = normalizeComponent_1(
			{ render: __vue_render__$1, staticRenderFns: __vue_staticRenderFns__$1 },
			__vue_inject_styles__$1,
			__vue_script__$1,
			__vue_scope_id__$1,
			__vue_is_functional_template__$1,
			__vue_module_identifier__$1,
			browser,
			undefined
		  );


		var plugin = {
		  // eslint-disable-next-line no-undef
		  version: "5.2.10",
		  install: function install(Vue) {
			Vue.component(Slider.name, Slider);
			Vue.component(SliderItem.name, SliderItem);
		  },
		};


		var GlobalVue = null;
		if (typeof window !== 'undefined') {
		  GlobalVue = window.Vue;
		} else if (typeof global !== 'undefined') {
		  GlobalVue = global.Vue;
		}
		if (GlobalVue) {
		  GlobalVue.use(plugin);
		}	
	
	</script>
	

</body>
</html>