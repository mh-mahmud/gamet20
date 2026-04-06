<?php
error_reporting(E_ALL);

require('Pusher.php'); 
$app_id = 'xxx'; 
$app_key = 'xxx';
$app_secret = 'xxx';

class MyLogger {
  public function log( $msg ) {
    print_r( $msg . "<br />" );
  }
}

$pusher = new Pusher($app_key, $app_secret, $app_id);
$logger = new MyLogger();
$pusher->set_logger( $logger );

$data['message'] = 'hello world';
$result = $pusher->trigger('test_channel', 'my_event', $data);
$logger->log( "---- My Result ---" );
$logger->log( $result );