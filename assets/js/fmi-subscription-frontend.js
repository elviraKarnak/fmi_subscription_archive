jQuery(document).ready(function($){
    $(".customize_subscribtion_plan_table .customize_subscribtion_plan").each(function(e){
        $(this).find(".customize_subscribtion_plan_form").on('submit', function(e){
            e.preventDefault();
            var productId = $(this).find('#subscribtion_plan_selection').attr('data-product-id');
            var newSubscriptionPlan = $(this).find('#subscribtion_plan_selection').val();
            $.ajax({
                url: 'https://flowermarketplace.com/wp-admin/admin-ajax.php', // WordPress AJAX URL
                type: 'POST',
                data: {
                    action: 'add_custom_data_to_cart',
                    custom_data: newSubscriptionPlan,
                    product_id: productId
                },
                success: function(response) {
                   $(".selected_subscription_plan").text(response);
                    //console.log(response);
                }
            });
        
        })
    })



        $(".subcription_oderitems .subcription_reoder_edit").each(function(e){
            $(this).find('.subcription_reoder_edit_form').on("submit", function(e){
                e.preventDefault();
    
                var product_id = $(this).find('.re_oder_itemid').val();
                var targaet_row = $(this).find('.re_oder_targetrowno').val();
                var productqty = $(this).find('.re_oder_productqty').val();
                var preoder = $(this).find('.re_oder_preoder').val();
                var margin = $(this).find('.re_oder_margin').val();
                var subcriptionplanid = $(this).find('.re_oder_subcriptionplanid').val();
                var existingChekoutModel= "";

                $('.productId_myaccountModal').val(product_id);
                $(".chekoutmodel_modelsubscription_myaccount").addClass('chekoutmodel_modal_active');



            })
        })

        $(".close_my_ac_modal").on('click', function(e){
          e.preventDefault();
         
          $(".chekoutmodel_modelsubscription_myaccount").removeClass('chekoutmodel_modal_active');
         
        })

    

        $(".subscription_plan_form_myaccount").on("submit", function(e){
          e.preventDefault();
          var subscribtionId = $(this).find("input[name='subscription_plan_radio']:checked").val();
          var productID = $(this).find('.productId_myaccountModal').val();
          var oderId = $(this).find('.oderId_myaccountModal').val();
          var subscriptionrowId = $('.subscription_id_ef').val();
          var currentPlan = $('.subscription_frequency').val();

          currentPlan = currentPlan.match(/\d+/)[0];
          //console.log( currentPlan);
          var newSubscriptionPlan = $(this).find("input[name='subscription_plan_radio']:checked").attr('data-plan-name');

        //   console.log(subscribtionId);
        //   console.log(subscriptionrowId);
        //   console.log(oderId);
        //   console.log(newSubscriptionPlan);
       


          $.ajax({
            url: wpf_js_object.ajaxurl,
            method: 'POST',
            data: {
              action:'update_oder_subscription_metadata',
              oder_id: oderId,
              subrowid:subscriptionrowId,
              oldplan: currentPlan,
              newSubscriptionId: subscribtionId,
              newSubscriptionPlan: newSubscriptionPlan
            }, 
            success: function(data) {
                if(data == '401'){
                    alert("Order Frequency cannot be modified within 7 days of the scheduled delivery date.")
                }else{

                $(".chekoutmodel_modelsubscription_myaccount").removeClass('chekoutmodel_modal_active');
                location.reload();
                }
                
   
            },
            error: function(error) {
           
                console.error('Error:'+error);
            }
        });
        })



        $(".update_subscription_oder").on("submit", function(e){
            e.preventDefault();
            var oderId = "";
            $.ajax({
                url: wpf_js_object.ajaxurl,
                method: 'POST',
                data: {
                action:'addproduct_subcriptionoder',
                }, 
                dataType: 'json', 
                success: function(data) {
                    
                     oderId = data
                     //console.log(data);
                },
                error: function(error) {
            
                    console.error(error);
                },
                complete: function() {
                    location.href='https://flowermarketplace.com/my-account/edit-subscriptions/?oder='+oderId;
                }
            });

        })

   

        const accordionBtns = document.querySelectorAll(".acc_container .accordion");

        accordionBtns.forEach((accordion) => {
          accordion.onclick = function () {
            this.classList.toggle("is-open");
        
            let content = this.nextElementSibling;
            console.log(content);
        
            if (content.style.maxHeight) {
              //this is if the accordion is open
              content.style.maxHeight = null;
            } else {
              //if the accordion is currently closed
              content.style.maxHeight = content.scrollHeight + "px";
              console.log(content.style.maxHeight);
            }
          };
        });


        $(".acc_container .subscribtion_prodct_items_inner .button_wrap_oder_update").each(function(i){
               
            $(this).find('.add_productsubscription_oder').on('click', function(e){
                e.preventDefault();
                var button = $(this);
                var periodId = button.attr('data-subpid');
                console.log(periodId);
         
                var currentOderId = $(".stored_current_oderid").val();
                var currentChekoutModel = $(".woo_model_checkout").val();
            
                if(currentChekoutModel == "" || currentChekoutModel == 'subscription_model'){
                       
                    $.ajax({
                        url: wpf_js_object.ajaxurl,
                        method: 'POST',
                        data: {
                        action:'init_addproduct_subcriptionoder',
                        oder_id: currentOderId,
                        period_id: periodId,
                        }, 
                        dataType: 'json', 
                        success: function(data) {
                            
                            console.log('Data received:', data);
                        },
                        error: function(error) {
                    
                            console.error('Error:'+error);
                        },
                        complete: function() {
                            location.href='https://flowermarketplace.com/pre-order/';
                        }
                    });
    
                }else {
                    $(".chekoutmodel_validation").addClass("chekoutmodel_modal_active");
                }
            })

            $(this).find('.pause_productsubscription_oder').on('click', function(e){
                e.preventDefault();
                var button = $(this);
                var periodId = button.attr('data-subpid');
                console.log(periodId);

                $.ajax({
                    url: wpf_js_object.ajaxurl,
                    method: 'POST',
                    data: {
                    action:'update_status_subcription_period',
                    period_id: periodId,
                    },
                    success: function(result) {
                        if(result != '403'){
                           // location.reload();   
                        }else{
                            alert('An error occurred. Please Try Again.');
                        }
                    },
                    error: function(error) {
                        console.error('Error:'+error);
                    }
                });
            })


        });


        $(".acc_container .subscribtion_prodct_items_inner .acc_wraper").each(function(i){
            $(this).find(".subcription_oderitems .subcription_remove").each(function(e){
                $(this).find(".subscription_oder_itemremove").on('click', function(e){
                    //console.log('itemId');
                    var itemId = $(this).attr('data-item-id');
                    var itemrowno = $(this).attr('data-item-rowno');
            
                    console.log(itemId);
                    $.ajax({
                        url: wpf_js_object.ajaxurl,
                        method: 'POST',
                        data: {
                        action:'remove_product_subcriptionoder',
                        item_id:itemId
                        }, 
                        success: function(data) {
                            
                            console.log("sucess");
                            $(".item_row_"+itemrowno).html('');
                        },
                        error: function(error) {
                    
                            console.error(error);
                        },
                        
                    });
    
                })
            })
        });

        jQuery(".choose_subscription_global").on('click', function(e){
            e.preventDefault();
              jQuery(".chekoutmodel_modelsubscription").addClass('chekoutmodel_modal_active');
            })
        
              // close modals 
            jQuery(".cv-modal_keep_shipping").on('click', function(e){
                e.preventDefault();
                jQuery(".chekoutmodel_modelsubscription").removeClass('chekoutmodel_modal_active');
            })


            // subscription plan form
            jQuery(".subscription_plan_form").on('submit', function(e){
            e.preventDefault();
            var plans = jQuery("input[name='subscription_plan_radio']:checked").val();
            jQuery.ajax({
            url: "https://flowermarketplace.com/wp-admin/admin-ajax.php",
            type: "POST",
            data:{
                action:'set_subcription_plan_global',
                sp_plan_id: plans
            },

            success: function(data) {
               // location.reload();
                jQuery(".chekoutmodel_modelsubscription").removeClass('chekoutmodel_modal_active');
                jQuery(".woo_selected_subscription_plan").val(plans);
                console.log(getCurrentModel);
                //ocation.reload();

            },
            error: function(xhr, status, error) {
                // Handle errors
                console.error(xhr.responseText);
            }
            });

            })

            jQuery(".subscription_plan_form_checkout").on('submit', function(e){
                e.preventDefault();
                var plans = jQuery("input[name='subscription_plan_radio']:checked").val();
                jQuery.ajax({
                url: "https://flowermarketplace.com/wp-admin/admin-ajax.php",
                type: "POST",
                data:{
                    action:'set_subcription_plan_global',
                    sp_plan_id: plans
                },
    
                success: function(data) {
                    location.reload();
                    // jQuery(".chekoutmodel_modelsubscription").removeClass('chekoutmodel_modal_active');
                    // jQuery(".woo_selected_subscription_plan").val(plans);
                    // console.log(getCurrentModel);
                    // //location.reload();
                },
                error: function(xhr, status, error) {
                    // Handle errors
                    console.error(xhr.responseText);
                }
                });
    
                })

            $(".cv-modal-cancel").on('click', function(e){
            jQuery(".chekoutmodel_modal").removeClass('chekoutmodel_modal_active');
            })

})