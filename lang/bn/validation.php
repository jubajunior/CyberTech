<?php

return [
    'required' => ':attribute ঘরটি পূরণ করতে হবে।',
    'string' => ':attribute অবশ্যই টেক্সট হতে হবে।',
    'email' => ':attribute একটি বৈধ ইমেইল ঠিকানা হতে হবে।',
    'max' => [
        'string' => ':attribute :max অক্ষরের বেশি হতে পারবে না।',
    ],
    'min' => [
        'string' => ':attribute কমপক্ষে :min অক্ষরের হতে হবে।',
    ],
    'confirmed' => ':attribute নিশ্চিতকরণটি মিলছে না।',
    'unique' => 'এই :attribute আগে থেকেই ব্যবহার করা হয়েছে।',
    'lowercase' => ':attribute-এ শুধু ছোট হাতের অক্ষর থাকতে হবে।',
    'in' => 'নির্বাচিত :attribute বৈধ নয়।',
    'attributes' => [
        'name' => 'নাম',
        'email' => 'ইমেইল ঠিকানা',
        'password' => 'পাসওয়ার্ড',
        'password_confirmation' => 'পাসওয়ার্ড নিশ্চিতকরণ',
        'locale' => 'ভাষা',
        'return_route' => 'ফেরত যাওয়ার পৃষ্ঠা',
    ],
];
