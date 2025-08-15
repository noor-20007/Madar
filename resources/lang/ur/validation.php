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

    'accepted' => ':attribute کو قبول کرنا ضروری ہے۔',
    'accepted_if' => ':other جب :value ہو تو :attribute کو قبول کرنا ضروری ہے۔',
    'active_url' => ':attribute درست URL نہیں ہے۔',
    'after' => ':attribute, :date کے بعد کی تاریخ ہونی چاہیے۔',
    'after_or_equal' => ':attribute, :date کے بعد یا اس کے برابر کی تاریخ ہونی چاہیے۔',
    'alpha' => ':attribute میں صرف حروف ہونے چاہئیں۔',
    'alpha_dash' => ':attribute میں صرف حروف، اعداد، ڈیش اور انڈر سکور ہو سکتے ہیں۔',
    'alpha_num' => ':attribute میں صرف حروف اور اعداد ہونے چاہئیں۔',
    'any_of' => ':attribute درست نہیں ہے۔',
    'array' => ':attribute ایک سرنی (array) ہونی چاہیے۔',
    'ascii' => ':attribute میں صرف سنگل بائٹ الفانومیرک حروف اور علامات ہونی چاہئیں۔',
    'before' => ':attribute, :date سے پہلے کی تاریخ ہونی چاہیے۔',
    'before_or_equal' => ':attribute, :date سے پہلے یا اس کے برابر کی تاریخ ہونی چاہیے۔',
    'between' => [
        'array' => ':attribute میں :min اور :max آئٹمز کے درمیان ہونی چاہئیں۔',
        'file' => ':attribute :min اور :max کلو بائٹ کے درمیان ہونا چاہیے۔',
        'numeric' => ':attribute :min اور :max کے درمیان ہونا چاہیے۔',
        'string' => ':attribute :min اور :max حروف کے درمیان ہونا چاہیے۔',
    ],
    'boolean' => ':attribute فیلڈ صحیح یا غلط ہونی چاہیے۔',
    'can' => ':attribute فیلڈ میں غیر مجاز قیمت ہے۔',
    'confirmed' => ':attribute کی تصدیق مماثل نہیں ہے۔',
    'contains' => ':attribute فیلڈ میں ایک ضروری قیمت غائب ہے۔',
    'current_password' => 'پاسورڈ درست نہیں ہے۔',
    'date' => ':attribute درست تاریخ نہیں ہے۔',
    'date_equals' => ':attribute, :date کے برابر تاریخ ہونی چاہیے۔',
    'date_format' => ':attribute, :format فارمیٹ سے مماثل نہیں ہے۔',
    'decimal' => ':attribute میں :decimal اعشاریہ جگہیں ہونی چاہئیں۔',
    'declined' => ':attribute کو مسترد کرنا ضروری ہے۔',
    'declined_if' => ':other جب :value ہو تو :attribute کو مسترد کرنا ضروری ہے۔',
    'different' => ':attribute اور :other مختلف ہونے چاہئیں۔',
    'digits' => ':attribute :digits ہندسوں کا ہونا چاہیے۔',
    'digits_between' => ':attribute :min اور :max ہندسوں کے درمیان ہونا چاہیے۔',
    'dimensions' => ':attribute کی تصویر کے ابعاد درست نہیں ہیں۔',
    'distinct' => ':attribute فیلڈ میں ایک تکراری قیمت ہے۔',
    'doesnt_end_with' => ':attribute درج ذیل میں سے کسی کے ساتھ ختم نہیں ہونا چاہیے: :values۔',
    'doesnt_start_with' => ':attribute درج ذیل میں سے کسی کے ساتھ شروع نہیں ہونا چاہیے: :values۔',
    'email' => ':attribute درست ای میل ایڈریس ہونا چاہیے۔',
    'ends_with' => ':attribute درج ذیل میں سے کسی کے ساتھ ختم ہونا چاہیے: :values۔',
    'enum' => 'منتخب :attribute درست نہیں ہے۔',
    'exists' => 'منتخب :attribute درست نہیں ہے۔',
    'extensions' => ':attribute میں درج ذیل ایکسٹینشنز میں سے ایک ہونی چاہیے: :values۔',
    'file' => ':attribute ایک فائل ہونی چاہیے۔',
    'filled' => ':attribute فیلڈ میں ایک قیمت ہونی چاہیے۔',

    // Added missing rules
    'gt' => [
        'array' => ':attribute فیلڈ میں :value سے زیادہ آئٹمز ہونی چاہئیں۔',
        'file' => ':attribute فیلڈ :value کلو بائٹ سے بڑی ہونی چاہیے۔',
        'numeric' => ':attribute فیلڈ :value سے بڑی ہونی چاہیے۔',
        'string' => ':attribute فیلڈ :value حروف سے بڑی ہونی چاہیے۔',
    ],
    'gte' => [
        'array' => ':attribute فیلڈ میں :value یا اس سے زیادہ آئٹمز ہونی چاہئیں۔',
        'file' => ':attribute فیلڈ :value کلو بائٹ یا اس سے بڑی ہونی چاہیے۔',
        'numeric' => ':attribute فیلڈ :value یا اس سے بڑی ہونی چاہیے۔',
        'string' => ':attribute فیلڈ :value حروف یا اس سے بڑی ہونی چاہیے۔',
    ],
    'image' => ':attribute ایک تصویر ہونی چاہیے۔',
    'in' => 'منتخب :attribute درست نہیں ہے۔',
    'in_array' => ':attribute فیلڈ :other میں موجود ہونی چاہیے۔',
    'integer' => ':attribute ایک عدد ہونا چاہیے۔',
    'ip' => ':attribute درست IP ایڈریس ہونا چاہیے۔',
    'ipv4' => ':attribute درست IPv4 ایڈریس ہونا چاہیے۔',
    'ipv6' => ':attribute درست IPv6 ایڈریس ہونا چاہیے۔',
    'json' => ':attribute درست JSON سٹرنگ ہونی چاہیے۔',
    'lt' => [
        'array' => ':attribute فیلڈ میں :value سے کم آئٹمز ہونی چاہئیں۔',
        'file' => ':attribute فیلڈ :value کلو بائٹ سے چھوٹی ہونی چاہیے۔',
        'numeric' => ':attribute فیلڈ :value سے چھوٹی ہونی چاہیے۔',
        'string' => ':attribute فیلڈ :value حروف سے چھوٹی ہونی چاہیے۔',
    ],
    'lte' => [
        'array' => ':attribute فیلڈ میں :value سے زیادہ آئٹمز نہیں ہونی چاہئیں۔',
        'file' => ':attribute فیلڈ :value کلو بائٹ یا اس سے چھوٹی ہونی چاہیے۔',
        'numeric' => ':attribute فیلڈ :value یا اس سے چھوٹی ہونی چاہیے۔',
        'string' => ':attribute فیلڈ :value حروف یا اس سے چھوٹی ہونی چاہیے۔',
    ],
    'max' => [
        'array' => ':attribute فیلڈ میں :max سے زیادہ آئٹمز نہیں ہونی چاہئیں۔',
        'file' => ':attribute فیلڈ :max کلو بائٹ سے بڑی نہیں ہونی چاہیے۔',
        'numeric' => ':attribute فیلڈ :max سے بڑی نہیں ہونی چاہیے۔',
        'string' => ':attribute فیلڈ :max حروف سے بڑی نہیں ہونی چاہیے۔',
    ],
    'mimes' => ':attribute فائل کی قسم :values میں سے ایک ہونی چاہیے۔',
    'mimetypes' => ':attribute فائل کی قسم :values میں سے ایک ہونی چاہیے۔',
    'min' => [
        'array' => ':attribute فیلڈ میں کم از کم :min آئٹمز ہونی چاہئیں۔',
        'file' => ':attribute فیلڈ کم از کم :min کلو بائٹ کی ہونی چاہیے۔',
        'numeric' => ':attribute فیلڈ کم از کم :min ہونی چاہیے۔',
        'string' => ':attribute فیلڈ کم از کم :min حروف کی ہونی چاہیے۔',
    ],
    'not_in' => 'منتخب :attribute درست نہیں ہے۔',
    'not_regex' => ':attribute کا فارمیٹ درست نہیں ہے۔',
    'numeric' => ':attribute ایک عدد ہونا چاہیے۔',
    'password' => [
        'letters' => ':attribute میں کم از کم ایک حرف ہونا چاہیے۔',
        'mixed' => ':attribute میں کم از کم ایک بڑا اور ایک چھوٹا حرف ہونا چاہیے۔',
        'numbers' => ':attribute میں کم از کم ایک عدد ہونا چاہیے۔',
        'symbols' => ':attribute میں کم از کم ایک علامت ہونی چاہیے۔',
    ],
    'present' => ':attribute فیلڈ موجود ہونی چاہیے۔',
    'prohibited' => ':attribute فیلڈ ممنوع ہے۔',
    'prohibited_if' => ':attribute فیلڈ ممنوع ہے جب :other :value ہے۔',
    'prohibited_unless' => ':attribute فیلڈ ممنوع ہے جب تک کہ :other :values میں نہ ہو۔',
    'regex' => ':attribute کا فارمیٹ درست نہیں ہے۔',
    'required' => ':attribute فیلڈ درکار ہے۔',
    'required_if' => ':attribute فیلڈ درکار ہے جب :other :value ہے۔',
    'required_unless' => ':attribute فیلڈ درکار ہے جب تک کہ :other :values میں نہ ہو۔',
    'required_with' => ':attribute فیلڈ درکار ہے جب :values موجود ہے۔',
    'required_with_all' => ':attribute فیلڈ درکار ہے جب :values موجود ہیں۔',
    'required_without' => ':attribute فیلڈ درکار ہے جب :values موجود نہیں ہے۔',
    'required_without_all' => ':attribute فیلڈ درکار ہے جب :values میں سے کوئی موجود نہیں ہے۔',
    'same' => ':attribute اور :other مماثل ہونے چاہئیں۔',
    'size' => [
        'array' => ':attribute فیلڈ میں :size آئٹمز ہونی چاہئیں۔',
        'file' => ':attribute فیلڈ :size کلو بائٹ کی ہونی چاہیے۔',
        'numeric' => ':attribute فیلڈ :size ہونی چاہیے۔',
        'string' => ':attribute فیلڈ :size حروف کی ہونی چاہیے۔',
    ],
    'string' => ':attribute ایک سٹرنگ ہونی چاہیے۔',
    'timezone' => ':attribute درست ٹائم زون ہونا چاہیے۔',
    'unique' => ':attribute پہلے سے لیا جا چکا ہے۔',
    'uploaded' => ':attribute اپ لوڈ کرنے میں ناکام۔',
    'url' => ':attribute درست URL ہونا چاہیے۔',
    'uuid' => ':attribute درست UUID ہونا چاہیے۔',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'اپنا پیغام',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
