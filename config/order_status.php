<?php

return [

    'order_status_admin' => [
        'pending' => [
            'status' => 'قيد الانتظار',
            'details' => 'طلبك قيد الانتظار حاليًا'
        ],
        'processed_and_ready_to_ship' => [
            'status' => 'تمت معالجته وجاهز للشحن',
            'details' => 'تمت معالجة طلبك وسيكون مع شريك التوصيل قريبًا'
        ],
        'dropped_off' => [
            'status' => 'تم التوصيل',
            'details' => 'تم تسليم طلبك من قبل البائع'
        ],
        'shipped' => [
            'status' => 'تم الشحن',
            'details' => 'وصل طلبك إلى مرفق اللوجستيات'
        ],
        'out_for_delivery' => [
            'status' => 'في الطريق للتوصيل',
            'details' => 'سيحاول شريك التوصيل تسليم طلبك'
        ],
        'delivered' => [
            'status' => 'تم التوصيل',
            'details' => 'تم التوصيل'
        ],
        'canceled' => [
            'status' => 'ملغي',
            'details' => 'ملغي'
        ]
    ],

    'order_status_vendor' => [
        'pending' => [
            'status' => 'قيد الانتظار',
            'details' => 'طلبك قيد الانتظار حاليًا'
        ],
        'processed_and_ready_to_ship' => [
            'status' => 'تمت معالجته وجاهز للشحن',
            'details' => 'تمت معالجة طلبك وسيكون مع شريك التوصيل قريبًا'
        ]
    ]

];

// return [

//     'order_status_admin' => [
//         'pending' => [
//             'status' => 'Pending',
//             'details' => 'Your order is currently pending'
//         ],
//         'processed_and_ready_to_ship' => [
//             'status' => 'Processed and ready to ship',
//             'details' => 'Your pacakge has been processed and will be with our delivery parter soon'
//         ],
//         'dropped_off' => [
//             'status' => 'Dropped Off',
//             'details' => 'Your package has been dropped off by the seller'
//         ],
//         'shipped' => [
//             'status' => 'Shipped',
//             'details' => 'Your package has arrived at our logistics facility'
//         ],
//         'out_for_delivery' => [
//             'status' => 'Out For Delivery',
//             'details' => 'Our delivery partner will attempt to delivery your package'
//         ],
//         'delivered' => [
//             'status' => 'Delivered',
//             'details' => 'Delivered'
//         ],
//         'canceled' => [
//             'status' => 'Canceled',
//             'details' => 'Canceled'
//         ]

//     ],


//     'order_status_vendor' => [
//         'pending' => [
//             'status' => 'Pending',
//             'details' => 'Your order is currently pending'
//         ],
//         'processed_and_ready_to_ship' => [
//             'status' => 'Processed and ready to ship',
//             'details' => 'Your pacakge has been processed and will be with our delivery parter soon'
//         ]
//     ]
// ];

