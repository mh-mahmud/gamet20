<?php include(APPPATH . "views/customer/common/header.php"); ?>

        
<div id="wrapper-container">
    <div class="justify-content-center p-0 container-fluid" id="content-container">
        <div id="userProfile">

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12 card pl-0 pr-0 rounded-0 clearfix">

                <div class="container">

                    <div class="row">

                        <?php include(APPPATH . "views/customer/common/menu.php"); ?>

                        <div class="tab-content col-xl-10 col-lg-10 col-md-10 col-sm-12 col-xs-12 p-0">

                            <div id="my-bets" style="padding:20px">

                                <!-- FLASH MESSAGE -->
                                <?php include(APPPATH."views/customer/common/flash.php"); ?>

                                <h4>View Profile</h4>
                                <!-- Profile Area -->
                                <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th>Full Name</th>
                                                <td><?php echo $name; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Username</th>
                                                <td><?php echo $username; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Mobile No.</th>
                                                <td><?php echo $phone; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Email</th>
                                                <td><?php echo $email_add; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Referred By</th>
                                                <td><?php echo $sponsor_name; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Club</th>
                                                <td>
                                                    <form action="" method="POST">
                                                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

                                                    <select name="club_id" class=" form-control">
                                                        <option value="">-- select --</option>
                                                        <?php foreach($club_names as $val) : ?>
                                                            <option <?php echo ($club_id==$val->id) ? "selected" : ""; ?> value="<?php echo $val->id; ?>"><?php echo $val->club_name; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                    <!-- <button type="button" class="btn btn-dark mx-auto rounded-0 border-0 bg-yellow text-dark font-weight-bold mt-5">Change Club</button> -->

                                                    <input class="btn btn-dark mx-auto rounded-0 border-0 bg-yellow text-dark font-weight-bold mt-5" type="submit" name="submit" value="Change Club">

                                                    </form>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Profile Area -->
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

<!-- Notice panel -->
<?php include(APPPATH . "views/notice_panel.php"); ?>

<!-- Footer -->
<?php //include(APPPATH . "views/customer/common/footer.php"); ?>
<?php include(APPPATH . "views/footer.php"); ?>