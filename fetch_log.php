<!DOCTYPE html>

<html>

<head>

	<link rel="stylesheet" type="text/css" href="common.css">
    <link rel="stylesheet" type="text/css" href="vue_components/fetch_note.css">
    
    <!-- JavaScript -->
    <script src="Vue2/vue2.js"></script>   <!-- Vue.js (version 2) -->
    <script src="server_communication/server_communication.js"></script>

</head>


<body>



<div id="vue-root-1">   <!-- Container for VUE COMPONENTS : the ROOT of the components below -->

<b>Vue-generated part:</b><br>

    <vue-fetch-note v-bind:note_id="1359">
    </vue-fetch-note>
    
    <vue-fetch-note v-bind:note_id="1467">
    </vue-fetch-note>    

<b>--- END of Vue-generated part ---</b><br>


</div>	<!--  ~~~~~~~~~~~~~~~~~~~~~  END of Vue root-1 element  ~~~~~~~~~~~~~~~~~~~~~  -->






<!-- Vue-related code (and other JS).  This must appear AFTER the Vue-containing elements.
     Using type="module" because it contains imports! 
  -->
  
<script src="vue_components/TBA.js"></script>


<script>
// Instantiation must come after the component definition
new Vue({
    el: '#vue-root-1',

    delimiters: ['[[', ']]'] ,  // Changing delimiters: requesting double SQUARE brackets, to avoid interfering with Flask

    data: {     // Global data for the whole page (Vue root element).  The entries below are just EXAMPLES (not actually used)
        content_array: "TBA",         

        result_array: [],

        status_message: "",          // Message for the user about the status of the last operation (NOT used for "waiting" status)
        error: false,                // Whether the last server communication resulted in error
        waiting: false               // Whether any server request is still pending
    },


    // ---------------------  METHODS  ----------------------

    methods:  {
        submit_query()
        //
        {
            const url_server = "/BA/api/get_filtered"
            console.log(`submit_query(): About to contact the server at ${url_server}`);

            var post_obj = {labels: this.labels,
                            key_name: this.key_name, key_value: this.key_value,
                            limit: this.limit};
            console.log(`post_obj:`);
            console.log(post_obj);

            // Initiate asynchronous contact with the server
            this.waiting = true;
            this.error = false;         // Clear any error from the previous operation
            this.status_message = "";

            ServerCommunication.contact_server(url_server,
                    {method: "POST", post_obj: post_obj, payload_type: "JSON", callback_fn: this.finish_submit_query});
        },


        finish_submit_query(success, server_payload, error_message)
        // Callback function to wrap up the action of submit_query() upon getting a response from the server
        {
            console.log("Finalizing the submit_query() operation...");

            if (success)  {     // Server reported SUCCESS
                console.log("    server call was successful; it returned: " , server_payload);
                // EXAMPLE:  [ {}, {} ]
                this.result_array = server_payload;
                this.status_message = `Data successfully retrieved`;
            }
            else  {             // Server reported FAILURE
                this.error = true;
                this.status_message = `FAILED retrieval of data. ${error_message}`;
            }

            // Final wrap-up, regardless of error or success
            this.waiting = false;      // Make a note that the asynchronous operation has come to an end
        }

    } // METHODS

});
</script>



</body>
</html>