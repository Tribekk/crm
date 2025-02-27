<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UserDuplicatesCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user-duplicates-check';

    protected array $rules = [
        [
            'userId' => '0194d63e-2925-7064-8156-de2676f8b50a',
            'realId' => '019482c0-c117-7305-8403-0f3804c97a27'
        ],
        [
            'userId' => '01954680-96d6-73c1-9f22-d62b0baddcdd',
            'realId' => '019482c0-c117-7305-8403-0f3804c97a27'
        ],
        [
            'userId' => '019513b6-0692-7301-b00c-c8a7fd9cd31c',
            'realId' => '019482d9-eed3-73e0-9783-50dfa5b7a862'
        ],
        [
            'userId' => '019482e2-bca2-72c2-8936-d30f9c569ce3',
            'realId' => '019482d9-eed3-73e0-9783-50dfa5b7a862'
        ],
        [
            'userId' => '019513b5-13c8-716b-b05a-651d2e40db82',
            'realId' => '019483c1-a344-7256-900e-ff5a6efc7e97'
        ],
        [
            'userId' => '019513b5-053e-712c-8e59-ec09739c1f61',
            'realId' => '019482c0-f510-7370-9047-6ee2f2e16615'
        ],
        [
            'userId' => '01951397-564f-7201-9788-42bd8518dc0a',
            'realId' => '019482c1-0d46-728f-ba63-4e0129a1ad57'
        ],
        [
            'userId' => '0195138c-21ee-71c8-9779-481735335e16',
            'realId' => '019482c1-0d46-728f-ba63-4e0129a1ad57'
        ],
        [
            'userId' => '019513b4-f1f7-7045-b98a-dcab0dd45826',
            'realId' => '019482c1-0d46-728f-ba63-4e0129a1ad57'
        ],
        [
            'userId' => '019513a5-5b27-73da-989e-0ab472e4a614',
            'realId' => '019482c0-9ff0-704f-a60c-a9d3c67cd552'
        ],
        [
            'userId' => '019513b4-e8d8-73cf-b52e-7cc1fc8a31eb',
            'realId' => '019482c0-9ff0-704f-a60c-a9d3c67cd552'
        ],
        [
            'userId' => '019513a4-ca37-719d-afed-b8060dca8f19',
            'realId' => '019482c2-6dc2-7157-b183-81192592bb87'
        ],
        [
            'userId' => '019513a5-ed54-7238-bda3-b62b43e797e7',
            'realId' => '019482c2-6dc2-7157-b183-81192592bb87'
        ],
        [
            'userId' => '019513a9-3c88-702b-9025-2fe455d30bfa',
            'realId' => '019482c2-6dc2-7157-b183-81192592bb87'
        ],
        [
            'userId' => '0195135c-8ff5-7276-9d0f-58d2cb3b22af',
            'realId' => '019482c2-6dc2-7157-b183-81192592bb87'
        ],
        [
            'userId' => '019513b4-e486-7029-b316-82c192815e35',
            'realId' => '019482c2-6dc2-7157-b183-81192592bb87'
        ],
        [
            'userId' => '019513b4-e53f-7040-894a-f655c025e3ba',
            'realId' => '019482c2-6dc2-7157-b183-81192592bb87'
        ],
        [
            'userId' => '019513b4-de72-7279-9c7b-d048e9da4652',
            'realId' => '019482c0-afb8-72b7-aeed-faf6a5a4b7c1'
        ],
        [
            'userId' => '019512a2-956d-7085-9820-e4537f243b78',
            'realId' => '019482c1-af07-7021-bcfe-f30a7f19ae94'
        ],
        [
            'userId' => '01951394-9c11-71e8-8cc7-60513fa40a8a',
            'realId' => '019482c1-af07-7021-bcfe-f30a7f19ae94'
        ],
        [
            'userId' => '01951396-4116-7276-bb00-f0226a563d55',
            'realId' => '019482c1-af07-7021-bcfe-f30a7f19ae94'
        ],
        [
            'userId' => '019513a5-be93-7144-ab4b-bf52b18caf50',
            'realId' => '019482c1-af07-7021-bcfe-f30a7f19ae94'
        ],
        [
            'userId' => '019513a4-eebb-72a5-a013-a0b1ad38028e',
            'realId' => '019482c2-69ec-7307-8374-062a248996d2'
        ],
        [
            'userId' => '019513a4-b1f4-7173-ac1f-799a485d9981',
            'realId' => '019482c1-1188-7369-bbde-6cd50ee72a64'
        ],
        [
            'userId' => '01951397-66f1-72b6-963c-1016ce75a5ee',
            'realId' => '019482c1-0bef-727f-887d-4b1112775192'
        ],
        [
            'userId' => '01951396-d3dc-70bf-b039-ad5071616789',
            'realId' => '019482ce-111e-738d-a138-b45533ac9b9a'
        ],
        [
            'userId' => '01951356-21b0-7161-ba4a-fdbccbee5035',
            'realId' => '019482ce-111e-738d-a138-b45533ac9b9a'
        ],
        [
            'userId' => '0195138c-19f8-72ac-a119-477b31b7fb31',
            'realId' => '019482c0-b5bc-718e-af29-e4878200c0db'
        ],
        [
            'userId' => '0195138b-7577-71cf-9a83-8dfbd2855489',
            'realId' => '019512a7-edb5-717f-90fd-a055e5d9a87a'
        ],
        [
            'userId' => '0195138b-51c3-7224-bfe5-bfd97542dc52',
            'realId' => '019482c2-34e3-7104-9966-883460f12ce0'
        ],
        [
            'userId' => '0195138b-5219-72a9-a841-eddd0e0b25ca',
            'realId' => '019482c2-34e3-7104-9966-883460f12ce0'
        ],
        [
            'userId' => '0195134d-0cfe-7385-a6fe-90a9ef701876',
            'realId' => '019482c0-f739-70e8-8056-413c306c7866'
        ],
        [
            'userId' => '0195133b-3d6a-72e1-bf46-572c4da85211',
            'realId' => '019482c0-e9bf-71a5-9a80-ad47e0041081'
        ],
        [
            'userId' => '019512b5-b730-70c3-b6f6-ebbf46abac9e',
            'realId' => '019482c0-c7d9-7047-8646-db0b44f21dad'
        ],
        [
            'userId' => '0194efd2-95b3-7214-a3cd-7268a6e88616',
            'realId' => '019482c1-b25f-70ed-8320-76df8720e82b'
        ],
        [
            'userId' => '0194e041-8637-7065-9c0b-feffe04bdca7',
            'realId' => '019482c0-f28b-7358-89cf-15ec0e90c4ad'
        ],
        [
            'userId' => '0194db4c-84d8-71d3-a036-3f141e6f953a',
            'realId' => '019482c1-bfcc-7025-8c65-8bf3abeaccab'
        ],
        [
            'userId' => '0194d604-7843-7325-a247-f2bb41b0045f',
            'realId' => '019482c0-b239-7263-b648-a87741304bed'
        ],
        [
            'userId' => '0194d602-0a69-73b1-bd71-79a43cd96677',
            'realId' => '019482c1-0702-7188-b2b4-df520b375ed1'
        ]
    ];

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        foreach ($this->rules as $rule) {
            DB::update("UPDATE crm_deals SET manager_user_id = :realId WHERE manager_user_id = :userId;", $rule);
            DB::delete("DELETE FROM user_production_rates WHERE user_id = ?", [$rule['userId']]);
            DB::delete("DELETE FROM users WHERE id = ?", [$rule['userId']]);
        }
    }
}
