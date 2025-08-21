<?php 
global $wpdb;
$subid = $_GET['subid'];
?>
<div class="table_wrap">
    <h2>Subscription Details</h2>
<?php 
    
    $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
    $getStartDate = $wpdb->get_results("SELECT * FROM $SubscriptionDataTable WHERE id = $subid");
    
   ?>
    <table  class="rwd-table fmi_subscription_plans_table" style="margin-bottom:30px;">
        <thead>
            <tr>
                <th>Subscription Id</th>
                <th>Created On</th>
                <th>Company Name</th>
                <th>Plan Name</th>
                <th>Plan Frequency</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
           <?php foreach($getStartDate as $sp) :
                $subplanid = $sp->plan_id;
                $order = wc_get_order($sp->oder_id);
                $getCompanyName = get_post_meta($sp->oder_id, '_shipping_company', true);

                $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";

                $query1 = "SELECT duration FROM $SubscriptionPlansTable WHERE id = $subplanid";
                $query2 = "SELECT name FROM $SubscriptionPlansTable WHERE id = $subplanid";
                $getGFrequency = $wpdb->get_var($query1);
                $getName= $wpdb->get_var($query2);
            ?>
            <tr>
                <td><?php echo $sp->subscription_id; ?></td>
                <td><?php echo date('l j F Y', strtotime($sp->created_on)); ?></td>
                <td><?php echo  $getCompanyName; ?></td>
                <td><?php echo $getGFrequency; ?></td>
                <td><?php echo $getGFrequency." ".__('Days', 'fmi-product-subscription'); ?></td>
                <td class="active"><?php echo $sp->plan_status ?></td>
            </tr>
        <?php endforeach; ?>
          
                   
        </tbody>
    </table>

    <h2>Order Items</h2>

    <table id="fmi_subscription_plans_table" class="rwd-table fmi_subscription_plans_table">
        <thead>
            <tr>
                <th>No</th>
                <th>Delivery Date</th>
                <th>Next Order Date</th>
                <th>Order Creation Date</th>
                <th>Order Id</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
    <?php 
        $SubscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
        $SubscriptionPlans = $wpdb->get_results( "SELECT * FROM $SubscriptionPeriodTable where subscription_id = $subid");  
        $i = 1;
        // echo "<pre>";
        // print_r($SubscriptionPlans);
        // echo "</pre>";
        foreach($SubscriptionPlans as $sds){
               $ispaused =  $sds->ispaused;
               $status = $sds->status;
               $disabled = '';
               $buttonName = 'Skip Order';

               if($status == "Processing" || $status == "cancelled" || $status == "Complete"){
                $disabled = 'disabled';
               }
               if($ispaused == '1'){
                $disabled = 'disabled';
                $buttonName = 'Order Skipped';
               }

            ?>
            <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo date('l j F Y', strtotime($sds->start_date)); ?></td>
            <td><?php echo date('l j F Y', strtotime($sds->end_date)); ?></td>
            <?php if(!empty($sds->oder_id)){?>
            <td><?php echo get_the_date('l j F Y', $sds->oder_id); ?></td>
            <td><a target="_blank" href="<?php echo home_url("wp-admin/post.php?post=".$sds->oder_id."&action=edit")?>"><?php echo $sds->oder_id; ?></a></td>
            <td><?php 
         
            $tg_order = wc_get_order($sds->oder_id);
            echo $tg_order->get_total();  ?></td>
            <?php } else { ?>
                <td></td>
                    <td></td>
                    <td></td>
            <?php
            }
            if($ispaused == '1'):
            ?>
            <td><?php echo "Skiped"; ?></td>
            <?php else: ?>
            <td><?php echo $sds->status; ?></td>
            <?php endif; ?>
            <td><button class="<?php echo $disabled; ?> view_sub_order skip_admin_sub" data-id="<?php echo $sds->id; ?>" <?php echo $disabled; ?>><?php echo $buttonName; ?></button></td>

        </tr>
        <?php $i++; } ?>
           
        </tbody>
    </table>

    <a class="btn btn-info" href="<?php echo home_url('wp-admin/admin.php?page=fmi_product_subscription');?>">Back</a>


    <script>
        jQuery(document).ready(function($) {
          $("#fmi_subscription_plans_table tr").each(function(i){
            $(this).find('.skip_admin_sub').on('click',function(e){
                e.preventDefault();
                var button = $(this);

                var rowId = button.attr('data-id');
                var siteurl = '<?php echo home_url(); ?>'
        
                    $.ajax({
                    url: siteurl+'/wp-admin/admin-ajax.php',
                    
                    data: {'action':'skip_order_admin',
                            'rowId':rowId,
                            },
                    type:'post',
                    success: function(response) {
                    // Handle the AJAX response here
                    button.html("Order Skipped");
                    button.attr('disabled', 'disabled');
                        // location.reload();
                    },
                    error: function(error) {
                        // Handle AJAX errors here
                        console.error('AJAX error:', error);
                    }
                    })
                                
            })
          })
        });
       
    </script>