(function (jQ) {

    var elementExistsStatement = document.getElementById("statementProfile");

    if (elementExistsStatement != null) {
        var user_id = document.getElementById("user_id").value;

        Vue.component('paginate', VuejsPaginate);

        var statementUser = new Vue({
            el: '#statementProfile',
            data: {
                transactionHistory: [],
                multiBetList: [],
                trxnHistoryErr: '',
                userDepositListError: '',
                userDeposits: [],
                userWithdrawListError: '',
                userWithdraws: [],
                betListError: '',
                userBets: [],
                pagination: {},
                drpDates: {},
                totalBalance: 0.00,
                totalCredit: 0.00,
                totalDebit: 0.00
            },
            mounted: function () {
                this.get_user_bets(user_id, 1);
            },
            methods: {
                get_user_bets: function get_user_bets(user_id, page) {

                    this.$http.get(base_url + 'member/bets/' + user_id + '/' + page, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {

                        response.status;
                        response.statusText;

                        this.userBets = response.body.data;
                        this.pagination = response.body.pagination;
                    }, function (errorResponse) {
                        this.betListError = errorResponse.body.error.msg;
                    });
                },
                get_user_deposits: function get_user_deposits(user_id, page) {

                    this.$http.get(base_url + 'member/deposits/' + user_id + '/' + page, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {

                        response.status;
                        response.statusText;

                        this.userDeposits = response.body.data;
                        this.pagination = response.body.pagination;
                    }, function (errorResponse) {
                        this.userDepositListError = errorResponse.body.error.msg;
                    });
                },
                get_user_withdraws: function get_user_withdraws(user_id, page) {

                    this.$http.get(base_url + 'member/withdraws/' + user_id + '/' + page, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {

                        response.status;
                        response.statusText;

                        this.userWithdraws = response.body.data;
                        this.pagination = response.body.pagination;
                    }, function (errorResponse) {
                        this.userWithdrawListError = errorResponse.body.error.msg;
                    });
                },
                withdraw_request_cancel: function withdraw_request_cancel(index, withdraw) {
                    var payload = withdraw;
                    this.$http.post(base_url + 'member/cancel_withdraw/', payload, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {
                        response.status;
                        response.statusText;
                        if (response.body.success) {
                            jQ('#user_balance').text('Balance (' + response.body.new_balance + ')');
                            var status_column = jQ('#v-pills-withdraw table tbody tr:eq(' + index + ') td:eq(4)');
                            var updated_at_column = jQ('#v-pills-withdraw table tbody tr:eq(' + index + ') td:eq(7)');
                            var action_column = jQ('#v-pills-withdraw table tbody tr:eq(' + index + ') td:eq(8)');
                            status_column.removeClass('text-yellow');
                            status_column.addClass('text-danger');
                            status_column.text('Cancelled');
                            action_column.html('');
                            updated_at_column.text(response.body.updated_at);
                        }
                    }, function (errorResponse) {
                        this.userWithdrawListError = errorResponse.body.error.msg;
                    });
                },
                get_trxn_color_class: function get_trxn_color_class(trxn_status) {
                    var txn_statuses = {
                        '-1': 'text-danger',
                        '0': 'text-danger',
                        '1': 'text-yellow',
                        '2': 'text-success'
                    };
                    return txn_statuses[trxn_status];
                },
                transaction_status_text: function transaction_status_text(value) {
                    var txn_statuses = {
                        '-1': 'Rejected',
                        '0': 'Cancelled',
                        '1': 'Pending',
                        '2': 'Completed'
                    };
                    return txn_statuses[value];
                },
                get_bet_status_color_class: function get_bet_status_color_class(bet) {
                    return (bet.status == -1 && bet.has_won == 2) ? 'text-info' : (bet.winner_selected == 0 || bet.winner_selected == null) ? 'text-yellow' : (bet.has_won == 1) ? 'text-success' : (bet.has_won == 2) ? 'text-info' : 'text-danger';
                },
                get_bet_status_text: function get_bet_status_text(bet) {
                    return (bet.status == -1 && bet.has_won == 2) ? 'Return By Admin' : (bet.winner_selected == 0 || bet.winner_selected == null) ? 'Pending' : (bet.has_won == 1) ? 'Won' : (bet.has_won == 2) ? 'Abandoned' : 'Lost';
                },
                get_bet_status_color_class_multi: function get_bet_status_color_class_multi(bet) {
                    return (bet.has_won == 2) ? 'text-info' : (bet.has_won == 0) ? 'text-yellow' : (bet.has_won == 1) ? 'text-success' : 'text-danger';
                },
                get_bet_status_text_multi: function get_bet_status_text_multi(bet) {
                    return (bet.has_won == 2) ? 'Return/Match Abandoned' : (bet.has_won == 0) ? 'Pending' : (bet.has_won == 1) ? 'Won' : 'Lost';
                },
                get_user_transaction_history: function get_user_transaction_history(user_id, page) {

                    this.trxnHistoryErr = '';

                    var payload = {}, queryString = '', endpoint = base_url + 'member/transaction_history/' + user_id + '/' + page;

                    if (this.drpDates.startDate !== undefined && this.drpDates.startDate !== undefined) {
                        payload.startDate = this.drpDates.startDate;
                        payload.endDate = this.drpDates.endDate;
                    }

                    if (Object.keys(payload).length > 0 && payload.constructor === Object) {
                        queryString = Object.keys(payload).map((key) => {
                            return encodeURIComponent(key) + '=' + encodeURIComponent(payload[key]);
                        }).join('&');

                        endpoint += '?' + queryString;
                    }

                    this.$http.get(endpoint, {
                        headers: {
                            'content-type': 'application/json'
                        }
                    }).then(function (response) {
                        response.status;
                        response.statusText;

                        this.transactionHistory = response.body.data;
                        this.pagination = response.body.pagination;

                        this.totalCredit = response.body.credit.total_credit;
                        this.totalDebit = response.body.debit.total_debit;

                        this.totalBalance = (parseFloat(this.totalCredit) - parseFloat(this.totalDebit)).toFixed(2);

                    }, function (errorResponse) {
                        this.trxnHistoryErr = errorResponse.body.error.msg;
                    });
                },
                next_page_bets: function next_page_bets(page) {
                    this.get_user_bets(user_id, page);
                },
                next_page_deposits: function next_page_deposits(page) {
                    this.get_user_deposits(user_id, page);
                },
                next_page_withdraws: function next_page_withdraws(page) {
                    this.get_user_withdraws(user_id, page);
                },
                next_page_transactions: function next_page_transactions(page) {
                    this.get_user_transaction_history(user_id, page);
                },
                updateDateRange: function updateDateRange(dates) {
                    this.drpDates.startDate = dates.startDate;
                    this.drpDates.endDate = dates.endDate;

                    this.get_user_transaction_history(user_id, 1);
                }
            }
        });
    }
})(jQuery);