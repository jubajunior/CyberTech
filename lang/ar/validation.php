<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'email' => 'يجب أن يكون :attribute عنوان بريد إلكتروني صالحًا.',
    'max' => [
        'string' => 'يجب ألا يتجاوز :attribute :max أحرف.',
    ],
    'min' => [
        'string' => 'يجب ألا يقل :attribute عن :min أحرف.',
    ],
    'confirmed' => 'تأكيد :attribute غير متطابق.',
    'unique' => 'تم استخدام :attribute بالفعل.',
    'lowercase' => 'يجب أن يحتوي :attribute على أحرف صغيرة فقط.',
    'in' => 'القيمة المحددة لـ :attribute غير صالحة.',
    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'locale' => 'اللغة',
        'return_route' => 'صفحة العودة',
    ],
];
