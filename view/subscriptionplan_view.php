<?php 
global $wpdb;
?>
<div class="table_wrap">
    <h2>Subscription Plans</h2>
    <table id="fmi_subscription_plans_table" class="rwd-table fmi_subscription_plans_table">
        <thead>
            <tr>
                <th>Plan ID</th>
                <th>Plan Name</th>
                <th>Plan Frequency</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
        <?php
        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
        $SubscriptionPlans = $wpdb->get_results( "SELECT * FROM $SubscriptionPlansTable");  
        foreach($SubscriptionPlans as $sp){ ?>
          <tr>
            <td><?php echo $sp->id; ?></td>
            <td><?php echo $sp->name; ?></td>
            <td><?php echo $sp->duration; ?></td>
            <td class="edit_row">
                <form class="edit_row_form">
                    <input class="db_id_edit" type="text" value="<?php echo $sp->id; ?>" hidden> 
                    <input class="plan_name_edit" type="text" value="<?php echo $sp->name; ?>" hidden> 
                    <input class="plan_duration_edit" type="text" value="<?php echo $sp->duration; ?>" hidden> 
                    <button class="btn btn-success"  type="submit">Edit</button>
                </form>
                </td>
                <td class="delete_row">
                <form class="delete_row_form">
                    <input class="db_id" hidden="" type="text" value="<?php echo $sp->id; ?>"> 
                    <input class="tableName" hidden="" type="text" value="<?php echo $SubscriptionPlansTable; ?>"> 
                    <button class="btn btn-danger" name="delete_row_<?php echo $sp->id; ?>" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
           
        </tbody>
    </table>
    <div class="add_data table_small_width">
            <div colspan="2"><button class="w-100 btn btn-info">Add Subscription Plan</button></div>
        </div>
        <div class="add_form_data table_small_width">
            <form class="add_subscriptions_plan">
                    <div>
                        <div>
                            <input type="text" id="plan_name_fmisub" class="w-100" placeholder="Enter Plan Name">
                            <input type="text" id="plan_duration_fmisub" class="w-100" placeholder="Enter Duration">
                        </div>
                    </div>
                    <div>
                        <div class="buttons_container">
                            <button class="btn btn-success" type="submit">Add</button>
                            <button class="hide_frm btn btn-dark">Cancel</button>
                        </div>
                    </div> 
                </form>
            </div>
            <div class="update_form_data table_small_width">
            <form class="update_subscriptions_plan">
                    <div>
                        <div>
                            <input class="db_id_traget_row"  type="text" hidden> 
                            <input type="text" class="plan_name_fmisub_update" class="w-100" placeholder="Enter Plan Name">
                            <input type="text" class="plan_duration_fmisub_update" class="w-100" placeholder="Enter Duration">
                        </div>
                    </div>
                    <div>
                        <div class="buttons_container">
                            <button class="btn btn-success" type="submit">Update</button>
                            <button class="hide_frm btn btn-dark">Cancel</button>
                        </div>
                    </div> 
                </form>
            </div>
</div>