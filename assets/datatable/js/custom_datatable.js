//new DataTable('#subscription_data_tables');


new DataTable('#subscription_data_tables', {
    order: [[6, 'desc']],
    columnDefs: [
        {
            targets: [0],
            orderData: [0, 1]
        },
        {
            targets: [1],
            orderData: [1, 0]
        },
        {
            targets: [2],
            orderData: [2, 0]
        },
        {
            targets: [3],
            orderData: [3, 0]
        },
        {
            targets: [5],
            orderData: [5, 0]
        },
        {
            targets: [6],
            orderData: [6, 0]
        }
    ]
});

new DataTable('#fmi_subscription_plans_table');