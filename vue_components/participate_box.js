Vue.component('vue-participate-box',  <!-- NOTE:  Only lower cases in component names! -->
    {
        props:   {		<!-- NOTE:  Only lower cases in props names! -->
			top_need: {
				type: Boolean,
				default: false
			},
			category: {
                type: String,
                required: true
            },
			roles: {
                required: true
            }
		},
		

        my_optional_component_metadata: 123,   <!-- Available thru this.$options.metadata -->

        template: `
            <div class='participate-box' style='margin-bottom: 20px'>  <!-- Outer container, serving as Vue-required template root.  OK to use a <section> instead -->

				<div class='rounded-box'>
					<p v-if="top_need" style='color: white; background-color: #222; padding: 8px; margin-top:0'><b>CURRENT TOP NEED!</b></p>
					
					<span style='color: gray'>General class:</span> <span v-html="category" style='color: brown; font-weight:bold'></span><br>
					
					<section v-for="(single_role, index) in roles">
						<hr>
						<table border=0>
							<tr>
								<td>
									<b>Skill set {{index+1}}</b>: 
								</td>
								<td>
									<i>{{single_role.skills}}</i>
								</td>								
							</tr>
							
							<tr>
								<td>&nbsp;</td>
								
								<td v-html="single_role.description">
								</td>
							</tr>
						</table>
					</section>
					
				</div>		
						
            </div>		<!-- End of outer container -->
            `,



		// The entries below are just EXAMPLES (not actually used)
		
		
        data: function() {		
            return {
				repo_url_base: "https://github.com/BrainAnnex/life123/blob/main/experiments/life_1D/",
				logs_url_base: " https://brainannex.github.io/life123/experiments/life_1D/"
            }
        },



        watch: {
            /*
            some_data_b() {
                console.log('The prop `some_data_b` has changed!');
            }
            */
        },



        mounted() {
			/* Note: the "mounted" Vue hook is invoked later in the process of launching this component
             */
            //console.log('The component is now mounted');
        },



        // ----------------  COMPUTED  -----------------
        computed: {

        },



        // ----------------  METHODS  -----------------
        methods: {

        }  // METHODS

    }
); // end component