<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'email' => 'يجب أن يكون :attribute عنوان بريد إلكتروني صالحًا.',
    'max' => [
        'string' => 'يجب ألا يتجاوز :attribute :max أحرف.',
        'file' => 'يجب ألا يتجاوز حجم :attribute :max كيلوبايت.',
    ],
    'min' => [
        'string' => 'يجب ألا يقل :attribute عن :min أحرف.',
    ],
    'confirmed' => 'تأكيد :attribute غير متطابق.',
    'current_password' => ':attribute غير صحيحة.',
    'unique' => 'تم استخدام :attribute بالفعل.',
    'lowercase' => 'يجب أن يحتوي :attribute على أحرف صغيرة فقط.',
    'in' => 'القيمة المحددة لـ :attribute غير صالحة.',
    'image' => 'يجب أن يكون :attribute صورة.',
    'mimes' => 'يجب أن يكون :attribute من أنواع الملفات التالية: :values.',
    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'رقم الجوال',
        'division' => 'القسم',
        'district' => 'المنطقة',
        'area_name' => 'الناحية أو المنطقة',
        'house_street' => 'عنوان المنزل أو الشارع',
        'current_password' => 'كلمة المرور الحالية',
        'password' => 'كلمة المرور',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'locale' => 'اللغة',
        'return_route' => 'صفحة العودة',
        'payment_proof' => 'لقطة شاشة الدفع',
    ],
];
