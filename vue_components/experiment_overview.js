Vue.component('vue-experiment-overview',  <!-- NOTE:  Only lower cases in component names! -->
    {
        props:   {		<!-- NOTE:  Only lower cases in props names! -->
			experiment_data: {
                required: true
            },

			url_base: {
                type: String,
                required: true
            },

			highlighted: {
                required: true
            }           
		},
		

        template: `
            <div class='experiment' v-bind:class="{'highlight': is_selected()}">  <!-- Outer container -->

				<a v-bind:href="repo_url_base + url_base + '/' + experiment_data.filename + '.ipynb'" style='font-size:13px' target='_blank'>{{experiment_data.filename}}.ipynb</a>
                 &nbsp; <a v-bind:href="repo_alt_url_base + url_base + '/' + experiment_data.filename + '.ipynb'" style='font-size:13px' target='_blank'>(alt. source; not recommended)</a>
				<br>
				<span style='font-weight:bold; font-size:13px;  color: #666; text-transform: uppercase'>{{experiment_data.title}}</span>
				<br>
				
				<span v-if="experiment_data.log" style='font-size:11px; margin-left:15px'>
					<a v-bind:href="logs_url_base + url_base + '/' + experiment_data.filename + '.log.htm'"  target='_blank'>VIEW log file (additional visualization)</a>
				</span>
				
				<p v-html="experiment_data.description" style='font-size:11px; text-align: left'>
				</p>

                <p style='font-size:11px; text-align: left'>
                <b>EXPERIMENT TAGS:</b> {{experiment_data.tags}}
                </p>		
						
            </div>		<!-- End of outer container -->
            `,



		// The entries below are just EXAMPLES (not actually used)
		
		
        data: function() {		
            return {
				//repo_url_base: "https://github.com/BrainAnnex/life123/blob/main/experiments/",
                repo_url_base: "http://155.248.202.124:8080/github/BrainAnnex/life123/blob/main/experiments/",
                repo_alt_url_base: "https://nbviewer.org/github/BrainAnnex/life123/blob/main/experiments/",
				logs_url_base: "https://brainannex.github.io/life123/experiments/"
            }
        },



        // ----------------  COMPUTED  -----------------
        computed: {

        },



        // ----------------  METHODS  -----------------
        methods: {
            is_selected() {
                //console.log("In is_selected()");
                //console.log(this.highlighted);
                //console.log(this.experiment_data.tags);
                return this.highlighted.some(item => this.experiment_data.tags.includes(item));
            }
        }  // METHODS

    }
); // end component