<div class="fetch_user_authnet">
    <h2><?php echo __('Subscriptions Settings');?></h2>
    <form name="subscriptions_settings_fmi" method="post">
    <table>
        <tbody>
            <tr class="">
            <th scope="row" class="titledesc">
                <label for="mail_recipients_skip_order_subscriptions">Skip Order Notification Recipients</label>
            </th>
            <td class="forminp forminp-text">
                <input type="text" id="mail_recipients_skip_order_subscriptions" name="mail_recipients_skip_order_subscriptions" value="<?php echo get_option('mail_recipients_skip_order_subscriptions');?>" style="width:500px;">						</td>
            </tr>
        </tbody>
    </table>
    <button name="subscriptions_settings_fmi" class="button-primary" type="submit">Save Details</button>
</form>
</div>

<?php 
 if(isset($_POST['subscriptions_settings_fmi'])){
    update_option('mail_recipients_skip_order_subscriptions', $_POST['mail_recipients_skip_order_subscriptions']);
 }

?>