<?php 
/*
 * Plugin Name: FMI Woocommerce Product Subscription
 * Plugin URI: http://elvirainfotech.com/
 * Description: Custom Woocommerce Product Subscribtion For FMI.
 * Author: Raihan Reza
 * Author URI: http://elvirainfotech.com/
 * Requires at least: 5.2
 * Requires PHP: 5.2
 * Tested up to: 6.0
 * License: GPL v2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: fmi-product-subscription 
 * Version: 1.2.0
 * Copyright (c) 2023 Elvira Infotech
 *
 */

 if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if( !class_exists( 'FMI_Product_Subscription' )){
    class FMI_Product_Subscription {
        function __construct() {
			$this->define_constants(); 
            require_once( FMI_Product_Subscription_PATH . "inc/authnet/chargeaprofile.php" );
            require_once( FMI_Product_Subscription_PATH . "functions/inner_function.php" );
            require_once( FMI_Product_Subscription_PATH . 'inc/subscription-options.php' );
            $FMI_Product_Subscription_options = new FMI_Product_Subscription_options();
            require_once( FMI_Product_Subscription_PATH . 'inc/edit-subcription-shortcode.php' );
            $FMI_Product_Subscription_edit_shortcode = new FMI_Product_Subscription_edit_shortcode();
            require_once( FMI_Product_Subscription_PATH . 'inc/update-subscription-oder-shortcode.php' );
            $FMI_Product_Subscription_updateoder_shortcode = new FMI_Product_Subscription_updateoder_shortcode();
            // require_once( FMI_Product_Subscription_PATH . 'inc/save_subscriptions.php' );
            // $FMI_Product_Subscription_save_subscriptions = new FMI_Product_Subscription_save_subscriptions();
            require_once( FMI_Product_Subscription_PATH . 'inc/auto_subscriptions.php' );
            $FMI_Product_Subscription_autocornjobs = new FMI_Product_Subscription_autocornjobs();

            require_once( FMI_Product_Subscription_PATH . 'inc/subscribtion_auto_genarte.php' );
            $FMI_Product_Subscription_autogenerate = new FMI_Product_Subscription_autogenerate();

            add_action( 'admin_enqueue_scripts', array( $this, 'register_admin_scripts_fmi_subscription'));
            add_action( 'wp_enqueue_scripts', array( $this,'register_scripts_fmi_subscription' ));
            add_action( 'wp_ajax_add_subscription_plans', array( $this,'add_subscription_plans_ajaxcb'));
            add_action( 'wp_ajax_subscription_plan_row_delete', array( $this,'subscription_plan_row_delete_ajaxcb'));
            add_action( 'wp_ajax_subscription_plan_row_update', array( $this,'subscription_plan_row_update_ajaxcb'));

        }

      //  define Constants
        public function define_constants(){
			define( 'FMI_Product_Subscription_PATH', plugin_dir_path( __FILE__ ) );
			define( 'FMI_Product_Subscription_URL', plugin_dir_url( __FILE__ ) );
			define( 'FMI_Product_Subscription_VERSION', '1.0.0' );
		}

        public static function activate(){
            global $wpdb;

            $SubscriptionPlansTable           = $wpdb->prefix."fmi_subscription_plans";
            $SubscriptionTable                = $wpdb->prefix."fmi_product_subscription_data";
            $SubscriptionPeriodTable          = $wpdb->prefix."fmi_product_subscription_periods";
            $SubscriptionPeriodItemTable      = $wpdb->prefix."fmi_product_subscription_periods_items";
            $charset_collate                  = $wpdb->get_charset_collate();

              /* Subscription Plans Table */
              $SubscriptionPlansTableSql = "CREATE TABLE $SubscriptionPlansTable (
                id MEDIUMINT(11) NOT NULL AUTO_INCREMENT,
                created_on datetime NOT NULL,
                name varchar(255) NOT NULL,
                duration MEDIUMINT(11) NOT NULL,
                price MEDIUMINT(11) NOT NULL,
                UNIQUE KEY id (id)
                ) $charset_collate;";
        
                require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
                dbDelta($SubscriptionPlansTableSql);

             /* Subscription Plans Table End*/

                  /* Subscription Plans Table */
                  $SubscriptionTableSql6 = "CREATE TABLE $SubscriptionTable (
                    id MEDIUMINT(11) NOT NULL AUTO_INCREMENT,
                    subscription_id varchar(255) NOT NULL,
                    created_on datetime NOT NULL,
                    user_id  MEDIUMINT(11) NOT NULL,
                    plan_id  MEDIUMINT(11) NOT NULL,
                    oder_id MEDIUMINT(11) NOT NULL,
                    plan_status varchar(255),
                    period_number int(255) NOT NULL,
                    UNIQUE KEY id (id)
                ) $charset_collate;";
            
                    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
                    dbDelta($SubscriptionTableSql6);
    
                 /* Subscription Plans Table End*/
        

                  /* Subscription Plans Table */
                  $SubscriptionTableSql3 = "CREATE TABLE $SubscriptionPeriodTable (
                    id MEDIUMINT(11) NOT NULL AUTO_INCREMENT,
                    subscription_id varchar(255) NOT NULL,
                    created_on datetime NOT NULL,
                    start_date datetime NOT NULL,
                    end_date datetime NOT NULL,
                    oder_id MEDIUMINT(11) NULL,
                    ispaused BOOLEAN NULL,
                    canedit int NULL,
                    status varchar(255) NULL,
                    UNIQUE KEY id (id)
                ) $charset_collate;";
            
                    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
                    dbDelta($SubscriptionTableSql3);
    
                 /* Subscription Plans Table End*/
                 
                  /* Subscription Plans Table */
                  $SubscriptionTableSql4 = "CREATE TABLE $SubscriptionPeriodItemTable (
                    id MEDIUMINT(11) NOT NULL AUTO_INCREMENT,
                    subscription_id varchar(255) NOT NULL,
                    subscription_pid varchar(255) NOT NULL,
                    created_on datetime NOT NULL,
                    item_id  MEDIUMINT(11) NOT NULL,
                    item_name  varchar(255) NOT NULL,
                    item_line_total  varchar(255) NOT NULL,
                    item_delivery_date  varchar(255) NOT NULL,
                    item_margin  varchar(255) NOT NULL,
                    item_si  varchar(255) NOT NULL,
                    item_cost  varchar(255) NOT NULL,
                    item_amount  varchar(255) NOT NULL,
                    item_qty  varchar(255) NOT NULL,
                    UNIQUE KEY id (id)
                ) $charset_collate;";
            
                    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
                    dbDelta($SubscriptionTableSql4);
    
                 /* Subscription Plans Table End*/
            }

        public static function deactivate(){
            flush_rewrite_rules();
        }

        public static function uninstall(){
           // flush_rewrite_rules();
        }
        

        public function register_admin_scripts_fmi_subscription(){
                //style sheets
                wp_enqueue_style( 'fmi-subscription-admin-css', FMI_Product_Subscription_URL . 'assets/css/fmi-subscription-admin.css',array(),time());
                wp_enqueue_script( 'fmi-subscription-admin-js', FMI_Product_Subscription_URL . 'assets/js/fmi-subscription-admin.js', array(),time());
        }
            public function register_scripts_fmi_subscription(){
               
             
                wp_enqueue_style( 'fmi-subscription-css', FMI_Product_Subscription_URL . 'assets/css/fmi-subscription.css',array(), time());
                wp_enqueue_script( 'fmi-subscription-js', FMI_Product_Subscription_URL . 'assets/js/fmi-subscription-frontend.js',array(),time());
            }

        public function add_subscription_plans_ajaxcb(){
            $name = $_REQUEST['planName'];
            $duration = $_REQUEST['planDuration'];
        
            
            global $wpdb;
            $targated_table = $wpdb->prefix."fmi_subscription_plans";
           
            $data=array(
            'name' => $name,
            'duration' => $duration,
            'created_on' =>  date('Y-m-d H:i:s'),

            );
            $wpdb->insert( $targated_table, $data);
            
            die();
        }


        public function subscription_plan_row_delete_ajaxcb(){
            $dataId = $_REQUEST['row_id'];
            $tableName = $_REQUEST['table_name'];
           // $tableName = $wpdb->prefix."fmi_subscription_plans";
            global $wpdb; 
           if($wpdb->delete($tableName,['id' => $dataId],['%d'])){
            return true;
           } else{
            return false;
           }
            die();
        }

        public function subscription_plan_row_update_ajaxcb(){
            $dataId = $_REQUEST['rowId'];
            $name = $_REQUEST['planName'];
            $duration = $_REQUEST['planDuration'];

            global $wpdb;
            $tableName = $wpdb->prefix."fmi_subscription_plans";
            $updated_data = array(
                'name' =>  $name,
                'duration' =>  $duration
            );

            $where_clause = array(
                'id' => $dataId
            );

            $updated = $wpdb->update($tableName, $updated_data, $where_clause);
            
            die();
        }


    }
}



if( class_exists( 'FMI_Product_Subscription' ) ){
    register_activation_hook( __FILE__, array( 'FMI_Product_Subscription', 'activate' ) );
    register_deactivation_hook( __FILE__, array( 'FMI_Product_Subscription', 'deactivate' ) );
    register_uninstall_hook( __FILE__, array( 'FMI_Product_Subscription', 'uninstall' ) );

    $FMI_Product_Subscription = new FMI_Product_Subscription();
}