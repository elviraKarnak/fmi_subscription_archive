<?php
if( !class_exists( 'FMI_Product_Subscription_save_subscriptions') ){
    class FMI_Product_Subscription_save_subscriptions {
        public function __construct(){
           add_action('woocommerce_new_order',array($this, 'save_custom_data_to_table', 10, 1));
        }

        // Function to save custom data to the custom table

        function save_custom_data_to_table($order_id) {

            global $wpdb;

            //Get order data
            $order = wc_get_order($order_id);

            // // Extract data you want to save (e.g., billing information)
            // $billing_address = $order->get_billing_address();

            global $wpdb;
            $targated_table = $wpdb->prefix."fmi_subscription_data";
           
            $data=array(
            'user_id' => $order_id,
            );
            $wpdb->insert( $targated_table, $data);
            
          
                // $order = wc_get_order(  $order_id );

                // // The text for the note
                // $note = __("This is my note's text…");

                // // Add the note
                // $order->add_order_note( $note );

        }
    }  

} 