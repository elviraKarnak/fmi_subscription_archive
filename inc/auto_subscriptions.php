<?php
if( !class_exists( 'FMI_Product_Subscription_autocornjobs') ){
    class FMI_Product_Subscription_autocornjobs {
        public function __construct(){
              // Hook your custom function to the scheduled event
            add_action('wp', array($this,'subscription_schedule_cron'));
            add_action('wp', array($this,'subscription_status_schedule_cron'));
            add_action('subscription_autoorder', array($this, 'subscription_autoorder_cb'));
            add_action('subscribtion_status_update', array($this, 'subscribtion_status_update_cb'));
          }  


            function subscription_schedule_cron() {
              if (!wp_next_scheduled('subscription_autoorder')) {
                  wp_schedule_event(time(), 'once_a_day', 'subscription_autoorder');
              }
            }
      
          function subscription_status_schedule_cron() {
            if (!wp_next_scheduled('subscribtion_status_update')) {
                wp_schedule_event(time(), 'once_a_day', 'subscribtion_status_update');
            }
          }

      function subscribtion_status_update_cb(){
        global $wpdb; 
        $subscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
        $getendDate_query = "SELECT * FROM $subscriptionPeriodTable WHERE status IN ('Processing','Processing (New Cycle Generated)') ORDER BY created_on DESC";
        $getendDates = $wpdb->get_results($getendDate_query);
        foreach($getendDates as $results){
          $enddate =  date("Y-m-d", strtotime($results->end_date));
          $today = date("Y-m-d");

          if(strtotime($today) >= strtotime($enddate)){
            $updated_data = array(
              'status' =>  'Complete'
            );
            $where_clause = array('id' => $results->id);
            $updated = $wpdb->update($subscriptionPeriodTable, $updated_data, $where_clause);
          }

        }



      }

    
    function subscription_autoorder_cb() {
        global $wpdb;

        $SubscriptionDataTable   = $wpdb->prefix."fmi_product_subscription_data";
        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
        $subscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
        $subscriptionItems       = $wpdb->prefix."fmi_product_subscription_periods_items";
        $fmi_postmeta            = $wpdb->prefix."postmeta";
        
        $getActiveSubscribtions_query = $wpdb->prepare(
            "SELECT sd.*, GROUP_CONCAT(sp.id ORDER BY sp.id asc) as period_id
            FROM {$wpdb->prefix}fmi_product_subscription_data sd 
            INNER JOIN {$wpdb->prefix}fmi_product_subscription_periods sp ON sd.id = sp.subscription_id
            WHERE sd.plan_status = %s
            AND sp.status = %s
            AND sp.ispaused = %s
            GROUP BY sd.id
            ORDER BY sd.created_on DESC",
            'active',
            'Pending',
            0,
        );
        
        $getActiveSubscribtions = $wpdb->get_results($getActiveSubscribtions_query);
        
        // echo "<pre>";
        // print_r($getActiveSubscribtions);
        // echo "</pre>";
        
        if($getActiveSubscribtions){
          foreach($getActiveSubscribtions as $activeSubscribtions){
            foreach(explode(",", $activeSubscribtions->period_id) as $spid){
              $getStartDate_query = "SELECT start_date FROM $subscriptionPeriodTable WHERE id = '$spid' ORDER BY created_on DESC";

              $ifalreadyEsxits =  $wpdb->get_results("SELECT post_id FROM $fmi_postmeta WHERE meta_key = '_subscriptions_period_id' AND AND meta_value = '$spid'");
              
              $startDate = $wpdb->get_var($getStartDate_query);
             
              $startDate = $wpdb->get_var($getStartDate_query);
              $nextOrderDate = date("Y-m-d", strtotime($startDate. ' - 7 days'));

              $currentDate = date("Y-m-d");
              if((strtotime($nextOrderDate) <= strtotime($currentDate)) && empty($ifalreadyEsxits)){
      
               $deliveryDate =  $startDate;
               $oldOrderId = $activeSubscribtions->oder_id;
               $old_order = wc_get_order(intval($oldOrderId));
               $user_id = $old_order->get_user_id();

               $billing_address = [];
               $shipping_address = [];
               
               $billing_address['first_name'] =  get_user_meta($user_id, 'billing_first_name', true);
               $billing_address['last_name'] =  get_user_meta($user_id, 'billing_last_name', true);
               $billing_address['company'] =  get_user_meta($user_id, 'billing_company', true);
               $billing_address['email'] =  get_user_meta($user_id, 'billing_email', true);
               $billing_address['phone'] =  get_user_meta($user_id, 'billing_phone', true);
               $billing_address['address_1'] =  get_user_meta($user_id, 'billing_address_1', true);
               $billing_address['address_2'] =  get_user_meta($user_id, 'billing_address_2', true);
               $billing_address['city'] =  get_user_meta($user_id, 'billing_city', true);
               $billing_address['state'] =  get_user_meta($user_id, 'billing_state', true);
               $billing_address['postcode'] =  get_user_meta($user_id, 'billing_postcode', true);
               $billing_address['country'] =  get_user_meta($user_id, 'billing_country', true);
               
               $shipping_address['first_name'] =  get_user_meta($user_id, 'shipping_first_name', true);
               $shipping_address['last_name'] =  get_user_meta($user_id, 'shipping_last_name', true);
               $shipping_address['company'] =  get_user_meta($user_id, 'shipping_company', true);
               $shipping_address['email'] =  get_user_meta($user_id, 'billing_email', true);
               $shipping_address['phone'] =  get_user_meta($user_id, 'billing_phone', true);
               $shipping_address['address_1'] =  get_user_meta($user_id, 'shipping_address_1', true);
               $shipping_address['address_2'] =  get_user_meta($user_id, 'shipping_address_2', true);
               $shipping_address['city'] =  get_user_meta($user_id, 'shipping_city', true);
               $shipping_address['state'] =  get_user_meta($user_id, 'shipping_state', true);
               $shipping_address['postcode'] =  get_user_meta($user_id, 'shipping_postcode', true);
               $shipping_address['country'] =  get_user_meta($user_id, 'shipping_country', true);
        
               $set_new_order = new WC_Order();
               $set_new_order->set_customer_id($user_id);
               //  Set billing and shipping address
               $set_new_order->set_billing_address($billing_address);
               $set_new_order->set_shipping_address($shipping_address);
               $set_new_order->add_order_note( "initiated" );
               $new_oderId = $set_new_order->save();
              if($new_oderId){
                $updated_data = array('oder_id' =>$new_oderId,
                                      'status' =>  'Order Init');
                $where_clause = array('id' => $spid);
                $updated = $wpdb->update($subscriptionPeriodTable, $updated_data, $where_clause);
                
                update_post_meta($new_oderId, '_subscriptions_period_id', $spid);
             
               
               $new_order = wc_get_order(intval($new_oderId));
               $getProductBucket = "SELECT * FROM $subscriptionItems WHERE subscription_pid = '$spid'";
               $getProductBucket = $wpdb->get_results($getProductBucket);
        
              //  echo "<pre>";
              //  print_r($getProductBucket);
              //  echo "</pre>";
               //var_dump($productBucket);
                foreach($getProductBucket as $productBucket){
        
                    $itemId = $productBucket->item_id;
                    $itemName = $productBucket->item_name;
                    $itemQuantity = $productBucket->item_qty;
                    $itemLineTotal = $productBucket->item_line_total;
                    $itemDeliveryDate = date('l j F Y', strtotime($deliveryDate));
                    $itemMargin = $productBucket->item_margin;
                    $itemSI = $productBucket->item_si;
                    $itemUnitCost = $productBucket->item_cost;
        
                    if($itemId){
        
                      // echo $itemId;
        
                      $new_item_data = array('order_item_name' => $itemName);
                      $new_item_id = wc_add_order_item(intval($new_oderId), $new_item_data);
                
                      wc_add_order_item_meta($new_item_id, '_qty', $itemQuantity);
                      wc_add_order_item_meta($new_item_id, '_product_id', $itemId);
                      wc_add_order_item_meta($new_item_id, '_line_total', $itemLineTotal);
                      wc_add_order_item_meta($new_item_id, 'Delivery Date', $itemDeliveryDate); 
                      wc_add_order_item_meta($new_item_id, 'Pre Order', 'yes'); 
                      wc_add_order_item_meta($new_item_id, 'Margin', $itemMargin);  
                      wc_add_order_item_meta($new_item_id, 'Source Inventory', $itemSI); 
                      wc_add_order_item_meta($new_item_id, 'Unit Cost', $itemUnitCost);
                  }
        
                }
        
                $oldfees = $old_order->get_fees();
                //Loop through the fees
                  foreach ($oldfees as $fee) {
                      $fee_id = $fee->get_id();
                      $fee_name = $fee->get_name();
                      $fee_amount = $fee->get_amount();
                      $fee_total = $fee->get_total();
                    
                      $item_fee = new WC_Order_Item_Fee();
                      $item_fee->set_name( $fee_name ); // Generic fee name
                      $item_fee->set_amount($fee_amount); // Fee amount
                      $item_fee->set_tax_class( '' ); // default for ''
                      $item_fee->set_tax_status( 'taxable' ); // or 'none'
                      $item_fee->set_total( $fee_total); // Fee amount
        
                      $new_order->add_item($item_fee);
                  }
        
                      // meta transfer
                      
                      //existing order meta
                        
                      $is_vat = get_post_meta($oldOrderId, 'is_vat_exempt', true);
                      $delivery_date = get_post_meta($oldOrderId, '_delivery_date', true);
                      $chekoutmodels = get_post_meta($oldOrderId, '_chekoutmodels', true);
                      $checkout_uuid = get_post_meta($oldOrderId, 'cc_woo_checkout_uuid', true);
                      $agrees_to_marketing = get_post_meta($oldOrderId, 'cc_woo_customer_agrees_to_marketing', true);
                      $abandoned_cart_id = get_post_meta($oldOrderId, 'wcap_abandoned_cart_id', true);

                      $payment_method = get_post_meta($oldOrderId, '_payment_method', true);

                      $subscriptionsPlanID = $activeSubscribtions->plan_id;
                      $frequency =  $wpdb->get_var("SELECT duration FROM $SubscriptionPlansTable WHERE id = $subscriptionsPlanID");
                      $planName = $wpdb->get_var("SELECT name FROM $SubscriptionPlansTable WHERE id = $subscriptionsPlanID");

                      $subscriptionsPlan = $planName." (Frequency ".$frequency."days)";
        
                      // new order meta
                      update_post_meta($new_oderId, 'is_vat_exempt', $is_vat);
                      update_post_meta($new_oderId, '_delivery_date', date("m/d/Y", strtotime($startDate)));
                      update_post_meta($new_oderId, '_chekoutmodels',  $chekoutmodels);
                      update_post_meta($new_oderId, 'Subscriptions Plan',  $subscriptionsPlan);
                      update_post_meta($new_oderId, '_subscriptions_plan_id', $subscriptionsPlanID);
                      update_post_meta($new_oderId, 'cc_woo_checkout_uuid', $checkout_uuid);
                      update_post_meta($new_oderId, 'cc_woo_customer_agrees_to_marketing', $agrees_to_marketing);
                      update_post_meta($new_oderId, 'wcap_abandoned_cart_id', $abandoned_cart_id);
        
                      $new_order->calculate_totals();
                        
                      $new_order->save();

                      $updated_data = array('status' =>  'Pending Payment');
                      $where_clause = array('id' => $spid);
                      $updated = $wpdb->update($subscriptionPeriodTable, $updated_data, $where_clause);

                      if($new_oderId){
                      if($payment_method == 'fmi_ach_subscribtion'){
                        $new_order->update_status('completed');
                        $newId =  $new_order->get_id();
                        update_post_meta($newId, '_payment_method', 'fmi_ach_subscribtion');
                        update_post_meta($newId, '_payment_method_title', 'ACH - Earn 2 X the points');

                        $ach_updated_data = array('status' =>  'Processing');
                        $ach_where_clause = array('id' => $spid);
                        $updated = $wpdb->update($subscriptionPeriodTable, $ach_updated_data, $ach_where_clause);

                        update_post_meta($newId, '_db_status',  $updated);

                        } else if($payment_method == 'authorize_net_cim_credit_card'){

                          $newId =  $new_order->get_id();
                          $getPayemntResponse = process_subscription_payment_fmi_customsclass($new_order,$old_order);
                          //$getPayemntResponse['code'] = "401";
                            if($getPayemntResponse['code'] == "200"){

                              update_post_meta($newId, '_db_status',  'Processing');

                              do_action( 'my_custom_order_hook', $newId);
                                
                              $new_order->update_status('completed');

                                $authp_updated_data = array('status' =>  'Processing');
                                
                                $where_clause = array('id' => $spid);

                                $updated = $wpdb->update($subscriptionPeriodTable, $authp_updated_data, $where_clause);

                                }else{
                                  update_post_meta($newId, '_db_status',  'Processing');
                                  $authp_updated_data = array('status' =>  'Payment Failed');
                                  $where_clause = array('id' => $spid);
                                  $updated = $wpdb->update($subscriptionPeriodTable, $authp_updated_data, $where_clause);
                                }

                              }else{
                                $updated_data = array('status' =>  'Unknown Payment Method');
                                $f_where_clause = array('id' => $spid);
                                $f_updated = $wpdb->update($subscriptionPeriodTable, $f_updated, $f_where_clause);
                                $new_order->update_status('Failed');
                              }
                        }
                      }
                     
                   
              }
              break;
            }
          }
        }
        
        }
    }
}