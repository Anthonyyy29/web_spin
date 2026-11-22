<?php

namespace Database\Seeders;

use App\Models\Crew;
use App\Models\RfidCrew;
use Illuminate\Database\Seeder;

class RfidCrewSeeder extends Seeder
{
    /**
     * Daftarkan kartu RFID ke crew. Dicocokkan lewat nama crew (harus sudah ada dari CrewSeeder)
     * supaya tidak bergantung pada nomor id. Aman dijalankan ulang.
     */
    public function run(): void
    {
        $kartu = [
            ['1859664257', 'Nurul Afifah Azzahra'],
            ['1858953601', 'Fitria Attira'],
            ['1848960641', 'Vitroh Maviroh'],
            ['1855850881', 'Syavirni Dwi Amalia'],
            ['1547938752', 'Shafa Dhiya Raihanah'],
            ['1858683777', 'Noval Rasyah Kurnia Putra'],
            ['1854902913', 'Allea De Chaelyn Tomo Lawa'],
            ['1853248641', 'Ivanda Leona Putri Vabita'],
            ['1547844592', 'Ashfaa Atsqya Fernando'],
            ['1543806688', 'Belva Vanya Aulia'],
            ['1855632257', 'Kahlil Al Fathir'],
            ['1850693761', 'Kimberly Valencia'],
            ['1547677424', 'Lalia Alina'],
            ['1850401921', 'Nail Khairi Nur Hadi'],
            ['1556108272', 'Nisrina Ihda Jamaliah'],
            ['1861314689', 'Priscilla Christiana Nahadin'],
            ['1852121745', 'Rael Nathania Wibowo'],
            ['1848088193', 'Saskia Oktaviani'],
            ['1850596481', 'Sheriel Zelda Fitriani Cholid'],
            ['1846460289', 'Shezza Nadyra Hergianto'],
            ['1855308929', 'Shiren Rizkia Fahira'],
            ['1552021904', 'Yariza Nafisha Hamzah'],
            ['1560009504', 'Salwa Syafira'],
            ['1549028336', 'Ahmad Faris Firta Budiman'],
            ['1550378416', 'Audrey Geovanni Rionald Sinaga'],
            ['1550679792', 'Bimo Septiansyah'],
            ['1545519088', 'Dhini Aulya'],
            ['1551170272', 'Fatyanheiza Putri Cahyadi'],
            ['1546088720', 'Meirina Kartika Rahmah'],
            ['1554284464', 'Raka Desnoel Sr'],
            ['1554742256', 'Yohanes Dimas Restu Putra'],
            ['1549169744', 'Zahra Dinda Rahma Dani'],
            ['1547286496', 'Satriani'],
            ['1554243584', 'Anggraini Dwina Putri'],
            ['1546903264', 'Azza Nabila Assaida'],
            ['1851550593', 'Dewi Novita Sari'],
            ['1860844929', 'Feby Kumala'],
            ['1554019056', 'Keisha Ann Aida Rahman'],
            ['1546150640', 'Yoga Nanda Saputra'],
            ['1860706705', 'Nayla Agis Maulida'],
            ['1546883824', 'Putri Nabila'],
            ['1556392960', 'Azzahra Putri Anastasya'],
            ['1560126688', 'Calysta Jauza Faris'],
            ['1545833552', 'Divta Dewani Sunandar'],
            ['1548050672', 'Shabrina Hilmi Amanu'],
            ['1854064497', 'Najla Safira Balqis'],
            ['1544657632', 'Fahri Sohail Risay'],
            ['1557224688', 'Suci Mulia Fitri'],
            ['1551815696', 'Salwa Azzahra Zein'],
            ['1548252144', 'Zafira Jua Santika'],
            ['1853231761', 'Miftah Faradilah'],
            ['1856758129', 'Syalloma Zidna Azzahra'],
            ['1554560480', 'Farah Syifa Annisa Ramadhani'],
            ['1851393425', 'Ghistyanata Utomo'],
            ['1545035696', 'Khaira Meizahra'],
            ['1859464065', 'Nur Annissa'],
            ['1846231425', 'Salsabila Putri Azhari'],
            ['1855265425', 'Sayla Ahmad Sumantri Ownie'],
            ['1560266224', 'Lidya Damayanti'],
            ['1548168432', 'Abdul Zani'],
            ['1557095920', 'Andhika Efran Nurdiansah'],
            ['1559410160', 'Farhan Athallah Shalfianas'],
            ['1556479408', 'Inas Nahiza'],
            ['1548662000', 'Keyro Haqqu Hemiyari'],
            ['1553529056', 'Shofie Queen Hillul Latifah'],
            ['1850530945', 'Chelsea Alya Mukhbita W.'],
            ['1842669921', 'Aldelvine Zahyan Annurin'],
            ['1855839617', 'Anisya Nurfaidah'],
            ['1850445953', 'Calvien Agustian Tacazily'],
            ['1556212720', 'Devie Damayanti'],
            ['1848542593', 'Fathin Nayla Putri'],
            ['1852382353', 'Luthfia Malika'],
            ['1858528113', 'Shevia Dwi Lestari'],
            ['1858191729', 'Zahra Aulia Nafizza'],
            ['1550372832', 'Zhafira Ramadhani'],
            ['1551606240', 'Adi Ezra Anthoni'],
            ['1554872816', 'Bimo Rajendra Fassah'],
            ['1547928544', 'Rafdi Muliawan'],
            ['1553714400', 'Rayya Mahira'],
        ];

        foreach ($kartu as [$uid, $namaCrew]) {
            $crew = Crew::where('name', $namaCrew)->firstOrFail();

            RfidCrew::updateOrCreate(['rfid_uid' => $uid], ['crew_id' => $crew->id]);
        }
    }
}
