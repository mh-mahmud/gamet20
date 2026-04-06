<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Betoption extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('date');
    }

    public function show_in_play_bet() {
        $data = [];
        $get_data = $this->db->query("SELECT * FROM matchname WHERE active_status=1 AND status=1 ORDER BY ending_time")->result();

        /*foreach($get_data as $val) {
            // -- code for ending time
            $current_time = time();
            $end_time = strtotime($val->ending_time);
            if($current_time > $end_time) {
                $this->db->query("UPDATE matchname SET active_status=6 WHERE id='{$val->id}' LIMIT 1");
            }
        }*/

        $data['get_data'] = $get_data;
        $this->load->view('in_play', $data);
    }

    public function show_live_match_bet() {
        $data = [];
        $get_data2 = $this->db->query("SELECT * FROM matchname WHERE active_status IN(2,6) AND status=1 ORDER BY ending_time")->result();

        foreach($get_data2 as $val) {
            $current_time = time();
            $game_time = strtotime($val->starting_time);
            $diff = ($game_time - $current_time) / 60;
            if($diff<=1 && $diff > -1) {
                $this->db->query("UPDATE matchname SET active_status=6 WHERE id='{$val->id}' LIMIT 1");
            }

            // -- code for ending time
            $end_time = strtotime($val->ending_time);
            if($current_time > $end_time) {
                $this->db->query("UPDATE matchname SET active_status=6 WHERE id='{$val->id}' LIMIT 1");
            }
        }

        $data['get_data2'] = $get_data2;
        $this->load->view('live_matches', $data);
    }

    public function show_upcoming_match_bet() {
        $data = [];
        $get_data3 = $this->db->query("SELECT * FROM matchname WHERE active_status=3 AND status=1 ORDER BY starting_time")->result();
        foreach($get_data3 as $val) {
            $current_time = time();
            $game_time = strtotime($val->starting_time);
            $diff = ($game_time - $current_time) / 60;
            if($diff<45) {
                $this->db->query("UPDATE matchname SET active_status=2 WHERE id='{$val->id}' LIMIT 1");
            }
        }
        $data['get_data3'] = $get_data3;

        // dd($data['get_data3']);
        $this->load->view('upcoming_matches', $data);
    }

    // -- end new functions

    public function index() {
        $data = [];
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE active_status=1 AND status=1 ORDER BY id DESC")->result();
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_cricket() {
        $data = [];
        $sports_id = 2;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_cricket', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_football() {
        $data = [];
        $sports_id = 6;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_football', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_tennis() {
        $data = [];
        $sports_id = 8;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_tennis', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_basketball() {
        $data = [];
        $sports_id = 3;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_basketball', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_volleyball() {
        $data = [];
        $sports_id = 5;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_volleyball', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_badminton() {
        $data = [];
        $sports_id = 7;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_badminton', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_rugby() {
        $data = [];
        $sports_id = 11;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_rugby', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    public function get_bet_amfootball() {
        $data = [];
        $sports_id = 12;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=1 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/betoption/get_amfootball', $data);
        $this->load->view('customer/betoption/bet_all', $data);
    }

    // -- upcoming bet data here
    public function upcoming_get_bet_all() {
        $data = [];
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE active_status=2 AND status=1 ORDER BY id DESC")->result();
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_cricket() {
        $data = [];
        $sports_id = 2;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_cricket', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_football() {
        $data = [];
        $sports_id = 6;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_football', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_tennis() {
        $data = [];
        $sports_id = 8;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_tennis', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_basketball() {
        $data = [];
        $sports_id = 3;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_basketball', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_volleyball() {
        $data = [];
        $sports_id = 5;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_volleyball', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_badminton() {
        $data = [];
        $sports_id = 7;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_badminton', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_rugby() {
        $data = [];
        $sports_id = 11;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_rugby', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

    public function upcoming_get_bet_amfootball() {
        $data = [];
        $sports_id = 12;
        $data['get_data'] = $this->db->query("SELECT * FROM matchname WHERE sportscategory_id='{$sports_id}' AND active_status=2 AND status=1 ORDER BY id DESC")->result();
        // $this->load->view('customer/advanced/upcoming_get_bet_amfootball', $data);
        $this->load->view('customer/advanced/upcoming_get_bet_all', $data);
    }

}