Vue.component('vue-fetch-note',  <!-- NOTE:  Only lower cases in component names! -->
    {
        props: ['note_id'],  <!-- NOTE:  Only lower cases in props names! -->
        /*  some_data_a:
            some_data_b:
         */

        my_optional_component_metadata: 123,   <!-- Available thru this.$options.metadata -->

        template: `
            <div>  <!-- Outer container, serving as Vue-required template root.  OK to use a <section> instead -->

			<span style='color:gray'><i>Note ID {{note_id}} to be added below...</i></span><br>
			
			<div class="notes" v-html="body_of_note">
                <!-- Body of Note, and status of last edit  -->
                
            </div>
			
			
			
            <!-- Status info -->
            <span v-if="waiting" class="waiting">Fetching the note...</span>
            <span v-bind:class="{'error-message': error, 'status-message': !error }">{{status_message}}</span>

            </div>		<!-- End of outer container -->
            `,



        data: function() {
            return {
				body_of_note: "Retrieving note id " + this.note_id + "...",

                waiting: false,         // Whether any server request is still pending
                error: false,           // Whether the last server communication resulted in error
                status_message: "future status message"      // Message for the user about the status of the last operation (NOT used for "waiting" status)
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
		    this.get_note_from_server(this.note_id);  	// Fetch contents of existing Note from the server
        },



        // ----------------  COMPUTED  -----------------
        computed: {
            example() {
                return "TBA";
            }
        },



        // ----------------  METHODS  -----------------
        methods: {
            foo() {
                console.log("In foo");
            },



            /*
                SERVER CALLS
             */

            get_note_from_server(note_id)
            /* Initiate request to server, to fetch the contents of an existing Note
             */
            {
                // Send the request to the server, using a GET
                let url_server = `https://life2d.org/BA/api/simple/remote_access_note/${note_id}`;
                //let post_obj = {item_id: record_id, rel_name: rel_name, dir: dir};
                console.log(`About to contact the server at ${url_server}`);
                //console.log(post_obj);

                this.waiting = true;
                this.status_message = "";   // Clear any message from the previous operation
                this.error = false;         // Clear any error from the previous operation

                // Initiate asynchronous contact with the server
                ServerCommunication.contact_server(url_server,
                            {payload_type: "TEXT",
                             callback_fn: this.finish_get_note_from_server
							});
            },

            finish_get_note_from_server(success, server_payload, error_message, custom_data)
            // Callback function to wrap up the action of get_data_from_server() upon getting a response from the server
            {
                console.log("Finalizing the get_data_from_server operation...");
                if (success)  {     // Server reported SUCCESS
                    console.log("    server call was successful; it returned: ", server_payload);
                    this.status_message = `Operation completed`;
                    this.body_of_note = server_payload;
                }
                else  {             // Server reported FAILURE
                    this.error = true;
                    this.status_message = `FAILED operation: ${error_message}`;
                    this.body_of_note = "Unable to retrieve note contents. " + error_message;
                }

                // Final wrap-up, regardless of error or success
                this.waiting = false;      // Make a note that the asynchronous operation has come to an end
                //...
            }

        }  // METHODS

    }
); // end component