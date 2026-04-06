<?php if( $val->answer_type == 'TEAM_NAME' ) { ?>

<div>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_1); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_2); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>
</div>

<?php } else if( $val->answer_type == 'TEAM_NAME_WITH_DRAW' ) { ?>

<div>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_1); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_2); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="Draw" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>
</div>

<?php } else if( $val->answer_type == 'TEAM_NAME_WITH_TIE' ) { ?>

<div>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_1); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_2); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="Tie" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>
</div>

<?php } else if( $val->answer_type == 'TEAM_NAME_WITH_NOGOAL' ) { ?>
<div>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_1); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="<?php echo ucwords($title_2); ?>" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_title" class="control-label mb-1">Answer</label>
              <input name="first_option_title[]" type="text" class="form-control" value="No Goal" required>
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group has-success">
              <label for="first_option_coin" class="control-label mb-1">Coin</label>
              <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
          </div>
        </div>
    </div>
</div>

<?php } else if( $val->answer_type == 'CUSTOM' ) { ?>

  <?php foreach( $get_data as $val ) : ?>
    <div>
      <div class="row">
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group has-success">
                <label for="first_option_title" class="control-label mb-1">Answer</label>
                <input name="first_option_title[]" type="text" class="form-control" value="<?php echo $val->answer; ?>" required>
            </div>
          </div>

          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group has-success">
                <label for="first_option_coin" class="control-label mb-1">Coin</label>
                <input autocomplete="off" name="first_option_coin[]" type="text" class="form-control" required>
            </div>
          </div>
      </div>
    </div>
  <?php endforeach; ?>

<?php } ?>