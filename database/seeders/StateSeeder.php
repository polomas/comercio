<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\State;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        // Buscar United Kingdom por nombre CORRECTAMENTE
        $uk = Country::where('name', 'United Kingdom')->first();

        if (!$uk) {
            $this->command->error('United Kingdom not found in countries table.');
            return;
        }

        $counties = [
            // England
            'Bedfordshire',
            'Berkshire',
            'Bristol',
            'Buckinghamshire',
            'Cambridgeshire',
            'Cheshire',
            'Cornwall',
            'Cumbria',
            'Derbyshire',
            'Devon',
            'Dorset',
            'Durham',
            'East Riding of Yorkshire',
            'East Sussex',
            'Essex',
            'Gloucestershire',
            'Greater London',
            'Greater Manchester',
            'Hampshire',
            'Herefordshire',
            'Hertfordshire',
            'Isle of Wight',
            'Kent',
            'Lancashire',
            'Leicestershire',
            'Lincolnshire',
            'Merseyside',
            'Norfolk',
            'North Yorkshire',
            'Northamptonshire',
            'Northumberland',
            'Nottinghamshire',
            'Oxfordshire',
            'Rutland',
            'Shropshire',
            'Somerset',
            'South Yorkshire',
            'Staffordshire',
            'Suffolk',
            'Surrey',
            'Tyne and Wear',
            'Warwickshire',
            'West Midlands',
            'West Sussex',
            'West Yorkshire',
            'Wiltshire',
            'Worcestershire',

            // Wales
            'Anglesey',
            'Brecknockshire',
            'Caernarfonshire',
            'Carmarthenshire',
            'Cardiganshire',
            'Denbighshire',
            'Flintshire',
            'Glamorgan',
            'Merionethshire',
            'Monmouthshire',
            'Montgomeryshire',
            'Pembrokeshire',
            'Radnorshire',

            // Scotland
            'Aberdeenshire',
            'Angus',
            'Argyllshire',
            'Ayrshire',
            'Banffshire',
            'Berwickshire',
            'Bute',
            'Caithness',
            'Clackmannanshire',
            'Dumfriesshire',
            'Dunbartonshire',
            'East Lothian',
            'Fife',
            'Inverness-shire',
            'Kincardineshire',
            'Kinross-shire',
            'Kirkcudbrightshire',
            'Lanarkshire',
            'Midlothian',
            'Moray',
            'Nairnshire',
            'Orkney',
            'Peeblesshire',
            'Perthshire',
            'Renfrewshire',
            'Ross-shire',
            'Roxburghshire',
            'Selkirkshire',
            'Shetland',
            'Stirlingshire',
            'Sutherland',
            'West Lothian',
            'Wigtownshire',

            // Northern Ireland
            'Antrim',
            'Armagh',
            'Down',
            'Fermanagh',
            'Londonderry',
            'Tyrone'
        ];

        $count = 0;
        foreach ($counties as $name) {
            State::updateOrCreate(
                ['country_id' => $uk->id, 'name' => $name],
                ['is_active' => true]
            );
            $count++;
        }

        $this->command->info("✅ {$count} UK counties seeded successfully.");
    }
}
