(function (jQ) {

    var elementExists = document.getElementById("userProfile");
    if (elementExists != null) {
        var userProfile = new Vue({
            el: '#userProfile',
            data: {
                profile: {},
                message_frm: {},
                clubHistory: [],
                clubHistoryErr: '',
                transactionHistory: [],
                trxnHistoryErr: '',
                messages: [],
                messagesErr: '',
                replyMessageError: '',
                threadedMessages: [],
                profileEditErrors: {},
                club: {},
                clubs: [
                    {club_id: '', club_title: 'Select'}
                ],
                sponsors: [
                    {sponsor_id: '', sponsor_title: 'Select'}
                ],
                sponsor: null,
                disabledSubmit: false,
                club_or_sponsor_modal_label: '',
                club_or_sponsor_save_method: '',

                total_club_amounts: {
                    total_club_commission: 0.00,
                    total_club_bet: 0.00,
                },
            },
            mounted: function () {
                this.getMemberProfile();
            },
            methods: {
                get_clubs: function get_clubs(search, loading) {
                    loading(true);

                    var payload = {terms: search};

                    this.$http.get(base_url + 'clubs/get_clubs_by_terms', {params: payload}, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {
                        response.status;
                        response.statusText;

                        this.clubs = response.body;
                        loading(false);
                    }, function (errorResponse) {
                        loading(false);
                        this.clubs = [];
                    });
                },
                get_sponsors: function get_sponsors(search, loading) {
                    loading(true);

                    var payload = {terms: search};

                    this.$http.get(base_url + 'member/get_sponsors_by_terms', {params: payload}, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {
                        response.status;
                        response.statusText;

                        this.sponsors = response.body;
                        loading(false);
                    }, function (errorResponse) {
                        loading(false);
                        this.sponsors = [];
                    });
                },
                getMemberProfile: function getMemberProfile() {
                    this.$http.get(base_url + 'member/get_profile/', {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {

                        response.status;
                        response.statusText;
                        this.profile = response.body;
                        if (this.profile.club_id > 0) {
                            this.club = {club_id: this.profile.club_id, club_title: this.profile.club_title};
                        }
                        if (this.profile.sponsor_id > 0) {
                            this.sponsor = {sponsor_id: this.profile.sponsor_id, sponsor_title: this.profile.sponsor_title};
                        }
                        var hash = window.location.hash;
                        if(hash)
                        {
                            jQ(hash+"-tab").trigger("click");
                            if(hash == "#v-pills-messages")
                            {
                                this.get_user_inbox_messages(this.profile.user_id);
                            }
                        }
                    }, function (errorResponse) {
                        
                    });
                },
                get_user_club_history: function get_user_club_history(user_id) {
                    this.$http.get(base_url + 'member/club_history/' + user_id, {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        this.clubHistory = response.body;
                        this.calculate_total_club_commission();
                    }, function (errorResponse) {
                        this.clubHistoryErr = errorResponse.body.error.msg;
                    });
                },
                get_user_transaction_history: function get_user_club_history(user_id) {
                    this.$http.get(base_url + 'member/transaction_history/' + user_id, {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        this.transactionHistory = response.body;

                    }, function (errorResponse) {
                        this.trxnHistoryErr = errorResponse.body.error.msg;
                    });
                },
                get_user_inbox_messages: function get_user_inbox_messages(user_id) {
                    this.messagesErr = '';
                    this.messages = [];

                    this.$http.get(base_url + 'member/user_inbox_messages/' + user_id, {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        this.messages = response.body;

                    }, function (errorResponse) {
                        this.messagesErr = errorResponse.body.error.msg;
                    });
                },
                get_user_sent_messages: function get_user_sent_messages(user_id) {
                    this.messagesErr = '';
                    this.messages = [];

                    this.$http.get(base_url + 'member/user_sent_messages/' + user_id, {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        this.messages = response.body;

                    }, function (errorResponse) {
                        this.messagesErr = errorResponse.body.error.msg;
                    });
                },
                get_threaded_messages: function get_threaded_messages(message_id) {
                    this.$http.get(base_url + 'member/get_threaded_messages/' + message_id, {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {

                        response.status;
                        response.statusText;
                        this.threadedMessages = response.body;
                    }, function (errorResponse) {

                    });
                },
                open_cange_pwd_modal: function open_cange_pwd_modal() {
                    jQ('#change-password-modal').modal('show');
                },
                open_balance_transfer_modal: function open_balance_transfer_modal() {
                    jQ('#balance-transfer-modal').modal('show');
                },
                reply_message_modal: function reply_message_modal(message_id) {
                    if (message_id != undefined) {
                        this.get_threaded_messages(message_id);
                        this.message_frm.message_id = message_id;
                    } else {
                        this.threadedMessages = [];
                    }

                    jQ('#reply-message-modal').modal('show');
                },
                
                reply_message: function reply_message(e, user_id) {
                    
                    show_spinner();
                    
                    e.preventDefault();
                    this.disabledSubmit = true;

                    var msg_obj = {message: this.message_frm.message, from_id: user_id};
                    this.threadedMessages.push(msg_obj);

                    var vm = this;

                    var payload = this.message_frm;
                    payload.user_id = user_id;

                    this.replyMessageError = '';

                    this.$http.post(base_url + 'member/reply_message/' + user_id, payload, {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {

                        response.status;
                        response.statusText;

                        this.message_frm.message = '';
                        this.disabledSubmit = false;
                        $("#threaded_messages").animate({scrollTop: $('#threaded_messages')[0].scrollHeight}, 1000);
                        
                        hide_spinner();

                    }, function (errorResponse) {
                        this.replyMessageError = errorResponse.body.error.msg;
                        this.disabledSubmit = false;
                        hide_spinner();
                    });
                },
                save_sponsor_and_club_confirmation_modal: function save_sponsor_confirmation_modal(club_or_sponsor, modal_label) {
                    this.profileEditErrors = {};
                    this.profile.cnf_password = '';

                    this.club_or_sponsor_modal_label = modal_label;
                    this.club_or_sponsor_save_method = club_or_sponsor;
                    jQ('#save_sponsor_and_club_confirmation_modal').modal();
                },
                save_sponsor_and_club_info: function save_sponsor_and_club_info(user_id) {
                    if (this.club_or_sponsor_save_method == 'club') {
                        this.save_club(user_id);
                    } else {
                        this.save_sponsor(user_id);
                    }
                },
                save_club: function save_club(user_id) {

                    var payload = {club: this.club, profile: this.profile};

                    if (this.club.club_id != '') {
                        this.$http.post(base_url + 'member/update_club/' + user_id, payload, {
                            headers: {
                                'content-type': 'application/json'
                            },
                        }).then(function (response) {

                            this.disabledSubmit = false;

                            response.status;
                            response.statusText;

                            jQ('#save_sponsor_and_club_confirmation_modal').modal('hide');

                            this.profileEditErrors = {};
                            this.profile.cnf_password = '';

                        }, function (errorResponse) {

                            this.profileEditErrors = errorResponse.body.error.msg;
                            this.disabledSubmit = false;
                            hide_spinner();
                        });
                    }
                },
                save_sponsor: function save_sponsor(user_id) {

                    show_spinner();

                    var payload = {sponsor: this.sponsor, profile: this.profile};

                    if (this.sponsor.sponsor_id != '') {
                        this.$http.post(base_url + 'member/update_sponsor/' + user_id, payload, {
                            headers: {
                                'content-type': 'application/json'
                            },
                        }).then(function (response) {

                            this.disabledSubmit = false;

                            response.status;
                            response.statusText;

                            jQ('#save_sponsor_and_club_confirmation_modal').modal('hide');

                            this.profileEditErrors = {};
                            this.profile.cnf_password = '';

                        }, function (errorResponse) {

                            this.profileEditErrors = errorResponse.body.error.msg;
                            this.disabledSubmit = false;

                            hide_spinner();
                        });
                    }
                },
                calculate_total_club_commission: function calculate_total_club_commission() {

                    var total_club_commission = 0.00, total_club_bet = 0.00;
                    this.clubHistory.forEach(function (ch) {
                        var ca = (ch.commission_amount != null) ? parseFloat(ch.commission_amount) : 0.00;
                        var cb = (ch.bet_amount != null) ? parseFloat(ch.bet_amount) : 0.00;
                        total_club_commission += ca;
                        total_club_bet += cb;
                    });

                    this.total_club_amounts = {
                        total_club_commission: total_club_commission,
                        total_club_bet: total_club_bet,
                    };
                },
            },
        });
    }
})(jQuery);