<?php 
// /** disable all other payment gateways **/
add_filter('woocommerce_available_payment_gateways', 'conditional_payment_gateways', 10, 1);
function conditional_payment_gateways($available_gateways) {
    // Not in backend (admin)
    if( is_admin() ) 
        return $available_gateways;

        $payment_gateways = WC()->payment_gateways()->payment_gateways();

        $allAvaliablePymantGatewatysIds = [];
        // Loop through the payment gateways and retrieve their IDs
        foreach ($payment_gateways as $gateway) {
            $gateway_id = $gateway->id;
            array_push($allAvaliablePymantGatewatysIds,$gateway_id);
          }
        
        // // Find the key (index) of the element you want to remove
        // $elementToRemove = "cod";
        // $keyToRemove = array_search($elementToRemove, $allAvaliablePymantGatewatysIds);
        
        // // Check if the element exists before unsetting
        // if ($keyToRemove !== false) {
        //     unset($allAvaliablePymantGatewatysIds[$keyToRemove]);
        // }

        $isSubscription = false;
        // if(WC()->session){
        // $getModel = WC()->session->get('chekout_model'); 
        //     if($getModel == 'subscription_model'):
        //         $isSubscription = true;
        //     endif; 
        // }
            if(!empty(WC()->cart)) {
                $carts = WC()->cart->cart_contents;
                foreach ( $carts as $key => $value ) {
                    $getModel = $value['_chekout_model'];
                }
                if($getModel == 'subscription_model'):
                    $isSubscription = true;
                endif; 
            }
          // Find the key (index) of the element you want to remove
            $elementToRemove = "authorize_net_cim_credit_card";
            $keyToRemove = array_search($elementToRemove, $allAvaliablePymantGatewatysIds);
            
            // Check if the element exists before unsetting
            if ($keyToRemove !== false) {
                unset($allAvaliablePymantGatewatysIds[$keyToRemove]);
            }

            $elementToRemove = "fmi_ach_subscribtion";
            $keyToRemove = array_search($elementToRemove, $allAvaliablePymantGatewatysIds);

            if ($keyToRemove !== false) {
                unset($allAvaliablePymantGatewatysIds[$keyToRemove]);
            }

            if($isSubscription){
                foreach($allAvaliablePymantGatewatysIds as $ids){
                    unset($available_gateways[$ids]);
                }
            } else{

                
                $current_user = wp_get_current_user();
                // Get the current user's roles
                $user_roles = $current_user->roles;

                // Roles to check
                $roles_to_check = array('administrator ', 'ach_payemnt_users', 'sales_representative');

                // Check if the user has any of the specified roles
                $has_role = array_intersect($roles_to_check, $user_roles);
                
               if(empty($has_role)){

                $gateway_to_disable = 'fmi_ach_subscribtion'; // Gateway ID to disable

                if (isset($available_gateways[$gateway_to_disable])) {
                    unset($available_gateways[$gateway_to_disable]);
                }

               }
            }
             
    // Remove Cash on delivery (cod) payment gateway for simple products
    

    return $available_gateways;
}


// /** disable all other payment gateways  ends**/

// add_filter('woocommerce_gateway_title', 'custom_payment_method_title', 10, 2);

// function custom_payment_method_title($title, $payment_id ) {
//     if (is_checkout() && ! is_wc_endpoint_url() && $payment_id === 'cod') {
//         $isSubscription = false;

//         if(!empty(WC()->cart)) {
//             $carts = WC()->cart->cart_contents;
//             foreach ( $carts as $key => $value ) {
//                 $getModel = $value['_chekout_model'];
//             }
//             if($getModel == 'subscription_model'):
//                 $isSubscription = true;
//             endif; 
//         }
//     //     if(WC()->session){
//     //    // $getModel = WC()->session->get('chekout_model'); 
//     //         if($getModel == 'subscription_model'):
//     //             $isSubscription = true;
//     //         endif; 
//     //     }
    
//         if($isSubscription){
//             $title = 'ACH - Earn 2 X the points';
//         }
       
//     }

//     return $title;
// }




add_action('woocommerce_checkout_update_order_meta', 'save_custom_checkout_field');

function save_custom_checkout_field($order_id) {
    $getModel = WC()->session->get('chekout_model'); 
    if($getModel == 'subscription_model'):
        $isSubscription = true;
    endif; 


  if($isSubscription){
    $getPlanId = WC()->session->get('subscription_plan_global');
    if (!empty($getPlanId)) {
        global $wpdb;
        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
        // Your SQL query
        $query = "SELECT * FROM $SubscriptionPlansTable WHERE id = $getPlanId";

        $getOrderType = WC()->session->get('subscription_mode');

        // Use $wpdb->get_var() to retrieve the single value
        $result = $wpdb->get_results($query);

        $planName = $result[0]->name;
        $planDuration = $result[0]->duration;

        $SubscriptionPlans = $planName." (Frequency ". $planDuration."days)";

        if(!empty($getOrderType)){
            update_post_meta($order_id, '_subscribtion_ordertype', $getOrderType);
        }

        update_post_meta($order_id, 'Subscriptions Plan', $SubscriptionPlans);
        update_post_meta($order_id, '_subscriptions_plan_id', $getPlanId);
        update_post_meta($order_id, '_chekoutmodels', 'subscription_model');

        
        $getPlanId = WC()->session->set('subscription_plan_global', '');
    }
  }
}

add_action('woocommerce_admin_order_data_after_billing_address', 'display_custom_field_in_order_details');

function display_custom_field_in_order_details($order) {
    $custom_field = get_post_meta($order->get_id(), 'Subscriptions Plans', true);
    if (!empty($custom_field)) {
        echo '<p><strong>' . __('Subscriptions Plans') . ':</strong> ' . esc_html($custom_field) . '</p>';
    }
}


/** add subscribtion menue on my account page**/

add_action( 'init', 'register_new_item_endpoint');

 
function register_new_item_endpoint() {
	add_rewrite_endpoint( 'fmi-subscriptions', EP_ROOT | EP_PAGES );
}

add_filter( 'query_vars', 'new_item_query_vars');


function new_item_query_vars( $vars ) {

	$vars[] = 'fmi-subscriptions';
	return $vars;
}

add_filter( 'woocommerce_account_menu_items', 'add_new_item_tab' );


function add_new_item_tab( $items ) {

	$items['fmi-subscriptions'] = 'Subscriptions';
	return $items;
}


add_action( 'woocommerce_account_fmi-subscriptions_endpoint', 'add_new_item_content' );

function add_new_item_content() {
    require_once( FMI_Product_Subscription_PATH . "view/my-account_subscription.php" );
}


/** add subscribtion menue on my account page end**/

/** edit subscribtion menu on my account page**/

 add_action( 'init', 'register_edit_sub_endpoint');

 
function register_edit_sub_endpoint() {
	add_rewrite_endpoint( 'edit-subscriptions', EP_ROOT | EP_PAGES );
}

add_filter( 'query_vars', 'edit_sub_query_vars');

    function edit_sub_query_vars( $vars ) {

        $vars[] = 'edit-subscriptions';
        return $vars;
    }



// add_filter( 'woocommerce_account_menu_items', 'edit_subscriptions_tab' );

// function edit_subscriptions_tab( $items ) {

// 	$items['edit-subscriptions'] =  'Edit Subscriptions';
// 	return $items;
// }

add_action( 'woocommerce_account_edit-subscriptions_endpoint', 'edit_sub_content' );

function edit_sub_content() {
    require_once( FMI_Product_Subscription_PATH . "view/edit-subscriptions.php" );
    //echo "jbjbjbjb";
}




/** edit subscribtion menu on my account page end**/

add_action('wp_ajax_add_custom_data_to_cart', 'add_custom_data_to_cart');
add_action('wp_ajax_nopriv_add_custom_data_to_cart', 'add_custom_data_to_cart');

// Add custom data to cart item using AJAX.
function add_custom_data_to_cart() {
    if (isset($_POST['custom_data']) && isset($_POST['product_id'])) {
        $custom_data = sanitize_text_field($_POST['custom_data']);
        $product_id = intval($_POST['product_id']);

        // Get the cart instance.
        $cart = WC()->cart;

        // Loop through cart items and update the one with matching product ID.
        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            if ($cart_item['product_id'] === $product_id) {
                $cart_item['subscription_planid'] = $custom_data;
                $cart->cart_contents[$cart_item_key] = $cart_item;
                break; // Exit the loop once the item is updated.
            }
        }

        // Save the cart data.
        $cart->set_session();
        
        global $wpdb;
        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
        $query = "SELECT * FROM $SubscriptionPlansTable WHERE id = $custom_data";
        $result = $wpdb->get_results($query);
        $planName = $result[0]->name;
        $planDuration = $result[0]->duration;
        $SubscriptionPlans = $planName." (Frequency ". $planDuration."days)";

        echo $SubscriptionPlans;


    }
    wp_die(); // Always include this to end the AJAX request.
}



add_action('wp_ajax_update_oder_subscription_metadata', 'update_oder_subscription_metadata_cb');
add_action('wp_ajax_nopriv_update_oder_subscription_metadata', 'update_oder_subscription_metadata_cb');

function update_oder_subscription_metadata_cb(){

    global $wpdb;

    $oderId = intval($_POST['oder_id']);
   // $targetItem = intval($_POST['itemid']);
    $subrowid = $_POST['subrowid'];
    $newSubscriptionPlanId = $_POST['newSubscriptionId'];
    $newSubscriptionPlan =  $_POST['newSubscriptionPlan'];
    $oldFrequency =  $_POST['oldplan'];

    $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
    $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
    $subscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
    $subscriptionItems = $wpdb->prefix."fmi_product_subscription_periods_items";

    $newFrequency = $wpdb->get_var("SELECT duration FROM $SubscriptionPlansTable WHERE id = $newSubscriptionPlanId");
    // $oldFrequencyPlanId = $wpdb->get_var("SELECT duration FROM $SubscriptionDataTable WHERE id = $subrowid");
    $getActiveSubPIds  = $wpdb->get_results("SELECT * FROM $subscriptionPeriodTable WHERE subscription_id = $subrowid AND status = 'Pending' ORDER BY created_on");
    $getProcessSubPIds = $wpdb->get_results("SELECT * FROM $subscriptionPeriodTable WHERE subscription_id = $subrowid AND status = 'Processing' ORDER BY created_on");
     
    $targatedIds = [];

    foreach($getActiveSubPIds as $spids){
        array_push($targatedIds, $spids->id);
    }
    

   $idCount =  intval(count($getProcessSubPIds)) - 1 ;
   $lastOrdedStartDate = $getProcessSubPIds[$idCount]->start_date;

   $lastOrdedStartDate = date('Y-m-d', strtotime($lastOrdedStartDate));

   $modifyItemCount = count($targatedIds);

   //print_r($targatedIds);

    if($newFrequency > $oldFrequency ){
        for($i = 1; $i<=$modifyItemCount; $i++){

            $startMultipler = $i * intval($newFrequency);
            $endMultipler = ($i+1) * intval($newFrequency);
            $current_date = date('Y-m-d');
            $startDate = date('Y-m-d', strtotime($lastOrdedStartDate. ' +'.$startMultipler.'days'));
            $endDate = date('Y-m-d', strtotime($lastOrdedStartDate. ' +'.$endMultipler.'days'));

            $newdata=array( 
                'start_date' => $startDate,
                'end_date'   => $endDate,
            );
             //print_r($newdata);
            $data_where = array('id' => $targatedIds[$i-1]);
            $wpdb->update( $subscriptionPeriodTable, $newdata, $data_where );
            // echo "<br>";
            // echo $targatedIds[$i-1];
            // echo "<br>";
        }  
        
        $newdata=array( 'plan_id' => $_POST['newSubscriptionId']);
        $data_where = array('id' => $subrowid);
        $wpdb->update( $SubscriptionDataTable, $newdata, $data_where );
    }else{
        //$startMultipler = $i * intval($newFrequency);
        $startDate = date('Y-m-d', strtotime($lastOrdedStartDate. ' +'.$newFrequency.'days'));
        $checkDate == date('Y-m-d', strtotime($currentDate. ' + 7 days'));
        if($startDate>$checkDate){
            for($i = 1; $i<=$modifyItemCount; $i++){

                $startMultipler = $i * intval($newFrequency);
                $endMultipler = ($i+1) * intval($newFrequency);
                $current_date = date('Y-m-d');
                $startDate = date('Y-m-d', strtotime($lastOrdedStartDate. ' +'.$startMultipler.'days'));
                $endDate = date('Y-m-d', strtotime($lastOrdedStartDate. ' +'.$endMultipler.'days'));
    
                $newdata=array( 
                    'start_date' => $startDate,
                    'end_date'   => $endDate,
                );
                 print_r($newdata);
                $data_where = array('id' => $targatedIds[$i-1]);
                $wpdb->update( $subscriptionPeriodTable, $newdata, $data_where );
                echo "<br>";
                echo $targatedIds[$i-1];
                echo "<br>";

                $newdata=array( 'plan_id' => $_POST['newSubscriptionId']);
                $data_where = array('id' => $subrowid);
                $wpdb->update( $SubscriptionDataTable, $newdata, $data_where );
            }  
        } else{
            echo "401";
        }
    }

  

    die();

}

// add_filter('woocommerce_order_button_html', 'disable_place_order_button');

// function disable_place_order_button($button_html) {
//     if (current_user_can('customer_role_to_restrict')) {
//         $button_html = '';
//     }
//     return $button_html;
// }

add_action('wp_ajax_init_addproduct_subcriptionoder', 'init_addproduct_subcriptionoder_cb');
add_action('wp_ajax_nopriv_init_addproduct_subcriptionoder', 'init_addproduct_subcriptionoder_cb');

function init_addproduct_subcriptionoder_cb(){
    $oderId = $_REQUEST['oder_id'];
    $periodId = $_REQUEST['period_id'];
    WC()->session->set( 'subscription_oder_update', true);
    WC()->session->set( 'subscription_oder_id',  $oderId );
    WC()->session->set( 'subscription_period_id',$periodId );
    $oderSubscriptionPlan = get_post_meta($oderId, '_subscriptions_plan_id', true); 
    WC()->session->set( 'subscription_plan_global', $oderSubscriptionPlan);
     $cart = WC()->cart;
    $cart->empty_cart();
    $refeshcart =  WC_AJAX::get_refreshed_fragments();
}

// add new item to a existing oder

add_action('wp_ajax_addproduct_subcriptionoder', 'addproduct_subcriptionoder_cb');
add_action('wp_ajax_nopriv_addproduct_subcriptionoder', 'addproduct_subcriptionoder_cb');

function addproduct_subcriptionoder_cb(){
    $oderId = WC()->session->get( 'subscription_oder_id');
    $periodId = WC()->session->get('subscription_period_id');

    global $wpdb;
    // $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
    // $query = "SELECT * FROM $SubscriptionPlansTable WHERE id = $subscriptionPlanId";
    // $result = $wpdb->get_results($query);
    // $planName = $result[0]->name;
    // $planDuration = $result[0]->duration;
    // $SubscriptionPlans = $planName." (Frequency ". $planDuration."days)";


    $SubscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
    $SubscriptionPeriodItems = $wpdb->prefix."fmi_product_subscription_periods_items";
    $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
    $query = "SELECT subscription_id FROM $SubscriptionPeriodTable WHERE id = $periodId";
    $query2 = "SELECT start_date FROM $SubscriptionPeriodTable WHERE id = $periodId";
    $subscriptionId = $wpdb->get_var($query);
    $startDate = $wpdb->get_var($query2);

     $cart = WC()->cart;
     $allPid = [];
    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {

        // get all product data
        $productId = $cart_item['product_id'];
        $productName = get_the_title($productId);
        $productQuantity = $cart_item['quantity'];
        $productDeliveryDate = $cart_item['_delivery_date'];
        $productBackOderStatus = $cart_item['_bk_odr_sts'];
        $productMargin = $cart_item['_margin'];
        
        $productPrice = get_post_meta($productId, '_price', true);
        $total = $cart_item['line_total'];

        $sourceInventory   = get_post_meta( $productId, 'sourceinventory', true );

        if($sourceInventory=='DFRetailWebAPI'){
            $sourceInventory = 'Miami';
          }

          if($sourceInventory=='Holex Upload'){
            $sourceInventory = 'Holland';
          }

          if($sourceInventory=='Holex'){
            $sourceInventory = 'Holland';
          }
        
          if (strpos(strtolower($sourceInventory), 'komet') !== false) {
            $sourceInventory = 'Miami';
          }

         $sourceInventory = str_replace(" Direct","",$sourceInventory);

         $subscriptionPlanId = WC()->session->get('subscription_plan_global');
     
       

        //$order = wc_get_order(intval($oderId));
        $product = wc_get_product($productId);

            if($product){
                array_push($allPid, $productId);
                $newItem = array(
                    'subscription_id' => $subscriptionId,
                    'subscription_pid' => $periodId,
                    'created_on' => date('Y-m-d H:i:s'),
                    'item_id' => $productId,
                    'item_name' => $productName,
                    'item_qty' => $productQuantity,
                    'item_line_total' => $total,
                    'item_delivery_date' =>$startDate,
                    'item_margin' => $productMargin,
                    'item_si' => $sourceInventory,
                    'item_cost' => $productPrice   
                );

                $wpdb->insert( $SubscriptionPeriodItems, $newItem);
            }

            
    }

    $updated_data = array('canedit' =>  "1", );

    $where_clause = array('id' => $periodId);

    $wpdb->update($SubscriptionPeriodTable, $updated_data, $where_clause);


    $orderId = $wpdb->get_var("SELECT oder_id FROM $SubscriptionDataTable WHERE id = $subscriptionId");

    $firstName =  get_post_meta( $orderId, '_billing_first_name', true );
    $lastName =   get_post_meta( $orderId, '_billing_last_name', true );
    $startDate = $wpdb->get_var("SELECT start_date FROM $SubscriptionPeriodTable WHERE id = $periodId");
    $endDate = $wpdb->get_var("SELECT end_date FROM $SubscriptionPeriodTable WHERE id = $periodId");
 

   $message = '<p>New Items Added For Customer Name: '.$firstName." ".$lastName. '</p>';
   $message .= '<p>Subscribtion Period Start Date: '.date('D F d, Y', strtotime($startDate)).'</p>';
   $message .= '<p>Subscribtion Period End Date: '.date('D F d, Y', strtotime($endDate)).'</p>';
   $message .= '<p>New Items Ids: '.implode(", ",$allPid). '</p>';

   $headers = array('Content-Type: text/html; charset=UTF-8');
   $recipients = get_option('mail_recipients_skip_order_subscriptions');
   $to = $recipients;
   $subject = 'Product Added To Subscription';
   // Send the email
   wp_mail($to, $subject, $message, $headers);

    WC()->session->set( 'subscription_oder_update', false);
    WC()->session->set( 'subscription_oder_id',  '' );
    $cart->empty_cart();
   // $refeshcart =  WC_AJAX::get_refreshed_fragments();
    unset( $_SESSION['shipping_date'] );
    $_SESSION['shipping_date'] = '';
    echo $oderId;
     die();
}


add_action('wp_ajax_update_status_subcription_period', 'update_status_subcription_period_cb');
add_action('wp_ajax_nopriv_update_status_subcription_period', 'update_status_subcription_period_cb');

function update_status_subcription_period_cb(){
    $periodId = $_POST['period_id'];

    global $wpdb;
    $SubscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
    $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
    $query = "SELECT ispaused FROM $SubscriptionPeriodTable WHERE id = $periodId";
    $periodstatus = $wpdb->get_var($query);
    $updateStatus = '';

    $getSubscriptionId  = $wpdb->get_var("SELECT subscription_id FROM $SubscriptionPeriodTable WHERE id = $periodId");
    $startDate        = $wpdb->get_var("SELECT start_date FROM $SubscriptionPeriodTable WHERE id = $periodId");
    $userId          = $wpdb->get_var("SELECT user_id FROM $SubscriptionDataTable WHERE id = $getSubscriptionId");
    $orderId         = $wpdb->get_var("SELECT oder_id FROM $SubscriptionDataTable WHERE id = $getSubscriptionId");

    // echo $userId ;
    // echo " ";
    // echo $orderId ;

    //die();

    //echo $periodstatus;
    if($periodstatus == '0'){
        $updateStatus = '1';
    }else if($periodstatus == '1'){
        $updateStatus = '0';
    }

    $is_skip_capable = false;

    //echo $updateStatus;

    if($updateStatus == '0' || $updateStatus == '1'){

        $current_user_id = get_current_user_id();

        $skip_cap_y = get_user_meta( $current_user_id, 'order_skip_cap_y', true );
        $skip_cap_n = get_user_meta( $current_user_id, 'order_skip_cap_no', true );

         if(empty($skip_cap_y) || empty($skip_cap_n)){

            $is_skip_capable = true;
    
            update_user_meta( $current_user_id, 'order_skip_cap_y', Date('Y') );
            update_user_meta( $current_user_id, 'order_skip_cap_no', '1' );
          } else if(intval($skip_cap_n) < 3 && Date($skip_cap_y) === Date('Y')){
            $is_skip_capable = true;
            $newNo = intval($skip_cap_n)+1;
            update_user_meta( $current_user_id, 'order_skip_cap_no', $newNo);
          }

        if($is_skip_capable){

            $data = array(
                'ispaused' => $updateStatus,
            );
            $data_where = array('id' => $periodId);
            $wpdb->update( $SubscriptionPeriodTable, $data, $data_where );
                  
            $recipients = get_option('mail_recipients_skip_order_subscriptions');
            $to = $recipients;
            $subject = 'Skip Order Notification';


             $firstName =  get_post_meta( $orderId, '_billing_first_name', true );
             $lastName =   get_post_meta( $orderId, '_billing_last_name', true );
          

            $message = '<p>The subscription order of '.$firstName." ".$lastName. ' has skipped</p>';
            $message .= '<p>Skiped Order Delivery Date: '.date('D F d, Y', strtotime($startDate)).'</p>';
            $headers = array('Content-Type: text/html; charset=UTF-8');

            // Send the email
            wp_mail($to, $subject, $message, $headers);

           }

        echo $updateStatus; 
    // } else{
    //     echo '403';
    // }
   
    } 

    die();

}


// remove old item from a existing oder

add_action('wp_ajax_remove_product_subcriptionoder', 'remove_product_subcriptionoder_cb');
add_action('wp_ajax_nopriv_remove_product_subcriptionoder', 'remove_product_subcriptionoder_cb');

function remove_product_subcriptionoder_cb(){
    global $wpdb;
    $targetItem = intval($_POST['item_id']);

    $table = $wpdb->prefix."fmi_product_subscription_periods_items";
    $wpdb->delete( $table, array( 'id' => $targetItem ) );

    die();  
}

// Get custom order item meta and display a linked download button
add_action( 'woocommerce_after_order_itemmeta', 'display_admin_order_item_custom_button', 10, 3 );
function display_admin_order_item_custom_button($item_id, $item, $product ){
    // Only "line" items and backend order pages
           $oderid = wc_get_order_id_by_order_item_id($item_id);
           $chekoutmodels = get_post_meta($oderid, '_chekoutmodels', true);

           if($chekoutmodels == 'subscription_model'){
            // Display a custom download button using custom meta for the link
            echo '<a href="'.home_url('/my-account/edit-subscriptions/?oder='.$oderid).'">' . __("Edit", "woocommerce") . '</a>';
           }
}

//add_action('woocommerce_checkout_order_created', 'save_custom_data_to_table', 10, 1);

add_action('woocommerce_order_status_completed', 'save_custom_data_to_table', 10, 1);

function save_custom_data_to_table($order_id) {


    $isSubscription = false;
    $isNew =  '';
        if( WC()->session){
            $getModel = WC()->session->get('chekout_model'); 
                if($getModel == 'subscription_model'):
                    $isSubscription = true;
                endif; 
            $getType = WC()->session->get('subscription_mode'); 
                 if(!empty($getType) && $getType == 'new_subscription'){
                    $isNew = true;
                 } else if(!empty($getType) && $getType == 'renew_subscription'){
                    $isNew = false;
                 }
        }
if($isSubscription){
        global $wpdb;

        // Get order data
        $order = wc_get_order($order_id);
        $order_id = $order->get_id();
        $user_id = $order->get_user_id();
        //$delivery_date = WC()->session->get('order_delivery_date');

        $delivery_date = get_post_meta($order_id, '_delivery_date', true);

        $delivery_date = date('Y-m-d', strtotime($delivery_date));

        $subplanid = get_post_meta($order_id, '_subscriptions_plan_id', true);

        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";

        $query = "SELECT duration FROM $SubscriptionPlansTable WHERE id = $subplanid";

        $getGFrequency = $wpdb->get_var($query);

        // $isNew = true;
        if(!empty($isNew) && $isNew == true){

            $current_date = date('Y-m-d');
            $new_date = date('Y-m-d', strtotime($current_date. ' +'.$getGFrequency.'days'));
            
                $targated_table = "adt17_fmi_product_subscription_data";
            
                $data=array(
                    'subscription_id' => uniqid(),
                    'created_on' => date('Y-m-d H:i:s'),
                    'user_id' =>$user_id,
                    'plan_id' => $subplanid,
                    'oder_id' =>$order_id,
                    'plan_status' => 'active',
                    'period_number' => '1'
                );
    
                $wpdb->insert( $targated_table, $data);

                $subscriptionId = $wpdb->insert_id;

                $targated_table_2 = "adt17_fmi_product_subscription_periods";

                for($i = 1; $i<=5; $i++){
                    if($i == 1){
                      $multipler = $i * intval($getGFrequency);
                      $current_date = date('Y-m-d');
                      $startDate = $delivery_date;
                      $endDate = date('Y-m-d', strtotime($delivery_date. ' +'.$multipler.'days'));
                      $status = 'Processing';
                      $oderId = $order_id;
                    } else{
                      $startMultipler = ($i-1) * intval($getGFrequency);
                      $endMultipler = $i * intval($getGFrequency);
                      $current_date = date('Y-m-d');
                      $startDate = date('Y-m-d', strtotime($delivery_date. ' +'.$startMultipler.'days'));
                      $endDate = date('Y-m-d', strtotime($delivery_date. ' +'.$endMultipler.'days'));
                      $status = 'Pending';
                      $oderId = null;
                    }
                
                    $data_2=array(
                        'subscription_id' => $subscriptionId,
                        'created_on' => date('Y-m-d H:i:s'),
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'status'   => $status,
                        'oder_id' => $oderId,
                        'ispaused' => 0
                    );

                    $wpdb->insert( $targated_table_2, $data_2);

                    $subscriptionP_Id = $wpdb->insert_id;

                        $targert_order = wc_get_order($order_id);

                        $targated_table_3 = "adt17_fmi_product_subscription_periods_items";

    
                    foreach ( $targert_order->get_items() as $item_id => $item ) {
        
                        $product_id = $item->get_product_id();
                        $product_name = $item->get_name();
                        $product_qty = wc_get_order_item_meta($item_id, '_qty', true);
                        $line_total = wc_get_order_item_meta($item_id, '_line_total', true);
                        $oderDeliveryDate = wc_get_order_item_meta($item_id, 'Delivery Date', true);
                        $margin = wc_get_order_item_meta($item_id, 'Margin', true);
                        $sourceinventry = wc_get_order_item_meta($item_id, 'Source Inventory', true);
                        $unitcost_span = wc_get_order_item_meta($item_id, 'Unit Cost', true);

                        // Use regular expression to extract the price
                        $pattern = '/[0-9]+\.[0-9]+/';
                        preg_match($pattern, $unitcost_span, $matches);
                        $unitcost = $matches[0];



                        $targated_table_3 = "adt17_fmi_product_subscription_periods_items";

                        $data_3 = array(
                            'subscription_id' => $subscriptionId,
                            'subscription_pid' => $subscriptionP_Id,
                            'created_on' => date('Y-m-d H:i:s'),
                            'item_id' => $product_id,
                            'item_name' => $product_name,
                            'item_qty' => $product_qty,
                            'item_line_total' => $line_total,
                            'item_delivery_date' => $oderDeliveryDate,
                            'item_margin' => $margin,
                            'item_si' => $sourceinventry,
                            'item_cost' => $unitcost   
                        );
            
                        $wpdb->insert( $targated_table_3, $data_3);
                
                    }

            }

        } else if(!empty($isNew) && $isNew == false){

            $current_date = date('Y-m-d');
            $new_date = date('Y-m-d', strtotime($current_date. ' +'.$getGFrequency.'days'));
            
            
                $targated_table = "adt17_fmi_product_subscription_data";

              
            
                $data=array(
                    'subscription_id' => uniqid(),
                    'created_on' => date('Y-m-d H:i:s'),
                    'user_id' =>$user_id,
                    'plan_id' => $subplanid,
                    'oder_id' =>$order_id,
                    'plan_status' => 'active',
                    'period_number' => '1'
                );

        }

    
    }

}

        function process_subscription_payment_fmi_customsclass($order,$old_order){

            $paymentResponse = [];

            $orderId = $order->get_id();
            $oldorderId = $old_order->get_id();

            $paymentProfileId = get_post_meta($oldorderId, '_wc_authorize_net_cim_credit_card_payment_token', true);
            $customerProfileId = get_post_meta($oldorderId, '_wc_authorize_net_cim_credit_card_customer_id', true);



            $ammount = $order->get_total();

            $response = chargeCustomerProfile_Sub($customerProfileId, $paymentProfileId, $ammount,$orderId);

            var_dump($response);

            update_post_meta($orderId, 'tewst_6466', $response);

            if ($response != null)
            {
            if($response->getMessages()->getResultCode() == "Ok")
            {
                $tresponse = $response->getTransactionResponse();
                
                if ($tresponse != null && $tresponse->getMessages() != null)   
                {
                //   echo " Transaction Response code : " . $tresponse->getResponseCode() . "\n";
                //   echo  "Charge Customer Profile APPROVED  :" . "\n";
                //   echo " Charge Customer Profile AUTH CODE : " . $tresponse->getAuthCode() . "\n";
                //   echo " Charge Customer Profile TRANS ID  : " . $tresponse->getTransId() . "\n";
                //   echo " Code : " . $tresponse->getMessages()[0]->getCode() . "\n"; 
                //     echo " Description : " . $tresponse->getMessages()[0]->getDescription() . "\n";
                $paymentResponse['code'] = "200";
                }
                else
                {
                    if($tresponse != null){
                    $paymentResponse['code'] = $tresponse->getErrors()[0]->getErrorCode();
                    $paymentResponse['message'] =  $tresponse->getErrors()[0]->getErrorText();
                //   echo "Transaction Failed \n";
                //   if($tresponse->getErrors() != null)
                //   {
                //     echo " Error code  : " . $tresponse->getErrors()[0]->getErrorCode() . "\n";
                //     echo " Error message : " . $tresponse->getErrors()[0]->getErrorText() . "\n";            
                //   }
                    }
                }
            }
            else
            {
                //echo "Transaction Failed \n";
                $tresponse = $response->getTransactionResponse();
                if($tresponse != null && $tresponse->getErrors() != null)
                {
                    $paymentResponse['code'] = $tresponse->getErrors()[0]->getErrorCode();
                    $paymentResponse['message'] =  $tresponse->getErrors()[0]->getErrorText();
                //   echo " Error code  : " . $tresponse->getErrors()[0]->getErrorCode() . "\n";
                //   echo " Error message : " . $tresponse->getErrors()[0]->getErrorText() . "\n";                      
                }
                else
                {  if($tresponse != null){
                    // $paymentResponse['code'] = $tresponse->getErrors()[0]->getErrorCode();
                    // $paymentResponse['message'] =  $tresponse->getErrors()[0]->getErrorText();
                //   echo " Error code  : " . $response->getMessages()->getMessage()[0]->getCode() . "\n";
                //   echo " Error message : " . $response->getMessages()->getMessage()[0]->getText() . "\n";
                }
            }
            }
            }
            else
            {
                $paymentResponse['code'] = "400";
                $paymentResponse['message'] =  "Network Error Or Bad Gateway";
            }


            return $paymentResponse;

        }



        add_action('wp_ajax_update_subscription_satus', 'update_subscription_satus_cb');
        add_action('wp_ajax_nopriv_update_subscription_satus', 'update_subscription_satus_cb');

        function update_subscription_satus_cb(){
            global $wpdb;
        $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
        $status =    $_POST['sastus_sub'];
        $getOderId = $_POST['orderId'];


        $updated_data = array(
        'plan_status' =>  $status, 
        );

        $where_clause = array(
        'oder_id' => $getOderId
        );

        $wpdb->update($SubscriptionDataTable, $updated_data, $where_clause);


        }

        add_action('wp_ajax_cancel_subscription', 'cancel_subscription_cb');
        add_action('wp_ajax_nopriv_cancel_subscription', 'cancel_subscription_cb');

        function cancel_subscription_cb(){
        global $wpdb;
        $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
        $status =    $_POST['sastus_sub'];
        $getOderId = $_POST['orderId'];
        $subid = $_POST['subid'];


        $updated_data = array(
        'plan_status' =>  $status, 
        );

        $where_clause = array(
        'oder_id' => $getOderId
        );

        $wpdb->update($SubscriptionDataTable, $updated_data, $where_clause);

    
            $SubscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";

            $updated_data = array('status' =>   $status);
            $where_clause = array('subscription_id' => $subid,
                                'status' =>'Pending' );

            $wpdb->update($SubscriptionPeriodTable, $updated_data, $where_clause);

        //     $getSubscriptionId = $wpdb->get_var("SELECT subscription_id FROM $SubscriptionPeriodTable WHERE id = $rowId");
        // $startDate         = $wpdb->get_var("SELECT start_date FROM $SubscriptionPeriodTable WHERE id = $rowId");
               $subscriptionId = $wpdb->get_var("SELECT subscription_id FROM $SubscriptionDataTable WHERE id = $subid");
               $createdOn = $wpdb->get_var("SELECT created_on FROM $SubscriptionDataTable WHERE id = $subid");
        

            $recipients = get_option('mail_recipients_skip_order_subscriptions');
            $to = $recipients;
            $subject = 'Canceled Subscriptions Notification';


            $firstName =  get_post_meta( $getOderId, '_billing_first_name', true );
            $lastName =   get_post_meta( $getOderId, '_billing_last_name', true );
        
            $message = '<p>The subscription order of '.$firstName." ".$lastName. ' has been cancelled.</p>';
            $message .= '<p>Subscription Id '.$subscriptionId.'</p>';
            $message .= '<p>Subscription was created on'.date('D F d, Y', strtotime($createdOn)).'</p>';
            $headers = array('Content-Type: text/html; charset=UTF-8');

            // Send the email
            wp_mail($to, $subject, $message, $headers);

        }

        
// add_action('init', 'onload_scripts');

// function onload_scripts(){
//     update_user_meta( '1', 'order_skip_cap_no', '');
// }

add_action('wp_ajax_skip_order_admin', 'skip_order_admin_cb');
add_action('wp_ajax_nopriv_skip_order_admin', 'skip_order_admin_cb');

    function skip_order_admin_cb(){
        global $wpdb;
        $rowId = $_REQUEST['rowId'];
        $SubscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
        $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
        $query = "SELECT ispaused FROM $SubscriptionPeriodTable WHERE id = $periodId";
        $periodstatus = $wpdb->get_var($query);

        $updated_data = array('ispaused' =>  1);
        $where_clause = array('id' => $rowId);

        $wpdb->update($SubscriptionPeriodTable, $updated_data, $where_clause);


    
        $getSubscriptionId  = $wpdb->get_var("SELECT subscription_id FROM $SubscriptionPeriodTable WHERE id = $rowId");
        $startDate        = $wpdb->get_var("SELECT start_date FROM $SubscriptionPeriodTable WHERE id = $rowId");
        $userId          = $wpdb->get_var("SELECT user_id FROM $SubscriptionDataTable WHERE id = $getSubscriptionId");
        $orderId         = $wpdb->get_var("SELECT oder_id FROM $SubscriptionDataTable WHERE id = $getSubscriptionId");
    

        $recipients = get_option('mail_recipients_skip_order_subscriptions');
        $to = $recipients;
        $subject = 'Skip Order Notification';


         $firstName =  get_post_meta( $orderId, '_billing_first_name', true );
         $lastName =   get_post_meta( $orderId, '_billing_last_name', true );
      

        $message = '<p>The subscription order of '.$firstName." ".$lastName. ' has skipped</p>';
        $message .= '<p>Skiped Order Delivery Date: '.date('D F d, Y', strtotime($startDate)).'</p>';
        $headers = array('Content-Type: text/html; charset=UTF-8');

        // Send the email
        wp_mail($to, $subject, $message, $headers);
    }

