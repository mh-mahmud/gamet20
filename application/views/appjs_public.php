<script src="<?php echo base_url(); ?>assets/js/jquery.validate.js"></script>
<script>

    $("form#login").on("submit", function(e) {
        e.preventDefault();

        var username = $("#user-username").val();
        var password = $("#user-password").val();
        var exObj = $("#login-btn");

        var url_prefix = "<?php echo base_url(); ?>";
        url = url_prefix + 'submit_user_login';
        red = url_prefix;

        // ajax request
        $.ajax({
            type: "POST",
            url: url,
            data: {
                username: username,
                password: password
            },
            beforeSend: function() {
                exObj.attr('disabled', true);
                exObj.text("Please wait.....");
            },
            dataType: 'json',
            success: function(data) {
                console.log(data);
                if(data.error == 0) {
                    $("#login-msg").show();
                    $("#login-msg").text(data.success_msg);
                    window.location = red;
                    return;
                }
                else if(data.error == 1) {
                    exObj.attr('disabled', false);
                    exObj.text("Sign In");
                    $("#login-msg").show();
                    $("#login-msg").text(data.error_msg);
                }
            },
            error:function(exception){
                console.log(exception);
            }
        });
    });
    // -- signin end

    $.validator.addMethod("checkUsername", function (value, element) {
        var isSuccess = 0;
        var url_prefix = "<?php echo base_url(); ?>";
        url = url_prefix + 'check_unique_username';
        $.ajax({
            url: url,
            data: {
                username: value
            },
            dataType: 'text',
            type: 'POST',
            async: false,
            success: function (msg) {
                // alert(msg)
                if (msg == 0) {
                    isSuccess = true;
                } else {
                    isSuccess = false;
                }
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
            }
        });
        return isSuccess;
    }, "Sorry, this username is already in used");

    // validate signup form on keyup and submit
    $("#signupForm").validate({

        rules: {
            full_name: "required",
            username: {
                required: true,
                minlength: 4,
                checkUsername: true
            },
            reg_club: "required",
            reg_password: {
                required: true,
                minlength: 6
            },
            confirm_password: {
                required: true,
                minlength: 6,
                equalTo: "#reg_password"
            },
            email: {
                required: true,
                email: true
            },
            mobile: {
                required: true
            },
        },
        messages: {
            full_name: "please enter your full name",
            // username: "username is required",
            reg_club: "please select a club",
            email: "email is required",
            mobile: "phone number is required",
            reg_password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 6 characters long"
            },
            confirm_password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 6 characters long",
                equalTo: "Please enter the same password as above"
            },
        },
        /*submitHandler: function(e) {

        }*/
    });

    showInPlayBet();
    showLiveMatchBet();
    showUpcomingMatchBet();

    function showInPlayBet() {
        $.ajax({
            type: 'POST',
            cache: false,
            url: "<?php echo base_url('show_in_play_bet'); ?>"
        }).done(function (response) {
            $("#in-play").html(response);
        });
    }

    function showLiveMatchBet() {
        $.ajax({
            type: 'POST',
            cache: false,
            url: "<?php echo base_url('show_live_match_bet'); ?>"
        }).done(function (response) {
            $("#live-matches").html(response);
        });
    }

    function showUpcomingMatchBet() {
        $.ajax({
            type: 'POST',
            cache: false,
            url: "<?php echo base_url('show_upcoming_match_bet'); ?>"
        }).done(function (response) {
            $("#upcoming-matches").html(response);
        });
    }

    // -- implement set timeout
    setInterval(function () {showInPlayBet()}, 5000);
    setInterval(function () {showLiveMatchBet()}, 30000);
    setInterval(function () {showUpcomingMatchBet()}, 200000);

    // -- add pusher code

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('127de18e098484849cfb', {
      cluster: 'ap2'
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
        console.log("Hello");
        showInPlayBet();
        showLiveMatchBet();
        showUpcomingMatchBet();
    });

    // -- end pusher code

    // Numeric only control handler
    jQuery.fn.ForceNumericOnly =
    function()
    {
        return this.each(function()
        {
            $(this).keydown(function(e)
            {
                var key = e.charCode || e.keyCode || 0;
                // allow backspace, tab, delete, enter, arrows, numbers and keypad numbers ONLY
                // home, end, period, and numpad decimal
                return (
                    key == 8 || 
                    key == 9 ||
                    key == 13 ||
                    key == 46 ||
                    key == 110 ||
                    key == 190 ||
                    (key >= 35 && key <= 40) ||
                    (key >= 48 && key <= 57) ||
                    (key >= 96 && key <= 105));
            });
        });
    };

    function showBetModal(coin, id) {
        var coin_rate = parseFloat(coin);
        var id = id;
        var url_prefix = "<?php echo base_url(); ?>";
        url = url_prefix + 'frontcontroller/check_init_bet';

        // ajax request
        $.ajax({
            type: "POST",
            url: url,
            data: {
                option_details_id: id,
                coin_rate: coin_rate,
            },
            dataType: 'json',
            success: function(data) {
                if(data.error==0) {
                    $("#betContent").html(data.get_data);
                    $("#betRequestModal").modal('show');

                    // -- start new code

                    // bet submission code
                    $("button.place_bid_custom_btn").on("click", function(e) {
                        e.preventDefault();

                        var optionDetailsId = $("#option_details_id").val();
                        var userBet = parseFloat($("#bet_stake").val());
                        var betRate = parseFloat($("#bet_coin").val());;
                        var exObj = $(this);

                        var url_prefix = "<?php echo base_url(); ?>";
                        url = url_prefix + 'submit_user_bet';

                        // ajax request
                        $.ajax({
                            type: "POST",
                            url: url_prefix + 'customeruser/submit_user_bet',
                            data: {
                                option_details_id: optionDetailsId,
                                user_bet: userBet,
                                bet_rate: betRate
                            },
                            beforeSend: function() {
                                exObj.attr('disabled', true);
                                exObj.text("Please wait.....");
                                $("#betQueue").hide();
                                // $('#betModalBox').modal('hide');
                            },
                            dataType: 'json',
                            success: function(data) {
                                exObj.attr('disabled', false);
                                exObj.text("Place Bet");

                                if(data.error == 0) {
                                    $("#betSuccessBox").show();
                                    $("#betSuccessBox").text(data.success_msg);
                                    setTimeout(function() {
                                        $("#betRequestModal").modal('hide');
                                    }, 1000);
                                }
                                else if(data.error == 1) {
                                    $("#betErrorBox").show();
                                    $("#betErrorBox").text(data.error_msg);
                                    $("#betQueue").show();
                                }
                                else if(data.error == 2 || data.error == 3) {
                                    $("#betErrorBox").show();
                                    $("#betErrorBox").text(data.error_msg);
                                    $("#betQueue").show();
                                }
                            },
                            error:function(exception){
                                console.log(exception);
                            }
                        });

                        /*console.log(optionDetailsId);
                        console.log(userBet);*/
                    });

                    // -- end new code

                }
                else if(data.error == 1) {
                    $("#loginModal").modal('show');
                }
                else if(data.error == 2 || data.error == 3) {

                }
                return;
            },
            error:function(exception){
                console.log(exception);
            }
        });

    }

    function calcFixAmount(amount, rate) {
        var total_stake = parseInt(amount);
        var possible_win = total_stake*parseFloat(rate);
        $("span#total_stake").text(total_stake);
        $("span#possible_win").text(possible_win);
        $("#bet_stake").val(total_stake);
    }

    function customBetAmount(rate) {
        var rate = parseFloat(rate);
        var fieldValue = $("#bet_stake").val();

        var total_stake = parseFloat(fieldValue);
        var possible_win = total_stake*rate;
        possible_win = possible_win.toFixed(2);

        if(total_stake < 5 || total_stake > 5000 || !total_stake) {
            $("#betErrorBox").show();
            $("#betErrorBox").text("Error! Bet limit is 5 to 5000");
            $(".place_bid_custom_btn").attr('disabled', true);
        }
        else {
            $("#betErrorBox").text("");
            $("#betErrorBox").hide();
            $(".place_bid_custom_btn").attr('disabled', false);
        }

        $("span#total_stake").text(total_stake);
        $("span#possible_win").text(possible_win);
    }

</script>