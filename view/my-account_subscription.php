<div class="rep-options" bis_skin_checked="1">			
			<div class="rep-selt-option" data-val="customer" bis_skin_checked="1">
                <h3>Subscriptions Products</h3>
            </div>
		</div>
<?php
  global $wpdb;
$curr_user_id = get_current_user_id();

  $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
  
  $items_per_page = 20;
  $page = isset( $_GET['cpage'] ) ? abs( (int) $_GET['cpage'] ) : 1;
  $offset = ( $page * $items_per_page ) - $items_per_page;
  
  $query = 'SELECT oder_id FROM '.$SubscriptionDataTable. ' WHERE user_id ='.$curr_user_id;
  
  $total_query = "SELECT COUNT(1) FROM (${query}) AS combined_table";
  $total = $wpdb->get_var( $total_query );
  $getOrderIds = $wpdb->get_results( $query.' ORDER BY created_on DESC LIMIT '. $offset.', '. $items_per_page, OBJECT );
  //$getOrderIds = $wpdb->get_results("SELECT oder_id FROM $SubscriptionDataTable WHERE user_id = $curr_user_id");
  $oderIds = array();

  //var_dump($getOrderIds);
if($getOrderIds){


  foreach($getOrderIds as $oderid){
    array_push($oderIds,$oderid->oder_id);
  }

   $oder_args = array(
   'posts_per_page' => -1,
   'post_type'      => 'shop_order',
   'post_status'    => 'wc-completed',
   'post__in'       => $oderIds,
   'orderby'        => 'date', 
   'order'          => 'DESC',    
   );

        
  $orderquery = new WP_Query($oder_args); ?>
  <div class="touch-scroll-table" bis_skin_checked="1">
      <table class="woocommerce-orders-table woocommerce-MyAccount-orders shop_table shop_table_responsive my_account_orders account-orders-table">
         <thead>
            <tr>
               <th class="woocommerce-orders-table__header woocommerce-orders-table__header-order-number"><span class="nobr">Order</span></th>
               <th class="woocommerce-orders-table__header woocommerce-orders-table__header-order-date"><span class="nobr">Next Order Date</span></th>
               <th class="woocommerce-orders-table__header woocommerce-orders-table__header-order-status"><span class="nobr">Status</span></th>
               <th class="woocommerce-orders-table__header woocommerce-orders-table__header-order-total"><span class="nobr">Total</span></th>
               <th></th>
            </tr>
         </thead>
         <tbody>
         <?php
    if ($orderquery->have_posts()) {
        while ($orderquery->have_posts()) {
            $orderquery->the_post();?>
            <tr class="woocommerce-orders-table__row woocommerce-orders-table__row--status-completed order">
               <td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-order-number" data-title="Order">
                  <a href="">#<?php echo get_the_ID(); ?></a>
               </td>
               <td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-order-date" data-title="Date">
             <?php   
                   $SubscriptionDataTable = $wpdb->prefix."fmi_product_subscription_data";
                   $subscriptionPeriodTable = $wpdb->prefix."fmi_product_subscription_periods";
                   $getOderId = get_the_ID();
                   $srwid = $wpdb->get_var("SELECT id FROM $SubscriptionDataTable WHERE oder_id = $getOderId");
                   $ps = $wpdb->get_var("SELECT plan_status FROM $SubscriptionDataTable WHERE oder_id = $getOderId");
                   
                   $getStartDate = $wpdb->get_results("SELECT start_date FROM $subscriptionPeriodTable WHERE subscription_id =  $srwid");
            
                   $nextOrderDate = '';
           
                   foreach($getStartDate as $startdate){
                   $sd = Date('Y-m-d', strtotime($startdate->start_date));
           
                   $curentDate = Date('Y-m-d');
                   if($sd > $curentDate){
                       $nextOrderDate = $sd;
                       break;     
                     }
                   }
      
        ?>
                
               <time><?php 
               if(!empty($nextOrderDate)){
               echo  date('l j F Y',  strtotime($nextOrderDate));
               }else{
                  echo "No More Cycle Left Book A New Subscription"; 
               } ?>
               </time>
               </td>
               <td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-order-status" data-title="Status" style="text-transform: capitalize;">
                  <?php echo $ps; ?>
               </td>
               <td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-order-total" data-title="Total">
                  <span class="woocommerce-Price-amount amount">
                    <span class="woocommerce-Price-currencySymbol">$</span>
                    <?php echo get_post_meta(get_the_ID(), '_order_total', true);?>
                </span>
                </td>
                   <td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-order-actions" data-title="Track">
                    <a href="<?php echo home_url('my-account/edit-subscriptions/?oder='.get_the_ID()); ?>" class="woocommerce-button button  view">View & Edit Order</a>	
                    			
               </td>
            </tr>
        <?php } ?>
         </tbody>
      </table>
   </div>

<?php 
   wp_reset_postdata(); // Restore the global post data.
} else {
   echo 'No posts found.';
}
?>
<div class="pagination_sub">
<?php
/*
*
* Here goes the loop
*
***/
echo paginate_links( array(
                        'base' => add_query_arg( 'cpage', '%#%' ),
                        'format' => '',
                        'prev_text' => __('&laquo;'),
                        'next_text' => __('&raquo;'),
                        'total' => ceil($total / $items_per_page),
                        'current' => $page
                    ));
        ?>
</div>

<?php } ?>