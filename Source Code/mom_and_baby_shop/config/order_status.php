<?php

return [

    'order_status_admin' => [
        'pending' => [
            'status' => 'Chờ xử lý',
            'details' => 'Đơn đặt hàng của bạn hiện đang chờ xử lý'
        ],
        'processed_and_ready_to_ship' => [
            'status' => 'Đang được chuẩn bị',
            'details' => 'Đơn hàng của bạn đã được xử lý và sẽ sớm được giao cho đơn vị vận chuyển'
        ],
        'dropped_off' => [
            'status' => 'Đã giao cho đơn vị vận chuyển',
            'details' => 'Đơn hàng của bạn đã được gửi cho đơn vị vận chuyển'
        ],
        'shipped' => [
            'status' => 'Đang giao hàng',
            'details' => 'Your package has arrived at our logistics facility'
        ],
        'delivered' => [
            'status' => 'Đã giao hàng',
            'details' => 'Đơn hàng đã giao đến bạn'
        ],
        'canceled' => [
            'status' => 'Hủy đơn hàng',
            'details' => 'Hủy đơn hàng'
        ]

    ],

];
