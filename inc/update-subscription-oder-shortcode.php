<?php
if( !class_exists( 'FMI_Product_Subscription_updateoder_shortcode') ){
    class FMI_Product_Subscription_updateoder_shortcode {
        public function __construct(){
            add_shortcode('fmi_update_subscription', array($this, 'fmi_update_subscription_callback'));
        }

        function fmi_update_subscription_callback(){
            ob_start();

            defined( 'ABSPATH' ) || exit;
 
 $row_classes     = array();
 $main_classes    = array();
 $sidebar_classes = array();
 
 $auto_refresh  = get_theme_mod( 'cart_auto_refresh' );
 $row_classes[] = 'row-large';
 $row_classes[] = 'row-divided';
 
 if ( $auto_refresh ) {
     $main_classes[] = 'cart-auto-refresh';
 }
 
 
 $row_classes     = implode( ' ', $row_classes );
 $main_classes    = implode( ' ', $main_classes );
 $sidebar_classes = implode( ' ', $sidebar_classes );
 
 do_action( 'woocommerce_before_cart' ); ?>
 <div class="woocommerce row <?php echo $row_classes; ?>">
 <div class="col large-12 pb-0 <?php echo $main_classes; ?>">
 
 <?php wc_print_notices(); ?>



<table class="customize_subscribtion_plan_table shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
<thead>
    <tr>
        <th class="product-name" colspan="3"><?php esc_html_e( 'Product', 'woocommerce' ); ?></th>
        <th></th>
        <th></th>
        <th class="product-name" colspan="3"><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></th>
        <th class="product-price"><?php esc_html_e( 'Total', 'woocommerce' ); ?></th>
        <!-- <th class="product-subscriptions"><?php esc_html_e( 'Subscriptions', 'woocommerce' ); ?></th>
        <th class="edit-subscriptions"><?php esc_html_e( 'Edit Subscriptions', 'woocommerce' ); ?></th> -->
    </tr>
</thead>
    <?php do_action( 'woocommerce_before_cart_contents' ); ?>
<tbody>
<?php
   foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
    $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
    $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

    if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
        $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
        $productSubscriptionId =  $cart_item['subscription_planid'];

        ?>
        <tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
        <td class="product-remove">
                             <?php
                                 echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                     'woocommerce_cart_item_remove_link',
                                     sprintf(
                                         '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
                                         esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                         esc_html__( 'Remove this item', 'woocommerce' ),
                                         esc_attr( $product_id ),
                                         esc_attr( $_product->get_sku() )
                                     ),
                                     $cart_item_key
                                 );
                             ?>
                         </td>

                         
                         <td class="product-thumbnail">
                         <?php
                         $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
 
                         if ( ! $product_permalink ) {
                             echo $thumbnail; // PHPCS: XSS ok.
                         } else {
                             printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
                         }
                         ?>
                         </td>
                         <td class="product-name" data-title="<?php esc_attr_e( 'Product', 'woocommerce' ); ?>">
                         <?php
                         if ( ! $product_permalink ) {
                             echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' );
                         } else {
                             echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
                         }
 
                         do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
 
                         // Meta data.
                         echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.
 
                         // Backorder notification.
                         if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
                             echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
                         }
 
                         // Mobile price.
                         ?>
                             <div class="show-for-small mobile-product-price">
                                 <span class="mobile-product-price__qty"><?php echo $cart_item['quantity']; ?> x </span>
                                 <?php
                                     echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                                 ?>
                             </div>
                         </td>
                         <!-- <td class="product-price" data-title="<?php esc_attr_e( 'Price', 'woocommerce' ); ?>">
                             <?php
                                 echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                             ?>
                         </td> -->

                         <td class="woocommerce product_qty custom_qty">
                            <?php echo $cart_item['quantity']; ?>
                         </td>
                         
                         <td class="product-subtotal" data-title="<?php esc_attr_e( 'Subtotal', 'woocommerce' ); ?>">
                             <?php
                                 echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                             ?>
                         </td>
                         <!-- <td class="selected_subscription_plan">
                            <?php if(!empty($productSubscriptionId)){ 

                            global $wpdb;
                            $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
                            $query = "SELECT * FROM $SubscriptionPlansTable WHERE id = $productSubscriptionId";
                            $result = $wpdb->get_results($query);
                            $planName = $result[0]->name;
                            $planDuration = $result[0]->duration;
                            $SubscriptionPlans = $planName." (Frequency ". $planDuration."days)";

                              echo $SubscriptionPlans = $planName." (Frequency ". $planDuration."days)";

                            }?>
                         </td> -->
                         <!-- <td class="customize_subscribtion_plan">
                            <form class="customize_subscribtion_plan_form">
                                <select id="subscribtion_plan_selection" class="subscribtion_plan_selection" name="subscribtion_plan_selection" data-product-id="<?php echo $product_id; ?>" >
                                <option>Select A Plan</option>
                                       <?php   global $wpdb;
                                        $SubscriptionPlansTable = $wpdb->prefix."fmi_subscription_plans";
                                        $query = "SELECT * FROM $SubscriptionPlansTable";
                                        $SubscriptionPlans = $wpdb->get_results($query);
                                        foreach($SubscriptionPlans as $sp){
                                            $planID = $sp->id;
                                            $planName = $sp->name;
                                            $planDuration = $sp->duration;
                                            $SubscriptionPlans = $planName." (Frequency ". $planDuration."days)";
                                            ?>
                                <option value="<?php echo $planID; ?>"><?php echo  $SubscriptionPlans; ?></option>
                                        <?php  }  ?>
                                </select>
                                <button class=" button update_subscriptions" type="submit">Update Item</button>
                            </form>
                        </td> -->
                     </tr>

                     <script>
                        jQuery(document).ready(function($){
                            var curentsubId = '<?php echo $productSubscriptionId; ?>';
                            $(".subscribtion_plan_selection").val(curentsubId);

                        });


                     </script>
                     <?php
                 }
             }
             ?>
         
 
</tbody>
</table>

<div class="form_wrap" style="text-align:center;">
    <div class="update_oder_form">
        <form class="update_subscription_oder">
            
            <button type="submit" class="button wc-forward">Update Order</button>
        </form>
    </div>
</div>
            </div>
            <div class="cart-collaterals large-4 col pb-0">
 
 <?php // flatsome_sticky_column_open( 'cart_sticky_sidebar' ); ?>

 <!-- <div class="cart-sidebar col-inner <?php echo $sidebar_classes; ?>">
     <?php
         /**
          * Cart collaterals hook.
          *
          * @hooked woocommerce_cross_sell_display
          * @hooked woocommerce_cart_totals - 10
          */
         do_action( 'woocommerce_cart_collaterals' );
     ?>
     <?php if ( wc_coupons_enabled() ) { ?>
     <form class="checkout_coupon mb-0" method="post">
         <div class="coupon">
             <h3 class="widget-title"><?php echo get_flatsome_icon( 'icon-tag' ); ?> <?php esc_html_e( 'Coupon', 'woocommerce' ); ?></h3><input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'woocommerce' ); ?>" /> <input type="submit" class="is-form expand" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>" />
             <?php do_action( 'woocommerce_cart_coupon' ); ?>
         </div>
     </form>
     <?php } ?>
     <?php //do_action( 'flatsome_cart_sidebar' ); ?>
 </div> -->

 <?php //flatsome_sticky_column_close( 'cart_sticky_sidebar' ); ?>
</div>
</div>



 <?php
//do_action( 'woocommerce_after_cart' ); 


return ob_get_clean();
        }
    }
}