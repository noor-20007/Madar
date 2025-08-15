<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute स्वीकार किया जाना चाहिए।',
    'accepted_if' => ':other जब :value हो तो :attribute स्वीकार किया जाना चाहिए।',
    'active_url' => ':attribute मान्य URL नहीं है।',
    'after' => ':attribute, :date के बाद की तारीख होनी चाहिए।',
    'after_or_equal' => ':attribute, :date के बाद या उसके बराबर की तारीख होनी चाहिए।',
    'alpha' => ':attribute में केवल अक्षर होने चाहिए।',
    'alpha_dash' => ':attribute में केवल अक्षर, संख्याएँ, डैश और अंडरस्कोर हो सकते हैं।',
    'alpha_num' => ':attribute में केवल अक्षर और संख्याएँ होनी चाहिए।',
    'any_of' => ':attribute अमान्य है।',
    'array' => ':attribute सरणी (array) होनी चाहिए।',
    'ascii' => ':attribute में केवल सिंगल-बाइट अल्फ़ान्यूमेरिक वर्ण और प्रतीक होने चाहिए।',
    'before' => ':attribute, :date से पहले की तारीख होनी चाहिए।',
    'before_or_equal' => ':attribute, :date से पहले या उसके बराबर की तारीख होनी चाहिए।',
    'between' => [
        'array' => ':attribute में :min और :max आइटम के बीच होने चाहिए।',
        'file' => ':attribute :min और :max किलोबाइट के बीच होना चाहिए।',
        'numeric' => ':attribute :min और :max के बीच होना चाहिए।',
        'string' => ':attribute :min और :max अक्षरों के बीच होना चाहिए।',
    ],
    'boolean' => ':attribute फ़ील्ड सही या गलत होना चाहिए।',
    'can' => ':attribute फ़ील्ड में अवैध मान है।',
    'confirmed' => ':attribute पुष्टिकरण मेल नहीं खाता।',
    'contains' => ':attribute फ़ील्ड में आवश्यक मान गायब है।',
    'current_password' => 'पासवर्ड गलत है।',
    'date' => ':attribute मान्य तारीख नहीं है।',
    'date_equals' => ':attribute, :date के बराबर तारीख होनी चाहिए।',
    'date_format' => ':attribute, :format प्रारूप से मेल नहीं खाता।',
    'decimal' => ':attribute में :decimal दशमलव स्थान होने चाहिए।',
    'declined' => ':attribute अस्वीकार किया जाना चाहिए।',
    'declined_if' => ':other जब :value हो तो :attribute अस्वीकार किया जाना चाहिए।',
    'different' => ':attribute और :other अलग होने चाहिए।',
    'digits' => ':attribute :digits अंकों का होना चाहिए।',
    'digits_between' => ':attribute :min और :max अंकों के बीच होना चाहिए।',
    'dimensions' => ':attribute के अमान्य छवि आयाम हैं।',
    'distinct' => ':attribute फ़ील्ड का मान डुप्लिकेट है।',
    'doesnt_end_with' => ':attribute निम्नलिखित में से किसी के साथ समाप्त नहीं होना चाहिए: :values।',
    'doesnt_start_with' => ':attribute निम्नलिखित में से किसी के साथ शुरू नहीं होना चाहिए: :values।',
    'email' => ':attribute मान्य ईमेल पता होना चाहिए।',
    'ends_with' => ':attribute निम्नलिखित में से किसी के साथ समाप्त होना चाहिए: :values।',
    'enum' => 'चयनित :attribute अमान्य है।',
    'exists' => 'चयनित :attribute अमान्य है।',
    'extensions' => ':attribute में निम्नलिखित एक्सटेंशन में से एक होना चाहिए: :values।',
    'file' => ':attribute फ़ाइल होनी चाहिए।',
    'filled' => ':attribute फ़ील्ड का मान होना चाहिए।',

    // القواعد المضافة
    'required' => ':attribute फ़ील्ड आवश्यक है।',
    'string' => ':attribute स्ट्रिंग होनी चाहिए।',
    'integer' => ':attribute पूर्णांक होना चाहिए।',
    'numeric' => ':attribute संख्या होनी चाहिए।',
    'url' => ':attribute मान्य URL होना चाहिए।',
    'ip' => ':attribute मान्य IP पता होना चाहिए।',
    'min' => [
        'numeric' => ':attribute कम से कम :min होना चाहिए।',
        'file' => ':attribute कम से कम :min किलोबाइट का होना चाहिए।',
        'string' => ':attribute कम से कम :min अक्षरों का होना चाहिए।',
        'array' => ':attribute में कम से कम :min आइटम होने चाहिए।',
    ],
    'max' => [
        'numeric' => ':attribute :max से अधिक नहीं होना चाहिए।',
        'file' => ':attribute :max किलोबाइट से अधिक नहीं होना चाहिए।',
        'string' => ':attribute :max अक्षरों से अधिक नहीं होना चाहिए।',
        'array' => ':attribute में :max से अधिक आइटम नहीं होने चाहिए।',
    ],
    'size' => [
        'numeric' => ':attribute :size होना चाहिए।',
        'file' => ':attribute :size किलोबाइट का होना चाहिए।',
        'string' => ':attribute :size अक्षरों का होना चाहिए।',
        'array' => ':attribute में :size आइटम होने चाहिए।',
    ],
    'image' => ':attribute छवि होनी चाहिए।',
    'mimes' => ':attribute :values प्रकार की फ़ाइल होनी चाहिए।',
    'mimetypes' => ':attribute :values प्रकार की फ़ाइल होनी चाहिए।',
    'required_if' => ':attribute फ़ील्ड आवश्यक है जब :other :value है।',
    'required_unless' => ':attribute फ़ील्ड आवश्यक है जब तक कि :other :values में न हो।',
    'required_with' => ':attribute फ़ील्ड आवश्यक है जब :values मौजूद है।',
    'required_with_all' => ':attribute फ़ील्ड आवश्यक है जब :values मौजूद हैं।',
    'required_without' => ':attribute फ़ील्ड आवश्यक है जब :values मौजूद नहीं है।',
    'required_without_all' => ':attribute फ़ील्ड आवश्यक है जब कोई भी :values मौजूद नहीं है।',
    'in' => 'चयनित :attribute अमान्य है।',
    'not_in' => 'चयनित :attribute अमान्य है।',
    'regex' => ':attribute प्रारूप अमान्य है।',
    'unique' => ':attribute पहले से लिया जा चुका है।',
    'password' => [
        'letters' => ':attribute में कम से कम एक अक्षर होना चाहिए।',
        'mixed' => ':attribute में कम से कम एक बड़ा और एक छोटा अक्षर होना चाहिए।',
        'numbers' => ':attribute में कम से कम एक संख्या होनी चाहिए।',
        'symbols' => ':attribute में कम से कम एक प्रतीक होना चाहिए।',
        'uncompromised' => 'यह :attribute डेटा लीक में दिखाई दिया है। कृपया एक अलग :attribute चुनें।',
    ],
    'prohibited' => ':attribute फ़ील्ड निषिद्ध है।',
    'prohibited_if' => ':attribute फ़ील्ड निषिद्ध है जब :other :value है।',
    'prohibited_unless' => ':attribute फ़ील्ड निषिद्ध है जब तक कि :other :values में न हो।',
    'same' => ':attribute और :other मेल खाना चाहिए।',
    'timezone' => ':attribute मान्य समय क्षेत्र होना चाहिए।',
    'uuid' => ':attribute मान्य UUID होना चाहिए।',
];
