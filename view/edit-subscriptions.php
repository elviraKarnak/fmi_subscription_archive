<?php 
$getOderId = $_GET['oder']; 
if(!empty($getOderId )){
    global $wpdb;
    $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
    $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
    $subscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
    $subscriptionItems = $wpdb->prefix."fmi_product_subscription_periods_items";

    $getplanSatus = "SELECT plan_status FROM $SubscriptionDataTable WHERE oder_id = $getOderId";
    $getOrderDate = "SELECT first_order_date FROM $SubscriptionDataTable WHERE oder_id = $getOderId";
    $getsubscriptionrowId = "SELECT id FROM $SubscriptionDataTable WHERE oder_id = $getOderId";
    $getsubscriptionPlanId = "SELECT plan_id FROM $SubscriptionDataTable WHERE oder_id = $getOderId";

    $subscriptionPlanId = $wpdb->get_var($getsubscriptionPlanId);
    $getfrequency = "SELECT duration FROM $SubscriptionPlansTable WHERE id = $subscriptionPlanId";
    $frequency =  $wpdb->get_var($getfrequency);
    $planName = $wpdb->get_var("SELECT name FROM $SubscriptionPlansTable WHERE id = $subscriptionPlanId");
    $old_delivery_date = get_post_meta($getOderId , '_delivery_date', true);

    $delivery_date =  date('m/d/Y', strtotime($old_delivery_date. ' + '.$frequency. 'days'));


    $subscriptionRowId = $wpdb->get_var($getsubscriptionrowId);


  
  $currdate = $delivery_date;
  $crnt_hrs = date('G');
  $crnt_day = date('D');
  $today = date('m/d/Y');

  if(( $crnt_day === 'Thu') || ($crnt_day ==='Fri') ) {
  if($crnt_hrs >= 21) {
      $next_delivery_date = date('m/d/Y', strtotime($currdate. ' + 6 days'));
  } else {
      $next_delivery_date = date('m/d/Y', strtotime($currdate. ' + 5 days'));
  }
  } else {
  if($crnt_hrs >= 21) {
      $next_delivery_date = date('m/d/Y', strtotime($currdate. ' + 6 days'));
  } else {
      $next_delivery_date = date('m/d/Y', strtotime($currdate. ' + 5 days'));
  }
  } 



  $tempDate = date_create($next_delivery_date);

  $modifiedDay = $tempDate->format('D');
  $modifiedDate = $tempDate->format('m/d/Y');

if($modifiedDay == 'Sat'){
  $next_delivery_date = date('m/d/Y', strtotime($modifiedDate. ' + 3 days'));
  
} else if($modifiedDay == 'Sun'){
  $next_delivery_date = date('m/d/Y', strtotime($modifiedDate. ' + 2 days'));
  
} else if($modifiedDay == 'Mon'){
  $next_delivery_date = date('m/d/Y', strtotime($modifiedDate. ' + 1 days'));
  }

  $date1 = new DateTime($today);
  $date2 = new DateTime($next_delivery_date);
  $date3 = new DateTime($delivery_date);

  $interval = $date1->diff($date2);
  $interval_2 = $date1->diff($date3);

// Get the number of days
$daysDifferenceOrder = $interval_2->days;
$daysDifferenceNextOrder = $interval->days;

$planSatus = $wpdb->get_var($getplanSatus);

$getTimePeriods = $wpdb->get_results("SELECT * FROM $subscriptionPeriodTable WHERE subscription_id = $subscriptionRowId");

$disableNote = "none";
$cancel = '';
$timeLock = '';
$puased = "";
$cancel = "";
$planSatusButton ="SKIP Next Order";
$caneditUser = '';


foreach($getTimePeriods as $period){
  $id        = $period->id;
  $startDate = $period->start_date; 
  $endDate   = $period->end_date;
  $status    = $period->status; 


  $checkDate = date('Y-m-d', strtotime(date('Y-m-d'). ' + 7 days'));
  $startDateObj =  date("Y-m-d", strtotime($startDate));


      if($startDateObj >= $checkDate){
        $timePause = '';
      } else{
        $timeLock = 'disabled';
        break;
      }
}

  if($planSatus == "cancelled"){
    $cancel = 'disabled';
  } else if($frequency == '7'){
    $cancel = "";
    $timeLock = 'disabled';
  }
  $getModel = WC()->session->get('chekout_model'); 
  $date_str = get_post_meta($getOderId , '_delivery_date', true);
  if(!empty($date_str)){
		// Convert the date to a DateTime object
		$date = DateTime::createFromFormat('m/d/Y', $date_str);
		// Format the date as "l d F Y" to get "Wednesday 11 October 2023"
		$deliveryDate = $date->format('l d F Y');
		$deliveryDay = $date->format('l');
	 }
?>

<div class="wrap_edit_suboder_h">
 <div class="leftrow">
  <h4>Delivery Day: <?php echo $deliveryDay; ?></h4>
  <!-- <h4>Oder Id: #<?php //echo $getOderId; ?></h4> -->
  <!-- storeddata -->
  <input class="stored_current_oderid" type="hidden" value="<?php echo $getOderId; ?>"/>
  <input class="woo_model_checkout" type="hidden" value="<?php echo $getModel; ?>" />
  <input class="subscription_id_ef" type="hidden" value="<?php echo $subscriptionRowId; ?>" />
  <input class="subscription_frequency" type="hidden" value="<?php echo get_post_meta($getOderId, 'Subscriptions Plan', true); ?>" />
  <h4 class="selected_subdscription">Subcription Plan : <?php echo $planName;  ?> (Frequency <?php echo $frequency;  ?>days)</h4>
  </div>
  <div class="rightrow">
    <!-- <form class="pause_subscription">
       <input type="hidden" class="sastus_sub" value="<?php echo   $apInput; ?>">
      <button type="submit" class="theme_button_green" <?php echo $cancel; ?>><?php echo $planSatusButton; ?></button>
    </form> -->
    <div class="edit_frequency_wrap">
      <button class="choose_subscription_myaccount theme_button_green" <?php //echo $timeLock; ?> <?php //echo $puased; ?> <?php echo $cancel; ?>>Edit Frequency</button>
    </div>
    <form class="cancel_subscription">
      <input type="hidden" class="sub_id_cancel" value="<?php echo $subscriptionRowId; ?>" >
      <input type="hidden" name="cancled_sub" value="cancelled" >
      <button type="submit" class="theme_button_green" <?php //echo $timeLock; ?> <?php echo $cancel; ?>>Cancel Subscriptions</button>
    </form>
  </div>
   <?php 
      $getFile = get_post_meta($getOderId, '_credit_application_receipt', true);
      if(!empty($getFile)){ 
         $car_disbaled = 'disabled';
      } else{
        $car_disbaled = '';
      }
      ?>

  </div>
  <?php 
  $current_user_id = get_current_user_id();

       $skip_cap_y = get_user_meta( $current_user_id, 'order_skip_cap_y', true );
       $skip_cap_n = get_user_meta( $current_user_id, 'order_skip_cap_no', true );


       
       echo  "<p>You have ".(3-intval($skip_cap_n))." skips  remaining.</p>";

       ?>

<h4>Order Items</h4>


<div class="acc_container">
  <?php 
    $srwid = $wpdb->get_var("SELECT id FROM $SubscriptionDataTable WHERE oder_id = $getOderId");
    //echo "id:". $srwid;
    $getperiods = $wpdb->get_results("SELECT * FROM $subscriptionPeriodTable WHERE subscription_id = $srwid");

      foreach($getperiods as $period){
        $id        = $period->id;
        $startDate = $period->start_date; 
        $endDate   = $period->end_date;
        $status    = $period->status; 

        $canedit   = $period->canedit; 


        if($canedit == "1"){
          $caneditUser = "disabled";
        }else{
          $caneditUser = "";
        }

        $current_user_id = get_current_user_id();

        $skip_cap_y = get_user_meta( $current_user_id, 'order_skip_cap_y', true );
        $skip_cap_n = get_user_meta( $current_user_id, 'order_skip_cap_no', true );

        // echo $skip_cap_y;
        // echo  $skip_cap_n;
        if(empty($skip_cap_n) || (intval($skip_cap_n) < 3 && Date($skip_cap_y) === Date('Y'))){
          $skip_cap = "";
        }else{
          $skip_cap = "disabled";
        }

        $statusButtonText = '';
        if($status == 'complete'){
          $statusButtonText = " Order Completed";
          $puased = "disabled";
        }
        if($period->ispaused == '1'){
          $statusButtonText = "Order Skipped";
          $puased = "disabled";
        }else{
          $statusButtonText = " Skip Order";
          $puased = "";
        }

        $checkDate = date('Y-m-d', strtotime(date('Y-m-d'). ' + 7 days'));
        $startDateObj =  date("Y-m-d", strtotime($startDate));

      
            if($startDateObj > $checkDate){
              $timePause = '';
            } else{
              $timePause = 'disabled';
            }
        

        ?> 
        <div class="subscribtion_prodct_items_inner">
        <div class="acc_wraper">
        <button class="accordion " <?php echo $timePause; ?> <?php echo $cancel; ?> <?php echo $puased; ?> <?php echo $cancel; ?>><p class="button_text_acc"><span><?php echo date("d/m/y", strtotime($startDate))." - ".date('l', strtotime($startDate));?>
        </span>
     
        </p>
      </button>
        <div class="accordion-content">
        <table class="subcription_oderitems">
          <thead>
              <tr>
                  <th></th>
                  <th>Name</th>
                  <th>Quantity</th>
                  <th>Total</th>  
              </tr>
          </thead>
          <tbody>
            <?php 

      $geitems = $wpdb->get_results("SELECT * FROM $subscriptionItems WHERE subscription_pid = $id");

        foreach ($geitems as $item) {

          $productId = $item->item_id;
          $productName = $item->item_name;
          $productQty = $item->item_qty;
          $productTotal = $item->item_line_total;

      ?>
      <tr class="item_row_<?php echo $i; ?>">
        <td class="subcription_remove"><a class="remove <?php echo $cancel; ?> <?php echo $puased; ?> <?php echo $cancel; ?> subscription_oder_itemremove" data-item-id="<?php echo $item->id; ?>" data-item-rowno="<?php echo $i; ?>">×</a></td>
        <td><?php echo $productName; ?></td>
        <td><?php echo $productQty ; ?></td>
        <td><?php echo $productTotal ; ?></td>
        </tr>
  <?php $i++; }?>
          </tbody>
        </table>
  
        </div>
        </div>
        <div class="button_wrap_oder_update">
          <div class="add_product_oder">
            <button class="theme_button_green add_productsubscription_oder" data-subpid="<?php echo $id; ?>" <?php echo $cancel; ?><?php echo $timePause; ?> <?php echo $puased." ".$caneditUser;?> <?php echo $cancel; ?>>Add Product</button>
          </div>
          <div class="add_product_oder">
            <button class="theme_button_green pause_productsubscription_oder" data-subpid="<?php echo $id; ?>"<?php echo $cancel; ?> <?php echo $timePause." ".$puased." ".$skip_cap; ?>  > <?php echo $statusButtonText; ?></button>
          </div>
          <div class="orderid_box">
          <?php if(!empty($period->oder_id)):
            echo "<span>Order Id: #". $period->oder_id."</span>"; 
          endif;
          ?>
          </div>
        </div>
       <?php if(!empty($timePause) && $timePause == 'disabled' && empty($cancel)){
         ?>
          <small>Order items & Subscription options cannot be modified within 7 days of the scheduled delivery date.</small>
         <?php
       }
       
       
       ?>
      
      </div>
        <?php }
          if(!empty($cancel) && $cancel == 'disabled'){ ?>
            <div class="editnote danger">
              <p class="custom_note">Your subscription has been canceled successfully.</p>
            </div>
        <?php  }else if(!empty($timeLock) &&$timeLock == 'disabled'){ ?>
          <div class="editnote warning">
              <p class="custom_note">Order Frequency & Subscription Cancellation cannot be modified within 7 days of the scheduled delivery date.</p>
            </div>
        <?php } ?>
    <!-- <div class="add_product_oder">
      <button class="theme_button_green add_productsubscription_oder" <?php echo $puased; ?> <?php echo $cancel; ?>>Add Product</button>
    </div> -->
    <!-- <div class="add_product_oder">
      <button class="edit_subscription_options theme_button_green" <?php echo $puased; ?> <?php echo $cancel; ?>>Edit Subscriptions</button>
    </div> -->

<?php global $wpdb; 
            $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
            $SubscriptionPlans = $wpdb->get_results( "SELECT * FROM $SubscriptionPlansTable"); ?>
          
          <div class="chekoutmodel_modal chekoutmodel_modelsubscription_myaccount">
            <div class="chekoutmodel_modal_wraper">
              <div class="chekoutmodel_modal_wrap">
                <img class="cv-modal-cancel" src="https://wordpress-658092-2176352.cloudwaysapps.com/wp-content/plugins/woo-product-listing-filter/images/xbutton.png" alt="#">
                <div class="cv-modal-quick-view">
                  <p class="cv-modal_shipping_txt">Select Your Frequency</p>
                  <form class="subscription_plan_form_myaccount">
                    <input type="text" value="" class="productId_myaccountModal" hidden>
                    <input type="text" value="<?php echo $getOderId; ?>" class="oderId_myaccountModal" hidden>
                    <?php foreach($SubscriptionPlans as $sp){ 
                        $planID =   $sp->id; 
                        $planName = $sp->name; 
                        $planDuration = $sp->duration;
                      ?>
                      <label for="<?php echo $planID; ?>">
                      <input type="radio" name="subscription_plan_radio" id="<?php echo $planID; ?>" value="<?php echo $planID; ?>" data-plan-name="<?php echo $planName." (Frequency ". $planDuration."days)"; ?>">
                      <?php echo $planName." (". $planDuration."days)"; ?>
                      </label>
                    <?php } ?>
                    <button  class="cv-modal_keep_shipping close_my_ac_modal">Close</button>
                    <button type="submit" class="cv-modal_changed_shipping">Update</button>
                  </form>
                  
                </div>
              </div>
            </div>
          </div>

          <?php
          if(WC()->session->get('chekout_model') == 'default_model'){
            $getModel ='Normal Checkout';
           } else if(WC()->session->get('chekout_model') == 'subscription_model'){
            $getModel ='Checkout with Subscriptions';
           }
          ?>
        <!-- chekout model validation -->
          <div class="chekoutmodel_modal chekoutmodel_validation">
            <div class="chekoutmodel_modal_wraper">
              <div class="chekoutmodel_modal_wrap">
                <img class="cv-modal-cancel" src="https://wordpress-658092-2176352.cloudwaysapps.com/wp-content/plugins/woo-product-listing-filter/images/xbutton.png" alt="#">
                <div class="cv-modal-quick-view">
                  <p class="cv-modal_shipping_txt">Your Current Chekout Model is <?php echo $getModel; ?> <br/>Changing Chekout Model will clear shopping cart, do you want to continue?</p>
                  <button id="keep_chekout_model" class="cv-modal_keep_shipping">Keep Chekout Model</button>
                  <button id="change_chekout_model" class="cv-modal_changed_shipping">Changed Chekout Model</button>
                </div>
              </div>
            </div>
          </div>


          <div class="chekoutmodel_modal edit_subscription_options_modal">
            <div class="chekoutmodel_modal_wraper">
              <div class="chekoutmodel_modal_wrap">
                <img class="cv-modal-cancel" src="https://wordpress-658092-2176352.cloudwaysapps.com/wp-content/plugins/woo-product-listing-filter/images/xbutton.png" alt="#">
                <div class="cv-modal-quick-view">

                  <p class="cv-modal_shipping_txt">Edit Subscriptions</p>
                
               
                  <form class="pause_subscription">
                    <input type="hidden" class="sastus_sub" value="<?php echo   $apInput; ?>">
                    <button type="submit" class="theme_button_green" <?php echo $cancel; ?>><?php echo $planSatusButton; ?></button>
                  </form>
                  <form class="cancel_subscription">
                    <input type="hidden" name="cancled_sub" value="cancelled" >
                    <button type="submit" class="theme_button_green" <?php echo $cancel; ?>>Cancel Subscriptions</button>
                  </form>
   
                </div>
              </div>
            </div>
          </div>

<script>
      jQuery(document).ready(function($){

         $(".edit_subscription_options").on('click', function(e){
          $(".edit_subscription_options_modal").addClass("chekoutmodel_modal_active");
         });
    
         $(".choose_subscription_myaccount").on('click', function(e){
            e.preventDefault();
              $(".edit_subscription_options_modal").removeClass("chekoutmodel_modal_active");
              $(".chekoutmodel_modelsubscription_myaccount").addClass('chekoutmodel_modal_active');
            })

          $(".pause_subscription").on("submit", function(e){

            e.preventDefault();
            var status = $(this).find('.sastus_sub').val();
            var getOderId = '<?php echo $getOderId; ?>';
            //cosole.log(status);

              $.ajax({
                url: wpf_js_object.ajaxurl,
                method: 'POST',
                data: {
                  action:'update_subscription_satus',
                  sastus_sub: status,
                  orderId: getOderId
                }, 
                dataType: 'json', 
                success: function(data) {
                    
                    console.log('Data received:', data);
                },
                error: function(error) {
                    console.error('Error:'+error);
                },
                complete: function() {
                  location.reload();
                }
            });
              
          });

      $(".cancel_subscription").on("submit", function(e){

        e.preventDefault();
        var status = $(this).find('.sastus_sub').val();
        var getOderId = '<?php echo $getOderId; ?>';
        var subid = $(this).find('.sub_id_cancel').val();
        //console.log(subid);
       // return;

          $.ajax({
            url: wpf_js_object.ajaxurl,
            method: 'POST',
            data: {
              action:'cancel_subscription',
              sastus_sub: 'cancelled',
              orderId: getOderId,
              subid:subid
            }, 
            dataType: 'json', 
            success: function(data) {
                
                console.log('Data received:', data);
            },
            error: function(error) {
                console.error('Error:'+error);
            },
            complete: function() {
              location.reload();
            }
        });
          
});

        })


          </script>

<?php } 
?>
        <!-- choose your subscription -->
        <?php global $wpdb; 
            $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
            $SubscriptionPlans = $wpdb->get_results( "SELECT * FROM $SubscriptionPlansTable"); ?>
          
          <div class="chekoutmodel_modal chekoutmodel_modelsubscription">
            <div class="chekoutmodel_modal_wraper">
              <div class="chekoutmodel_modal_wrap">
                <img class="cv-modal-cancel" src="https://wordpress-658092-2176352.cloudwaysapps.com/wp-content/plugins/woo-product-listing-filter/images/xbutton.png" alt="#">
                <div class="cv-modal-quick-view">
                  <p class="cv-modal_shipping_txt">Select Your Frequency</p>
                  <form class="subscription_plan_form">
                    <?php foreach($SubscriptionPlans as $sp){ 
                        $planID =   $sp->id; 
                        $planName = $sp->name; 
                        $planDuration = $sp->duration;
                      ?>
                      <label for="<?php echo $planID; ?>">
                      <input type="radio" name="subscription_plan_radio" id="<?php echo $planID; ?>" value="<?php echo $planID; ?>">
                      <?php echo $planName." (". $planDuration."days)"; ?>
                      </label>
                    <?php } ?>
                    <button  class="cv-modal_keep_shipping">Close</button>
                    <button type="submit" class="cv-modal_changed_shipping">Proceed</button>
                  </form>
                  
                </div>
              </div>
            </div>
          </div>

        <!-- choose your subscription end -->