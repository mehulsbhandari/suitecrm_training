<h2>Sapient Tawkto Configuration</h2>
<form id="Sapient_Tawkto_Setting_Form" name="Sapient_Tawkto_Setting_Form" method="POST">
  <div class="row">
    <div class="col-lg-12 col-sm-12">
      <div class="panel panel-primary">
        <div class="panel-heading"><b style="color: #ffffff;">Setting Interface</b></div>
        <div class="panel-body tab-content text-center">
          <div class="container-fluid">
            <div class="row" style=" padding-top: 19px; padding-bottom: 10px; background: #fff;">
              <div class="col-lg-6" style="font-size: larger;">
                <div>
                  <label>Status :</label>
                </div>
              </div>
              <div class="col-lg-6" style="text-align: left;font-size: larger;">
                <input type="radio" name="selected_status" id="selected_status" value="enable" {if $sapient_Tawkto_selected_status eq "enable"}checked="checked"{/if}>
                &nbsp; Enable &nbsp;
                <input type="radio" name="selected_status" id="selected_status" value="disable" {if $sapient_Tawkto_selected_status eq "disable"}checked="checked"{/if}>
                &nbsp; Disable
              </div>
            </div>
            <div class="row" style=" padding-top: 19px; padding-bottom: 10px; background: #fff;">
                <div class="col-lg-6" style="font-size: larger;">
                  <div>
                    <label>Select the user to assign records :</label>
                  </div>
                  <div>
                    <small class="form-text text-muted">It will assign Contacts and Tickets to the selected
                      user.</small>
                  </div>
                </div>
                <div class="col-lg-6" style="text-align: left;font-size: larger;">
                  <select id="selected_user" name="selected_user" class="form-control" style=" width: 50%;">
                    {{$sapient_Tawkto_selected_user}}
                  </select>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="settings-buttons">
    <input title="Save" class="button primary" type="submit" id="sapient_tawkto_setting_save" name="sapient_tawkto_setting_save" value="Save">&nbsp;
    <input title="Cancel" onclick="document.location.href='index.php?module=Administration&action=index'" class="button"
      type="button" name="cancel" value="Cancel">
  </div>
</form>