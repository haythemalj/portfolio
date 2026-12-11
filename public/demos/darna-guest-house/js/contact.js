$(document).ready(function(){
    
    (function($) {
        "use strict";

    // validate contactForm form
    $(function() {
        $('#contactForm').validate({
            rules: {
                name: {
                    required: true,
                    minlength: 2
                },
                subject: {
                    required: true,
                    minlength: 4
                },
                number: {
                    required: true,
                    minlength: 5
                },
                email: {
                    required: true,
                    email: true
                },
                message: {
                    required: true,
                    minlength: 20
                }
            },
            messages: {
                name: {
                    required: "Please enter your name.",
                    minlength: "Your name needs at least 2 characters."
                },
                subject: {
                    required: "Please add a subject.",
                    minlength: "The subject needs at least 4 characters."
                },
                email: {
                    required: "Please enter your email address.",
                    email: "Please enter a valid email address."
                },
                message: {
                    required: "Please tell us your dates and number of guests.",
                    minlength: "Please add a little more detail (20 characters or more)."
                }
            },
            submitHandler: function(form) {
                // Demo site: nothing is sent. Show the confirmation and clear the form.
                $('.modal').modal('hide');
                $('#success').modal('show');
                form.reset();
            }
        })
    })
        
 })(jQuery)
})