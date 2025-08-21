<?php
if( !class_exists( 'FMI_Product_Subscription_autogenerate') ){
    class FMI_Product_Subscription_autogenerate {
        public function __construct(){
              // Hook your custom function to the scheduled event
            add_action('wp', array($this,'subscription_generate_schedule_cron'));
            add_action('subscription_autogenerate', array($this, 'subscription_autogenerate_cb'));
   
          }  


            function subscription_generate_schedule_cron() {
              if (!wp_next_scheduled('subscription_autogenerate')) {
                  wp_schedule_event(time(), 'once_a_day', 'subscription_autogenerate');
              }
            }
      

     
      function subscription_autogenerate_cb() {
        global $wpdb;

        $SubscriptionDataTable   = $wpdb->prefix."fmi_product_subscription_data";
        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
        $subscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
        $subscriptionItems       = $wpdb->prefix."fmi_product_subscription_periods_items";

        
        $getActiveSubscribtions_query = $wpdb->prepare(
            "SELECT GROUP_CONCAT(sp.id ORDER BY sp.id desc) as period_id
            FROM {$wpdb->prefix}fmi_product_subscription_data sd 
            INNER JOIN {$wpdb->prefix}fmi_product_subscription_periods sp ON sd.id = sp.subscription_id
            WHERE sd.plan_status = %s
            AND sp.ispaused = %s
            GROUP BY sd.id
            ORDER BY sd.created_on DESC",
            'active',
            0,
          );
        
        $getActiveSubscribtions = $wpdb->get_results($getActiveSubscribtions_query);

        foreach($getActiveSubscribtions as $activeSubscribtions){
                $lastValue = $activeSubscribtions->period_id;
                $lastValue = explode(',', $lastValue);
                $lastValue = $lastValue['0'];


                $checkStatus = $wpdb->get_var("SELECT status FROM $subscriptionPeriodTable WHERE id = $lastValue");
                $checkOrderStatus = $wpdb->get_var("SELECT oder_id FROM $subscriptionPeriodTable WHERE id = $lastValue");
               // echo $chekStatus;

                if(($checkStatus == "Processing" || $checkStatus == "Pending Payment") && !empty($checkOrderStatus)){
               

                  $subscriptionPeriodData = $wpdb->get_results("SELECT * FROM $subscriptionPeriodTable WHERE id = $lastValue");

                  // echo "<pre>";
                  // print_r( $subscriptionPeriodData);
                  // echo "</pre>";
                  // exit;
                  $pr_subscription_P_Id = $subscriptionPeriodData['0']->id;
                  $pr_subscriptionId = $subscriptionPeriodData['0']->subscription_id;
                  $pr_startDate = $subscriptionPeriodData['0']->start_date;
                  $pr_endDate = $subscriptionPeriodData['0']->end_date;
                  $pr_oderId = $subscriptionPeriodData['0']->oder_id;


                  $frequencyId  = $wpdb->get_var("SELECT plan_id FROM $SubscriptionDataTable WHERE id = $pr_subscriptionId");
                  $getFrequency = $wpdb->get_results("SELECT * FROM $SubscriptionPlansTable WHERE id = $frequencyId");


                 $frequencyDuration = $getFrequency['0']->duration;
                 $frequencyName = $getFrequency['0']->name;


                 for($i = 1; $i<=5; $i++){
                    if($i == 1){
                      $multipler = $i * intval($frequencyDuration);
                      $current_date = date('Y-m-d');
                      $startDate = $pr_endDate;
                      $endDate = date('Y-m-d', strtotime($pr_endDate. ' +'.$multipler.'days'));
                      $status = 'Pending';
                      $oderId = null;
                    } else{
                      $startMultipler = ($i-1) * intval($frequencyDuration);
                      $endMultipler = $i * intval($frequencyDuration);
                      $current_date = date('Y-m-d');
                      $startDate = date('Y-m-d', strtotime($pr_endDate. ' +'.$startMultipler.'days'));
                      $endDate = date('Y-m-d', strtotime($pr_endDate. ' +'.$endMultipler.'days'));
                      $status = 'Pending';
                      $oderId = null;
                    }

                    $data_2=array(
                      'subscription_id' => $pr_subscriptionId,
                      'created_on' => date('Y-m-d H:i:s'),
                      'start_date' => $startDate,
                      'end_date' => $endDate,
                      'status'   => $status,
                      'oder_id' => $oderId,
                      'ispaused' => 0
                  );
                //   echo "inl_".$i;
                //   echo "<pre>";
                //  print_r($data_2);
                //  echo "<pre>";
                    $wpdb->insert($subscriptionPeriodTable, $data_2);

                    $new_subscriptionP_Id = $wpdb->insert_id;

                    $getProductBucket = "SELECT * FROM $subscriptionItems WHERE subscription_pid = '$pr_subscription_P_Id'";
                    $getProductBucket = $wpdb->get_results($getProductBucket);


                    foreach($getProductBucket as $productBucket){
        
                      $itemId = $productBucket->item_id;
                      $itemName = $productBucket->item_name;
                      $itemQuantity = $productBucket->item_qty;
                      $itemLineTotal = $productBucket->item_line_total;
                      $itemDeliveryDate = date('l j F Y', strtotime($startDate));
                      $itemMargin = $productBucket->item_margin;
                      $itemSI = $productBucket->item_si;
                      $itemUnitCost = $productBucket->item_cost;
          
                      if($itemId){
                          $data_3 = array(
                            'subscription_id' => $pr_subscriptionId,
                            'subscription_pid' => $new_subscriptionP_Id,
                            'created_on' => date('Y-m-d H:i:s'),
                            'item_id' => $itemId,
                            'item_name' => $itemName,
                            'item_qty' =>$itemQuantity,
                            'item_line_total' => $itemLineTotal,
                            'item_delivery_date' => $itemDeliveryDate,
                            'item_margin' => $itemMargin,
                            'item_si' => $itemSI,
                            'item_cost' => $itemUnitCost   
                          );
                         $wpdb->insert( $subscriptionItems, $data_3);
                         //var_dump($data_3);
                        }
                      }
          
                    }
                 }

                 $updated_data = array('status' =>  'Processing (New Cycle Generated)');
                 $where_clause = array('id' => $pr_subscription_P_Id);
                 $updated = $wpdb->update($subscriptionPeriodTable, $updated_data, $where_clause);
                
                }
        }
        
        }
    }
