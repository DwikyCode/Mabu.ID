<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'campus_sso' => [
        'provider_name' => env('CAMPUS_SSO_PROVIDER_NAME', 'SSO Kampus Resmi'),
        'client_id' => env('CAMPUS_SSO_CLIENT_ID', ''),
        'client_secret' => env('CAMPUS_SSO_CLIENT_SECRET', ''),
        'authorize_url' => env('CAMPUS_SSO_AUTHORIZE_URL', ''),
        'token_url' => env('CAMPUS_SSO_TOKEN_URL', ''),
        'userinfo_url' => env('CAMPUS_SSO_USERINFO_URL', ''),
        'scopes' => env('CAMPUS_SSO_SCOPES', 'openid profile email'),
        'allowed_domains' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('CAMPUS_SSO_ALLOWED_DOMAINS', '.ac.id,.edu'))
        ))),
        'campuses' => [
            'telkomuniversity.ac.id' => [
                'name'          => 'Telkom University',
                'authorize_url' => env('TELKOM_SSO_AUTHORIZE_URL', 'https://satu.telkomuniversity.ac.id'),
                'token_url'     => env('TELKOM_SSO_TOKEN_URL', 'https://satu.telkomuniversity.ac.id/oauth/token'),
                'userinfo_url'  => env('TELKOM_SSO_USERINFO_URL', 'https://satu.telkomuniversity.ac.id/oauth/userinfo'),
                'client_id'     => env('TELKOM_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('TELKOM_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'itb.ac.id' => [
                'name'          => 'Institut Teknologi Bandung',
                'authorize_url' => env('ITB_SSO_AUTHORIZE_URL', 'https://sso.itb.ac.id'),
                'token_url'     => env('ITB_SSO_TOKEN_URL', 'https://sso.itb.ac.id/oauth/token'),
                'userinfo_url'  => env('ITB_SSO_USERINFO_URL', 'https://sso.itb.ac.id/oauth/userinfo'),
                'client_id'     => env('ITB_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('ITB_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'ui.ac.id' => [
                'name'          => 'Universitas Indonesia',
                'authorize_url' => env('UI_SSO_AUTHORIZE_URL', 'https://sso.ui.ac.id'),
                'token_url'     => env('UI_SSO_TOKEN_URL', 'https://sso.ui.ac.id/oauth/token'),
                'userinfo_url'  => env('UI_SSO_USERINFO_URL', 'https://sso.ui.ac.id/oauth/userinfo'),
                'client_id'     => env('UI_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('UI_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'ugm.ac.id' => [
                'name'          => 'Universitas Gadjah Mada',
                'authorize_url' => env('UGM_SSO_AUTHORIZE_URL', 'https://sso.ugm.ac.id'),
                'token_url'     => env('UGM_SSO_TOKEN_URL', 'https://sso.ugm.ac.id/oauth/token'),
                'userinfo_url'  => env('UGM_SSO_USERINFO_URL', 'https://sso.ugm.ac.id/oauth/userinfo'),
                'client_id'     => env('UGM_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('UGM_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'its.ac.id' => [
                'name'          => 'Institut Teknologi Sepuluh Nopember',
                'authorize_url' => env('ITS_SSO_AUTHORIZE_URL', 'https://my.its.ac.id'),
                'token_url'     => env('ITS_SSO_TOKEN_URL', 'https://my.its.ac.id/oauth/token'),
                'userinfo_url'  => env('ITS_SSO_USERINFO_URL', 'https://my.its.ac.id/oauth/userinfo'),
                'client_id'     => env('ITS_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('ITS_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'unpad.ac.id' => [
                'name'          => 'Universitas Padjadjaran',
                'authorize_url' => env('UNPAD_SSO_AUTHORIZE_URL', 'https://paus.unpad.ac.id'),
                'token_url'     => env('UNPAD_SSO_TOKEN_URL', 'https://paus.unpad.ac.id/oauth/token'),
                'userinfo_url'  => env('UNPAD_SSO_USERINFO_URL', 'https://paus.unpad.ac.id/oauth/userinfo'),
                'client_id'     => env('UNPAD_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('UNPAD_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'undip.ac.id' => [
                'name'          => 'Universitas Diponegoro',
                'authorize_url' => env('UNDIP_SSO_AUTHORIZE_URL', 'https://sso.undip.ac.id'),
                'token_url'     => env('UNDIP_SSO_TOKEN_URL', 'https://sso.undip.ac.id/oauth/token'),
                'userinfo_url'  => env('UNDIP_SSO_USERINFO_URL', 'https://sso.undip.ac.id/oauth/userinfo'),
                'client_id'     => env('UNDIP_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('UNDIP_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'ub.ac.id' => [
                'name'          => 'Universitas Brawijaya',
                'authorize_url' => env('UB_SSO_AUTHORIZE_URL', 'https://iam.ub.ac.id'),
                'token_url'     => env('UB_SSO_TOKEN_URL', 'https://iam.ub.ac.id/oauth/token'),
                'userinfo_url'  => env('UB_SSO_USERINFO_URL', 'https://iam.ub.ac.id/oauth/userinfo'),
                'client_id'     => env('UB_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('UB_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'ipb.ac.id' => [
                'name'          => 'Institut Pertanian Bogor',
                'authorize_url' => env('IPB_SSO_AUTHORIZE_URL', 'https://sso.ipb.ac.id'),
                'token_url'     => env('IPB_SSO_TOKEN_URL', 'https://sso.ipb.ac.id/oauth/token'),
                'userinfo_url'  => env('IPB_SSO_USERINFO_URL', 'https://sso.ipb.ac.id/oauth/userinfo'),
                'client_id'     => env('IPB_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('IPB_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
            'upi.ac.id' => [
                'name'          => 'Universitas Pendidikan Indonesia',
                'authorize_url' => env('UPI_SSO_AUTHORIZE_URL', 'https://sso.upi.ac.id'),
                'token_url'     => env('UPI_SSO_TOKEN_URL', 'https://sso.upi.ac.id/oauth/token'),
                'userinfo_url'  => env('UPI_SSO_USERINFO_URL', 'https://sso.upi.ac.id/oauth/userinfo'),
                'client_id'     => env('UPI_SSO_CLIENT_ID', env('CAMPUS_SSO_CLIENT_ID', '')),
                'client_secret' => env('UPI_SSO_CLIENT_SECRET', env('CAMPUS_SSO_CLIENT_SECRET', '')),
            ],
        ],
    ],

];
