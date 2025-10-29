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

    'accepted' => ':attribute গ্রহণ করা আবশ্যিক।',
    'accepted_if' => ':other :value হলে :attribute গ্রহণ করা আবশ্যিক।',
    'active_url' => ':attribute একটি বৈধ URL নয়।',
    'after' => ':attribute :date এর পরের একটি তারিখ হতে হবে।',
    'after_or_equal' => ':attribute টি :date এর পরে বা সমান হতে হবে।',
    'alpha' => ':attribute শুধুমাত্র অক্ষর থাকতে পারে।',
    'alpha_dash' => ':attribute শুধুমাত্র অক্ষর, সংখ্যা, ড্যাশ এবং আন্ডারস্কোর থাকতে পারে।',
    'alpha_num' => ':attribute শুধুমাত্র অক্ষর এবং সংখ্যা থাকতে পারে।',
    'array' => ':attribute একটি অ্যারে হতে হবে।',
    'ascii' => ':attribute শুধুমাত্র এক-বাইট আলফানিউমেরিক অক্ষর এবং প্রতীক থাকতে পারে।',
    'before' => ':attribute :date এর আগের একটি তারিখ হতে হবে।',
    'before_or_equal' => ':attribute টি :date এর আগে বা সমান হতে হবে।',
    'between' => [
        'array' => ':attribute টি :min এবং :max আইটেমের মধ্যে থাকতে হবে।',
        'file' => ':attribute টি :min এবং :max কিলোবাইটের মধ্যে থাকতে হবে।',
        'numeric' => ':attribute টি :min এবং :max এর মধ্যে থাকতে হবে।',
        'string' => ':attribute টি :min এবং :max অক্ষরের মধ্যে থাকতে হবে।',
    ],
    'boolean' => ':attribute ফিল্ডটি সত্য বা মিথ্যা হতে হবে।',
    'confirmed' => ':attribute নিশ্চিতকরণ মেলে না।',
    'current_password' => 'পাসওয়ার্ডটি ভুল।',
    'date' => ':attribute একটি বৈধ তারিখ নয়।',
    'date_equals' => ':attribute টি :date এর সমান হতে হবে।',
    'date_format' => ':attribute টি :format ফরম্যাটের সাথে মেলে না।',
    'decimal' => ':attribute টি :decimal দশমিক স্থান থাকতে হবে।',
    'declined' => ':attribute অবশ্যই প্রত্যাখ্যান করতে হবে।',
    'declined_if' => ':other :value হলে :attribute অবশ্যই প্রত্যাখ্যান করতে হবে।',
    'different' => ':attribute এবং :other আলাদা হতে হবে।',
    'digits' => ':attribute টি :digits সংখ্যার হতে হবে।',
    'digits_between' => ':attribute টি :min এবং :max সংখ্যার মধ্যে হতে হবে।',
    'dimensions' => ':attribute টির অবৈধ চিত্র মাত্রা রয়েছে।',
    'distinct' => ':attribute ফিল্ডটিতে একটি নকল মান রয়েছে।',
    'doesnt_end_with' => ':attribute নিম্নলিখিতগুলির একটি দিয়ে শেষ হতে পারে না: :values।',
    'doesnt_start_with' => ':attribute নিম্নলিখিতগুলির একটি দিয়ে শুরু হতে পারে না: :values।',
    'email' => ':attribute টি একটি বৈধ ইমেইল ঠিকানা হতে হবে।',
    'ends_with' => ':attribute টি নিম্নলিখিতগুলির একটি দিয়ে শেষ হতে হবে: :values।',
    'enum' => 'নির্বাচিত :attribute টি অবৈধ।',
    'exists' => 'নির্বাচিত :attribute টি অবৈধ।',
    'file' => ':attribute টি একটি ফাইল হতে হবে।',
    'filled' => ':attribute ফিল্ডটিতে একটি মান থাকতে হবে।',
    'gt' => [
        'array' => ':attribute টি :value আইটেমের চেয়ে বেশি থাকতে হবে।',
        'file' => ':attribute টি :value কিলোবাইটের চেয়ে বেশি হতে হবে।',
        'numeric' => ':attribute টি :value এর চেয়ে বেশি হতে হবে।',
        'string' => ':attribute টি :value অক্ষরের চেয়ে বেশি হতে হবে।',
    ],
    'gte' => [
        'array' => ':attribute টি :value আইটেম বা তার বেশি থাকতে হবে।',
        'file' => ':attribute টি :value কিলোবাইটের চেয়ে বেশি বা সমান হতে হবে।',
        'numeric' => ':attribute টি :value এর চেয়ে বেশি বা সমান হতে হবে।',
        'string' => ':attribute টি :value অক্ষরের চেয়ে বেশি বা সমান হতে হবে।',
    ],
    'image' => ':attribute টি একটি চিত্র হতে হবে।',
    'in' => 'নির্বাচিত :attribute টি অবৈধ।',
    'in_array' => ':attribute ফিল্ডটি :other এ বিদ্যমান নেই।',
    'integer' => ':attribute টি একটি পূর্ণসংখ্যা হতে হবে।',
    'ip' => ':attribute টি একটি বৈধ IP ঠিকানা হতে হবে।',
    'ipv4' => ':attribute টি একটি বৈধ IPv4 ঠিকানা হতে হবে।',
    'ipv6' => ':attribute টি একটি বৈধ IPv6 ঠিকানা হতে হবে।',
    'json' => ':attribute টি একটি বৈধ JSON স্ট্রিং হতে হবে।',
    'lowercase' => ':attribute টি ছোট হাতের হতে হবে।',
    'lt' => [
        'array' => ':attribute টি :value আইটেমের চেয়ে কম থাকতে হবে।',
        'file' => ':attribute টি :value কিলোবাইটের চেয়ে কম হতে হবে।',
        'numeric' => ':attribute টি :value এর চেয়ে কম হতে হবে।',
        'string' => ':attribute টি :value অক্ষরের চেয়ে কম হতে হবে।',
    ],
    'lte' => [
        'array' => ':attribute টি :value আইটেমের চেয়ে বেশি থাকতে পারে না।',
        'file' => ':attribute টি :value কিলোবাইটের চেয়ে কম বা সমান হতে হবে।',
        'numeric' => ':attribute টি :value এর চেয়ে কম বা সমান হতে হবে।',
        'string' => ':attribute টি :value অক্ষরের চেয়ে কম বা সমান হতে হবে।',
    ],
    'mac_address' => ':attribute টি একটি বৈধ MAC ঠিকানা হতে হবে।',
    'max' => [
        'array' => ':attribute টি :max আইটেমের চেয়ে বেশি থাকতে পারে না।',
        'file' => ':attribute টি :max কিলোবাইটের চেয়ে বেশি হতে পারে না।',
        'numeric' => ':attribute টি :max এর চেয়ে বেশি হতে পারে না।',
        'string' => ':attribute টি :max অক্ষরের চেয়ে বেশি হতে পারে না।',
    ],
    'max_digits' => ':attribute টি :max সংখ্যার চেয়ে বেশি থাকতে পারে না।',
    'mimes' => ':attribute টি নিম্নলিখিত ফাইলের ধরনের একটি ফাইল হতে হবে: :values।',
    'mimetypes' => ':attribute টি নিম্নলিখিত ফাইলের ধরনের একটি ফাইল হতে হবে: :values।',
    'min' => [
        'array' => ':attribute টি অবশ্যই :min আইটেম থাকতে হবে।',
        'file' => ':attribute টি অবশ্যই :min কিলোবাইটের হতে হবে।',
        'numeric' => ':attribute টি অবশ্যই :min হতে হবে।',
        'string' => ':attribute টি অবশ্যই :min অক্ষরের হতে হবে।',
    ],
    'min_digits' => ':attribute টি অবশ্যই :min সংখ্যার হতে হবে।',
    'missing' => ':attribute ফিল্ডটি অবশ্যই অনুপস্থিত থাকবে।',
    'missing_if' => ':other :value হলে :attribute ফিল্ডটি অবশ্যই অনুপস্থিত থাকবে।',
    'missing_unless' => ':other :value না হলে :attribute ফিল্ডটি অবশ্যই অনুপস্থিত থাকবে।',
    'missing_with' => ':values উপস্থিত থাকলে :attribute ফিল্ডটি অবশ্যই অনুপস্থিত থাকবে।',
    'missing_with_all' => ':values উপস্থিত থাকলে :attribute ফিল্ডটি অবশ্যই অনুপস্থিত থাকবে।',
    'multiple_of' => ':attribute টি :value এর গুণিতক হতে হবে।',
    'not_in' => 'নির্বাচিত :attribute টি অবৈধ।',
    'not_regex' => ':attribute ফরম্যাটটি অবৈধ।',
    'numeric' => ':attribute টি একটি সংখ্যা হতে হবে।',
    'password' => [
        'letters' => ':attribute টি অবশ্যই কমপক্ষে একটি অক্ষর থাকতে হবে।',
        'mixed' => ':attribute টি অবশ্যই কমপক্ষে একটি বড় হাতের এবং একটি ছোট হাতের অক্ষর থাকতে হবে।',
        'numbers' => ':attribute টি অবশ্যই কমপক্ষে একটি সংখ্যা থাকতে হবে।',
        'symbols' => ':attribute টি অবশ্যই কমপক্ষে একটি প্রতীক থাকতে হবে।',
        'uncompromised' => 'প্রদত্ত :attribute টি একটি ডেটা লিকে প্রকাশিত হয়েছে। অনুগ্রহ করে একটি ভিন্ন :attribute চয়ন করুন।',
    ],
    'present' => ':attribute ফিল্ডটি উপস্থিত থাকতে হবে।',
    'prohibited' => ':attribute ফিল্ডটি নিষিদ্ধ।',
    'prohibited_if' => ':other :value হলে :attribute ফিল্ডটি নিষিদ্ধ।',
    'prohibited_unless' => ':other :values এর মধ্যে না থাকলে :attribute ফিল্ডটি নিষিদ্ধ।',
    'prohibits' => ':attribute ফিল্ডটি :other উপস্থিত হতে নিষেধ করে।',
    'regex' => ':attribute ফরম্যাটটি অবৈধ।',
    'required' => ':attribute ফিল্ডটি প্রয়োজন।',
    'required_array_keys' => ':attribute ফিল্ডটিতে :values এর জন্য এন্ট্রি থাকতে হবে।',
    'required_if' => ':other :value হলে :attribute ফিল্ডটি প্রয়োজন।',
    'required_if_accepted' => ':other গ্রহণ করা হলে :attribute ফিল্ডটি প্রয়োজন।',
    'required_unless' => ':other :values এর মধ্যে না থাকলে :attribute ফিল্ডটি প্রয়োজন।',
    'required_with' => ':values উপস্থিত থাকলে :attribute ফিল্ডটি প্রয়োজন।',
    'required_with_all' => ':values উপস্থিত থাকলে :attribute ফিল্ডটি প্রয়োজন।',
    'required_without' => ':values উপস্থিত না থাকলে :attribute ফিল্ডটি প্রয়োজন।',
    'required_without_all' => ':values এর কোনোটিই উপস্থিত না থাকলে :attribute ফিল্ডটি প্রয়োজন।',
    'same' => ':attribute এবং :other অবশ্যই মেলানো লাগবে।',
    'size' => [
        'array' => ':attribute টি অবশ্যই :size আইটেম থাকতে হবে।',
        'file' => ':attribute টি অবশ্যই :size কিলোবাইটের হতে হবে।',
        'numeric' => ':attribute টি অবশ্যই :size হতে হবে।',
        'string' => ':attribute টি অবশ্যই :size অক্ষরের হতে হবে।',
    ],
    'starts_with' => ':attribute টি নিম্নলিখিতগুলির একটি দিয়ে শুরু হতে হবে: :values।',
    'string' => ':attribute টি একটি স্ট্রিং হতে হবে।',
    'timezone' => ':attribute টি একটি বৈধ সময় অঞ্চল হতে হবে।',
    'unique' => ':attribute টি ইতিমধ্যে নেওয়া হয়েছে।',
    'uploaded' => ':attribute আপলোড করতে ব্যর্থ হয়েছে।',
    'uppercase' => ':attribute টি বড় হাতের হতে হবে।',
    'url' => ':attribute টি একটি বৈধ URL হতে হবে।',
    'ulid' => ':attribute টি একটি বৈধ ULID হতে হবে।',
    'uuid' => ':attribute টি একটি বৈধ UUID হতে হবে।',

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
            'rule-name' => 'custom-message',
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
