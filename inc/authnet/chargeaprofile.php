<?php
  require FMI_Product_Subscription_PATH. 'vendor/autoload.php';
  //require_once 'constants/SampleCodeConstants.php';
  use net\authorize\api\contract\v1 as AnetAPI;
  use net\authorize\api\controller as AnetController;

  define("AUTHORIZENET_LOG_FILE", "phplog");

function chargeCustomerProfile_Sub($profileid, $paymentprofileid, $amount,$orderId)
{

  $getauthnetCIMOptions = get_option('woocommerce_authorize_net_cim_credit_card_settings');

  $apiLoginId = '';
  $transactionKey = '';
  $environment = $getauthnetCIMOptions['environment'];
  if($environment == 'test'){
    $apiLoginId = $getauthnetCIMOptions['test_api_login_id'];
    $transactionKey = $getauthnetCIMOptions['test_api_transaction_key'];
  }else if($environment == 'production'){
    $apiLoginId = $getauthnetCIMOptions['api_login_id'];
    $transactionKey = $getauthnetCIMOptions['api_transaction_key'];
  }


    /* Create a merchantAuthenticationType object with authentication details
       retrieved from the constants file */
    $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
    $merchantAuthentication->setName($apiLoginId);
    $merchantAuthentication->setTransactionKey($transactionKey);

     // Create order information
     $order = new AnetAPI\OrderType();
     $order->setInvoiceNumber($orderId);
     $order->setDescription("Subscription Renewal");
    
    // Set the transaction's refId
    $refId = 'ref' . time();

    $profileToCharge = new AnetAPI\CustomerProfilePaymentType();
    $profileToCharge->setCustomerProfileId($profileid);
    $paymentProfile = new AnetAPI\PaymentProfileType();
    $paymentProfile->setPaymentProfileId($paymentprofileid);
    $profileToCharge->setPaymentProfile($paymentProfile);

    $transactionRequestType = new AnetAPI\TransactionRequestType();
    $transactionRequestType->setTransactionType("authOnlyTransaction"); 
    $transactionRequestType->setOrder($order);
    $transactionRequestType->setAmount($amount);
    $transactionRequestType->setProfile($profileToCharge);

    $request = new AnetAPI\CreateTransactionRequest();
    $request->setMerchantAuthentication($merchantAuthentication);
    $request->setRefId( $refId);
    $request->setTransactionRequest( $transactionRequestType);
    $controller = new AnetController\CreateTransactionController($request);
    if($environment == 'test'){
      $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);
    }else if($environment == 'production'){
      $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::PRODUCTION);
    }

   
    return $response;
  }