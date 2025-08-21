jQuery(document).ready(function($) {

    $(".table_wrap .add_data button").on('click', function(e){
        e.preventDefault();
        $(".add_form_data").css("display","block");
    })
    $(".table_wrap .add_form_data button.hide_frm").on('click', function(e){
        e.preventDefault();
        $(".add_form_data").css("display","none");
    })
    $(".table_wrap .update_form_data button.hide_frm").on('click', function(e){
        e.preventDefault();
        $(".update_form_data").css("display","none");
    })


    var  siteurl = 'https://flowermarketplace.com';

   // subscription_plan_ajax
   $(".add_subscriptions_plan").on("submit", function(e){
     e.preventDefault();
     var planName = $("#plan_name_fmisub").val();
     var planDurationn = $("#plan_duration_fmisub").val();

     $.ajax({
       
        url: siteurl+'/wp-admin/admin-ajax.php',
        
        data: {'action':'add_subscription_plans',
               'planName':planName,
               'planDuration':planDurationn,
               },
        type:'post',
        success: function(response) {
        // Handle the AJAX response here
       // $("#fmi_subscription_plans_table").load(location.href + " #fmi_subscription_plans_table");

       location.reload();
        
        },
        error: function(error) {
            // Handle AJAX errors here
            console.error('AJAX error:', error);
        }
      })
   })

   // delete row

    $(".fmi_subscription_plans_table tr").each(function(e){
        $($(this).find(".delete_row .delete_row_form")).on('submit', function(e){
            e.preventDefault();
            var dataId = $($(this).find(".db_id")).val();
            var tableName = $($(this).find(".tableName")).val();
            // console.log(dataId);
            $.ajax({
                url: siteurl+'/wp-admin/admin-ajax.php',
                
                data: {'action':'subscription_plan_row_delete',
                        "row_id": dataId,
                        "table_name":tableName,
                    },
                type:'post',
                success: function(result){
                    //console.log("s");
                    location.reload();
                },
                error:function(result){
                    console.warn(result);

                }
            })
        })	
    })


    $(".fmi_subscription_plans_table tr").each(function(e){
        $($(this).find(".edit_row .edit_row_form")).on('submit', function(e){
            e.preventDefault();
        
           var targatedPlanId =   $($(this).find(".db_id_edit")).val();
           var targatedPlanName =  $($(this).find(".plan_name_edit")).val();
           var targatedPlanDuration =  $($(this).find(".plan_duration_edit")).val();

           console.log(targatedPlanId,targatedPlanName,targatedPlanDuration);

           $(".db_id_traget_row").val(targatedPlanId);
           $(".plan_name_fmisub_update").val(targatedPlanName);
           $(".plan_duration_fmisub_update").val(targatedPlanDuration);

           $(".update_form_data").css("display","block");

        });

    });
       // subscription_plan_update_ajax
   $(".update_subscriptions_plan").on("submit", function(e){
    e.preventDefault();
    var tragatedRow = $(".db_id_traget_row").val();
    var planName = $(".plan_name_fmisub_update").val();
    var planDurationn = $(".plan_duration_fmisub_update").val();

    $.ajax({
      
       url: siteurl+'/wp-admin/admin-ajax.php',
       
       data: {'action':'subscription_plan_row_update',
              'rowId': tragatedRow,
              'planName':planName,
              'planDuration':planDurationn,
              },
       type:'post',
       success: function(response) {
        location.reload();
       },
       error: function(error) {
           // Handle AJAX errors here
           console.error('AJAX error:', error);
       }
     })
  })


  $(".subscription_table_main tr").each(function(e){
    $(this).find(".cancel_subscriptions_admin").on('click',function(e){
        e.preventDefault();
        var rowId = $(this).attr('data-row-id');
        var orderId = $(this).attr('data-order-id');
      
        //console.log(rowId);
        $.ajax({
            url: siteurl+'/wp-admin/admin-ajax.php',
            method: 'POST',
            data: {
            action:'cancel_subscription',
            sastus_sub: 'cancelled',
            orderId: orderId,
            subid:rowId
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

    })
  })

//   $(".cancel_subscription").on("submit", function(e){

//             e.preventDefault();
//             var status = $(this).find('.sastus_sub').val();
//             var getOderId = '<?php echo $getOderId; ?>';
//             var subid = $(this).find('.sub_id_cancel').val();
//             //console.log(subid);
//         // return;

//             $.ajax({
//                 url: wpf_js_object.ajaxurl,
//                 method: 'POST',
//                 data: {
//                 action:'cancel_subscription',
//                 sastus_sub: 'cancelled',
//                 orderId: getOderId,
//                 subid:subid
//                 }, 
//                 dataType: 'json', 
//                 success: function(data) {
                    
//                     console.log('Data received:', data);
//                 },
//                 error: function(error) {
//                     console.error('Error:'+error);
//                 },
//                 complete: function() {
//                 location.reload();
//                 }
//             });
      
//     });




   
})