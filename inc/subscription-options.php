<?php
if( !class_exists( 'FMI_Product_Subscription_options') ){
    class FMI_Product_Subscription_options {
        public function __construct(){
            add_action("admin_menu", array($this,"setup_plugin_admin_menus"));
        }


        function setup_plugin_admin_menus() {
            $subscriptionPlan = add_menu_page(
              __( 'Product Subscription', 'fmi-product-subscription' ),
              __( 'Product Subscription ', 'fmi-product-subscription ' ),
              'manage_options', 
              'fmi_product_subscription', 
              'fmi_product_subscription_cb',
              'dashicons-editor-kitchensink',10
            );

            $subscriptionData = add_submenu_page('fmi_product_subscription', 
            __( 'Product Subscription Plans', 'fmi-product-subscription ' ),
            __( 'Product Subscription Plans', 'fmi-product-subscription ' ),
              'manage_options', 
            'edit_types', 'fmi_ubscriptionplan_cb'
            ); 

            $subscriptionDataPeriod = add_submenu_page('', 
            __( 'Product Subscription Periods', 'fmi-product-subscription ' ),
            __( 'Product Subscription Periods', 'fmi-product-subscription ' ),
              'manage_options', 
            'view_period', 'fmi_ubscriptionplan_period_cb'
            ); 

            $subscriptionData = add_submenu_page('fmi_product_subscription', 
            __( 'Subscription Settings', 'fmi-product-subscription ' ),
            __( 'Subscription Settings', 'fmi-product-subscription ' ),
              'manage_options', 
            'subscription_settings', 'subscription_settings_cb'
            ); 
        
        

        function fmi_product_subscription_cb(){
            require_once( FMI_Product_Subscription_PATH . "view/subscriptiontable.php" );
        }

        function fmi_ubscriptionplan_cb(){
            require_once( FMI_Product_Subscription_PATH . "view/subscriptionplan_view.php" );
        }

        function fmi_ubscriptionplan_period_cb(){
            require_once( FMI_Product_Subscription_PATH . "view/subscribtionperiod.php" );
        }

        function subscription_settings_cb(){
            require_once( FMI_Product_Subscription_PATH . "view/subscribtion-settings.php" );
           // echo "Subscription Settings";
        }

        add_action( 'admin_print_styles-' . $subscriptionPlan,  'datatable_custom_css' );
        add_action( 'admin_print_styles-' . $subscriptionPlan,  'datatable_custom_js' );

        add_action( 'admin_print_styles-' . $subscriptionDataPeriod,  'datatable_custom_css' );
        add_action( 'admin_print_styles-' . $subscriptionDataPeriod,  'datatable_custom_js' );

        function datatable_custom_css(){
          wp_enqueue_style( 'data_table_subscriptions_bs5_css', FMI_Product_Subscription_URL . 'assets/datatable/css/bootstrap.min.css', '1.0');
          wp_enqueue_style( 'data_table_subscriptions_data_bs5_css', FMI_Product_Subscription_URL . 'assets/datatable/css/dataTables.bootstrap5.css', '1.0');
          wp_enqueue_style( 'data_table_subscriptions_data_custom_css', FMI_Product_Subscription_URL . 'assets/datatable/css/custom_datatable.css', '1.0');
       }
       function datatable_custom_js(){
        wp_enqueue_script('data_table_subscriptions_bs5_js', FMI_Product_Subscription_URL . 'assets/datatable/js/bootstrap.bundle.min.js' , array(), '5.0.2', true);
        wp_enqueue_script('data_table_subscriptions_data_bs5_js', FMI_Product_Subscription_URL . 'assets/datatable/js/dataTables.js' , array(), time(), true);
        wp_enqueue_script('data_table_subscriptions_dtbs5', FMI_Product_Subscription_URL . 'assets/datatable/js/dataTables.bootstrap5.js' , array(), time(), true);
        wp_enqueue_script('data_table_subscriptions_custom_js', FMI_Product_Subscription_URL . 'assets/datatable/js/custom_datatable.js' , array(), time(), true);
    
       }



    }
    
    }
}