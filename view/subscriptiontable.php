<?php 
global $wpdb;
?>
<div class="table_wrap">
    <h2>Subscription Details</h2>
    <table id="subscription_data_tables" class="rwd-table fmi_subscription_plans_table table table-striped subscription_table_main">
        <thead>
            <tr>
                <th>No</th>
                <th>Subscription Id</th>
                <th>Created On</th>
                <th>Company Name</th>
                <th>Plan Name</th>
                <th>Plan Frequency</th>
                <th>Next Delivery Date</th>
                <th class="no-sort">Status</th>
                <th class="no-sort">Order Details</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php
        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
        $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
          $i=1; 

        // $items_per_page = 20;
        // $page = isset( $_GET['cpage'] ) ? abs( (int) $_GET['cpage'] ) : 1;
        // $offset = ( $page * $items_per_page ) - $items_per_page;


        $query = "SELECT sd.*, GROUP_CONCAT(sp.start_date) as startdate
            FROM {$wpdb->prefix}fmi_product_subscription_data sd 
            INNER JOIN {$wpdb->prefix}fmi_product_subscription_periods sp ON sd.id = sp.subscription_id
            GROUP BY sd.id";

        $total_query = "SELECT COUNT(1) FROM (${query}) AS combined_table";
        $total = $wpdb->get_var($total_query);

       // $SubscriptionPlans = $wpdb->get_results($query.' ORDER BY sp.start_date DESC LIMIT '.$offset.', '.$items_per_page, OBJECT);
       $SubscriptionPlans = $wpdb->get_results($query);

        foreach($SubscriptionPlans as $sp){ 
        $subplanid = $sp->plan_id;
        $query1 = "SELECT duration FROM $SubscriptionPlansTable WHERE id = $subplanid";
        $query2 = "SELECT name FROM $SubscriptionPlansTable WHERE id = $subplanid";
        $getGFrequency = $wpdb->get_var($query1);
        $getName= $wpdb->get_var($query2);

        $order = wc_get_order($sp->oder_id);
        $getCompanyName = get_post_meta($sp->oder_id, '_shipping_company', true);
        if(!empty($order)){
            $ordertotal = $order->get_total();
        }

        $subscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
        $s_id = $sp->id;
        $getStartDate = $wpdb->get_results("SELECT start_date FROM $subscriptionPeriodTable WHERE subscription_id =  $s_id");
 
        $nextOrderDate = '';

        foreach($getStartDate as $startdate){
        $sd = Date('Y-m-d', strtotime($startdate->start_date));

        $curentDate = Date('Y-m-d');
        if($sd > $curentDate){
            $nextOrderDate = $sd;
            break;     
          }
        }

        $disabled = "";
        $buttonText = "Cancel Subscriptions";

        if($sp->plan_status == 'cancelled'){
            $disabled = 'disabled';
            $buttonText = "Subscriptions Canceled";
        }
    ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $sp->subscription_id; ?></td>
            <td data-order ="<?php echo strtotime($nextOrderDate); ?>" ><?php echo date('l j F Y', strtotime($sp->created_on)); ?></td>
            <td><?php echo $getCompanyName; ?></td>
            <td><?php echo $getName; ?></td>
            <td><?php echo $getGFrequency." ".__('Days', 'fmi-product-subscription'); ?></td>
            <!-- <td><a target="_blank" href="<?php echo home_url("wp-admin/post.php?post=".$sp->oder_id."&action=edit")?>"><?php echo $sp->oder_id; ?></a></td> -->
            
            <?php if(!empty($nextOrderDate)){ ?>
                <td data-order ="<?php echo strtotime($nextOrderDate); ?>" ><?php  echo date('l j F Y',   strtotime($nextOrderDate)); ?></td>
            <?php    }else{ ?>
                <td><?php  echo "All cycles are done";  ?></td>
              <?php } ?>
           
            <td class="no-sort <?php echo $sp->plan_status; ?>"><?php echo $sp->plan_status; ?></td>
            <!-- <td><?php //echo $ordertotal; ?></td> -->
            <td><a class="view_sub_order" target="_blank" href='<?php echo home_url("wp-admin/admin.php?page=view_period&subid=".$sp->id)?>'><?php echo __('View Details', 'fmi-product-subscription'); ?></a></td>
            <td><button class="view_sub_order cancel_subscriptions_admin" data-row-id="<?php echo $sp->id;?>" data-order-id="<?php echo $sp->oder_id;?>" <?php echo $disabled; ?>><?php echo $buttonText; ?></button></td>
        </tr>
        <?php $i++; } ?>
           
        </tbody>
    </table>

    <!-- <div class="pagination_sub">
        <?php
    /*
        *
        * Here goes the loop
        *
        ***/
       // echo paginate_links( array(
                            //     'base' => add_query_arg( 'cpage', '%#%' ),
                            //     'format' => '',
                            //     'prev_text' => __('&laquo;'),
                            //     'next_text' => __('&raquo;'),
                            //     'total' => ceil($total / $items_per_page),
                            //     'current' => $page
                            // ));
                ?>
    </div> -->

</div>
<!-- 
<script>
    new DataTable('#subscription_data_tables');
</script> -->