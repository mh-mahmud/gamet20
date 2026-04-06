(function (jQ) {

    var elementExistsClub = document.getElementById("clubProfile");
    if (elementExistsClub != null) {
        var user_id = document.getElementById("user_id").value;

        Vue.component('paginate', VuejsPaginate);

        var clubProfile = new Vue({
            el: '#clubProfile',
            data: {

                clubHistory: [],
                clubHistoryErr: '',
                userClubError: '',
                userClubMembers: [],
                clubMemberUsername: '',
                total_club_amounts: {
                    total_club_commission: 0.00,
                    total_club_bet: 0.00,
                },
                pagination: {},
            },
            mounted: function () {
                this.get_user_club(user_id, 1);
            },
            methods: {
                get_user_club: function get_user_club(user_id, page) {

                    this.$http.get(base_url + 'member/club/' + user_id + '/' + page, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        this.userClubMembers = response.body.data;
                        this.pagination = response.body.pagination;

                    }, function (errorResponse) {
                        this.userClubError = errorResponse.body.error.msg.clubMembersError;
                    });
                },
                get_total_club_commission: function get_total_club_commission(userClubMembers) {
                    var total_bet = 0.00, total_club_commission = 0.00;
                    userClubMembers.map(function (userClubMember) {
                        total_bet += parseFloat(userClubMember.total_bet);
                        total_club_commission += parseFloat(userClubMember.earned_club_commission);
                    }, total_bet, total_club_commission);
                    return {"total_bet": total_bet.toFixed(2), "total_club_commission": total_club_commission.toFixed(2)};
                },
                get_user_club_history: function get_user_club_history(user_id, page) {
                    this.$http.get(base_url + 'member/club_history/' + user_id + '/' + page, {
                        headers: {
                            'content-type': 'application/json'
                        },
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        this.clubHistory = response.body.data;
                        this.pagination = response.body.pagination;
                        this.calculate_total_club_commission();
                    }, function (errorResponse) {
                        this.clubHistoryErr = errorResponse.body.error.msg;
                    });
                },
                search_club_member_by_username: function search_club_member_by_username(page) {
                    var payload = {q: this.clubMemberUsername}, esc = encodeURIComponent, endpoint_uri = base_url + 'member/club/' + user_id + '/' + page;
                    this.userClubError = '';

                    var query_str = Object.keys(payload)
                            .map(function (k) {
                                return esc(k) + '=' + esc(payload[k]);
                            }).join('&');

                    if (query_str.length > 2) {
                        endpoint_uri += '?' + query_str;
                    }

                    this.$http.get(endpoint_uri, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        
                        this.userClubMembers = response.body.data;
                        this.pagination = response.body.pagination;

                    }, function (errorResponse) {
                        this.userClubError = errorResponse.body.error.msg.clubMembersError;
                    });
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
                next_page_club_members: function next_page_club_members(page) {
                    this.get_user_club(user_id, page);
                },
                next_page_club_history: function next_page_club_history(page) {
                    this.get_user_club_history(user_id, page);
                },
            },
        });
    }
})(jQuery);