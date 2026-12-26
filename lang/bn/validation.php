<?php

return [
    'required' => ':attribute ঘরটি পূরণ করতে হবে।',
    'string' => ':attribute অবশ্যই টেক্সট হতে হবে।',
    'email' => ':attribute একটি বৈধ ইমেইল ঠিকানা হতে হবে।',
    'max' => [
        'string' => ':attribute :max অক্ষরের বেশি হতে পারবে না।',
        'file' => ':attribute :max কিলোবাইটের বেশি হতে পারবে না।',
    ],
    'min' => [
        'string' => ':attribute কমপক্ষে :min অক্ষরের হতে হবে।',
    ],
    'confirmed' => ':attribute নিশ্চিতকরণটি মিলছে না।',
    'current_password' => ':attribute সঠিক নয়।',
    'unique' => 'এই :attribute আগে থেকেই ব্যবহার করা হয়েছে।',
    'lowercase' => ':attribute-এ শুধু ছোট হাতের অক্ষর থাকতে হবে।',
    'in' => 'নির্বাচিত :attribute বৈধ নয়।',
    'image' => ':attribute অবশ্যই একটি ছবি হতে হবে।',
    'mimes' => ':attribute অবশ্যই এই ধরনের ফাইল হতে হবে: :values।',
    'attributes' => [
        'name' => 'নাম',
        'email' => 'ইমেইল ঠিকানা',
        'phone' => 'মোবাইল নাম্বার',
        'division' => 'বিভাগ',
        'district' => 'জেলা',
        'area_name' => 'উপজেলা বা এলাকা',
        'house_street' => 'বাড়ি বা রাস্তার ঠিকানা',
        'current_password' => 'বর্তমান পাসওয়ার্ড',
        'password' => 'পাসওয়ার্ড',
        'password_confirmation' => 'পাসওয়ার্ড নিশ্চিতকরণ',
        'locale' => 'ভাষা',
        'return_route' => 'ফেরত যাওয়ার পৃষ্ঠা',
        'payment_proof' => 'পেমেন্টের স্ক্রিনশট',
    ],
];
